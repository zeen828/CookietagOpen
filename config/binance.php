<?php

return [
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
