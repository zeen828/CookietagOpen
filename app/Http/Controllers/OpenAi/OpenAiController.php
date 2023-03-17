<?php

namespace App\Http\Controllers\OpenAi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// OpenAi
use OpenAI\Laravel\Facades\OpenAI;

class OpenAiController extends Controller
{
    public function ChatGPT(Request $request)
    {
        exit();
        $result = OpenAI::completions()->create([
            'model' => 'text-davinci-003',
            'prompt' => '用正體中文回應我:PHP is',
            'stop' => ['Human:', 'AI:'],

            //     "model": "text-davinci-003",
            //     "prompt": "用正體中文回應我:$r->text",
            //     "temperature": 0.9,
            //     "max_tokens": 150,
            //     "top_p": 1,
            //     "frequency_penalty": 0.0,
            //     "presence_penalty": 0.6,
            //     "stop": [" Human:", " AI:"]
        ]);
        $data = $result;

        // $data = ['ChatGPT'];

        return response()->json($data);
    }

    public function Image(Request $request)
    {
        exit();
        $response = OpenAI::images()->create([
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
        
        $response->created; // 1589478378
        
        foreach ($response->data as $data) {
            $data->url; // 'https://oaidalleapiprodscus.blob.core.windows.net/private/...'
            $data->b64_json; // null
        }
        
        $data = $response->toArray();

        // $data = ['ChatGPT'];

        return response()->json($data);
    }
}
