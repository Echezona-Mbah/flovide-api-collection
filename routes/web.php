<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Business\addBankAccountController;
use App\Http\Controllers\Business\ComplianceController;
use App\Http\Controllers\Business\DashboardController;
use App\Http\Controllers\Business\SubAccountController;
use App\Http\Controllers\Business\TransactionHistoryController;
use App\Http\Controllers\Business\InvoicesController;
use App\Http\Controllers\Business\SendMoneyController;
use App\Http\Controllers\IbanqTestController;
use App\Http\Controllers\MainPage\businessController;
use App\Http\Controllers\MainPage\SendMoneyHomePageController;
use App\Http\Controllers\MainPage\BlogController;
use App\Http\Controllers\MainPage\personalController;
use App\Http\Controllers\MainPage\DeveloperController;
use App\Http\Controllers\MainPage\ContactController;
use App\Http\Controllers\MainPage\knowmeController;
use App\Http\Controllers\Pivot\PivotController as PivotPivotController;
use App\Http\Controllers\PivotController;
use App\Http\Controllers\Swappr\CadInteracWebhookController;
use App\Models\Career;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Services\BlaaizService;
use Blaaiz\LaravelSdk\Facades\Blaaiz;

Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

Route::get('/artisan-clear', function () {
    try {
        Artisan::call('optimize:clear');
        return response()->json([
            'status'  => 'success',
            'message' => 'Artisan optimize:clear command executed successfully.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/business', [businessController::class, 'business'])->name('business');
Route::get('/', [personalController::class, 'personal'])->name('personal');
//careers route
Route::get('/careers', function () {
    $jobs = Career::where('status', 1)->latest()->get(); 
    return view('mainpage.careers', compact('jobs'));
})->name('careers');

//contact_us route
// Route::get('/contactUs', function () {
//     return view('mainpage.contactUs');
// })->name('contactUs');
Route::get('/contactUs', [ContactController::class, 'index'])->name('contactUs');
// Route::post('/contactUs', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.store');

Route::get('/privacy-policy', function () {
    return view('mainpage.privacy-policy');
})->name('privacy-policy');

Route::get('/terms-condition', function () {
    return view('mainpage.terms-condition');
})->name('terms-condition');


//knowme
Route::get('/employee/{public_id}', [knowmeController::class, 'index'])->name('employee.verify');


Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/developer', [DeveloperController::class, 'index'])->name('developer');

Route::post('/webhooks/swappr', [CadInteracWebhookController::class, 'handle'])
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
Route::post('/webhooks/swapper', [CadInteracWebhookController::class, 'handle'])
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

Route::get('/deletion', function () {
    return view('mainpage.deletion');
})->name('deletion');



Route::get('/Coming', function () {
    return view('mainpage.comesoon');
})->name('Coming');




Route::get('/test-blaaiz-token', function (BlaaizService $blaaiz) {
    return response()->json([
        'token' => $blaaiz->getAccessToken(),
    ]);
});


// Route::get('/test-blaaiz-config', function () {
//     dd([
//         'client_id' => config('blaaiz.client_id'),
//         'client_secret_set' => !empty(config('blaaiz.client_secret')),
//         'api_key_set' => !empty(config('blaaiz.api_key')),
//         'base_url' => config('blaaiz.base_url'),
//     ]);
// });


Route::get('/send-money/{slug}', [SendMoneyHomePageController::class, 'index'])->name('send-money');
Route::get('/exchange-rate/public', [SendMoneyHomePageController::class, 'getExchangeRate']);
Route::get('/cron/payaza-check', [SendMoneyController::class, 'runPayazaCheck']);



Route::get('/kyc-verification', function () {
    return view('business.sumsub');
})->name('sumsub.kyc');
    Route::get('/sumsub-token',[ComplianceController::class,'getSumsubToken']);


Route::get('/dashboard', [DashboardController::class, 'create'])
    ->middleware(['auth', 'verified', \App\Http\Middleware\ResolveOwnerMiddleware::class])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('business')->name('business.')->group(function () {


    //transaction history
    Route::get('/transactionHistory', [TransactionHistoryController::class, 'transaction'])->name('transactionHistory');


});

Route::post('/switch-mode', function (\Illuminate\Http\Request $request) {
    $mode = $request->input('mode', 'live');
    session(['mode' => $mode]);
    return response()->json(['success' => true, 'mode' => $mode]);
})->name('switch.mode')->middleware('auth');

// Route::get('/debug-pivot-env', function () {
//     return response()->json([
//         'config_pivot_base_url' => config('services.pivot.base_url'),
//         'config_pivot_username' => config('services.pivot.username'),
//         'config_pivot_all' => config('services.pivot'),
//     ]);
// });


// Route::prefix('v1/interac')->group(function () {
//     Route::post('/customer', [InteracController::class, 'createCustomer']);
//     Route::get('/customer/{customerId}', [InteracController::class, 'getCustomer']);
//     Route::put('/customer/{customerId}', [InteracController::class, 'updateCustomer']);
//     Route::patch('/customer/{customerId}/enable', [InteracController::class, 'enableCustomer']);
//     Route::patch('/customer/{customerId}/disable', [InteracController::class, 'disableCustomer']);

//     Route::post('/customer/{customerId}/alias', [InteracController::class, 'createAlias']);
//     Route::get('/customer/{customerId}/alias', [InteracController::class, 'listAliases']);
//     Route::get('/customer/{customerId}/alias/{aliasId}', [InteracController::class, 'getAlias']);
//     Route::delete('/customer/{customerId}/alias/{aliasId}', [InteracController::class, 'deleteAlias']);

//     Route::post('/payment/options', [InteracController::class, 'retrievePaymentOptions']);
//     Route::post('/payment', [InteracController::class, 'initiatePayment']);
//     Route::put('/payment/{paymentRefId}', [InteracController::class, 'submitPayment']);
//     Route::post('/payment/{paymentRefId}/reverse', [InteracController::class, 'reverseInitiatedPayment']);
//     Route::post('/payment/{paymentRefId}/cancel', [InteracController::class, 'cancelPayment']);
//     Route::get('/payment/{paymentRefId}', [InteracController::class, 'getPayment']);
//     Route::get('/payment', [InteracController::class, 'listPayments']);

//      Route::post('/request', [InteracController::class, 'createRequestPayment']);
//     Route::get('/request/{requestId}', [InteracController::class, 'getRequestPayment']);
//     Route::post('/request/{requestId}/cancel', [InteracController::class, 'cancelRequestPayment']);
//     Route::post('/request/receive', [InteracController::class, 'retrieveIncomingRequestPayment']);
//     Route::post('/v1/interac/request/receive/{networkRequestRefId}/decline', [InteracController::class, 'declineIncomingRequestPayment']);

    //   Route::post('{account_num}/eligibility', [InteracAccountController::class, 'eligibility']);
    // Route::post('{account_num}/transaction', [InteracAccountController::class, 'transaction']);
    // Route::post('{account_num}/{transaction_id}/reversal', [InteracAccountController::class, 'reversal']);

//     Route::patch('/v1/interac/fraud/status', [InteracController::class, 'updateFraudStatus']);


// });

require __DIR__ . '/auth.php';
