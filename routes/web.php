<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api_admin;
use App\Http\Controllers\Api_user;
use App\Http\Controllers\TransakController;
use App\Http\Controllers\BlockonomicsController;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\Admin_Auth;
use App\Http\Middleware\User_Auth;
use App\Http\Middleware\EnsureKycVerified;


// Admin routes

Route::get('/', function () { return view('user.home'); });
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin_login',[AdminController::class,'login']);



// Admin auth routes
Route::middleware([Admin_Auth::class])->group(function () {
    Route::get('/admin_dashboard', [AdminController::class, 'dashboard']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::get('/add_user', [AdminController::class, 'add_user']);
    Route::post('/add_user', [AdminController::class, 'insert_user']);
    Route::get('/veiw_user/{id}', [AdminController::class, 'veiw_user']);
    Route::post('/edit_user/{id}', [AdminController::class, 'edit_user']);
    Route::post('/update_funds/{id}', [AdminController::class, 'update_funds']);
    Route::get('/funds/{id}', [AdminController::class, 'funds']);
    Route::post('/add_balance/{id}', [AdminController::class, 'add_balance']);
    Route::get('/deposits', [AdminController::class, 'deposits']);
    Route::get('/all_send_tranx', [AdminController::class, 'all_send_tranx']);
    Route::get('/crypto_deposit', [AdminController::class, 'crypto_deposit']);
    Route::get('/app_depo/{id}', [AdminController::class, 'app_depo']);
    Route::get('/bw_view/{id}', [AdminController::class, 'bw_view']);
    Route::get('/bw_reject/{id}', [AdminController::class, 'bw_reject']);
    Route::post('/admin/verify_usdt_tron', [AdminController::class, 'verifyUsdtTron']);
    Route::get('/system_config', [AdminController::class, 'system_config']);
    Route::post('/system_config', [AdminController::class, 'update_system_config']);
    Route::post('/admin/reset_database', [AdminController::class, 'resetDatabase']);
    Route::get('/bank_info', [AdminController::class, 'bank_info']);
    Route::post('/update_bank', [AdminController::class, 'update_bank']);
    Route::post('/update_usdt_wallet', [AdminController::class, 'update_usdt_wallet']);
    Route::get('/withrawals', [AdminController::class, 'withrawals']);
    Route::get('/app_withdrawal/{id}', [AdminController::class, 'app_withdrawal']);
    Route::get('/admin_logout', [AdminController::class, 'admin_logout']);
    Route::get('/access_control', [AdminController::class, 'access_control']);
    Route::post('/access_control', [AdminController::class, 'update_access_control']);
    Route::get('/block_suspend/{id}', [AdminController::class, 'block_suspend']);
    Route::get('/activate_user/{id}', [AdminController::class, 'activate_user']);
    Route::get('/blacklisted_user', [AdminController::class, 'blacklisted_user']);
    Route::get('/newsletter', [AdminController::class, 'newsletter']);
    Route::post('/send_newsletter', [AdminController::class, 'send_newsletter']);
    Route::get('/all_newsletter', [AdminController::class, 'all_newsletter']);

    Route::get('/user_transfer', function () { return view('admin.user_transfer'); });
    Route::get('/api_user_transfer', [Api_admin::class, 'api_user_transfer']);

    // Route::get('/trs_history', function () { return view('admin.history'); });
    Route::get('/trs_history', [AdminController::class, 'trs_history']);
    
    Route::get('/api_history', [Api_admin::class, 'api_history']);

    Route::get('/api_dashboard', [Api_admin::class, 'api_dashboard']);
    Route::get('/api_ip_logs', [Api_admin::class, 'api_ip_logs']);
    
    Route::get('/ip_logs', [AdminController::class, 'ip_logs']);

    Route::get('/delete_user/{id}', [AdminController::class, 'delete_user']);
    Route::get('/bw_reject/{id}', [AdminController::class, 'bw_reject']);

    Route::post('/id_approve/{id}', [AdminController::class, 'id_approve']);
    Route::post('/id_reject/{id}', [AdminController::class, 'id_reject']);

    Route::post('/address_approve/{id}', [AdminController::class, 'address_approve']);
    Route::post('/address_reject/{id}', [AdminController::class, 'address_reject']);

    Route::get('/c_password', [AdminController::class, 'c_password']);
    Route::post('/c_password', [AdminController::class, 'u_password']);

    Route::get('/admin/search-users', [AdminController::class, 'searchUsers'])->name('search.users');

    Route::get('/admin/search.deposit', [AdminController::class, 'searchdeposit'])->name('search.deposit');


   
    Route::get('/wallet_finder', function () { return view('admin.wallet_finder'); });
    Route::post('/wallet_finder', [AdminController::class, 'wallet_finder']);

    Route::post('/send_req_manger/{id}', [AdminController::class, 'send_req_manger']);
    Route::post('/btc-generate-wallet', [BlockonomicsController::class, 'createAddressForUser'])
        ->middleware('throttle:6,1')
        ->name('btc.generate.wallet');

    

    

    
    




    
    
    
 
    
    

    
});


// User routes
Route::get('/login', function () { return view('user.login'); });
Route::get('/signup', function () { return view('user.register'); });
Route::post('/signup', [UserController::class, 'signup']);
Route::get('/signup_continue/{user_id}', [UserController::class, 'showSignupContinue']);
Route::post('/signup_continue/{user_id}', [UserController::class, 'signup_continue']);
Route::post('/login', [UserController::class, 'login']);

// Public Contact Us Routes
Route::get('/contact_us', [UserController::class, 'contactUs']);
Route::post('/contact_us', [UserController::class, 'contact_Send']);
Route::post('/contact_Send', [UserController::class, 'contact_Send']);

// Legal Pages
Route::view('/terms', 'terms');
Route::view('/privacy', 'privacy');

// Password reset (guest)
Route::get('/forgot-password', [UserController::class, 'showForgotPassword']);
Route::post('/forgot-password', [UserController::class, 'sendResetLink']);
Route::get('/reset-password/{token}', [UserController::class, 'showResetPassword']);
Route::post('/reset-password', [UserController::class, 'resetPassword']);

// User routes
Route::middleware([User_Auth::class])->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard']);
    Route::get('/authentication', [UserController::class, 'authentication']);
    Route::redirect('/auth', '/authentication');
    Route::post('/id_verification', [UserController::class, 'id_verification']);
    Route::post('/add_verify', [UserController::class, 'add_verify']);
    Route::get('/deposite_funds', function () { return view('user.deposite_funds'); });
    Route::get('/deposite_req', function () { return view('user.deposite_req'); });
    Route::post('/deposite_funds', [UserController::class, 'deposite_funds']);
    Route::get('/all_deposite', [UserController::class, 'all_deposite']);
    Route::get('/user_logout', [UserController::class, 'user_logout']);
    Route::get('/success_transfer', [UserController::class, 'success_transfer']);
    Route::get('/bank_wire', [UserController::class, 'bank_wire']);
    Route::post('/wire_deposite', [UserController::class, 'wire_deposite']);
    Route::post('/manual_usdt_deposit', [UserController::class, 'manual_usdt_deposit']);
    Route::post('/upload_bw_proof/{tx_id}', [UserController::class, 'upload_bw_proof']);
    Route::get('/history', [UserController::class, 'history']);
    Route::get('/all_withrawal', [UserController::class, 'all_withrawal']);
    Route::get('/identity_form', [UserController::class, 'identity_form']);
    Route::get('/address_form', [UserController::class, 'address_form']);
    Route::get('/notifications', [UserController::class, 'notifications']);
    Route::get('/all_transfer', [UserController::class, 'all_transfer']);
    Route::get('/profile', [UserController::class, 'profile']);
    Route::post('/update_profile', [UserController::class, 'update_profile']);
    Route::post('/update_password', [UserController::class, 'update_password']);
    Route::get('/manage_password',function () { return view('user.manage_password'); });
    Route::get('/api_header_notification', [Api_user::class, 'api_header_notification']);
    Route::get('/api/btc-price', [Api_user::class, 'api_btc_price']);
    Route::get('/export_history', [UserController::class, 'export_history']);
    Route::redirect('/crypto_pay', '/deposite_funds');
    Route::get('/transak-test', [TransakController::class, 'show'])->name('transak.test');
    Route::post('/transak/session', [TransakController::class, 'createSession'])
        ->middleware('throttle:6,1')
        ->name('transak.session');
    Route::post('/transak/card/session', [TransakController::class, 'createCardSession'])
        ->middleware('throttle:6,1')
        ->name('transak.card.session');
    Route::post('/transak/card/orders/{partnerOrderId}/sync', [TransakController::class, 'syncCardOrder'])
        ->middleware('throttle:12,1')
        ->name('transak.card.sync');
    Route::post('/blockonomics/address', [BlockonomicsController::class, 'createAddress'])
        ->middleware('throttle:6,1')
        ->name('blockonomics.address');
    Route::post('/contact_Send', [UserController::class, 'contact_Send']);

    Route::middleware([EnsureKycVerified::class])->group(function () {
        Route::get('/transfer', function () { return view('user.transfer'); });
        Route::post('/transfer', [UserController::class, 'transfer']);
        Route::post('/transfer_now', [UserController::class, 'transfer_now']);
        Route::get('/withraw_funds', [UserController::class, 'withraw_funds']);
        Route::post('/add_withrawal', [UserController::class, 'add_withrawal']);
        Route::post('/send_funds/{user_id}', [UserController::class, 'send_funds']);
    });

    Route::get('/success_transfer_confirm', function () { return view('user.success_transfer_confirm'); });
    

    Route::get('/view_all_transaction', [UserController::class, 'view_all_transaction']);

    
   
    
    Route::get('/news', function () { return view('user.news'); });
    Route::get('/explore', function () { return view('user.explore'); });
    

    

    
    


    
    
    
   
});






/*
 | LOCAL-ONLY design/dev tooling. Gated behind the `local` environment so these
 | routes DO NOT EXIST in production (APP_ENV != local). Safe to keep for ongoing
 | local development of the redesign.
 |   /styleguide      — design-system living style guide
 |   /dev/login/{id?} — sets session('s_user') to preview authenticated pages
 |   /dev/logout      — clears the dev session
 |   /preview/shell   — app-shell preview with mock data
 */
if (app()->environment('local')) {
    Route::get('/styleguide', function () { return view('user._styleguide'); });

    Route::get('/dev/login/{user_id?}', function ($user_id = null) {
        $user = $user_id
            ? \App\Models\User::where('user_id', $user_id)->first()
            : \App\Models\User::first();
        abort_if(!$user, 404, 'No user found');
        session()->put('s_user', $user);
        return redirect('/dashboard');
    });
    Route::get('/dev/logout', function () {
        session()->forget('s_user');
        return redirect('/login');
    });

    // Admin-side equivalents.
    Route::get('/dev/admin-login', function () {
        $admin = \App\Models\Admin::first();
        abort_if(!$admin, 404, 'No admin found');
        session()->put('admin', $admin);
        return redirect('/admin_dashboard');
    });
    Route::get('/dev/admin-logout', function () {
        session()->forget('admin');
        return redirect('/admin');
    });

    // Preview any email template in the browser with representative sample data.
    Route::get('/dev/email/{tpl}', function ($tpl) {
        abort_unless(view()->exists("emails.$tpl"), 404, 'Unknown email template');
        return view("emails.$tpl", [
            'subject' => 'Sample Subject', 'email' => 'user@example.com',
            'user' => 'Alex Rivera', 'user_x' => 'Alex Rivera', 'username' => 'alexr',
            'name' => 'Alex Rivera', 'password' => 'Temp#9241', 'companyName' => 'Anchor Trade',
            'date' => now(), 'user_id' => 992365, 'otpCode' => '481920',
            'currency' => 'BTC', 'currency_amounts' => '0.01250000 BTC', 'usd_amount' => 812.45,
            'amount' => '2,500.00', 'total_amount' => '150.00',
            'sent_from' => 'Main Wallet', 'sent_to' => '0x9f…4A2b', 'transaction_id' => 'TX1720800001',
            'msg' => "We've upgraded our security systems.\nYour funds are safer than ever.",
            'message' => 'This is a sample message body.', 'title' => 'Sample Message',
            'reset_url' => rtrim(env('APP_URL'), '/') . '/reset-password/SAMPLETOKEN?email=user@example.com',
        ]);
    });

    Route::get('/preview/shell', function () {
        return view('preview.shell', [
            'previewUser' => ['name' => 'Denis Cox', 'email' => 'coxdenis77@gmail.com', 'status' => 'Active', 'id' => 0],
            'previewNotifications' => [
                ['message' => 'Your deposit of $47,411.00 was approved.', 'created_at' => now()],
                ['message' => 'KYC verification completed successfully.', 'created_at' => now()->subDay()],
                ['message' => 'A new account security update is now available.', 'created_at' => now()->subDays(2)],
            ],
            'balanceLabel' => '0.606 BTC',
        ]);
    });
}

// side extra routes
Route::post('/test', [UserController::class, 'test']);
Route::get('/someMethod', [AdminController::class, 'someMethod']);
Route::get('/ipn', [UserController::class, 'logIPNData']);


Route::get('/verify/{user_id}', [UserController::class, 'verify_email']);

// Route::post('/generate_wallet', [UserController::class, 'generate_wallet']);


Route::post('/generate-wallet', [UserController::class, 'generateWallet'])->name('generate.wallet');

Route::get('/blockonomics/callback', [BlockonomicsController::class, 'callback'])
    ->middleware('throttle:120,1')
    ->name('blockonomics.callback');
Route::get('/ipn_callback', [BlockonomicsController::class, 'callback'])
    ->middleware('throttle:120,1');
Route::get('/ipn', [BlockonomicsController::class, 'callback'])
    ->middleware('throttle:120,1');

Route::get('/email-verify', [UserController::class, 'emailVerify'])->name('email_verify');
Route::post('/resend-verification', [UserController::class, 'resendVerification'])->name('resend_verification');






