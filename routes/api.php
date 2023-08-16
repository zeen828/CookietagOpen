<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Controller
use App\Http\Controllers\OpenAi\OpenAiController;
use App\Http\Controllers\Tests\TestController;
use App\Http\Controllers\Telegram\GuzzleController;
use App\Http\Controllers\Telegram\IrazasyedController;
use App\Http\Controllers\Telegram\TelegramController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 智能 AI
Route::group([
    'prefix' => 'ai',
    'as' => 'Ai.',
], function ($router) {
    Route::get('chatgpt', [OpenAiController::class, 'ChatGPT'])->name('ChatGPT');
    Route::get('image', [OpenAiController::class, 'Image'])->name('Image');
});

Route::get('testmodel', [OpenAiController::class, 'TestModel'])->name('TestModel');

// Telegram 紙飛機
Route::group([
    'prefix' => 'telegram',
    'as' => 'Telegram.',
], function ($router) {
    Route::get('webhook', [TelegramController::class, 'Webhook'])->name('Webhook');
    Route::post('webhook', [TelegramController::class, 'Webhook'])->name('Webhook');

    Route::get('group/webhook', [TelegramController::class, 'GroupWebhook'])->name('Group.Webhook');
    Route::post('group/webhook', [TelegramController::class, 'GroupWebhook'])->name('Group.Webhook');

    Route::group([
        'prefix' => 'guzzle',
        'as' => 'Guzzle.',
    ], function ($router) {
        Route::get('test/send/message', [GuzzleController::class, 'SendMessage'])->name('Test.Send.Message');
    });
    Route::group([
        'prefix' => 'irazasyed',
        'as' => 'Irazasyed.',
    ], function ($router) {
        Route::post('test/handle', [IrazasyedController::class, 'handle'])->name('Test.Handle');
    });
});

// 98.Test，測試功能
Route::group([
    'prefix' => 'tests',
    'as' => 'Tests.',
], function ($router) {
    Route::get('controller', [TestController::class, 'TestController'])->name('Controller');
    Route::get('model', [TestController::class, 'TestModel'])->name('Model');
    Route::get('redis', [TestController::class, 'TestRedis'])->name('Redis');
    Route::get('view', [TestController::class, 'TestView'])->name('View');
    Route::get('email', [TestController::class, 'TestEmail'])->name('Email');
    Route::get('sms', [TestController::class, 'TestSms'])->name('Sms');
    Route::post('gcs', [TestController::class, 'TestGcs'])->name('Gcs');
    Route::get('tgsend', [TestController::class, 'TestTelegramSend'])->name('TgSend');
});
