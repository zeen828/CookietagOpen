<?php

use Illuminate\Support\Facades\Route;
// Controller
use App\Http\Controllers\Telegram\IrazasyedController;
use App\Http\Controllers\Telegram\TelegramController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/telegram/webhook', [IrazasyedController::class, 'handle'])->name('Telegram.Webhook');
Route::post('/telegram/webhook', [IrazasyedController::class, 'handle'])->name('Telegram.Webhook');

Route::get('/webhook/telegram', [TelegramController::class, 'webhook'])->name('Webhook.Telegram');
Route::post('/webhook/telegram', [TelegramController::class, 'webhook'])->name('Webhook.Telegram');
