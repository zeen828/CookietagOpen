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
// Redis
use Illuminate\Support\Facades\Cache;
// Log
use Illuminate\Support\Facades\Log;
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
use App\Libraries\Binance\JustinStrategy;
// 藍新
use App\Libraries\PayPay\NewebPay as LibNewebPay;
use Ycs77\NewebPay\Facades\NewebPay;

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

    // 測試用
    protected $description = '加密貨幣-幣安：Justin策略';
    // 自訂輸出，為了在Controller跑時不用刪除輸出
    protected function message($message)
    {
        echo sprintf('[UTC:%s]%s<br/>', date('Y-m-d H:i:s'), $message);
    }
    /**
     * 測試加密貨幣幣安合約買賣
     * http://openai.laradock.test:8801/api/tests/binance/justin
     */
    public function TestBinanceJustinRoute(Request $request)
    {
        $data = [];
        
        $JustinStrategy = new JustinStrategy();
        $JustinStrategy->getUsdtSymbolsInfo();
        // print_r($JustinStrategy);
        exit();

        // $data['AppName'] = env('APP_NAME');
        // $data['ApiKey'] = env('BINANCE_ORDER_API_KEY', '');
        // $data['SecretKey'] = env('BINANCE_ORDER_SECRET_KEY', '');

        $justinRoute = new BinanceJustinRoute();
        $binance = new BinanceApiOrder();

        $symbol = 'HBARUSDT';
        $opt['side'] = 'SELL';
        $opt['margintype'] = 'ISOLATED';
        $opt['leverage'] = 10;
        $opt['profit'] = 200;
        $opt['stop'] = 70;
        $opt['value'] = 100 * 1;
        $day['price'] = 0.13910000;
        $day['price'] = 1;

        $binance->setSymbol($symbol);
        $binance->setSide($opt['side']);
        $binance->setMarginType($opt['margintype']);// 保證金模式
        $binance->setLeverage($opt['leverage']);// 槓桿
        $binance->setProfit($opt['profit']);
        $binance->setStop($opt['stop']);
        $binance->setValue($opt['value']);// 價值回合數
        $binance->setPrice($day['price']);


        $data['order'] = $binance->tidyMarketUsdtOrderApiData();

        $data['profit'] = $binance->tidyProfitMarketOrderApiData();
        // $data['profit_res'] = $binance->sendProfitOrderData();

        $data['stop'] = $binance->tidyStorMarketOrderApiData();
        // $data['stop_res'] = $binance->sendStopOrderData();
        // print_r($binance);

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

        // $data['info'] = $justinRoute->getApiUsdtInfo();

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
        // $data['Day'] = $justinRoute->runDay();
        // $data['Year'] = $justinRoute->runYear();
        // $data['Justin'] = $justinRoute->runJustin();
        $data['JustinFour'] = $justinRoute->runJustinFour();
        // $data['Price'] = $binance->setPrice($data['Day']['price']);

        // 倉位
        $margintype = 'ISOLATED';// 逐倉
        // $margintype = 'CROSSED';// 全倉
        // $data['MarginType'] = $binance->setMarginType($margintype)->sendMarginType();// 倉型

        // 槓桿倍數
        $leverage = 10;
        // $data['Leverage'] = $binance->setLeverage($leverage)->sendLeverage();// 槓桿

        // 建立訂單
        $data['ApiDataMarket'] = $binance->tidyMarketUsdtOrderApiData();// 市價單
        // $data['ApiDataLimit'] = $binance->tidyLimitUsdtOrderApiData();// 限價單
        // $data['Order'] = $binance->sendOrderData();// 發送訂單
        // $data['TestOrder'] = $binance->sendOrderDataTest();// 測試訂單

        // 止損止盈 #3
        // $data['ApiDataProfitMarket'] = $binance->tidyProfitMarketOrderApiData();// 止盈市價單
        // $data['ProfitOrder'] = $binance->sendProfitOrderData();// 發送止盈訂單
        // $data['ApiDataStorMarket'] = $binance->tidyStorMarketOrderApiData();// 止損市價單
        // $data['StopOrder'] = $binance->sendStopOrderData();// 發送止損訂單

        // 查詢訂單資料
        // $orderId = 542255962;
        // $orderId = 572871926;
        // $orderId = 572871936;
        // $orderId = 572871941;
        // $orderId = $data['Order']['orderId'];
        // $data['GetOrder'] = $binance->getOrder($orderId);
        // $data['Orders'] = $binance->getOrders();
        // $data['DeleteOrder'] = $binance->deleteOrderData($orderId);

        // 止損止盈 #1
        // $binance->setQuantity($data['GetOrder']['origQty']);
        // $data['StopProfitData'] = $binance->tidStopProfitUsdtData($data['GetOrder']['avgPrice'], $data['GetOrder']['origQty'], $data['GetOrder']['cumQuote'] / $leverage);// 整理止損止盈資料
        // $data['StopPrice'] = $binance->sendOrderStopPrice($orderId);
        // $data['ProfitPrice'] = $binance->sendOrderProfitPrice($orderId);
        // 止損止盈OCO #2
        // $data['OcoOrder'] = $binance->createOcoOrder();

        return response()->json($data);
    }

    public function TestPayPay(Request $request)
    {
        // NewebPay
        $data = [];
        // Get變數處理
        $no = $request->input('no', 0);
        $data['no'] = $no;
        switch ($no) {
            case 1:
                $newebPay = new LibNewebPay();
                $newebPay->loadPro();
                // $newebPay->loadTest();

                $orderNo = 'to_' . time();
                $amt = 350;
                $itemDesc = 'Test Product';
                $response = $newebPay->sendPaymentRequest($orderNo, $amt, $itemDesc);
                
                // $data['response'] = $response;
                // var_dump($response);

                echo $response;
                exit();
                break;

            case 2:
                // 使用套件
                // https://github.com/ycs77/laravel-newebpay

                $no = 'Test_Order_' . time();   // 訂單編號
                $amt = 320;                     // 交易金額
                $desc = '客戶智能服務';           // 商品名稱
                $email = 'will@cookietag.com';  // 付款人信箱

                $res = NewebPay::payment($no, $amt, $desc, $email)->submit();
                var_dump($res);
                // return $res;
                break;

            default:
                break;
        }

        return response()->json($data);
    }
}
