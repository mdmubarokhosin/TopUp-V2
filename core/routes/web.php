<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\User\CodeController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\DepositControlller;
use App\Http\Controllers\User\TransactionControlller;
use App\Http\Controllers\User\ReferralController;
use App\Http\Controllers\User\CoinConvertController;
use App\Http\Controllers\PWAController;
use App\Http\Controllers\SpinController; 
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ==================== কাস্টম স্পিন হুইল সেটআপ রাউটস ====================
Route::get('/create-spin-files', function () {
    try {
        Artisan::call('make:model SpinItem -m');
        Artisan::call('make:model SpinLog -m');
        return "<h3>অভিনন্দন! SpinItem এবং SpinLog মডেল ও মাইগ্রেশন ফাইল সফলভাবে তৈরি হয়েছে।</h3>";
    } catch (\Exception $e) { return "<h3>ত্রুটি: </h3>" . $e->getMessage(); }
});

Route::get('/run-migrate', function () {
    try {
        Artisan::call('migrate');
        return "<h3>ডাটাবেজ মাইগ্রেশন সফল হয়েছে!</h3>";
    } catch (\Exception $e) { return "<h3>মাইগ্রেশন ত্রুটি: </h3>" . $e->getMessage(); }
});

Route::get('/seed-spin-items', function () {
    try {
        if (\App\Models\SpinItem::count() == 0) {
            \App\Models\SpinItem::create(['name' => 'Better Luck', 'type' => 'loss', 'value' => 0, 'probability' => 70, 'bg_color' => '#eaeaea']);
            \App\Models\SpinItem::create(['name' => '৫ টাকা বোনাস', 'type' => 'wallet', 'value' => 5, 'probability' => 15, 'bg_color' => '#ffcc00']);
            \App\Models\SpinItem::create(['name' => '২৫ ডায়মন্ড', 'type' => 'diamond', 'value' => 25, 'probability' => 10, 'bg_color' => '#00ccff']);
            \App\Models\SpinItem::create(['name' => '১০০ ডায়মন্ড', 'type' => 'diamond', 'value' => 100, 'probability' => 5, 'bg_color' => '#ff3333']);
            return "<h3>ডাটাবেজে ডামি স্পিন আইটেমগুলো সফলভাবে ইনসার্ট হয়েছে!</h3>";
        }
        return "<h3>টেবিলে অলরেডি ডাটা আছে!</h3>";
    } catch (\Exception $e) { return "<h3>সিডার ত্রুটি: </h3>" . $e->getMessage(); }
});

Route::get('/add-status-column', function() {
    try {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('spin_items', 'status')) {
            \Illuminate\Support\Facades\Schema::table('spin_items', function ($table) {
                $table->boolean('status')->default(1);
            });
            return "<h3>সফলভাবে status কলাম যুক্ত হয়েছে!</h3>";
        }
        return "<h3>কলাম অলরেডি আছে!</h3>";
    } catch (\Exception $e) { return "<h3>ত্রুটি: </h3>" . $e->getMessage(); }
});

Route::get('/create-filament-spin', function() {
    try {
        Artisan::call('make:filament-resource SpinItem --generate');
        return "<h3>অভিনন্দন! ফিলামেন্ট অ্যাডমিন প্যানেলে স্পিন ম্যানেজমেন্ট যুক্ত হয়েছে।</h3>";
    } catch (\Exception $e) { return "<h3>ত্রুটি: </h3>" . $e->getMessage(); }
});

Route::get('/create-spin-settings-table', function() {
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('spin_settings')) {
            \Illuminate\Support\Facades\Schema::create('spin_settings', function ($table) {
                $table->id();
                $table->boolean('is_system_enabled')->default(true);
                $table->timestamps();
            });
            \Illuminate\Support\Facades\DB::table('spin_settings')->insert([
                'is_system_enabled' => true, 'created_at' => now(), 'updated_at' => now()
            ]);
            return "<h3>Spin Settings Table created!</h3>";
        }
        return "<h3>Table already exists!</h3>";
    } catch (\Exception $e) { return "<h3>ত্রুটি: </h3>" . $e->getMessage(); }
});

Route::get('/clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    $output = new \Symfony\Component\Console\Output\BufferedOutput();
    Artisan::call('optimize:clear', array(), $output);
    return "<h3>লারাভেলের সমস্ত ওল্ড ক্যাশ সফলভাবে ডিলিট করা হয়েছে! এবার নতুন রাউট কাজ করবে।</h3>";
})->name('clear');

Route::get('queue-work', function () { return Illuminate\Support\Facades\Artisan::call('schedule:run'); })->name('queue.work');
Route::get('schedule-run', function () { return Illuminate\Support\Facades\Artisan::call('schedule:run'); })->name('cron');
Route::get('migrate', function () { Artisan::call('route:clear'); return Illuminate\Support\Facades\Artisan::call('migrate'); });
Route::get('/manifest.json', [PWAController::class, 'manifestJson'])->name('manifest');
Route::get('/offline.html', [PWAController::class, 'offline']);

// ==================== PERFECT UID CHECKER API ====================
Route::post('uid-checker/check', function (Request $request) {
    // ফ্রন্টএন্ড থেকে আইডি রিসিভ করা
    $playerId = $request->input('id') ?? $request->input('uid');

    // API-তে হিট করা
    $response = Http::withoutVerifying()->get('https://api.astrixbd.xyz/api.php', [
        'uid' => $playerId,
        'key' => 'NVE-7IUVNARV',
    ]);

    $apiData = $response->json();

    // API ডকুমেনটেশন অনুযায়ী চেক করা যে ডেটা ঠিকঠাক এসেছে কিনা
    if (isset($apiData['status']) && $apiData['status'] == true && isset($apiData['data']['username'])) {
        $playerName = $apiData['data']['username'];

        // ওয়েবসাইট যেন নামটা ধরতে পারে, তাই সব ফরম্যাটে পাঠিয়ে দেওয়া হচ্ছে
        return response()->json([
            'status' => 200,
            'success' => true,
            'name' => $playerName,          // ওয়েবসাইট name খুঁজলে এটা পাবে
            'nickname' => $playerName,      // ওয়েবসাইট nickname খুঁজলে এটা পাবে
            'username' => $playerName,      // ওয়েবসাইট username খুঁজলে এটা পাবে
            'account_name' => $playerName   // ওয়েবসাইট account_name খুঁজলে এটা পাবে
        ]);
    }

    // যদি ভুল UID দেওয়া হয় বা নাম না পাওয়া যায়
    return response()->json([
        'status' => false,
        'message' => 'No nickname found'
    ]);
})->name('uidcheck');
// ==============================================================================

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/topup/free-spin', [SpinController::class, 'index'])->middleware('auth')->name('spin.index');
Route::get('/topup/{slug}', [HomeController::class, 'topup'])->name('topup');
Route::get('/page/{slug}', [HomeController::class, 'page'])->name('page');
Route::get('/get-popup', [HomeController::class, 'getPopups'])->name('popup');

Route::group(['middleware' => ['auth'], 'as' => 'user.'], function () {
    Route::post('/free-spin/play', [SpinController::class, 'spin'])->name('spin.play');
    Route::get('/free-spin/checkout', [SpinController::class, 'checkout'])->name('spin.checkout');
    Route::post('/free-spin/checkout/confirm', [SpinController::class, 'confirmOrder'])->name('spin.checkout.confirm');
    Route::get('/add-funds', [DepositControlller::class, 'index'])->name('addfunds');
    Route::post('/deposit/addfund', [DepositControlller::class, 'addFund'])->name('deposit.addfund');
    Route::get('/deposit/pay', [DepositControlller::class, 'payNow'])->name('deposit.pay');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/codes', [CodeController::class, 'index'])->name('codes');
    Route::post('/topup/buynow', [OrderController::class, 'addOrder'])->name('topup.buynow');
    Route::get('/order/pay', [OrderController::class, 'payNow'])->name('order.pay');
    Route::get('/account', [UserController::class, 'account'])->name('account');
    Route::post('/account/update', [UserController::class, 'update'])->name('account.update');
    Route::get('/transactions', [TransactionControlller::class, 'index'])->name('transactions');
    Route::get('/referral', [ReferralController::class, 'index'])->name('referral');
    Route::get('/coin/convert', [CoinConvertController::class, 'index'])->name('coin.convert');
    Route::post('/coin/convert', [CoinConvertController::class, 'convert'])->name('coin.convert.store');
    Route::match(['get', 'post'], '/deposit/{trx}/{gateway}', [PaymentController::class, 'depositIpn'])->name('deposit.ipn');
    Route::match(['get', 'post'], '/order/{trx}/{gateway}', [PaymentController::class, 'orderIpn'])->name('order.ipn');
    Route::match(['get', 'post'], '/deposit/cancel', [PaymentController::class, 'depositCancel'])->name('deposit.cancel');
    Route::match(['get', 'post'], '/order/cancel', [PaymentController::class, 'orderCancel'])->name('order.cancel');
    Route::match(['get', 'post'], '/code/cancel', [PaymentController::class, 'codeCancel'])->name('code.cancel');
});

Route::get('/logout', function () { Auth::logout(); return redirect('/'); })->name('logout.get');
require __DIR__ . '/auth.php';
Route::get('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);