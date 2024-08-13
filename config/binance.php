<?php

$app = env('APP_NAME', 'Crypto');

return [
    'strategy' => [
        '1' => [
            'no' => 1,
            'replenish' => 11,
        ],
        '2' => [
            'no' => 2,
            'replenish' => 12,
        ],
        '3' => [
            'no' => 3,
            'replenish' => 13,
        ],
    ],
    'redisKey' => [
        'run' => ['key' => $app . ':run:one:%s', 'time' => 60 * 8],// 限制執行區間(8分鐘)
        'run_two' => ['key' => $app . ':run:two:%s', 'time' => 60 * 8],// 限制執行區間(8分鐘)
        'run_margin' => ['key' => $app . ':run:margin:%s', 'time' => 60 * 8],// 限制執行區間(8分鐘)
        'run_hedging' => ['key' => $app . ':run:hedging:%s', 'time' => 60 * 8],// 限制執行區間(8分鐘)
        'profit_count' => ['key' => $app . ':%s:profit:count', 'time' => 60 * 720],// 止盈計數(720分鐘)，第二次後12小時後才能開單
        'profit_time' => ['key' => $app . ':%s:profit:time', 'time' => 60 * 720],// 止盈計數
        'buy_profit_count' => ['key' => $app . ':%s:buy:profit:count', 'time' => 60 * 720],// 做多止盈計數(720分鐘)，第二次後12小時後才能開單
        'buy_profit_time' => ['key' => $app . ':%s:buy:profit:time', 'time' => 60 * 720],// 止盈計數
        'sell_profit_count' => ['key' => $app . ':%s:sell:profit:count', 'time' => 60 * 720],// 做空止盈計數(720分鐘)，第二次後12小時後才能開單
        'sell_profit_time' => ['key' => $app . ':%s:sell:profit:time', 'time' => 60 * 720],// 止盈計數
        'stop_count' => ['key' => $app . ':%s:stop:count', 'time' => 60 * 720],// 止損計數(720分鐘)
        'stop_time' => ['key' => $app . ':%s:stop:time', 'time' => 60 * 720],// 止損計數
        'canceled_count' => ['key' => $app . ':%s:canceled:count', 'time' => 60 * 60],// 取消計數(60分鐘)
        'canceled_time' => ['key' => $app . ':%s:canceled:time', 'time' => 60 * 60],// 取消計數

        'spot_info_all' => ['key' => 'binance:spot:info:all', 'time'=> 60 * 60],// 現貨(60分鐘)
        'spot_hour_all' => ['key' => 'binance:spot:hour:all', 'time'=> 60 * 3],// 現貨(3分鐘)

        'coin_info_all' => ['key' => 'binance:coin:info:all', 'time'=> 60 * 60],// 幣本位合約(60分鐘)

        'usdt_info_all' => ['key' => 'binance:usdt:info:all', 'time'=> 60 * 60],// U本位合約(60分鐘)，資訊
        'usdt_info_symbol' => ['key' => 'binance:usdt:info:%s', 'time'=> 60 * 60],// U本位合約(60分鐘)，資訊
        'usdt_hour_all' => ['key' => 'binance:usdt:hour:all', 'time'=> 60 * 3],// U本位合約(3分鐘)，全部，24HOUR-CDR
        'usdt_hour_symbol' => ['key' => 'binance:usdt:hour:%s', 'time'=> 60 * 3],// U本位合約(3分鐘)，全部，24HOUR-CDR
        'usdt_info_hour_all' => ['key' => 'binance:usdt:infohour:all', 'time'=> 60 * 3],// U本位合約(3分鐘)，交易對，資訊＆24HOUR-CDR
        'usdt_info_hour_symbol' => ['key' => 'binance:usdt:infohour:%s', 'time'=> 60 * 3],// U本位合約(3分鐘)，交易對，資訊＆24HOUR-CDR

        // 插針
        'usdt_shock_symbol_side' => ['key' => 'binance:usdt:shock:%s:%s', 'time'=> 60 * 30],// 插針震盪 交易對 多空
    ],
    'demo' => [
        'title' => '標題',  // 標題
        'des' => '描述',    // 描述
        'limit' => 1,       // 資料筆數
        'expire' => 60,     // 防重複Redis有效期限
        'seconds' => 60,    // K棒有效資料判定
    ],
    '1m' => [
        'title' => '一分鍾線',
        'des' => '',
        'limit' => 60,// 1小時
        'expire' => 86400,// 一日
        'seconds' => 60,
    ],
    '5m' => [
        'title' => '五分鍾線',
        'des' => '',
        'limit' => 12,// 1小時
        'expire' => 86400,// 一日
        'seconds' => 300,
    ],
    '1h' => [
        'title' => '一小時線',
        'des' => '',
        'limit' => 24,// 1日
        'expire' => 604800,// 一週
        'seconds' => 3600,
    ],
    '4h' => [
        'title' => '四小時線',
        'des' => '',
        'limit' => 6,// 1日
        'expire' => 2592000,// 一個月
        'seconds' => 14400,
    ],
    '1d' => [
        'title' => '一日線',
        'des' => '',
        'limit' => 30,// 一月
        'expire' => 7776000,// 三個月
        'seconds' => 86400,
    ],
];
