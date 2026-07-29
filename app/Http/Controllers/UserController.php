<?php

namespace App\Http\Controllers;

use App\Models\AllWallet;
use App\Models\Bank;
use App\Models\CompanyWallet;
use App\Models\Config;
use App\Models\Deposite;
use App\Models\Kyc;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\TransakOrder;
use App\Models\Transfer;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Withrawal;
use App\Services\CryptoPriceService;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class UserController extends CompanyController
{

    public function index()
    {

        return view('user.login');
    }

    /* ------------------------------------------------------------------
     | Password reset (email link) — new feature, does not alter existing
     | login. Passwords stay plaintext to remain compatible with login()'s
     | `$req->password == $user->password` comparison. Token is stored
     | HASHED in the standard `password_reset_tokens` table.
     * ------------------------------------------------------------------ */
    public function showForgotPassword()
    {
        return view('user.forgot_password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $email = $request->input('email');

        $user = User::where('email', $email)->where('dlt_status', 0)->first();

        // Only act if the account exists, but always return a generic message
        // so the form can't be used to discover which emails are registered.
        if ($user) {
            $token = \Illuminate\Support\Str::random(64);

            \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => \Illuminate\Support\Facades\Hash::make($token), 'created_at' => now()]
            );

            $company = Config::first();
            $base = rtrim($company->url ?? env('APP_URL') ?? '', '/');
            $resetUrl = $base . '/reset-password/' . $token . '?email=' . urlencode($email);

            try {
                Mail::send('emails.reset_password', [
                    'user' => $user->name ?: 'there',
                    'reset_url' => $resetUrl,
                ], function ($message) use ($email) {
                    $message->to($email)->subject('Reset your password');
                });
            } catch (\Throwable $e) {
                Log::error('Password reset email failed: ' . $e->getMessage());
            }
        }

        return back()->with('success', "If an account exists for that email, we've sent a password reset link. Please check your inbox.");
    }

    public function showResetPassword($token, Request $request)
    {
        return view('user.reset_password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        $record = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $request->input('email'))->first();

        if (!$record || !\Illuminate\Support\Facades\Hash::check($request->input('token'), $record->token)) {
            return back()->withInput()->with('error', 'This password reset link is invalid. Please request a new one.');
        }

        if (\Illuminate\Support\Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->input('email'))->delete();
            return back()->with('error', 'This password reset link has expired. Please request a new one.');
        }

        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            return back()->with('error', 'We could not find an account for that email.');
        }

        $user->password = $request->input('password'); // plaintext — matches login() comparison
        $user->save();

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->input('email'))->delete();

        return redirect('/login')->with('success', 'Your password has been reset. Please sign in with your new password.');
    }

    public function signup(Request $request)
    {

        $existingUser = User::where('email', $request->input('email'))->first();

        if ($existingUser) {
            return redirect()->back()->withInput()->with('error', 'Email is already registered!');
        }

        $randomNumber = rand(100000, 999999);

        $user = new User();

        $user->user_id = $randomNumber;

        $user->name = $request->input('name') ?: $request->input('username');

        $user->username = $request->input('username');

        $user->email = $request->input('email');

        $user->password = $request->input('password');

        $user->status = 'Active';

        $user->save();

        //EMAIL
        $subject = 'Email Verification';
        $email = $request->input('email');

        try {
            Mail::send('emails.verify', [
                'subject' => $subject,
                'email' => $email,
                'user_id' => $randomNumber,
            ], function ($message) use ($email, $subject) {
                $message->to($email)->subject($subject);
            });
            return redirect()->route('email_verify', ['email' => $email])
                ->with('success', 'Verification link sent to ' . $email);
        } catch (\Throwable $e) {
            Log::error('Signup verification email error: ' . $e->getMessage());
            return redirect()->route('email_verify', ['email' => $email])
                ->with('error', 'Account created, but verification email failed to send: ' . $e->getMessage());
        }
    }

    public function emailVerify(Request $request)
    {
        $email = $request->query('email') ?? session('email');
        return view('user.email_verify', compact('email'));
    }

    public function resendVerification(Request $request)
    {
        $email = $request->input('email') ?? $request->query('email');

        if (!$email) {
            return redirect()->back()->with('error', 'Please provide an email address to resend verification.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'No registered account found with that email address.');
        }

        if (Schema::hasColumn('users', 'verify') && $user->verify == 1) {
            return redirect('/login')->with('success', 'Your account is already verified! Please sign in.');
        }

        if (empty($user->user_id)) {
            $user->user_id = rand(100000, 999999);
            $user->save();
        }

        $subject = 'Email Verification';

        try {
            Mail::send('emails.verify', [
                'subject' => $subject,
                'email' => $user->email,
                'user_id' => $user->user_id,
            ], function ($message) use ($user, $subject) {
                $message->to($user->email)->subject($subject);
            });

            return redirect()->route('email_verify', ['email' => $user->email])
                ->with('success', 'A new verification link has been sent to ' . $user->email);
        } catch (\Throwable $e) {
            Log::error('Resend verification email error: ' . $e->getMessage());
            return redirect()->route('email_verify', ['email' => $user->email])
                ->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    public function verify_email($user_id)
    {
        $user = User::where('user_id', $user_id)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Invalid verification link.');
        }

        if (Schema::hasColumn('users', 'verify')) {
            $user->verify = 1;
            $user->save();
        }

        $hasCountry = Schema::hasColumn('users', 'country');
        $hasPhone = Schema::hasColumn('users', 'phone');

        if (($hasCountry && empty($user->country)) || ($hasPhone && empty($user->phone))) {
            return redirect('/signup_continue/' . $user_id);
        } else {
            return redirect('/login')->with('success', 'Your account has been successfully verified! Please sign in.');
        }
    }

    public function showSignupContinue($user_id)
    {
        $user = User::where('user_id', $user_id)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'User account not found.');
        }

        // If essential profile fields are completed
        if (!empty($user->country) && !empty($user->phone)) {
            if ($user->verify == 0) {
                $user->verify = 1;
                $user->save();
            }

            if (session()->has('s_user')) {
                return redirect('/dashboard');
            }

            return redirect('/login')->with('success', 'Your profile setup is already complete. Please sign in.');
        }

        return view('user.signup_continue', ['user_id' => $user_id, 'user' => $user]);
    }

    public function signup_continue($user_id, Request $request)
    {
        $user = User::where('user_id', $user_id)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'User account not found.');
        }

        if ($request->hasFile('photo')) {
            $uploadedFile = $request->file('photo');
            $fileName = uniqid('photo') . '.' . $uploadedFile->getClientOriginalExtension();
            $folderPath = 'upload/photo';
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
            if ($storedFilePath) {
                if (Schema::hasColumn('users', 'photo')) {
                    $user->photo = $folderPath . '/' . $fileName;
                }
                if (Schema::hasColumn('users', 'image')) {
                    $user->image = $folderPath . '/' . $fileName;
                }
            }
        }

        if ($request->hasFile('id_document')) {
            $uploadedFile = $request->file('id_document');
            $fileName = uniqid('id_document') . '.' . $uploadedFile->getClientOriginalExtension();
            $folderPath = 'upload/id_document';
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
            if ($storedFilePath && Schema::hasColumn('users', 'id_document')) {
                $user->id_document = $folderPath . '/' . $fileName;
            }
        }

        $firstName = trim($request->input('first_name') ?? '');
        $lastName = trim($request->input('last_name') ?? '');
        if ($firstName || $lastName) {
            if (Schema::hasColumn('users', 'name')) {
                $user->name = trim($firstName . ' ' . $lastName);
            }
        }

        if ($request->filled('country') && Schema::hasColumn('users', 'country')) $user->country = $request->input('country');
        if ($request->filled('phone') && Schema::hasColumn('users', 'phone')) $user->phone = $request->input('phone');
        if ($request->filled('dob') && Schema::hasColumn('users', 'dob')) $user->dob = $request->input('dob');
        if ($request->filled('id_type') && Schema::hasColumn('users', 'id_type')) $user->id_type = $request->input('id_type');
        if ($request->filled('address') && Schema::hasColumn('users', 'address')) $user->address = $request->input('address');

        // Mark user as verified & profile setup complete
        if (Schema::hasColumn('users', 'verify')) {
            $user->verify = 1;
        }
        $user->save();

        $request->session()->put('s_user', $user);
        return redirect('/dashboard');
    }

    public function login(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $req->email)->first();

        if (!$user || !($req->password == $user->password)) {
            session()->flash('error', 'Login failed. Please check your credentials.');
            return $this->index();
        } else {
            if ($user->dlt_status == 1) {
                session()->flash('error', 'User Not Found!.');
                return $this->index();
            }

            $req->session()->put('s_user', $user);

            // Redirect to signup_continue if essential profile fields are missing
            if (empty($user->country) || empty($user->phone)) {
                return redirect('/signup_continue/' . $user->user_id);
            } else if ($user->verify == 0) {
                // User already completed profile details — update verify flag
                $user->verify = 1;
                $user->save();
            }

            //EMAIL

            $subject = 'Login Alert'; // Define the subject variable
            $username = $user->name; // Replace 'User123' with the actual username
            $date = now(); // Replace 'Password123' with the actual password

            $email = $user->email; // Replace 'Password123' with the actual password

            try {
                Mail::send('emails.login', [
                    'subject' => $subject,
                    'user' => $username,
                    'date' => $date,

                    'email' => $email,
                ], function ($message) use ($email, $subject) {
                    $message->to($email)->subject($subject);
                });
            } catch (\Throwable $e) {
                Log::error('Login alert email failed: ' . $e->getMessage());
            }

            return redirect('dashboard');

        }

        // Perform your authentication logic here
    }

    public function dashboard(CryptoPriceService $prices, Request $request)
    {
        $u_info = $request->attributes->get('authenticated_user');

        $trans_data = Transaction::where('user_id', $u_info->user_id)->orderBy('created_at', 'desc')->take(10)->get();
        
        $btcPrice = $prices->cached();

        $btcFundInUsd = (float) $u_info->btc_fund * $btcPrice;
        $usdtFundInUsd = (float) $u_info->usdt_fund; 
        $totalCryptoInUsd = $btcFundInUsd + $usdtFundInUsd;
        $totalFundsInUsd = $totalCryptoInUsd;

        // Total Account Balance = fiat balance + total USD value of crypto funds
        $totalAccountBalance = (float) $u_info->balance + $totalCryptoInUsd;

        // Total Approved Deposits = max of user deposite column or sum of all credit transactions
        if (Schema::hasColumn('transactions', 'status')) {
            $totalApprovedDeposits = Transaction::where('user_id', $u_info->user_id)
                ->where('status', 'Credit')
                ->get()
                ->sum(function ($t) { return (float) $t->amount; });
        } else {
            $totalApprovedDeposits = Transaction::where('user_id', $u_info->user_id)
                ->where(function ($q) {
                    $q->where('subject', 'like', '%Deposit%')
                      ->orWhere('name', 'like', '%Deposit%');
                })
                ->get()
                ->sum(function ($t) { return (float) $t->amount; });
        }

        if ($totalApprovedDeposits < (float) $u_info->deposite) {
            $totalApprovedDeposits = (float) $u_info->deposite;
        }

        return view('user.dashboard', compact('u_info', 'trans_data', 'totalCryptoInUsd', 'totalFundsInUsd', 'totalAccountBalance', 'totalApprovedDeposits', 'btcPrice'));
    }

    public function view_all_transaction()
    {
        $id = session('s_user')['id'];
        $u_info = User::find($id);
        $trans_data = Transaction::where('user_id', $u_info->user_id)->orderBy('created_at', 'desc')->get();

        return view('user.view_all_transaction', compact('u_info', 'trans_data'));

    }

    public function generateWallet(Request $request)
    {

        $order_id = 'RGDBP-' . strtoupper(uniqid());
        $pay_currency = $request->currency;
        $order_description = $request->currency;
        // Prepare the payload for the NowPayments API

        $data = [
            'price_amount' => 25, // You can dynamically set this if needed
            'price_currency' => 'usd',
            'pay_currency' => $pay_currency, // Set the dynamic currency
            'ipn_callback_url' => 'https://brics-invest.ru/test-ipn', // Your IPN callback route
            'order_id' => $order_id, // Dynamic random order ID
            'order_description' => $order_description, // Modified order description
            'is_fixed_rate' => true,
            'is_fee_paid_by_user' => false,
        ];

        // Make the POST request to NowPayments API using Laravel's Http Client
        $response = Http::withHeaders([
            'x-api-key' => '28R44WE-KFC4EWF-JEN1KJ3-MA88FHY', // Replace with your actual API key
            'Content-Type' => 'application/json',
        ])->post('https://api.nowpayments.io/v1/payment', $data);

        // Check for a successful response
        if ($response->successful()) {

            $payAddress = $response->json()['pay_address'];

            $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($payAddress);

            Log::info('Generated Pay Address: ' . $payAddress);

            $wallet = new AllWallet();
            $wallet->user_id = $request->user_id;
            $wallet->currency = $request->currency;
            $wallet->address = $payAddress;
            $wallet->qr = $qrCodeUrl;
            $wallet->save();

            // Assuming you are using Laravel's Eloquent ORM
            $wallet = Wallet::where('user_id', $request->user_id)
                ->where('currency', $request->currency)
                ->first();

            if ($wallet) {
// If a wallet exists, update it
                $wallet->address = $payAddress;
                $wallet->qr = $qrCodeUrl;
                $wallet->save();

            } else {
// If no wallet exists, create a new one
                $wallet = new Wallet();
                $wallet->user_id = $request->user_id;
                $wallet->currency = $request->currency;
                $wallet->address = $payAddress;
                $wallet->qr = $qrCodeUrl;
                $wallet->save();
            }

            if ($request->currency === 'usdttrc20') {
                $wallet->currency = 'USDT'; // Set to USDT if currency is usdttrc20
            }
            return response()->json([
                'success' => true,
                'data' => [
                    'currency' => $wallet->currency, // Include the currency
                    'address' => $wallet->address, // Include the address
                    'qr' => $wallet->qr, // Include QR code URL
                ],
            ]);

        } else {
            // Handle the error case here
            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment on NowPayments',
            ], $response->status());
        }
    }

    public function regenerateWallet(Request $request)
    {

        $order_id = 'RGDBP-' . strtoupper(uniqid());
        $pay_currency = $request->currency;
        $order_description = $request->currency;
        // Prepare the payload for the NowPayments API

        $data = [
            'price_amount' => 25, // You can dynamically set this if needed
            'price_currency' => 'usd',
            'pay_currency' => $pay_currency, // Set the dynamic currency
            'ipn_callback_url' => 'https://brics-invest.ru/nowpayment/ipn-callback', // Your IPN callback route
            'order_id' => $order_id, // Dynamic random order ID
            'order_description' => $order_description, // Modified order description
            'is_fixed_rate' => true,
            'is_fee_paid_by_user' => false,
        ];

        // Make the POST request to NowPayments API using Laravel's Http Client
        $response = Http::withHeaders([
            'x-api-key' => '28R44WE-KFC4EWF-JEN1KJ3-MA88FHY', // Replace with your actual API key
            'Content-Type' => 'application/json',
        ])->post('https://api.nowpayments.io/v1/payment', $data);

        // Check for a successful response
        if ($response->successful()) {

            $payAddress = $response->json()['pay_address'];

            $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($payAddress);

            Log::info('Generated Pay Address: ' . $payAddress);

            $wallet = new Wallet();
            $wallet->user_id = $request->user_id;
            $wallet->currency = $request->currency;
            $wallet->address = $payAddress;
            $wallet->qr = $qrCodeUrl;
            $wallet->save();

            return response()->json([
                'success' => true,
                'data' => $response->json(),
            ]);
        } else {
            // Handle the error case here
            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment on NowPayments',
            ], $response->status());
        }
    }

    public function authentication(Request $request)
    {
        $u_info = $request->attributes->get('authenticated_user');

        return view('user.authentication', compact('u_info'));
    }

    public function identity_form(Request $request)
    {
        $user = $request->attributes->get('authenticated_user');

        if (! in_array((int) $user->id_status, [0, 3], true)) {
            return redirect('/authentication');
        }

        $kyc = Kyc::where('user_id', $user->user_id)->first();

        return view('user.identity_form', compact('user', 'kyc'));
    }

    public function address_form(Request $request)
    {
        $user = $request->attributes->get('authenticated_user');
        $kyc = Kyc::where('user_id', $user->user_id)->first();

        if (! $kyc || ! in_array((int) $user->id_status, [1, 2], true)) {
            return redirect('/authentication')->with('error', 'Submit identity verification before address verification.');
        }

        if (! in_array((int) $user->add_status, [0, 3], true)) {
            return redirect('/authentication');
        }

        return view('user.address_form', compact('user', 'kyc'));

    }

    public function id_verification(Request $request)
    {
        $user = $request->attributes->get('authenticated_user');

        if (! in_array((int) $user->id_status, [0, 3], true)) {
            return redirect('/authentication');
        }

        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:50'],
            'id_type' => ['required', 'string', 'max:70'],
            'nationality' => ['required', 'string', 'max:70'],
            'id_no' => ['required', 'string', 'max:70'],
            'id_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $uploadedFile = $request->file('id_image');
        $fileName = uniqid('id_image') . '.' . $uploadedFile->getClientOriginalExtension();
        $folderPath = 'upload/id_image';
        $uploadedFile->move(public_path($folderPath), $fileName);

        $user->id_proof = $folderPath . '/' . $fileName;
        $user->id_status = 1;
        $user->update();

        Kyc::updateOrCreate(
            ['user_id' => $user->user_id],
            [
                'name' => $validated['fname'],
                'id_type' => $validated['id_type'],
                'nationality' => $validated['nationality'],
                'id_no' => $validated['id_no'],
            ]
        );

        return redirect('/authentication')->with('success', 'Identity proof submitted for review.');

    }

    public function add_verify(Request $request)
    {
        $user = $request->attributes->get('authenticated_user');
        $kyc = Kyc::where('user_id', $user->user_id)->first();

        if (! $kyc || ! in_array((int) $user->id_status, [1, 2], true)) {
            return redirect('/authentication')->with('error', 'Submit identity verification before address verification.');
        }

        if (! in_array((int) $user->add_status, [0, 3], true)) {
            return redirect('/authentication');
        }

        $validated = $request->validate([
            'nationality' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:80'],
            'pincode' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'max:80'],
            'address_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $uploadedFile = $request->file('address_proof');
        $fileName = uniqid('address_proof') . '.' . $uploadedFile->getClientOriginalExtension();
        $folderPath = 'upload/address_proof';
        $uploadedFile->move(public_path($folderPath), $fileName);

        $user->address_proof = $folderPath . '/' . $fileName;
        $user->add_status = 1;
        $user->update();

        $kyc->adrs_nationality = $validated['nationality'];
        $kyc->adrs_country = $validated['country'];
        $kyc->address = $validated['address'];
        $kyc->code = $validated['pincode'];
        $kyc->city = $validated['city'];
        $kyc->state = $validated['state'];
        $kyc->update();

        return redirect('/authentication')->with('success', 'Address proof submitted for review.');

    }

    public function deposite_funds(Request $request)
    {
        $id = session('s_user')['id'];
        $u_info = User::find($id);

        $transactionId = 'AD' . time() . mt_rand(1000, 9999);

        $user = new Deposite();

        $user->user_id = $u_info->user_id;
        $user->name = $request->input('name');
        $user->amount = $request->input('amount');

        $user->pay_mode = 'By Admin';

        // $user->description = $request->input('description');
        $user->transaction_id = $transactionId;
        $user->status = '0';
        $user->save();

        return redirect('all_deposite')->with('success', 'New Deposit requested has been generated');

    }
    public function all_deposite()
    {
        $userId = session('s_user')['user_id'];
        $data = Deposite::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.all_deposite', compact('data'));
    }

    public function user_logout()
    {
        Session::forget('s_user');
        return redirect('/login');
    }

    public function transfer(Request $request)
    {
        $amount = str_replace(',', '', $request->input('amount'));
        $avl_balance = $request->input('avl_balance');
        $identifier = $request->input('receiver');

        if ($identifier === session('s_user')['email'] || $identifier === session('s_user')['user_id']) {
            return redirect()->back()->withInput()->with('error', 'You cannot transfer funds to yourself.');
        }

        if ($amount > $avl_balance) {
            return redirect()->back()->withInput()->with('error', 'Entered amount is more then a wallet balance !');
        }

        // Check if the input matches an email format
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            // Input is an email address
            $user = User::where('email', $identifier)->where('dlt_status', 0)->first();

        } else {
            // Input is assumed to be a user ID
            $user = User::where('user_id', $identifier)->where('dlt_status', 0)->first();
        }

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'User not found. Please check the recipient details and try again.');
        }

        return view('user.receiver_details', compact('user'), compact('amount'));

    }

    public function transfer_now(Request $request)
    {
        $amount = $request->input('amount');
        $transactionId = 'TX' . time() . mt_rand(1000, 9999);
        //deposite balance to receiver wallet
        $user = User::where('user_id', $request->input('user_id'))->first();
        $user->balance += $amount;
        $user->save();

        //balance deduction from current user
        $user = User::where('user_id', session('s_user')['user_id'])->first();
        $user->balance -= $amount;
        $user->save();

        //add entry in transfer
        $transfer = new Transfer();

        $transfer->user_id = session('s_user')['user_id'];
        $transfer->receiver_name = $request->input('name');
        $transfer->receiver_user_id = $request->input('user_id');
        $transfer->receiver_email = $request->input('email');
        $transfer->amount = $amount;
        $transfer->transaction_id = $transactionId;
        $transfer->status = 1;
        $transfer->save();

        //add entry in transaction history

        //for sender

        $trx = new Transaction();

        $trx->user_id = session('s_user')['user_id'];
        $trx->subject = 'Fund Transfer';
        $trx->sent_from = session('s_user')['user_id'];
        $trx->sent_to = $request->input('user_id');
        $trx->currency = 'USDT';
        $trx->tr_id = $transactionId;
        $trx->amount = $amount;
        $trx->status = 'Debit';
        $trx->save();

        //for receiver

        $trx = new Transaction();

        $trx->user_id = $request->input('user_id');
        $trx->subject = 'Fund Transfer';
        $trx->sent_from = session('s_user')['user_id'];
        $trx->sent_to = $request->input('user_id');
        $trx->currency = 'USDT';
        $trx->tr_id = $transactionId;
        $trx->amount = $amount;
        $trx->status = 'Credit';
        $trx->save();

        $data = [
            'amount' => $amount,
            'sender' => session('s_user')['name'],
            'sender_email' => session('s_user')['email'],
            'receiver' => $request->input('name'),
            'receiver_email' => $request->input('email'),
            'transaction_id' => $transactionId,

        ];

        session(['transfer_success_data' => $data]);
        // OTP
        //Email

        return redirect('success_transfer');
        // return view('user.success_transfer', compact('data'));

    }

    public function send_funds($user_id, Request $request)
    {

        //return $user_id;

        $amount = $request->input('amount');
        $fromWallet = $request->input('fromWallet');
        $toAddress = $request->input('toAddress');
        $transactionId = 'TX' . time() . mt_rand(1000, 9999);

        $wallet = Wallet::where('address', $fromWallet)->first();
        $user = User::where('user_id', $user_id)->first();

        // Check wallet currency and update corresponding balance
        if ($wallet->currency == 'btc') {
            
             try {
    // Fetch the current BTC price in USD
    $response = Http::get('https://www.blockonomics.co/api/price?currency=USD');
    
    if ($response->successful()) {
        $btcPriceInUsd = $response->json()['price']; // Get the price of 1 BTC in USD

       

        // Convert USD to BTC
        $btcAmount =  $amount / $btcPriceInUsd;
       
        $formattedBtcAmount = number_format($btcAmount, 8);

        // return $formattedBtcAmount;
    } else {
        // Handle failure
        Log::error('Error fetching BTC price: ' . $response->body());
        echo "Failed to fetch BTC price.";
    }
} catch (Exception $e) {
    // Handle exceptions
    Log::error('Exception occurred while converting USD to BTC: ' . $e->getMessage());
    echo "An error occurred. Please try again later.";
}

            
            $user->btc_fund -= $formattedBtcAmount; // Deduct the amount from BTC balance
        } elseif ($wallet->currency == 'eth') {
            $user->eth_fund -= $amount; // Deduct the amount from ETH balance
        } elseif ($wallet->currency == 'usdttrc20') {
            $user->usdt_fund -= $amount; // Deduct the amount from USDT TRC20 balance
        }

        $user->save();

        $trx = new Transaction();

        $trx->user_id = session('s_user')['user_id'];
        $trx->subject = 'Fund Transfer';
        $trx->currency = $wallet->currency;
        $trx->amount = $amount;
        $trx->status = 'Pending';
        $trx->tr_id = $transactionId;
        $trx->sent_from = $fromWallet;
        $trx->sent_to = $toAddress;
        $trx->save();

        $data = [
            'amount' => $amount,
            'user_id' => session('s_user')['user_id'],
            'sent_from' => $fromWallet,
            'sent_to' => $toAddress,
            'transaction_id' => $transactionId,
            'currency' => $wallet->currency,

        ];

        session(['transfer_success_data' => $data]);

        // $subject = 'Funds Transfer Confirmation: Amount Successfully Debited';

        // $email = $user->email; // Get the user's email
        // $name = $user->name; // Get the user's name

        // Send the email
        // Mail::send('emails.sending', [
        //     'subject' => $subject,
        //     'name' => $name,
        //     'email' => $email,
        //     'amount' => $amount,
        //     'sent_from' => $fromWallet,
        //     'sent_to' => $toAddress,
        //     'transaction_id' => $transactionId,
        //     'currency' => $wallet->currency,
        // ], function ($message) use ($email, $subject) {
        //     $message->to($email)->subject($subject);
        // });

        return redirect('success_transfer_confirm');

    }

    public function success_transfer()
    {
        $data = session('transfer_success_data');
        return view('user.success_transfer', compact('data'));
    }

    public function bank_wire()
    {

        //  $randomNumber = str_pad(mt_rand(1, 999999999999), 12, '0', STR_PAD_LEFT);
        $bank = Bank::find(1);
        return view('user.bank_wire', compact('bank'));

    }

    public function wire_deposite(Request $request)
    {
        $sUser = session('s_user');
        if (!$sUser || empty($sUser['id'])) {
            return redirect('login')->with('error', 'Session expired. Please log in again.');
        }

        $u_info = User::find($sUser['id']);
        if (!$u_info) {
            return redirect('login')->with('error', 'User account not found. Please log in again.');
        }

        $depo = new Deposite();

        $depo->user_id = $u_info->user_id;
        $depo->name = $u_info->name;
        $depo->amount = $request->input('amount');
        $depo->pay_mode = 'Bank Wire';
        $depo->notes = $request->input('notes');

        // User transaction ID or auto-generated reference code
        $userTxId = trim($request->input('tranx_id') ?? $request->input('transaction_id') ?? '');
        if (empty($userTxId)) {
            $userTxId = 'BW' . time() . rand(1000, 9999);
        }
        $depo->transaction_id = $userTxId;

        $depo->status = '2';
        $depo->bank_name = $request->input('bank_name');
        $depo->acc_number = $request->input('acc_no');

        if ($request->hasFile('depo_proof')) {
            $uploadedFile = $request->file('depo_proof');
            $fileName = uniqid('depo_proof_') . '.' . $uploadedFile->getClientOriginalExtension();
            $folderPath = 'upload/bank_wire';
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
            if ($storedFilePath) {
                $depo->img = $folderPath . '/' . $fileName;
            }
        }

        $depo->save();

        // Also create entry in Transaction table so ledger tracks it
        try {
            $trx = new Transaction();
            $trx->user_id = $u_info->user_id;
            $trx->subject = 'Bank Wire Deposit';
            $trx->amount = $depo->amount;
            $trx->tr_id = $depo->transaction_id;
            $trx->sent_from = 'Bank Wire';
            $trx->sent_to = 'VaultisPay Balance';
            $trx->currency = 'USD';
            $trx->status = '2'; // Pending
            $trx->save();
        } catch (\Throwable $e) {
            Log::error('Transaction ledger record creation error (wire_deposite): ' . $e->getMessage());
        }

        return redirect('all_deposite')->with('success', 'New Deposit request has been generated successfully.');
    }

    public function manual_usdt_deposit(Request $request)
    {
        $sUser = session('s_user');
        if (!$sUser || empty($sUser['id'])) {
            return redirect('login')->with('error', 'Session expired. Please log in again.');
        }

        $u_info = User::find($sUser['id']);
        if (!$u_info) {
            return redirect('login')->with('error', 'User account not found. Please log in again.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'transaction_id' => 'required|string|max:190',
        ]);

        $depo = new Deposite();
        $depo->user_id = $u_info->user_id;
        $depo->name = $u_info->name;
        $depo->amount = $request->input('amount');
        $depo->pay_mode = 'usdttrc20';
        $depo->transaction_id = trim($request->input('transaction_id'));
        $depo->notes = $request->input('notes', 'USDT TRC20 Manual Deposit');
        $depo->status = '2'; // Pending verification

        if ($request->hasFile('depo_proof')) {
            $uploadedFile = $request->file('depo_proof');
            $fileName = uniqid('usdt_proof_') . '.' . $uploadedFile->getClientOriginalExtension();
            $folderPath = 'upload/usdt_deposits';
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
            if ($storedFilePath) {
                $depo->img = $folderPath . '/' . $fileName;
            }
        }

        $depo->save();

        // Also create entry in Transaction table so ledger tracks it
        try {
            $trx = new Transaction();
            $trx->user_id = $u_info->user_id;
            $trx->subject = 'USDT TRC20 Deposit';
            $trx->amount = $depo->amount;
            $trx->tr_id = $depo->transaction_id;
            $trx->sent_from = 'USDT TRC20 Wallet';
            $trx->sent_to = 'VaultisPay Balance';
            $trx->currency = 'USDT';
            $trx->status = '2'; // Pending
            $trx->save();
        } catch (\Throwable $e) {
            Log::error('Transaction ledger record creation error (manual_usdt_deposit): ' . $e->getMessage());
        }

        return redirect('all_deposite')->with('success', 'USDT Deposit request submitted successfully! Admin will verify and credit your balance.');
    }

    public function upload_bw_proof(Request $request, $tx_id)
    {

        $uploadedFile = $request->file('img');

        $fileName = uniqid('img') . '.' . $uploadedFile->getClientOriginalExtension();

        $folderPath = 'upload/bank_wire';

        $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);

        if ($storedFilePath) {

            $img_path = $folderPath . '/' . $fileName;

            $data = Deposite::where('transaction_id', $tx_id)->first();
            $data->img = $img_path;
            $data->save();

            return redirect('all_deposite')->with('success', 'Payment Proof Upload successfully.');

        }
    }

    public function history()
    {
        $user_id = session('s_user')['user_id'];
        $data = Transaction::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->get();
        $cardOrders = TransakOrder::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.history', compact('data', 'cardOrders'));

    }

    public function withraw_funds()
    {
        $u_id = session('s_user')['id'];
        $user = User::find($u_id);

        return view('user.withraw', compact('user'));

    }

    public function add_withrawal(Request $request)
    {

        $id = session('s_user')['id'];
        $u_info = User::find($id);

        $btcPrice = app(\App\Services\CryptoPriceService::class)->cached();
        $totalCryptoInUsd = ((float) $u_info->btc_fund * $btcPrice) + (float) $u_info->usdt_fund;
        $totalAccountBalance = (float) $u_info->balance + $totalCryptoInUsd;

        if ($request->input('amount') > $totalAccountBalance) {
            return back()->with('error', 'Insufficient Balance');
        }

        $transactionId = 'AD' . time() . mt_rand(1000, 9999);

        $user = new Withrawal();

        $user->user_id = $u_info->user_id;
        $user->name = $request->input('name');
        $user->amount = $request->input('amount');

        // $user->description = $request->input('description');
        $user->transaction_id = $transactionId;
        $user->status = '0';
        $user->save();

        return redirect('all_withrawal')->with('success', 'New withdrawal requested has been generated');
    }

    public function all_withrawal()
    {
        $userId = session('s_user')['user_id'];
        $data = Withrawal::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.all_withrawal', compact('data'));
    }

    public function notifications()
    {
        $userId = session('s_user')['user_id'];
        $data = Notification::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        return view('user.notifications', compact('data'));
    }

    public function all_transfer()
    {
        $userId = session('s_user')['user_id'];
        $data = Transfer::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        return view('user.all_transfer', compact('data'));
    }

    public function profile()
    {
        //user details
        $userId = session('s_user')['user_id'];
        $data = User::where('user_id', $userId)->first();
        $cardOrders = TransakOrder::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        //email edit control

        return view('user.profile', compact('data', 'cardOrders'));
    }

    public function update_profile(Request $request)
    {
        $userId = session('s_user')['user_id'];
        $user = User::where('user_id', $userId)->first();
        $user->name = $request->input('name');

        $user->phone = $request->input('phone');

        if (!$request->input('dob') == "") {
            $user->dob = $request->input('dob');
        }

        $user->country = $request->input('country');

        $user->address = $request->input('address');
        $user->save();

        return back()->with('success', 'Profile Updated Successfully.');
    }

    public function update_password(Request $request)
    {
        $userId = session('s_user')['user_id'];
        $user = User::where('user_id', $userId)->first();

        if ($user->password == $request->input('old_pass')) {
            if ($request->input('n_pass') == $request->input('c_pass')) {
                $user->password = $request->input('n_pass');
                $user->update();
                return back()->with('success', 'Password Updated Successfully');

            } else {
                return back()->with('error', 'New Password and Current Password are not same !');
            }
        } else {
            return back()->with('error', 'Incorrect Old Password !');
        }

    }

    public function export_history()
    {
        $userId = session('s_user')['user_id'];
        $data = Transaction::where('user_id', $userId)->get();

        // Load the data into a Blade view
        $pdf = PDF::loadView('pdf.transaction_history', compact('data'));

        // Generate the PDF and return a download response
        return $pdf->download('transaction_history.pdf');

    }

    public function logIPNData(Request $request)
    {
        Log::info('Now Payment IPN Callback triggered.');
        Log::info('IPN Request Data: ', $request->all());

        $orderId = $request->input('orderId');
        $payAddress = $request->input('payAddress');
        $payAmount = $request->input('payAmount');
        $priceAmount = $request->input('priceAmount');
        $payCurrency = $request->input('payCurrency');
        $paymentId = $request->input('paymentId');
        $paymentStatus = $request->input('paymentStatus');
        Log::info('XX1');
        $wallet = Wallet::where('address', $payAddress)->first();
        Log::info('XX2');
        if (!$wallet) {

            // return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);

            Log::info('WALLET NOT FOUND');
        }

        Log::info('XX');
        $transaction = new Transaction();
        $transaction->user_id = $wallet->user_id;
        $transaction->subject = 'Funds Deposit';
        $transaction->status = 'Credit';
        $transaction->amount = $priceAmount; // Assuming value is in Satoshis
        $transaction->currency = $payCurrency; // Or whatever currency you're dealing with
        $transaction->tr_id = $paymentId;
        $transaction->sent_from = $payAddress;
        $transaction->sent_to = '';
        $transaction->save();

        Log::info('YY');

        $user = User::where('user_id', $wallet->user_id)->first();
        if ($payCurrency == 'eth') {
            $user->eth_fund += $priceAmount; // Assuming amountInBtc is in ETH
        } elseif ($payCurrency == 'usdttrc20') {
            $user->usdt_fund += $priceAmount; // Assuming amountInBtc is in USDT
        }

        $user->save();
        Log::info('ZZ');

        Log::info('Transaction successfully recorded for user_id: ' . $wallet->user_id);

        try {
            $subject = 'Deposit Confirmation: Amount Successfully Credited'; // Define the email subject

            if ($user) {
                $email = $user->email; // Get the user's email
                $name = $user->name; // Get the user's name
                $amount = $payAmount; // Assuming this is the amount you want to include in the email
                $payCurrency1 = strtoupper($payCurrency); // Assuming you're getting the currency from the request
                $priceAmount1 = $priceAmount; // Assuming you have a variable for the USD amount

                // $additionalEmails = ['mfundo.mabasox@gmail.com', 'anthonyparker55667@gmail.com'];

                // Send the email
                Mail::send('emails.deposite', [
                    'subject' => $subject,
                    'name' => $name,
                    'email' => $email,
                    'currency' => $payCurrency1,
                    'currency_amounts' => $payAmount,
                    'usd_amount' => $priceAmount,

                    // Pass the currency amounts array to the email template
                ], function ($message) use ($email, $subject) {
                    $message->to($email)->subject($subject);
                });


                $deductedAmount = $priceAmount1 - ($priceAmount1 * 0.03);
                $manualText = "New deposit in NowPayment from user {$name}.\n" .
                    "Currency: {$payCurrency1}\n" .
                    "USD Amount: {$deductedAmount}\n" ;
                    // "Currency Amount: {$amount}"; // Custom message

                foreach ($additionalEmails as $additionalEmail) {
                    Mail::raw($manualText, function ($message) use ($additionalEmail) {
                        $message->to($additionalEmail)
                            ->subject('New Deposit Notification');
                    });
                }

            } else {
                // Handle case if user is not found
                Log::error("User not found for wallet ID: " . $wallet->user_id);
            }

        } catch (\Exception $e) {
            // Log the error along with the file and line number
            Log::error('Error sending email: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());

            // Continue with the remaining code
        }

        return response()->json(['success' => true, 'message' => 'IPN processed successfully']);

    }

    public function contactUs()
    {
        return view('user.contact_us');
    }

    public function contact_Send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $company = Config::first();

        $name    = $request->input('name');
        $c_email = $request->input('email');
        $phone   = $request->input('phone') ?: 'N/A';
        $subject = $request->input('subject');
        $msg     = $request->input('message');

        $adminEmail = ($company && !empty($company->email)) ? $company->email : env('MAIL_FROM_ADDRESS', 'admin@vaultispay.com');

        $content = "VaultisPay Contact Form Submission:\n\n"
                 . "Sender Name: $name\n"
                 . "Sender Email: $c_email\n"
                 . "Phone Number: $phone\n"
                 . "Subject: $subject\n\n"
                 . "Message Content:\n$msg\n\n"
                 . "-----------------------------------\n"
                 . "Submission Timestamp: " . now()->toDateTimeString() . "\n"
                 . "Sender IP: " . $request->ip();

        try {
            Mail::raw($content, function ($message) use ($adminEmail, $c_email, $name, $subject) {
                $message->to($adminEmail)
                    ->subject("VaultisPay Support Inquiry: $subject")
                    ->replyTo($c_email, $name);
            });
        } catch (\Throwable $e) {
            Log::error('VaultisPay contact form email alert failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you for reaching out to VaultisPay! Your message has been sent to our support team and we will get back to you shortly.');
    }

    public function test(Request $request)
    {

        Log::info('Payment Response:', $request->all());

        // Check if the response is empty

        // Handle the payment response logic here
        // For example, you can check the payment status and update your database accordingly

        // Return a success response
        return response()->json(['status' => 'success']);

        // $subject = 'Your subject here'; // Define the subject variable
        // $username = 'User123'; // Replace 'User123' with the actual username
        // $password = 'Password123'; // Replace 'Password123' with the actual password
        // $email = 'aayushverma200@gmail.com'; // Replace 'Password123' with the actual password

        // Mail::send('emails.register', [
        //     'subject' => $subject,
        //     'email' => $email,
        //     'username' => $username,
        //     'password' => $password,
        // ], function ($message) use ($email, $subject) {
        //     $message->to($email)->subject($subject);
        // });

        //     return 'Test email sent successfully!';

    }

}
