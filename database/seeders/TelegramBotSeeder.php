<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TelegramBotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Demo教學設定資料
     * 
     * 指令:: php artisan db:seed --class=TelegramBotSeeder
     */
    public function run(): void
    {
        //
        $now_date = date('Y-m-d h:i:s');

        // DB::table('telegram_bot_process')->truncate();
        // DB::table('telegram_bot_process')->insert([
        //     [
        //         'id' => '1', 'input' => 'message', 'command' => '/start', 'output' => 'message', 'title' => '開始',
        //         'message' => "TRADE WITH CONFIDENCE USING *ZORRO* GRID TRADE\nFor creating a stable and profitable contract grid trading bot.\n\nOUR VISION\n*We're revolutionizing the way people trade cryptocurrencies*\nAt Zorro Grid Trade, we believe that everyone should have access to automated trading bots that are both stable and profitable. Our mission is to create an AI bot that makes it easy for anyone to trade with confidence and achieve financial freedom.\n\n*Info:*\n/trading - CONTRACT GRID TRADING...<<Learn More>>\n/data - REAL-TIME MARKET DATA...<<Learn More>>\n/tools - ADVANCED TRADING TOOLS...<<Learn More>>\n/role - The best role for contract grid trading...<<Learn More>>\n\n*System:*\n/website - ZORRO Website\n/help - Help command",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => null,
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '2', 'input' => 'message', 'command' => '/trading', 'output' => 'message', 'title' => '合約網格交易',
        //         'message' => "CONTRACT GRID TRADING\nOur AI bot allows you to easily create and customize your own contract/futures grid trading. You can backtest your strategies, monitor your performance in real-time, and adjust your bot's parameters as needed.",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => null,
        //         'button' => json_encode([
        //             ['title' => 'Learn More', 'val' => 'https://www.zorrogrid.com/bot'],
        //         ]),
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '3', 'input' => 'message', 'command' => '/data', 'output' => 'message', 'title' => '實時市場數據',
        //         'message' => "REAL-TIME MARKET DATA\nStay up-to-date with the latest market trends and make informed trading decisions with our real-time market data. Our platform provides you with all the information you need to stay ahead of the game.",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => null,
        //         'button' => json_encode([
        //             ['title' => 'Learn More', 'val' => 'https://www.zorrogrid.com/bot'],
        //         ]),
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '4', 'input' => 'message', 'command' => '/tools', 'output' => 'message', 'title' => '先進的交易工具',
        //         'message' => "ADVANCED TRADING TOOLS\nWe offer a range of advanced trading tools to help you optimize your trading strategy. From stop-loss orders to trailing stops and more, our platform has everything you need to trade like a pro.",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => null,
        //         'button' => json_encode([
        //             ['title' => 'Learn More', 'val' => 'https://www.zorrogrid.com/bot'],
        //         ]),
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '5', 'input' => 'message', 'command' => '/role', 'output' => 'message', 'title' => '合約網格交易的最佳角色',
        //         'message' => "WHY CHOOSE US\nThe best role for contract grid trading\nAt Zorro Grid Trade, we're passionate about helping people trade with confidence. We believe that our platform is the best in the industry, thanks to our advanced features, intuitive interface, and exceptional customer support.",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => null,
        //         'button' => json_encode([
        //             ['title' => 'Learn More', 'val' => 'https://www.zorrogrid.com/about'],
        //         ]),
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '6', 'input' => 'message', 'command' => '/website', 'output' => 'message', 'title' => '網站連結',
        //         'message' => "*ZORRO* website link",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => null,
        //         'button' => json_encode([
        //             ['title' => 'Index', 'val' => 'https://www.zorrogrid.com/'],
        //             ['title' => 'About', 'val' => 'https://www.zorrogrid.com/about'],
        //             ['title' => 'Features', 'val' => 'https://www.zorrogrid.com/services-7'],
        //             ['title' => 'Bot', 'val' => 'https://www.zorrogrid.com/bot'],
        //             ['title' => 'Feedback', 'val' => 'https://www.zorrogrid.com/feedback'],
        //             ['title' => 'Plans & Pricing', 'val' => 'https://www.zorrogrid.com/general-4'],
        //         ]),
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '93', 'input' => 'message', 'command' => '/testphoto', 'output' => 'file', 'title' => '測試網址圖片',
        //         'message' => "",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => json_encode([
        //             ['type' => 'photo', 'val' => 'https://static.wixstatic.com/media/8dda40_0e2630176df24d18871ecc96079ff6a1~mv2.jpg/v1/fill/w_1078,h_1059,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/8dda40_0e2630176df24d18871ecc96079ff6a1~mv2.jpg'],
        //         ]),
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '94', 'input' => 'message', 'command' => '/testgif', 'output' => 'file', 'title' => '測試網址Gif圖片',
        //         'message' => "",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => json_encode([
        //             ['type' => 'gif', 'val' => 'https://sample-videos.com/gif/2.gif'],
        //         ]),
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '95', 'input' => 'message', 'command' => '/testvideo', 'output' => 'file', 'title' => '測試網址影片',
        //         'message' => "",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => json_encode([
        //             ['type' => 'video', 'val' => 'https://file-examples-com.github.io/uploads/2017/04/file_example_MP4_480_1_5MG.mp4'],
        //         ]),
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '96', 'input' => 'message', 'command' => '/testpdf', 'output' => 'file', 'title' => '測試網址文件',
        //         'message' => "",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => json_encode([
        //             ['type' => 'pdf', 'val' => 'https://ts-openai.ddiudiu.com/demo/sample.pdf'],
        //         ]),
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '97', 'input' => 'message', 'command' => '/testmp3', 'output' => 'file', 'title' => '測試網址音檔',
        //         'message' => "",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => json_encode([
        //             ['type' => 'mp3', 'val' => 'https://ts-openai.ddiudiu.com/demo/audio.mp3'],
        //         ]),
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '98', 'input' => 'message', 'command' => '/testfile', 'output' => 'file', 'title' => '測試網址檔案',
        //         'message' => "",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => json_encode([
        //             ['type' => 'file', 'val' => ''],
        //         ]),
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        //     [
        //         'id' => '99', 'input' => 'message', 'command' => '/help', 'output' => 'message', 'title' => '幫助',
        //         'message' => "I can help you use *ZORRO Channel*.\nIf you're new to the *ZORRO Channel*, please see the manual.\n\nYou can control me by sending these commands:\n\n*Info:*\n/trading - CONTRACT GRID TRADING...<<Learn More>>\n/data - REAL-TIME MARKET DATA...<<Learn More>>\n/tools - ADVANCED TRADING TOOLS...<<Learn More>>\n/role - The best role for contract grid trading...<<Learn More>>\n\n*System:*\n/website - ZORRO Website\n/help - Help command",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => null,
        //         'button' => null,
        //         'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        // ]);

        // DB::table('telegram_channel_cron')->truncate();
        // DB::table('telegram_channel_cron')->insert([
        //     [
        //         'id' => '1', 'cron_at' => '2022-04-05 17:30:00', 'channel_id' => 1, 'output' => 'file', 'title' => '排程測試網址圖片',
        //         'message' => "排程測試網址圖片",
        //         'poll' => null,
        //         'line' => null,
        //         'file' => json_encode([
        //             ['type' => 'photo', 'val' => 'https://static.wixstatic.com/media/8dda40_0e2630176df24d18871ecc96079ff6a1~mv2.jpg/v1/fill/w_1078,h_1059,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/8dda40_0e2630176df24d18871ecc96079ff6a1~mv2.jpg'],
        //         ]),
        //         'button' => null,
        //         'cron' => true, 'send' => false, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
        //     ],
        // ]);

        DB::table('telegram_drama')->truncate();
        DB::table('telegram_drama')->insert([
            ['id' => '1', 'trigger' => 'user', 'title' => '會員閒聊', 'actor_count' => '3', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'trigger' => 'time', 'title' => 'AI模擬會員討論', 'actor_count' => '3', 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
        ]);

        DB::table('telegram_drama_message')->truncate();
        DB::table('telegram_drama_message')->insert([
            ['id' => '1', 'drama_id' => 1, 'output' => 'message', 'title' => '按讚', 'message' => "👍", 'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '2', 'drama_id' => 1, 'output' => 'message', 'title' => '問候語', 'message' => "群組的活躍度真是令人驚訝！我有種這裡會是我能夠學習、分享和交流的好地方。", 'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '3', 'drama_id' => 1, 'output' => 'message', 'title' => '問候語', 'message' => "我對於這個群組的期待一點也不低於大家對我們的熱情。我迫不及待想要參與討論。", 'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '4', 'drama_id' => 1, 'output' => 'message', 'title' => '問候語', 'message' => "真是太棒了，我剛加入這個群組，準備開始一段有意義的互動之旅！", 'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '5', 'drama_id' => 1, 'output' => 'message', 'title' => '問候語', 'message' => "看著這麼多活躍的成員，我充滿了好奇和興奮。這會是一個很棒的經驗！", 'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '6', 'drama_id' => 1, 'output' => 'message', 'title' => '問候語', 'message' => "看到大家的熱情，我知道我來對地方了！我期待能夠貢獻一些內容。", 'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],
            ['id' => '7', 'drama_id' => 1, 'output' => 'message', 'title' => '問候語', 'message' => "這個群組的氛圍真的很鼓舞人心。我迫不及待地想參與其中，和大家一起學習和成長。", 'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date],

            ['id' => '8', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Hey, anyone here familiar with grid trading? I've been reading about it lately and wondering if anyone has tried it.",
                'actor' => '1', 'sort' => '1', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '9', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Grid trading? Yeah, I've heard a bit. It involves placing multiple buy and sell orders, right?",
                'actor' => '2', 'sort' => '2', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '10', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "That's the idea, You create a grid of orders at predetermined intervals, aiming to profit from price fluctuations.",
                'actor' => '3', 'sort' => '3', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '11', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Exactly, I've been doing some research, and it seems like a strategy worth exploring. But how do you set it up effectively?",
                'actor' => '1', 'sort' => '4', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '12', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Good question, I think the spacing between the orders and the size of the grid are crucial factors.",
                'actor' => '2', 'sort' => '5', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '13', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Hey, have you guys heard of https://www.zorrogrid.com/? It's a website that provides a step-by-step guide to grid trading and even has a calculator to help you optimize your grid parameters.",
                'actor' => '3', 'sort' => '6', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '14', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Thanks for the tip, I'll definitely check that out. So, is grid trading suitable for all market conditions?",
                'actor' => '1', 'sort' => '7', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '15', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Well, it seems like grid trading works best in ranging markets where prices move within a specific range. But it might not be as effective during strong trends.",
                'actor' => '2', 'sort' => '8', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '16', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Agreed, Risk management is also crucial with grid trading. You need to set stop-loss orders and manage your position sizes carefully.",
                'actor' => '3', 'sort' => '9', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '17', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Got it. I'll keep that in mind. I'm on the ZorroGrid website now. It looks pretty informative!",
                'actor' => '1', 'sort' => '10', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '18', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Great to hear, They have examples, case studies, and practical tips that can help you understand the strategy better.",
                'actor' => '3', 'sort' => '11', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '19', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "I'm intrigued too. do they talk about how to adjust the grid as market conditions change?",
                'actor' => '2', 'sort' => '12', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '20', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞詞',
                'message' => "Absolutely, They discuss adapting your grid strategy to different assets and market situations. Flexibility is key.",
                'actor' => '3', 'sort' => '13', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],
            ['id' => '21', 'drama_id' => 2, 'output' => 'message', 'title' => 'AI臺詞',
                'message' => "Thanks so much, I really appreciate you sharing this resource. I'm excited to dive deeper into grid trading and explore the possibilities.",
                'actor' => '1', 'sort' => '14', 'poll' => null, 'line' => null, 'file' => null, 'button' => null, 'status' => true, 'created_at' => $now_date, 'updated_at' => $now_date
            ],

        ]);
    }
}
