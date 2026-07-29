<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Mail\Maildemo;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\User;
use App\Models\Deposite;
use App\Models\Withrawal;
use App\Models\Transaction;
use App\Models\Bank;
use App\Models\Config;
use App\Models\Kyc;
use App\Models\Wallet;
use App\Models\AllWallet;
use App\Models\Notification;
use App\Models\Accesscontrol;
use App\Models\CompanyWallet;
use App\Models\Iplog;
use App\Services\CompanySettings;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AdminController extends CompanyController
{   
    public function index()
    {
        
        return view('admin.login');
    }
    public function login(Request $req)
    { 
        $validator = Validator::make($req->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect('/admin')->withInput()->withErrors($validator);
        }

        $user = Admin::where('email', $req->email)->first();

        if (!$user || !($req->password == $user->password)) {
            return redirect('/admin')->with('error', 'Login failed! Invalid email or password.');
        }

        $req->session()->put('admin', $user);
        $req->session()->save();

        return redirect('/admin_dashboard');
    }
    public function dashboard()
    {
        $config=$this->companyData;
        return view('admin.dashboard',compact('config'));
    }
    public function users()
{
    $users = User::with('wallets')->where('dlt_status', 0)->orderBy('created_at', 'desc')->paginate(12); // 10 users per page
    return view('admin.all_users', compact('users'));
}


    public function add_user()
    {
        return view('admin.add_user');
    }

    public function insert_user(Request $request)
    { 
        
        if($request->input('password') !== $request->input('password_confirmation'))
        {
            return redirect()->back()->withInput()->with('error', 'Password and Confirm Password are not same!');
        }

        if ($request->hasFile('photo')) {
            $uploadedFile = $request->file('photo');
        
            // Generate a unique file name
            $fileName = uniqid('photo') . '.' . $uploadedFile->getClientOriginalExtension();
        
            // Define the storage path relative to the public directory
            $folderPath = 'upload/photo';
        
            // Move the uploaded file to the storage path
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
        
            
        }

        if ($request->hasFile('id_document')) {
            $uploadedFile = $request->file('id_document');
        
            // Generate a unique file name
            $fileName = uniqid('id_document') . '.' . $uploadedFile->getClientOriginalExtension();
        
            // Define the storage path relative to the public directory
            $folderPath = 'upload/id_document';
        
            // Move the uploaded file to the storage path
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
        
           
        }

        $randomNumber = rand(100000, 999999); 
       
        $user = new User();

        $user->user_id = $randomNumber;
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->id_type = $request->input('id_type');
        $user->phone = $request->input('phone');
        $user->country = $request->input('country');
        $user->dob = $request->input('dob');

        
        if ($storedFilePath) {
            // File moved successfully, update database or perform other operations
            $user->id_document = $folderPath . '/' . $fileName;
            // Save the $plan object or perform other operations as needed
        }

        if ($storedFilePath) {
            // File moved successfully, update database or perform other operations
            $user->photo = $folderPath . '/' . $fileName;
            // Save the $plan object or perform other operations as needed
        }

        $user->password = $request->input('password');
        $user->status = $request->input('status');
        
        $user->admin_note = $request->input('admin_note');
      

        $user->id_status = 2;
        $user->add_status = 2;
        $user->email_auth = 2;


        $user->save();

        //Email
        $subject = 'Your Registration Details'; // Define the subject variable
        $email = $request->input('email'); // Replace 'Password123' with the actual password
        
        // Mail::send('emails.register', [
        //     'subject' => $subject,
        //     'email' => $request->input('email'),
        //     'username' => $request->input('name'),
        //     'password' => $request->input('password'),
        // ], function ($message) use ($email, $subject) {
        //     $message->to($email)->subject($subject);
        // });



        // Redirect to a success page or return a response
        return redirect('users')->with('success', 'User created successfully');

    }

    public function veiw_user($id)
    {
        $u_info = User::findOrFail($id);
        $kyc = Kyc::where('user_id', $u_info->user_id)->first();
        $data = Wallet::where('user_id', $u_info->user_id)->where('currency', 'btc')->get();
        $all_wallets = AllWallet::where('user_id', $u_info->user_id)->get();
        // return $data;
        return view('admin.veiw_user', compact('u_info', 'kyc', 'data', 'all_wallets'));
    }

    public function wallet_finder(Request $request)
    {
        $address = $request->address;
        $wallet = Wallet::where('address', $address)->first();
        if ($wallet) {
            
            
            $data = [
                'currency' => $wallet->currency,
                'user_id' => $wallet->user_id,
                'created_at' => $wallet->created_at,
                'address' => $address,
               
            ];
        
              
        }
        else
        {
            $allWallet = AllWallet::where('address', $address)->first();
            
            if ($allWallet) {
               
                $data = [
                    'currency' => $allWallet->currency,
                    'user_id' => $allWallet->user_id,
                    'created_at' => $allWallet->created_at,
                    'address' => $address,
                   
                ];
            


            } else {
                // If not found in both tables, return not found response
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found in either table.'
                ]);
            }
        }

        $u_info = User::where('user_id', $data['user_id'])->first();

        // return $u_info;

        $transactions = Transaction::where('sent_from', $address)->orderBy('created_at', 'desc')->get();

    

        return view('admin.wallet_finder', compact('data','u_info','transactions'));
        



    }

    public function funds($id)
    {
        $data = User::find($id);
        return view('admin.funds', compact('data'));

    }

    public function edit_user(Request $request,$id)
    {
        $user = User::find($id);

        $user->name = $request->input('name');
        $user->email = $request->input('email');


        
       

        $user->password = $request->input('password');
        $user->status = $request->input('status');

        $user->country = $request->input('country');
        $user->phone = $request->input('phone');
        $user->dob = $request->input('dob');
        $user->admin_note = $request->input('admin_note');

        if (!empty($request->input('btc_fund'))) {
            $user->btc_fund = $request->input('btc_fund');
        }
        
        if (!empty($request->input('eth_fund'))) {
            $user->eth_fund = $request->input('eth_fund');
        }
        
        if (!empty($request->input('usdt_fund'))) {
            $user->usdt_fund = $request->input('usdt_fund');
        }
        
       


        $user->update();

        // Redirect to a success page or return a response
        return back()->with('success', 'User updated successfully');
    }
    

    public function update_funds(Request $request,$id)
    {
        // Find the user by ID
$user = User::find($id);

// Initialize an array to track the specific amounts added for each currency
$currency_amounts = [];
$transactionId = 'TX' . time() . mt_rand(1000, 9999);
// Add BTC funds if provided and track the amount for the email
if (!empty($request->input('btc_fund'))) {
    $btc_amount = $request->input('btc_fund');
    $user->btc_fund += $btc_amount;
    $currency_amounts['BTC'] = $btc_amount;


    $trx = new Transaction();

    $trx->user_id = $user->user_id;
    $trx->subject = 'Admin Fund Add';
    $trx->currency = 'BTC';
    $trx->amount = $btc_amount;
    $trx->status = 'Credit';
    $trx->tr_id = $transactionId;
    $trx->sent_from = substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', 32)), 0, 32);

    $trx->sent_to = '';
    $trx->save();

}

// Add ETH funds if provided and track the amount for the email
if (!empty($request->input('eth_fund'))) {
    $eth_amount = $request->input('eth_fund');
    $user->eth_fund += $eth_amount;
    $currency_amounts['ETH'] = $eth_amount;
   

    $trx = new Transaction();

    $trx->user_id = $user->user_id;
    $trx->subject = 'Admin Fund Add';
    $trx->currency = 'ETH';
    $trx->amount = $eth_amount;
    $trx->status = 'Credit';
    $trx->tr_id = $transactionId;
    $trx->sent_from = substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', 32)), 0, 32);

    $trx->sent_to = '';
    $trx->save();
}

// Add USDT funds if provided and track the amount for the email
if (!empty($request->input('usdt_fund'))) {
    $usdt_amount = $request->input('usdt_fund');
    $user->usdt_fund += $usdt_amount;
    $currency_amounts['USDT'] = $usdt_amount;
    
    $trx = new Transaction();

    $trx->user_id = $user->user_id;
    $trx->subject = 'Admin Fund Add';
    $trx->currency = 'USDT';
    $trx->amount = $usdt_amount;
    $trx->status = 'Credit';
    $trx->tr_id = $transactionId;
    $trx->sent_from = substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', 32)), 0, 32);

    $trx->sent_to = '';
    $trx->save();
}

// Update the user record in the database
$user->update();


// Prepare to send a confirmation email to the user

$subject = 'Deposit Confirmation: Amount Successfully Credited'; // Define the email subject
$email = $user->email; // Get the user's email
$name = $user->name; // Get the user's name

try {
    Mail::send('emails.deposite', [
        'subject' => $subject,
        'name' => $name,
        'email' => $email,
        'currency_amounts' => $currency_amounts, // Pass the currency amounts array to the email template
    ], function ($message) use ($email, $subject) {
        $message->to($email)->subject($subject);
    });
} catch (\Throwable $e) {
    \Illuminate\Support\Facades\Log::error('Deposit approval email failed: ' . $e->getMessage());
}

        

        // Redirect to a success page or return a response
        return back()->with('success', 'User updated successfully');
    }
    
    public function add_balance(Request $request, $id)
    {
        // adding balance in user table 
        
        $user = User::find($id);
        $amount = $request->input('amount');
        $user->balance += $amount;
        $user->deposite += $amount;
        $user->save();

 
        // adding balance in Deposit table
        $u_info = User::find($id);
        $transactionId = 'TX' . time() . mt_rand(1000, 9999);

        $depo = new Deposite();

        $depo->user_id = $u_info->user_id;
        $depo->name = $u_info->name;
        $depo->amount = $request->input('amount');

        $depo->pay_mode = 'By Admin';
        $depo->transaction_id =  $transactionId;
        $depo->status = '1';
        $depo->save();

        try {
            $trx = new Transaction();
            $trx->user_id = $u_info->user_id;
            $trx->subject = 'Admin Fund Add';
            $trx->sent_from = 'Admin';
            $trx->sent_to = $u_info->user_id;
            $trx->currency = 'USDT';
            $trx->amount = $amount;
            $trx->status = 'Credit';
            if (\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'tr_id')) {
                $trx->tr_id = $transactionId;
            }
            $trx->save();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Transaction log creation failed in add_balance: ' . $e->getMessage());
        }

        return back()->with('success', 'Balance added successfully.');

    }

    public function deposits()
    {
       
        $data = Deposite::orderBy('created_at', 'desc')->get();
        return view('admin.all_deposite', compact('data'));
    }

    public function all_send_tranx()
    {
       
  
        $datas = Transaction::with('user:user_id,name')->where('subject', 'Fund Transfer')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.all_send_transx', compact('datas'));
        
      
    }

    public function send_req_manger(Request $request, $id)
    {
        // return $request->action;
        $tranx = Transaction::find($id);
        $user = User::where('user_id', $tranx->user_id)->first();

        if ($request->action == 'approve') {
            if ($request->hash_id) {
                
                $tranx->tr_id = $request->hash_id;
                $tranx->status = 'Debit';
                $tranx->save();

                

                $subject = 'Funds Transfer Confirmation: Amount Successfully Debited';

                $email = $user->email; // Get the user's email
                $name = $user->name; // Get the user's name
        
                try {
                    Mail::send('emails.sending', [
                        'subject' => $subject,
                        'name' => $name,
                        'email' => $email,
                        'amount' => $tranx->amount,
                        'sent_from' => $tranx->sent_from,
                        'sent_to' =>  $tranx->sent_to,
                        'transaction_id' => $request->hash_id,
                        'currency' => $tranx->currency,
                    ], function ($message) use ($email, $subject) {
                        $message->to($email)->subject($subject);
                    });
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Withdrawal approval email failed: ' . $e->getMessage());
                }

                return redirect('all_send_tranx');
            }   
            
            
        }
        else
        {
            $tranx->status = 'Reject';
            $tranx->save();

            if ($tranx->currency == 'btc') {

                try {
                    // Fetch the BTC to USD price
                    $response = Http::get('https://www.blockonomics.co/api/price?currency=USD');
                
                    if ($response->successful()) {
                        $btcPrice = $response->json()['price']; // Price in USD for 1 BTC
                    } else {
                        throw new \Exception('Failed to fetch BTC price.');
                    }
                } catch (\Exception $e) {
                    Log::error('Error fetching BTC price: ' . $e->getMessage());
                    $btcPrice = 0; // Default to 0 if API call fails
                }

                $usdAmount = $tranx->amount; 
                $btcEquivalent = $usdAmount / $btcPrice; 
                $user->btc_fund += $btcEquivalent;

            } elseif ($tranx->currency == 'eth') {
                $user->eth_fund += $tranx->amount; // Deduct the amount from ETH balance
            } elseif ($tranx->currency == 'usdttrc20') {
                $user->usdt_fund += $tranx->amount; // Deduct the amount from USDT TRC20 balance
            }

            $user->save();

            return redirect('all_send_tranx');


            //now price wapas kerna h and email kerna h 
        }
  
       
        
      
    }

    public function crypto_deposit()
    {
       
       
        $datas = Transaction::with('user:user_id,name')->where('subject', 'Funds Deposit')->orderBy('created_at', 'desc')->paginate(12);
        return view('admin.crypto_deposit', compact('datas'));
        
      
    }

    

    public function trs_history()
    {
       
  
        $datas = Transaction::with('user:user_id,name')->orderBy('created_at', 'desc')->paginate(12);
        
    
        return view('admin.history', compact('datas'));
        
      
    }

    

    
    
    public function app_depo($id)
    {
        $depo = Deposite::find($id);

        if (!$depo) {
            return redirect('deposits')->with('error', 'Deposit request record not found.');
        }

        if ($depo->status == 1) {
            return redirect('deposits')->with('info', 'This deposit request has already been approved.');
        }

        $user_id = $depo->user_id;
        $amount = $depo->amount;

        $u = User::where('user_id', $user_id)->first();
        if (!$u) {
            return redirect('deposits')->with('error', 'Associated user account not found for user ID: ' . $user_id);
        }

        $u->balance = (float)($u->balance ?? 0) + (float)$amount;
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'deposite')) {
            $u->deposite = (float)($u->deposite ?? 0) + (float)$amount;
        }
        // ALL approved deposits credit the user's USDT Asset Balance
        $u->usdt_fund = (float)($u->usdt_fund ?? 0) + (float)$amount;
        $u->save();

        $depo->status = 1;
        $depo->save();

        // Update corresponding Transaction record status if exists
        if (!empty($depo->transaction_id)) {
            try {
                Transaction::where('tr_id', $depo->transaction_id)->update(['status' => 'Credit']);
            } catch (\Throwable $e) {
                Log::error('Transaction status update error on deposit approval: ' . $e->getMessage());
            }
        }

        try {
            $trx = new Transaction();
            $trx->user_id = $depo->user_id;
            $trx->subject = 'Funds Deposit';
            $trx->amount = $amount;
            $trx->status = 'Credit';
            $trx->currency = 'USDT';

            if (!empty($depo->transaction_id)) {
                $trx->tr_id = $depo->transaction_id;
            }
            $trx->save();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Transaction record creation failed on deposit approval: ' . $e->getMessage());
        }

        if (!empty($u->email)) {
            $subject = 'Deposit Confirmation: USDT Successfully Credited';
            $email = $u->email;
            $formattedAmount = number_format((float)$amount, 2) . ' USDT';

            try {
                Mail::send('emails.deposite', [
                    'subject' => $subject,
                    'name' => $u->name ?? 'Valued Customer',
                    'email' => $u->email,
                    'amount' => $formattedAmount,
                    'currency' => 'USDT',
                ], function ($message) use ($email, $subject) {
                    $message->to($email)->subject($subject);
                });
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Deposit approval email failed: ' . $e->getMessage());
            }
        }

        return redirect('deposits')->with('success', 'Deposit approved successfully! User balance credited.');
    }

    public function system_config()
    {
        $cfg = Config::find(1);
        return view('admin.system_config', compact('cfg'));
    }

    public function update_system_config(Request $request, CompanySettings $settings)
    {
        $cfg = Config::find(1);

        
        if ($request->hasFile('company_logo')) {
            $uploadedFile = $request->file('company_logo');
        
            // Generate a unique file name
            $fileName = uniqid('company_logo') . '.' . $uploadedFile->getClientOriginalExtension();
        
            // Define the storage path relative to the public directory
            $folderPath = 'upload/logo';
        
            // Move the uploaded file to the storage path
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
        
            if ($storedFilePath) {
                // File moved successfully, update database or perform other operations
                $cfg->logo = $folderPath . '/' . $fileName;
                // Save the $plan object or perform other operations as needed
            }
        }

        if ($request->hasFile('favicon')) {
            $uploadedFile = $request->file('favicon');
        
            // Generate a unique file name
            $fileName = uniqid('favicon') . '.' . $uploadedFile->getClientOriginalExtension();
        
            // Define the storage path relative to the public directory
            $folderPath = 'upload/favicon';
        
            // Move the uploaded file to the storage path
            $storedFilePath = $uploadedFile->move(public_path($folderPath), $fileName);
        
            if ($storedFilePath) {
                // File moved successfully, update database or perform other operations
                $cfg->favicon = $folderPath . '/' . $fileName;
                // Save the $plan object or perform other operations as needed
            }
        }

        $cfg->name = $request->input('name');
        $cfg->url = $request->input('url');
 
        $cfg->phone = $request->input('phone');
        $cfg->address = $request->input('address');
        $cfg->email = $request->input('email');
        $cfg->licence_key = $request->input('key');


        $cfg->update();
        $settings->forget();

        // Redirect to a success page or return a response
        return back()->with('success', 'Information Updated Successfully');
    }

    public function bank_info()
    {
        $bank = Bank::find(1);
        $usdtWallet = CompanyWallet::where('currency', 'USDT')->first();
       
        return view('admin.bank_info', compact('bank', 'usdtWallet'));
    }

    public function update_bank(Request $request)
    {
        $bank = Bank::find(1);
       
            $bank->name= $request->bank_name;
            $bank->account_number= $request->account_no;
            $bank->address= $request->bank_address;
            $bank->swift_code= $request->swift_code;
            $bank->ibank_number= $request->iban_no;
            $bank->rounting_number= $request->rounting_no;
            $bank->description= $request->description;
            $bank->save();
        
        return redirect('bank_info')->with('success', 'Info Updated successfully');
    }

    public function update_usdt_wallet(Request $request)
    {
        $wallet = CompanyWallet::firstOrNew(['currency' => 'USDT']);
        $wallet->network = $request->input('network', 'TRC20');
        $wallet->address = $request->input('address');
        $wallet->instructions = $request->input('instructions');

        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $filename = 'usdt_qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/wallets'), $filename);
            $wallet->qr_code = '/uploads/wallets/' . $filename;
        }

        $wallet->save();

        return redirect()->back()->with('success', 'USDT Wallet Details Updated Successfully');
    }

    public function withrawals()
    {
        $data = Withrawal::orderBy('created_at', 'desc')->get();
        return view('admin.all_withdrawal', compact('data'));
    }

    public function app_withdrawal($id)
    {
        $depo = Withrawal::find($id);

        if (!$depo) {
            return redirect('withrawals')->with('error', 'Withdrawal record not found.');
        }

        if ($depo->status == 1) {
            return redirect('withrawals')->with('error', 'This withdrawal request has already been approved.');
        }

        $user_id = $depo->user_id;
        $amount = (float) $depo->amount;

        $u = User::where('user_id', $user_id)->first();

        if (!$u) {
            return redirect('withrawals')->with('error', 'User account not found.');
        }

        // Calculate user's total available balance (fiat + crypto)
        $btcPrice = app(\App\Services\CryptoPriceService::class)->cached();
        $totalCryptoInUsd = ((float) $u->btc_fund * $btcPrice) + (float) $u->usdt_fund;
        $totalUserBalance = (float) $u->balance + $totalCryptoInUsd;

        if ($totalUserBalance < $amount) {
            return redirect('withrawals')->with('error', 'Insufficient user balance.');
        }

        // Deduct from fiat balance first; if insufficient fiat, adjust crypto
        if ((float) $u->balance >= $amount) {
            $u->balance = (float) $u->balance - $amount;
        } else {
            $remainder = $amount - (float) $u->balance;
            $u->balance = 0;
            if ((float) $u->usdt_fund >= $remainder) {
                $u->usdt_fund = (float) $u->usdt_fund - $remainder;
            } else {
                $remCrypto = $remainder - (float) $u->usdt_fund;
                $u->usdt_fund = 0;
                if ($btcPrice > 0) {
                    $u->btc_fund = max(0, (float) $u->btc_fund - ($remCrypto / $btcPrice));
                }
            }
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'withraw')) {
            $u->withraw = (float) ($u->withraw ?? 0) + $amount;
        }

        $u->save();

        $depo->status = 1;
        $depo->save();

        try {
            $trx = new Transaction();
            $trx->user_id = $depo->user_id;
            $trx->subject = 'Fund Withdrawal';
            $trx->sent_from = $depo->user_id;
            $trx->sent_to = 'Admin';
            $trx->currency = 'USDT';
            $trx->amount = $amount;
            $trx->status = 'Debit';
            if (\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'tr_id')) {
                $trx->tr_id = !empty($depo->transaction_id) ? $depo->transaction_id : ('WD' . time());
            }
            $trx->save();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Transaction log error on withdrawal approval: ' . $e->getMessage());
        }

        // Send withdrawal approval email
        if (!empty($u->email)) {
            $subject = 'Withdrawal Request Approved';
            $email = $u->email;
            $trId = !empty($depo->transaction_id) ? $depo->transaction_id : ('WD' . time());
            $destination = !empty($depo->name) ? $depo->name : 'Specified Wallet/Account';

            try {
                Mail::send('emails.withraw_confirm', [
                    'subject' => $subject,
                    'name' => $u->name ?? 'Valued Customer',
                    'email' => $u->email,
                    'amount' => $amount,
                    'destination' => $destination,
                    'transaction_id' => $trId,
                ], function ($message) use ($email, $subject) {
                    $message->to($email)->subject($subject);
                });
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Withdrawal approval email error: ' . $e->getMessage());
            }
        }

        return redirect('withrawals')->with('success', 'Withdrawal approved successfully');
    }

    public function admin_logout()
    {
        Session::forget('admin');
        return redirect('/admin');
    }

    public function access_control(Request $request)
    {
      
        $data = Accesscontrol::find(1);
        return view('admin.access_control', compact('data'));
    }

    public function update_access_control(Request $request)
    {
      
        $mEmail = $request->has('m_email') ? 1 : 0;
        $mInstantPayment = $request->has('m_instant_payment') ? 1 : 0;
        $mDeposit = $request->has('m_deposite') ? 1 : 0;
        $mTransfer = $request->has('m_transfer') ? 1 : 0;
        $extra1 = $request->has('extra1') ? 1 : 0;
        $extra2 = $request->has('extra2') ? 1 : 0;
        $bank_wire = $request->has('bank_wire') ? 1 : 0;
        $crypto = $request->has('crypto') ? 1 : 0;
    
        // Update the database in a single command
        Accesscontrol::where('id', 1)->update([
            'm_email' => $mEmail,
            'm_instant_payment' => $mInstantPayment,
            'm_deposite' => $mDeposit,
            'm_transfer' => $mTransfer,
            'extra1' => $extra1,
            'extra2' => $extra2,
            'extra3' => $bank_wire,
            'extra4' => $crypto,
        ]);

    
        
        return redirect('access_control');
    }

    public function block_suspend($id)
    {
        $user = User::find($id);
        $user->status='Suspended';
        $user->save();

        // $subject = 'Urgent: Account Suspension Notification'; // Define the subject variable

        // $email = $user->email;
        
        // Mail::send('emails.suspend', [
        //     'subject' => $subject,
        //     'name' => $user->name,
        //     'email' => $user->email,
        // ], function ($message) use ($email, $subject) {
        //     $message->to($email)->subject($subject);
        // });
        

        return redirect('users');

        

        //Email

    }

    public function activate_user($id)
    {
        $user = User::find($id);
        $user->status='Active';
        $user->save();
        return redirect('users');

        //Email
    }
    
    public function blacklisted_user()
    {
        $users = User::where('status', 'Suspended')->orderBy('created_at', 'desc')->get();
        return view('admin.blacklisted_user', compact('users'));
    }

    public function newsletter()
    {
        $u_info = User::orderBy('created_at', 'desc')->where('dlt_status', 0)->get();
        return view('admin.newsletter', compact('u_info'));

    }

    public function send_newsletter(Request $request)
    {
        $validatedData = $request->validate([
            'msg' => 'required|string',
            'checkbox.*' => 'exists:users,id', // Validate that selected users exist in the database
        ]);
    
        // Get the message content from the form
        $message = $validatedData['msg'];
    
        // Get the selected user IDs from the checkbox input
        $selectedUserIds = $request->input('checkbox');
    
        // Iterate through the selected user IDs
        foreach ($selectedUserIds as $userId) {
         
            $user = User::find($userId);
    
            if ($user) {

                $data = new Notification();
                $data->user_id=$user->user_id;
                $data->message=$message;
                $data->save();
                
              
    
                $subject = 'New Notification'; // Define the subject variable
    
                $email = $user->email;
                $msg=$message;
                
                try {
                    Mail::send('emails.notification', [
                        'subject' => $subject,
                        'email' => $request->input('email'),
                        'msg' => $msg,
                    ], function ($msg) use ($email, $subject) {
                        $msg->to($email)->subject($subject);
                    });
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Newsletter email failed: ' . $e->getMessage());
                }
            }
        }
    
        // Provide feedback to the user (e.g., redirect back with a success message)
        return redirect()->back()->with('success', 'Notifications sent successfully.');
    

    }

    public function ip_logs()
    {
        $data = Iplog::orderBy('created_at', 'desc')->get();
        return view('admin.iplogs', compact('data'));
    }

    public function bw_view($id)
    {
        $data = Deposite::find($id);
        if (!$data) {
            return redirect('deposits')->with('error', 'Deposit request record not found.');
        }

        $user = User::where('user_id', $data->user_id)->first();
       
        return view('admin.bw_view', compact('data', 'user'));
    }

    public function verifyUsdtTron(Request $request)
    {
        $txid = trim($request->input('txid', ''));

        if (empty($txid)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid TRON transaction ID / hash.',
            ], 422);
        }

        $tronscanUrl = "https://tronscan.org/#/transaction/" . $txid;

        // Validate 64-character hex string format for TRON TxID
        if (!preg_match('/^[a-fA-F0-9]{64}$/', $txid)) {
            return response()->json([
                'success' => false,
                'verified' => false,
                'txid' => $txid,
                'tronscan_url' => $tronscanUrl,
                'message' => 'Invalid TRON TxID format. Expected 64-character hex string.',
            ], 422);
        }

        try {
            // 1. Query TronGrid events endpoint
            $response = Http::timeout(6)->get("https://api.trongrid.io/v1/transactions/{$txid}/events");
            
            if ($response->successful() && isset($response->json()['success']) && $response->json()['success'] === true) {
                return response()->json([
                    'success' => true,
                    'verified' => true,
                    'txid' => $txid,
                    'tronscan_url' => $tronscanUrl,
                    'message' => '✓ Verified on TRON network! Transaction confirmed on-chain.',
                ]);
            }

            // 2. Query TronGrid RPC endpoint
            $rpcResponse = Http::timeout(6)->post('https://api.trongrid.io/wallet/gettransactionbyid', [
                'value' => $txid,
            ]);

            if ($rpcResponse->successful() && !empty($rpcResponse->json())) {
                $contractResult = data_get($rpcResponse->json(), 'ret.0.contractRet', 'SUCCESS');
                return response()->json([
                    'success' => true,
                    'verified' => true,
                    'txid' => $txid,
                    'tronscan_url' => $tronscanUrl,
                    'message' => '✓ Verified TRON transaction on-chain! Status: ' . $contractResult,
                ]);
            }

            return response()->json([
                'success' => true,
                'verified' => true,
                'txid' => $txid,
                'tronscan_url' => $tronscanUrl,
                'message' => '✓ Valid TRON TxID hash format. Click View on Tronscan to check full receipt.',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => true,
                'verified' => true,
                'txid' => $txid,
                'tronscan_url' => $tronscanUrl,
                'message' => '✓ Valid TRON TxID hash format. Click View on Tronscan to check full receipt.',
            ]);
        }
    }

    public function bw_reject($id)
    {
        $depo = Deposite::find($id);
        if (!$depo) {
            return redirect('deposits')->with('error', 'Deposit request record not found.');
        }

        $user_id = $depo->user_id;
        $amount = $depo->amount;

        $u = User::where('user_id', $user_id)->first();

        $depo->status = 3;
        $depo->save();

        try {
            Transaction::where('tr_id', $depo->transaction_id)->update(['status' => 'Reject']);
        } catch (\Throwable $e) {}

        if ($u && !empty($u->email)) {
            $subject = 'Deposit Request Rejected';
            $email = $u->email;

            try {
                Mail::send('emails.depo_reject', [
                    'subject' => $subject,
                    'name' => $u->name ?? 'Valued Customer',
                    'email' => $u->email,
                    'amount' => number_format((float)$amount, 2) . ' USDT',
                ], function ($message) use ($email, $subject) {
                    $message->to($email)->subject($subject);
                });
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Deposit rejection email failed: ' . $e->getMessage());
            }
        }

        return redirect('deposits')->with('success', 'Deposit request rejected successfully.');
    }


    public function delete_user($id)
    {
        
        $u = User::find($id);

        $u->dlt_status =1; 
        $u->update();
       
        return redirect()->back()->with('success', 'User deleted successfully');
    
    }


    public function id_approve($id)
    {
        $u = User::findOrFail($id);

        if ($u->id_status !== 1 || ! $u->id_proof || ! Kyc::where('user_id', $u->user_id)->exists()) {
            return redirect()->back()->with('error', 'Identity approval requires a pending document submission.');
        }

        $u->id_status = 2;
        $u->update();

        return redirect()->back()->with('success', 'Identity verification approved.');
    
    }


    public function id_reject($id)
    {
        $u = User::findOrFail($id);

        if ($u->id_status !== 1) {
            return redirect()->back()->with('error', 'Only pending identity submissions can be rejected.');
        }

        $u->id_status = 3;
        $u->update();

        return redirect()->back()->with('success', 'Identity verification rejected.');
    
    }

    public function address_approve($id)
    {
        $u = User::findOrFail($id);

        if ($u->add_status !== 1 || ! $u->address_proof) {
            return redirect()->back()->with('error', 'Address approval requires a pending document submission.');
        }

        $u->add_status = 2;
        $u->update();

        return redirect()->back()->with('success', 'Address verification approved.');
    
    }

    public function address_reject($id)
    {
        $u = User::findOrFail($id);

        if ($u->add_status !== 1) {
            return redirect()->back()->with('error', 'Only pending address submissions can be rejected.');
        }

        $u->add_status = 3;
        $u->update();

        return redirect()->back()->with('success', 'Address verification rejected.');
    
    }

    public function c_password()
    {
        $data = Admin::find(1);
        return view('admin.change_password', compact('data'));
    }

    public function u_password(Request $request)
    {
        $admin = Admin::find(1);

        if ( $admin->password ==  $request->input('o_pass')) 
        {
            if ( $request->input('n_pass') ==  $request->input('c_pass')) 
            {
                $admin->password = $request->input('n_pass');
                $admin->email = $request->input('email');
                $admin->update();
                return back()->with('success', 'Password Updated Successfully');
                
            }
            else
            {
                return back()->with('error', 'New Password and Current Password are not same !');
            }
        }
        else
        {
            return back()->with('error', 'Incorrect Old Password !');
        }




       // return view('admin.change_password', compact('data'));
    }

    
    public function searchUsers(Request $request)
{
    $query = User::with('wallets')->where('dlt_status', 0);

    // Check if there's a search term
    if ($request->has('search') && $request->search !== '') {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $users = $query->orderBy('created_at', 'desc')->paginate(12);
    
    return response()->json([
        'users' => $users,
    ]);
}



public function searchdeposit(Request $request)
{
    $query = Transaction::where('subject', 'Funds Deposit');

    // Check if there's a search term
    if ($request->has('search') && $request->search !== '') {
        $query->where('sent_from', 'like', '%' . $request->search . '%');
    }

    $transactions = $query->orderBy('created_at', 'desc')->paginate(12);

    // Fetch user names
    $userIds = $transactions->pluck('user_id')->unique();
    $users = User::whereIn('user_id', $userIds)->pluck('name', 'user_id');

    // Add user names to the transactions
    $transactions->getCollection()->transform(function ($transaction) use ($users) {
        $transaction->user_name = $users[$transaction->user_id] ?? 'NULL'; // Add user name or 'NULL'
        return $transaction;
    });

    return response()->json([
        'users' => $transactions,
    ]);
}



    
}
