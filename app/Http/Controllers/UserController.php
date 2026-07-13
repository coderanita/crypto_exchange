<?php

namespace App\Http\Controllers;

use App\Models\AllWallet;
use App\Models\Bank;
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
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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

        $user->username = $request->input('username');

        $user->email = $request->input('email');

        $user->password = $request->input('password');

        $user->status = 'Active';

        $user->save();

        // Redirect to a success page or return a response
        //EMAIL
        $subject = 'Email Verification'; // Define the subject variable
        // $username = 'User123'; // Replace 'User123' with the actual username
        // $password = 'Password123'; // Replace 'Password123' with the actual password
        $email = $request->input('email'); // Replace 'Password123' with the actual password

        Mail::send('emails.verify', [
            'subject' => $subject,
            'email' => $request->input('email'),
            'user_id' => $randomNumber,

        ], function ($message) use ($email, $subject) {
            $message->to($email)->subject($subject);
        });

        return redirect()->route('email_verify', ['email' => $email]);

    }

    public function emailVerify(Request $request)
    {
        $email = $request->query('email');
        return view('user.email_verify', compact('email'));
    }

    public function verify_email($user_id)
    {

        $user = User::where('user_id', $user_id)->first();

        if ($user->verify == 0) {

            $user->verify = 1;

            $user->save();
            // return  $user;
            return redirect('/signup_continue/' . $user_id);

        } else {
            return "<div style='padding: 20px; background-color: #d1e7dd; border-left: 5px solid #0f5132; color: #0f5132; font-family: Arial, sans-serif; border-radius: 5px;'>
            <strong>Success:</strong> Your account is already verified.
        </div>";

        }

    }

    public function signup_continue($user_id, Request $request)
    {

        $user = User::where('user_id', $user_id)->first();

        if ($user) {

        } else {

        }

        if ($request->hasFile('photo')) {
            $uploadedFile = $request->file('photo');

            // Generate a unique file name
            $fileName = uniqid('photo') . '.' . $uploadedFile->getClientOriginalExtension();

            // Define the storage path relative to the public directory
            $folderPath = 'upload/photo';

            // Move the uploaded file to the storage path
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);

            if ($storedFilePath) {
                // File moved successfully, update database or perform other operations
                $user->photo = $folderPath . '/' . $fileName;
                // Save the $plan object or perform other operations as needed
            }
        }

        if ($request->hasFile('id_document')) {
            $uploadedFile = $request->file('id_document');

            // Generate a unique file name
            $fileName = uniqid('id_document') . '.' . $uploadedFile->getClientOriginalExtension();

            // Define the storage path relative to the public directory
            $folderPath = 'upload/id_document';

            // Move the uploaded file to the storage path
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);

            if ($storedFilePath) {
                // File moved successfully, update database or perform other operations
                $user->id_document = $folderPath . '/' . $fileName;
                // Save the $plan object or perform other operations as needed
            }
        }

        $user->name = $request->input('first_name') . ' ' . $request->input('last_name');

        $user->country = $request->input('country');
        $user->phone = $request->input('phone');
        $user->dob = $request->input('dob');
        $user->id_type = $request->input('id_type');
        $user->address = $request->input('address');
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

        $user = User::where('email', $req->email)

            ->first();

       

        if (!$user || !($req->password == $user->password)) {

            session()->flash('error', 'Login failed. Please check your credentials.');
            return $this->index();

        } else {
            
             if ($user->dlt_status == 1) {
            session()->flash('error', 'User Not Found!.');
            return $this->index();
        }

        if ($user->verify == 0) {
            return redirect('/signup_continue/' . $user->user_id);
        }
        
        
            $req->session()->put('s_user', $user);

            //EMAIL

            $subject = 'Login Alert'; // Define the subject variable
            $username = $user->name; // Replace 'User123' with the actual username
            $date = now(); // Replace 'Password123' with the actual password

            $email = $user->email; // Replace 'Password123' with the actual password

            Mail::send('emails.login', [
                'subject' => $subject,
                'user' => $username,
                'date' => $date,

                'email' => $email,
            ], function ($message) use ($email, $subject) {
                $message->to($email)->subject($subject);
            });

            return redirect('dashboard');

        }

        // Perform your authentication logic here
    }

    public function dashboard(CryptoPriceService $prices, Request $request)
    {
        $u_info = $request->attributes->get('authenticated_user');

        $trans_data = Transaction::where('user_id', $u_info->user_id)->orderBy('created_at', 'desc')->take(10)->get();
        
        $btcPrice = $prices->cached();

        $btcFundInUsd = $u_info->btc_fund * $btcPrice;
        $usdtFundInUsd = $u_info->usdt_fund; 
        $totalFundsInUsd = $btcFundInUsd + $usdtFundInUsd;

        return view('user.dashboard', compact('u_info', 'trans_data', 'totalFundsInUsd', 'btcPrice'));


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

        if (! in_array($user->id_status, [0, 3], true)) {
            return redirect('/authentication');
        }

        $kyc = Kyc::where('user_id', $user->user_id)->first();

        return view('user.identity_form', compact('user', 'kyc'));
    }

    public function address_form(Request $request)
    {
        $user = $request->attributes->get('authenticated_user');
        $kyc = Kyc::where('user_id', $user->user_id)->first();

        if (! $kyc || ! in_array($user->id_status, [1, 2], true)) {
            return redirect('/authentication')->with('error', 'Submit identity verification before address verification.');
        }

        if (! in_array($user->add_status, [0, 3], true)) {
            return redirect('/authentication');
        }

        return view('user.address_form', compact('user', 'kyc'));

    }

    public function id_verification(Request $request)
    {
        $user = $request->attributes->get('authenticated_user');

        if (! in_array($user->id_status, [0, 3], true)) {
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

        if (! $kyc || ! in_array($user->id_status, [1, 2], true)) {
            return redirect('/authentication')->with('error', 'Submit identity verification before address verification.');
        }

        if (! in_array($user->add_status, [0, 3], true)) {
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
        $trx->name = $request->input('name');
        $trx->amount = $amount;
        $trx->status = 'Debit';
        $trx->save();

        //for receiver

        $trx = new Transaction();

        $trx->user_id = $request->input('user_id');
        $trx->subject = 'Fund Transfer';
        $trx->name = session('s_user')['name'];
        $trx->amount = $amount;
        $trx->status = 'credit';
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
        $id = session('s_user')['id'];
        $u_info = User::find($id);

        // $transactionId = 'BW' . time() . mt_rand(1000, 9999);

        $depo = new Deposite();

        $depo->user_id = $u_info->user_id;
        $depo->name = $u_info->name;
        $depo->amount = $request->input('amount');
        $depo->pay_mode = 'Bank Wire';
        $depo->notes = $request->input('notes');

        // $user->description = $request->input('description');
        $depo->transaction_id = $request->input('tranx_id');
        $depo->status = '2';
        $depo->bank_name = $request->input('bank_name');
        $depo->acc_number = $request->input('acc_no');

        $uploadedFile = $request->file('depo_proof');

        $fileName = uniqid('depo_proof') . '.' . $uploadedFile->getClientOriginalExtension();

        $folderPath = 'upload/bank_wire';

        $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);

        if ($storedFilePath) {

            $img_path = $folderPath . '/' . $fileName;

            $depo->img = $img_path;

        }

        $depo->save();

        return redirect('all_deposite')->with('success', 'New Deposit requested has been generated');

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

        if ($request->input('amount') > $u_info->balance) {
            return back()->with('error', 'Insuffient Balance');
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

    public function contact_Send(Request $request)
    {
        $company = Config::first();

        $subject = 'Message from Client Portal Form'; // Define the subject variable

        // Replace 'Password123' with the actual password

        $name = $request->input('name');
        $c_email = $request->input('email');
        $phone = $request->input('phone');
        $subject = $request->input('subject');
        $msg = $request->input('message');
        $email = $company->email;

        $content = "Name: $name\nEmail: $c_email\nPhone: $phone\nSubject: $subject \nMessage:\n$msg";

        Mail::raw($content, function ($message) use ($email, $subject) {
            $message->to($email) // Replace with the recipient's email address
                ->subject($subject)
                ->replyTo($email);
        });

        return back()->with('success', 'Email Sent Successfully');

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
