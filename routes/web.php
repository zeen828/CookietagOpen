<?php

use Illuminate\Support\Facades\Route;
// Controller
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\OpenAi\OpenAiController;
use App\Http\Controllers\Btcs\BtcsController;
use App\Http\Controllers\Btcs\BinanceController;
# 交易所
use App\Http\Controllers\CryptoCoins\CryptoCoinController;
# 支付
use App\Http\Controllers\Tests\WebTestController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::redirect('/', 'crypto/index', 301);// 首頁跳轉

// Auth 2.0
Route::group([
    'prefix' => 'auth',
    'as' => 'Auth.',
], function ($router) {
    Route::get('login/{provider}', [LoginController::class, 'redirectToProvider'])->name('Provider');
    Route::get('login/{provider}/callback', [LoginController::class, 'handleProviderCallback'])->name('Callback');
});
Route::get('login/{provider}', [LoginController::class, 'redirectToProvider'])->name('Provider');
Route::get('login/{provider}/callback', [LoginController::class, 'handleProviderCallback'])->name('Callback');

// 智能 AI
Route::group([
    'prefix' => 'ai',
    'as' => 'Ai.',
], function ($router) {
    Route::get('list', [OpenAiController::class, 'ListView'])->name('List');
    // Guzzle
    Route::group([
        'prefix' => 'guzzle',
        'as' => 'Guzzle.',
    ], function ($router) {
        Route::get('chatgpt', [OpenAiController::class, 'Guzzle_ChatGPT'])->name('ChatGPT');
    });
    //
    Route::get('chatgpt', [OpenAiController::class, 'ChatGPT'])->name('ChatGPT');
    Route::get('image', [OpenAiController::class, 'Image'])->name('Image');
});

// 加密貨幣
Route::group([
    'prefix' => 'btc',
    'as' => 'Btc.',
], function ($router) {
    Route::get('/', [BtcsController::class, 'Home'])->name('Home');
    // 屎爹保本流
    Route::get('sd', [BtcsController::class, 'Sd'])->name('Sd');
    // 娛樂卡片
    //Route::get('kine/card', [BtcsController::class, 'KineCard'])->name('Kine.Card');
    // 透過API拉多家交易所現貨價位
    Route::get('get/prices', [BtcsController::class, 'GetPrices'])->name('Get.Prices');

    // binance 透過API拉BTCUSDT
    Route::get('binance/btc', [BinanceController::class, 'ApiBtcUsdt'])->name('Binance.ApiBtcUsdt');
});

// 交易所
Route::group([
    'prefix' => 'crypto',
    'as' => 'Crypto.',
], function ($router) {
    Route::get('/index', [CryptoCoinController::class, 'IndexPage'])->name('Index');
    Route::get('/about', [CryptoCoinController::class, 'AboutPage'])->name('About');
    Route::get('/service', [CryptoCoinController::class, 'ServicePage'])->name('Service');
    Route::get('/roadmap', [CryptoCoinController::class, 'RoadmapPage'])->name('Roadmap');
    Route::get('/faq', [CryptoCoinController::class, 'FaqPage'])->name('FAQ');
    Route::get('/contact', [CryptoCoinController::class, 'ContactPage'])->name('Contact');
});

// 支付
Route::group([
    'prefix' => 'paypay',
    'as' => 'PayPay.',
], function ($router) {
    Route::get('/newebpay/index', [WebTestController::class, 'NewebPayIndex'])->name('NewebPay.Index');
    Route::post('/newebpay/post', [WebTestController::class, 'NewebPayPost'])->name('NewebPay.Post');
});

Route::group([
    'prefix' => 'games',
    'as' => 'Games.',
], function ($router) {
    Route::get('/rockman/index', [\App\Http\Controllers\Games\RockmanController::class, 'Index'])->name('Rockman.Index');
});
