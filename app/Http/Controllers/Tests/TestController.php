<?php

namespace App\Http\Controllers\Tests;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Model
use App\Models\User;
use App\Models\Website\WebsiteCountry;
use App\Models\Website\WebsiteCity;
use App\Models\Website\WebsiteArea;
use App\Models\Telegram\TelegramBot;
use App\Models\Telegram\TelegramBotProcess;
use App\Models\Crypto\CryptoTarget;
use App\Models\Crypto\CryptoTargetLog;
// 時間
use Carbon\Carbon;
// 打外部API用
use Illuminate\Support\Facades\Http;
// 通知
use Illuminate\Support\Facades\Notification;
use Illuminate\Notifications\Notifiable;
use App\Notifications\TelegramNotification;
// 紙飛機
use NotificationChannels\Telegram\TelegramUpdates;
use NotificationChannels\Telegram\TelegramMessage;
use NotificationChannels\Telegram\TelegramPoll;
use NotificationChannels\Telegram\TelegramContact;
use NotificationChannels\Telegram\TelegramFile;
use NotificationChannels\Telegram\TelegramLocation;
// Email
use App\Mail\TestGoogleMail;
// Support
use Illuminate\Support\Facades\Storage;// 檔案
use Illuminate\Support\Facades\Mail;// 信箱
// 自訂幣安api
use App\Libraries\USDT\BinanceJustinRoute;
use App\Libraries\USDT\BinanceApiOrder;
use Binance\API;

class TestController extends Controller
{
    //
    public function TestController(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        return response()->json($data);
    }

    public function TestModel(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        $data['country'] = WebsiteCountry::with('rCity', 'rArea')->find(1);
        $data['city'] = WebsiteCity::with('rbCountry', 'rArea')->find(1);
        $data['area'] = WebsiteArea::with('rbCountry', 'rbCity')->find(1);

        return response()->json($data);
    }

    public function TestRedis(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        return response()->json($data);
    }

    public function TestView(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        return response()->json($data);
    }

    public function TestEmail(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        $userEmail = 'will@cookietag.com';
        $data = ['message' => 'This is a sample email message.'];

        switch ($no) {
            case 0:
                Mail::to($userEmail)->send(new TestGoogleMail($data));
                break;
            default:
                break;
        }

        return response()->json($data);
    }

    public function TestSms(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        return response()->json($data);
    }

    public function TestGcs(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        return response()->json($data);
    }

    public function TestTelegramSend(Request $request)
    {
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);

        // tail -f storage/logs/laravel.log
        // 通知
        // php artisan make:notification TelegramNotification
        // php artisan make:notification TelegramUpdates
        // php artisan make:notification TelegramText
        // php artisan make:notification TelegramSendPoll
        // php artisan make:notification Telegram

        $BotChatId = '';
        $UserChatId = '6661171587';// Iron Man
        // $UserChatId = '848351109';// Lu Will

        switch ($no) {
            case 0:
                $title = '發送訊息給User';

                // 機器人Token
                $telegramBotToken = env('TELEGRAM_BOT_TOKEN');
                // 呼叫API
                $response = Http::post("https://api.telegram.org/bot$telegramBotToken/sendMessage", [
                    'chat_id' => $UserChatId,
                    'text' => '測試機器人發送對話給指定user!',
                ]);

                // 輸出
                $data['title'] = $title;
                $data['status'] = $response->status();
                $data['json'] = $response->json();
                break;
            case 1:
                $title = '[Retrieving Chat ID]獲取聊天室資訊';

                $updates = TelegramUpdates::create()
                    // (Optional). Get's the latest update. NOTE: All previous updates will be forgotten using this method.
                    // ->latest()
                    // (Optional). Limit to 2 updates (By default, updates starting with the earliest unconfirmed update are returned).
                    ->limit(2)
                    // (Optional). Add more params to the request.
                    ->options([
                        'timeout' => 0,
                    ])
                    ->get();

                if($updates['ok']) {
                    // Chat ID
                    $chatId = $updates['result'][0]['message']['chat']['id'];
                }
                // 輸出
                $data['title'] = $title;
                $data['chatId'] = $chatId;
                $data['updates'] = $updates;
                break;

            case 2:
                $title = '[Text Notification]發送訊息給User';

                $proces = TelegramBotProcess::where('type', '=', 'message')->where('command', '=', '/start')->where('status', '=', true)->first();
                
                $url = url('/invoice/' . $UserChatId);
                $telegram = TelegramMessage::create()
                    // Optional recipient user id.
                    ->to($UserChatId)
                    // Markdown supported.
                    // ->content('發送訊息給User!')
                    ->content($proces->desc)
                    // ->line('延伸')
                    // ->line('Thank you!')
                    // (Optional) Blade template for the content.
                    // ->view('notification', ['url' => $url])
                    // (Optional) Inline Buttons
                    // ->button('View Invoice', $url)
                    // ->button('Download Invoice', $url)
                    // (Optional) Inline Button with callback. You can handle callback in your bot instance
                    // ->buttonWithCallback('Confirm', 'confirm_invoice ' . $UserChatId)
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 3:
                $title = '[Send a Poll]發送選項給User';

                $telegram = TelegramPoll::create()
                    ->to($UserChatId)
                    ->question('這是機器人嗎？')
                    ->choices(['Yes', 'No'])
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 4:
                $title = '[Attach a Contact]發送名片給User';

                $telegram = TelegramContact::create()
                    ->to($UserChatId)
                    ->firstName('莊')
                    ->lastName('笑威')
                    ->phoneNumber('0800092092')
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 5:
                $title = '[Attach an Audio]發送音檔給User';

                $data['filePath'] = public_path('demo/audio.mp3');
                $telegram = TelegramFile::create()
                    ->to($UserChatId) // Optional
                    ->content('Audio') // Optional Caption
                    // ->audio('demo/audio.mp3')// 檔案位置,public/demo/audio.mp3
                    ->audio($data['filePath'])// 檔案位置,public/demo/audio.mp3
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 6:
                $title = '[Attach a Photo]發送圖片給User';

                $data['filePath'] = public_path('demo/pu.jpeg');
                $img = 'https://static.wixstatic.com/media/8dda40_0e2630176df24d18871ecc96079ff6a1~mv2.jpg/v1/fill/w_1078,h_1059,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/8dda40_0e2630176df24d18871ecc96079ff6a1~mv2.jpg';
                $telegram = TelegramFile::create()
                    ->to($UserChatId) // Optional
                    ->content('Awesome *bold* text and [inline URL](http://www.example.com/)')
                    // ->file('storage/demo/pu.jepg', 'photo') // local photo
                    // ->file($data['filePath'], 'photo') // local photo
                    // OR using a helper method with or without a remote file.
                    // ->photo('https://file-examples-com.github.io/uploads/2017/10/file_example_JPG_1MB.jpg')
                    ->photo($img)
                    ->send();
        
                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 7:
                $title = '[Attach a Document]發送PDF給User';

                $data['filePath'] = public_path('demo/sample.pdf');
                $telegram = TelegramFile::create()
                    ->to($UserChatId) // Optional
                    ->content('Did you know we can set a custom filename too?')
                    // ->document('https://file-examples-com.github.io/uploads/2017/10/file-sample_150kB.pdf', 'sample.pdf')
                    ->document($data['filePath'], 'sample.pdf')
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 8:
                $title = '[Attach a Location]發送座標給User';

                $telegram = TelegramLocation::create()
                    ->to($UserChatId) // Optional
                    ->latitude('40.6892494')
                    ->longitude('-74.0466891')
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 9:
                $title = '[Attach a Video]發送影音給User';

                $telegram = TelegramFile::create()
                    ->to($UserChatId) // Optional
                    ->content('Sample *video* notification!')
                    ->video('https://file-examples-com.github.io/uploads/2017/04/file_example_MP4_480_1_5MG.mp4')
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 10:
                $title = '[Attach a GIF File]發送圖片給User';

                $data['filePath'] = public_path('demo/SampleGIFImage_40kbmb.gif');
                $telegram = TelegramFile::create()
                    ->to($UserChatId) // Optional
                    ->content('Woot! We can send animated gif notifications too!')
                    // ->animation('https://sample-videos.com/gif/2.gif')
                    // Or local file
                    // ->animation('/path/to/some/animated.gif')
                    ->animation($data['filePath'])
                    ->send();

                // 輸出
                $data['title'] = $title;
                $data['telegram'] = $telegram;
                break;
            case 11:
                $title = '[]發送訊息給User';

                $filePath = 'zorro_file/tw-l/20230816/f8c0328fa589571822cc2c27c7f2b1f8.jpeg';
                // $filePath = 'images/74a940162b9cd45b92178d74668db4f4.jpe';
                // $filePath = 'throwthrow-test/images/74a940162b9cd45b92178d74668db4f4.jpeg';
                $exists = Storage::disk('gcs')->url($filePath);
                // $exists = Storage::disk('gcs')->delete($filePath);
                // $exists = Storage::disk('gcs')->exists($filePath);

                return response()->json($exists);

                // $user = User::find(1);
                // $tmp = Notification::send($user, new TelegramNotification());
                // https://api.telegram.org/bot6239680824:AAFLy4SlzswGrJjQvO7ThD8tfgAQf87LQEs/getUpdates
                // https://api.telegram.org/bot6239680824:AAFLy4SlzswGrJjQvO7ThD8tfgAQf87LQEs/setWebhook?url=https://ts-openai.ddiudiu.com/api/telegram/webhook/test
                // https://api.telegram.org/bot6239680824:AAFLy4SlzswGrJjQvO7ThD8tfgAQf87LQEs/getWebhookInfo

                // https://api.telegram.org/bot6333965395:AAFPclkbu8lNqauGT6e7LHWs7jrox38HXbU/setWebhook?url=https://ts-openai.ddiudiu.com/api/telegram/webhook
                // https://api.telegram.org/bot6583717041:AAHf5b_5yqVBbMHqyd2ovTAaBh9yu4xLc0g/setWebhook?url=https://ts-openai.ddiudiu.com/api/telegram/group/webhook

                // $proces = TelegramBotProcess::where('type', '=', 'message')->where('command', '=', '/start')->where('status', '=', true)->find(1);
                // $proces = TelegramBotProcess::where('type', '=', 'message')->where('command', '=', '/start')->where('status', '=', true)->first();

                $a = [
                    'line' => [
                        [
                            'title' => '連結',
                        ]
                    ],
                    'button' => [
                        [
                            'title' => 'ZORRO',
                            'url' => 'https://www.zorrogrid.com/',
                        ],
                        [
                            'title' => 'About',
                            'url' => 'https://www.zorrogrid.com/about',
                        ],
                        [
                            'title' => 'Features',
                            'url' => 'https://www.zorrogrid.com/services-7',
                        ],
                        [
                            'title' => 'Bot',
                            'url' => 'https://www.zorrogrid.com/bot',
                        ],
                        [
                            'title' => 'Feedback',
                            'url' => 'https://www.zorrogrid.com/feedback',
                        ],
                        [
                            'title' => 'Plans & Pricing',
                            'url' => 'https://www.zorrogrid.com/general-4',
                        ],
                    ],
                ];
                echo json_encode($a);

                // 輸出
                $data['title'] = $title;
                break;
            default:
                $title = '[]標題';

                // 輸出
                $data['title'] = $title;
                break;
        }

        return response()->json($data);
    }


    /**
     * 測試加密貨幣幣安合約買賣
     * http://openai.laradock.test:8801/api/tests/binance/justin
     */
    public function TestBinanceJustinRoute(Request $request)
    {
        $data = [];

        // 老闆策略開始
        $justinRoute = new BinanceJustinRoute();
        $binance = new BinanceApiOrder();

        // 測試幣
        // $symbol = 'REIUSDT';
        $symbol = 'BOMEUSDT';

        // 已有購買查詢
        // $logExecuted = CryptoTargetLog::where('crypto', '=', $symbol)->where('contract', '=', true)->whereBetween('created_at', [$start_at, $end_at])->exists();
        // $logExecuted = CryptoTargetLog::where('crypto', '=', $symbol)->whereBetween('created_at', [$start_at, $end_at])->exists();
        // if ( $logExecuted ) {
            // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $symbol . '：此幣種已經買入');
            // continue;
            // return true;
        // } else {
            // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']' . $symbol . '：此幣種沒紀錄');
        // }

        // 初始化薪資資料
        $data = [
            // 'target_id' => $cron_data->id,
            'target_id' => 1,
            'crypto' => $symbol,
            // 'quantity' => $cron_data->quantity,
            'quantity' => 1,
        ];

        // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：24H資料收集');
        $justinRoute->setSymbol($symbol);
        $justinRoute->setMinQty(1);
        $day = $justinRoute->runDay();
        // print_r($day);
        // exit();
        // if (empty($day['cdr']) || $day['cdr'] < 40) {
            // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：CDR不符合');
            // continue;
            // return true;
        // }
        $data['cdr'] = $day['cdr'];
        $data['price'] = $day['price'];
        echo '價格：' . $data['price'] . "<br/>\n\n";
        $data['day_high'] = $day['day_high'];
        $data['day_low'] = $day['day_low'];

        // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：近一年資料收集');
        $year = $justinRoute->runYear();
        // print_r($year);
        $data['year_high'] = $year['year_high'];
        $data['year_low'] = $year['year_low'];

        // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：策略判斷');
        $justin = $justinRoute->runJustin();
        // var_dump($justin);
        $data['one_val'] = $justin['one_val'];
        $data['one_term'] = $justin['one_term'];
        $data['two_val'] = $justin['two_val'];
        $data['two_term'] = $justin['two_term'];
        $data['three_val'] = $justin['three_val'];
        $data['three_term'] = $justin['three_term'];

        // 先寫log紀錄，執行裹成後續回寫
        $TargetLog = CryptoTargetLog::create($data);

        // 策略檢查，通過就發送合約
        // if ($justin['one_term'] && $justin['two_term'] && $justin['three_term']) {
        if (true) {
            // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：三個條件都符合-O');
            // 整理訂單預備串api資料
            $api = $justinRoute->tidyOrderApiData();
            // print_r($api);

            // 幣安合約Lib設定
            $binance->setSymbol($api['api_data']['symbol']);
            $binance->setSide($api['api_data']['side']);
            // 
            $binance->setQuantity($api['api_data']['quantity']);
            $binance->setPrice($api['api_data']['price'], 10);// 成本10U
            echo '止損止盈點位' . "<br/>\n\n";
            // print_r($binance);
            // 幣安合約Lib設定
            $api_data = $binance->tidyMarketOrderApiData();


            // 槓桿 TEST
            // $api_res = $binance->setLeverage(10)->sendLeverage();
            // print_r($api_res);
            // exit();

            // 取訂單 TEST
            // $api_res = $binance->getOrderData();
            // var_dump($api_res);
            // exit();
            $orderId = 312122467;
            // $TargetLog->contract = true;
            // 查詢訂單資料
            $api_res = $binance->getOrder($orderId);
            echo "<br/>\n\n";
            echo '查詢訂單資料:' . "<br/>\n\n";
            print_r($api_res);
            echo "<br/>\n\n";
            echo '點位：' . $api_res['avgPrice'] . "<br/>\n\n";
            echo '價格：' . $api_res['cumQuote'] . "<br/>\n\n";
            echo '數量：' . $api_res['origQty'] . "<br/>\n\n";


            // 整理止損止盈資料 TEST
            // $binance->tidStopProfitData($api_res['avgPrice'], $api_res['origQty'], $api_res['cumQuote'] / 10);// 整理止損止盈資料
            // print_r($binance);
            // exit();

            // 算成本 TEST
            // $t = [];
            // $t['a'] = $api_res['cumQuote'] / 10 * 0.97;// 目標獲利七成(強平0.97)
            // x = (a - b) * q
            // $t['b'] = $t['a'] / $api_res['origQty'];// 每單位需要獲利
            // $t['c'] = $api_res['avgPrice'] + $t['b'];
            // $t['d'] = $api_res['avgPrice'] - $t['b'];
            // print_r($t);

            // 更新 TEST
            // $api_res = $binance->updataOrderData($orderId);
            // print_r($api_res);
            // exit();

            
            // 合約止損 TEST
            // $api_res_a = $binance->sendOrderStopPrice($orderId);
            // echo '止損:' . "<br/>\n\n";
            // print_r($api_res_a);
            // 合約止盈
            // $api_res_b = $binance->sendOrderProfitPrice($orderId);
            // echo '止盈:' . "<br/>\n\n";
            // print_r($api_res_b);



            exit();
            // 全倉逐倉調整
            $api_res = $binance->sendMarginType();
            // 桿倍數固定10X
            // $api_res = $binance->sendLeverage(10);
            $api_res = $binance->setLeverage(10)->sendLeverage();

            // exit();// 制止被偷跑
            // 正式打合約建立api
            $api_res = $binance->sendOrderData();
            echo '訂單資料:' . "<br/>\n\n";
            print_r($api_res);

            // print_r($api_res);
            $TargetLog->api_data = $api_data;
            $TargetLog->api_response = $api_res;
            echo '輸出回傳' . "<br/>\n\n";
            if ( isset($api_res['orderId']) && !empty($api_res['orderId']) ) {
                $orderId = $api_res['orderId'];
                $TargetLog->contract = true;
                // 查詢訂單資料
                $api_res = $binance->getOrder($orderId);
                echo '查詢訂單資料:' . "<br/>\n\n";
                print_r($api_res);
                // 整理止損止盈資料 TEST
                $binance->tidStopProfitData($api_res['avgPrice'], $api_res['origQty'], $api_res['cumQuote']);// 整理止損止盈資料
                // 合約止損
                $api_res_a = $binance->sendOrderStopPrice($orderId);
                echo '止損:' . "<br/>\n\n";
                print_r($api_res_a);
                // 合約止盈
                $api_res_b = $binance->sendOrderProfitPrice($orderId);
                echo '止盈:' . "<br/>\n\n";
                print_r($api_res_b);
            } else {
                echo '沒設定止損止盈';
            }

            // print_r($TargetLog);
            $TargetLog->save();
            echo '再次紀錄';
        } else {
            // $this->info('[UTC:' . date('Y-m-d H:i:s') . ']開始「' . $symbol . '」：三個條件沒滿足-X');
            // $api = $justinRoute->tidyOrderApiData();
            // print_r($api);
        }

        return response()->json($data);
    }

    /**
     * 測試加密貨幣幣安合約買賣
     */
    public function TestBinanceApiOrder(Request $request)
    {
        $data = [
            'title' => '訂單測試',
        ];

        $justinRoute = new BinanceJustinRoute();
        $binance = new BinanceApiOrder();

        // $domain = 'https://testnet.binancefuture.com';
        // $domain = 'https://api.binance.com';
        // $domain = 'https://api-gcp.binance.com';
        // $domain = 'https://api1.binance.com';
        // $domain = 'https://api2.binance.com';
        // $domain = 'https://api3.binance.com';
        // $domain = 'https://api4.binance.com';
        // $binance->setBinanceBaseUri($domain);

        $symbol = 'BOMEUSDT';
        $justinRoute->setSymbol($symbol);
        $binance->setSymbol($symbol);

        $side = 'SELL';
        // $side = 'BUY';
        $binance->setSide($side);

        // 查日資料取價錢
        $data['Day'] = $justinRoute->runDay();
        $data['Price'] = $binance->setPrice($data['Day']['price']);

        // 倉位
        $margintype = 'ISOLATED';// 逐倉
        // $margintype = 'CROSSED';// 全倉
        // $data['MarginType'] = $binance->setMarginType($margintype)->sendMarginType();// 逐倉

        // 槓桿倍數
        $leverage = 10;
        // $data['Leverage'] = $binance->setLeverage($leverage)->sendLeverage();

        // 建立訂單
        // $data['ApiDataMarket'] = $binance->tidyMarketOrderApiData();
        // $data['ApiDataProfitMarket'] = $binance->tidyProfitMarketOrderApiData();
        // $data['Order'] = $binance->sendOrderData();
        // $data['ApiDataStorMarket'] = $binance->tidyStorMarketOrderApiData();
        // $data['ProfitOrder'] = $binance->sendProfitOrderData();
        // $data['ApiDataLimit'] = $binance->tidyLimitOrderApiData();
        // $data['StopOrder'] = $binance->sendStopOrderData();

        // $data['TestOrder'] = $binance->sendOrderDataTest();

        // 查詢訂單資料
        // $orderId = 542255962;
        $orderId = 572871926;
        // $orderId = 572871936;
        // $orderId = 572871941;
        // $orderId = $data['Order']['orderId'];
        // $data['GetOrder'] = $binance->getOrder($orderId);
        // $data['Orders'] = $binance->getOrders();
        // $data['DeleteOrder'] = $binance->deleteOrderData($orderId);


        // 止損止盈 #1
        // $binance->setQuantity($data['GetOrder']['origQty']);
        // $data['StopProfitData'] = $binance->tidStopProfitData($data['GetOrder']['avgPrice'], $data['GetOrder']['origQty'], $data['GetOrder']['cumQuote'] / $leverage);// 整理止損止盈資料
        // $data['StopPrice'] = $binance->sendOrderStopPrice($orderId);
        // $data['ProfitPrice'] = $binance->sendOrderProfitPrice($orderId);
        // 止損止盈 #2
        // $data['OcoOrder'] = $binance->createOcoOrder();

        return response()->json($data);
    }
}
