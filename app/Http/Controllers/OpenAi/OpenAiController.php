<?php

namespace App\Http\Controllers\OpenAi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Lib
use App\Libraries\OpenAi\OpenAICustom;
// openai-php/laravel
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Completions\CreateResponse;

class OpenAiController extends Controller
{
    public function ListView(Request $request)
    {
        $data = [];
        $data['title'] = 'Open Ai List';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        return view('openai.list', $data);
        // return view('openai.list', compact('data'));
    }

    public function Guzzle_ChatGPT(Request $request, OpenAICustom $openAI)
    {
        $data = [];
        $data['title'] = 'Open Ai [guzzlehttp/guzzle > ChatGPT]';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        if ($data['code'] == 'ai') {
            $data['ai'] = $openAI->generateText("Translate the following English text to French: 'Hello World'");
            // $data['ai'] = $response;
            // var_dump($response);
        }

        return view('openai.guzzlehttp.chatgpt', $data);
    }

    public function ChatGPT(Request $request)
    {
        $data = [];
        $data['title'] = 'Open Ai [openai-php/laravel > ChatGPT]';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        if ($data['code'] == 'ai') {
            $data['ai'] = OpenAI::completions()->create([
                'model' => 'text-davinci-003',
                // 'prompt' => 'PHP is',
                // 提供我一小則推薦網格交易的資訊
                // 'prompt' => 'Give me a small piece of recommended grid trading information',
                // 提供我一些網格交易的知識
                'prompt' => 'Give me some knowledge of grid trading',
            ]);
            // $data['ai'] = $result;
            // var_dump($result);
        }

        return view('openai.openai-php.chatgpt', $data);
    }

    public function Image(Request $request)
    {
        $data = [];
        $data['title'] = 'Open Ai [openai-php/laravel > ChatGPT]';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        if ($data['code'] == 'ai') {
            $data['ai'] = OpenAI::images()->create([
                // 'prompt' => 'A cute baby sea otter',
                // 'prompt' => 'blonde hair, blue eyes, white little boy, wearing a white shirt and blue shorts, black sandals, sitting at the dining table having breakfast, looking upwards with a curious expression, by studio Ghibli',
                // 'prompt' => 'most beautifull girl in beach dress, shot on Kodak Gold 200 ',
                // 'prompt' => 'Blonde hair, blue eyes, long hair to the hips, beautiful European girl, photographed with a sony a77 camera, beach photo',
                // 'prompt' => 'A true international female star is dancing hot in her own backyard. She has long hair, brown eyes, a small mouth, and phoenix eyes, 4K',
                'prompt' => 'Delicate Jewish Female Athlete in street style photos. : 18 year old with gold short hair Silver-eyed. : height 160 cm weight 54 kg. : realistic photo, 4k full body, the camera settings are ISO 200 f/8 1/250s',
                // 'n' => 1,
                // 'size' => '256x256',
                'response_format' => 'url',
            ]);
            // $data['ai'] = $response;
            // var_dump($response);
        }

        return view('openai.openai-php.image', $data);
    }
}
