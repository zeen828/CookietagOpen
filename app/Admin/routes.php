<?php

use Illuminate\Routing\Router;

Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
    'as'            => config('admin.route.prefix') . '.',
], function (Router $router) {

    $router->get('/', 'HomeController@index3')->name('home');
    // $router->get('/', Pages\WidgetsController::class . '@description')->name('description');

    // 用戶
    $router->resource('users/artists', Users\ArtistsController::class);

    // 咒語管理
    $router->resource('spell/appearance', Spell\SpellAppearanceController::class);
    $router->resource('spell/gender', Spell\SpellGenderController::class);
    $router->resource('spell/hair', Spell\SpellHairController::class);
    $router->resource('spell/race', Spell\SpellRaceController::class);
    $router->resource('spell/eye', Spell\SpellEyeController::class);

    // 網站管理
    $router->resource('website/country', Website\WebsiteCountryController::class);
    $router->resource('website/city', Website\WebsiteCityController::class);
    $router->resource('website/area', Website\WebsiteAreaController::class);
    $router->resource('website/city_area', Website\CityAreaController::class);

    // 紙飛機
    $router->resource('telegram/bots', Telegram\TelegramBotController::class);
    $router->resource('telegram/bot/processes', Telegram\TelegramBotProcessController::class);
    $router->resource('telegram/channels', Telegram\TelegramChannelController::class);
    $router->resource('telegram/channel/crons', Telegram\TelegramChannelCronController::class);
    $router->resource('telegram/dramas', Telegram\TelegramDramaController::class);
    $router->resource('telegram/drama/messages', Telegram\TelegramDramaMessageController::class);

    // 加密貨幣
    $router->resource('crypto/binance/one/cron', Crypto\BinanceCryptoTarget::class);
    $router->resource('crypto/binance/one/log', Crypto\BinanceCryptoTargetLog::class);
    $router->resource('crypto/binance/one/onelogs', Crypto\BinanceCryptoTargetLogOne::class);
    $router->resource('crypto/binance/one/twologs', Crypto\BinanceCryptoTargetLogTwo::class);
    $router->resource('crypto/binance/one/threelogs', Crypto\BinanceCryptoTargetLogThree::class);
    // 加密貨幣-插針
    $router->resource('crypto/binance/supervision/one/cron', Crypto\BinanceCryptoSupervisionOne::class);
    $router->resource('crypto/binance/supervision/one/logs', Crypto\BinanceCryptoSupervisionTargetOneLog::class);
    // 加密貨幣-滾倉
    $router->resource('crypto/binance/scroll/one/target', Crypto\BinanceCryptoScrollTargetOne::class);
    $router->resource('crypto/binance/scroll/one/logs', Crypto\BinanceCryptoScrollOneLog::class);
    // 加密貨幣-布林通道
    $router->resource('crypto/binance/two/cron', Crypto\BinanceCryptoTargetTwo::class);
    $router->resource('crypto/binance/two/log', Crypto\BinanceCryptoTargetTwoLog::class);

    // 圖表
    $router->get('chart/crypto/kline', Charts\ChartCryptoController::class . '@klineMenu');
    $router->get('chart/crypto/{symbol}/kline', Charts\ChartCryptoController::class . '@kline');
    $router->get('chart/crypto/{symbol}/candlestick', Charts\ChartCryptoController::class . '@candlestick');
    // 側視圖表
    $router->get('chart/test/bar', Charts\ChartCryptoController::class . '@TestBar');
    $router->get('chart/test/candlestick', Charts\ChartCryptoController::class . '@TestCandlestick');

    // GCS檔案
    $router->resource('google/gcs/files', GoogleCloud\GcsFilesController::class);
});
