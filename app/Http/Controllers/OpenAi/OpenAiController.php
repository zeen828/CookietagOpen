<?php

namespace App\Http\Controllers\OpenAi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// OpenAi
use OpenAI\Laravel\Facades\OpenAI;

class OpenAiController extends Controller
{
    /**
     * openai-php/laravel 提供的方法包括：
     * OpenAI::completions()->create(): 调用 OpenAI 的文本自动补全 API，生成自动补全文本。
     * OpenAI::davinciCompletion()->create(): 调用 OpenAI 的 Davinci 模型的文本自动补全 API，生成自动补全文本。
     * OpenAI::search()->create(): 调用 OpenAI 的文本搜索 API，查询相关的文本信息。
     * OpenAI::davinciSearch()->create(): 调用 OpenAI 的 Davinci 模型的文本搜索 API，查询相关的文本信息。
     * OpenAI::classification()->create(): 调用 OpenAI 的文本分类 API，对给定的文本进行分类。
     * OpenAI::davinciClassification()->create(): 调用 OpenAI 的 Davinci 模型的文本分类 API，对给定的文本进行分类。
     * OpenAI::answer()->create(): 调用 OpenAI 的文本问答 API，生成对于问题的回答。
     * OpenAI::davinciAnswer()->create(): 调用 OpenAI 的 Davinci 模型的文本问答 API，生成对于问题的回答。
     * OpenAI::images()->create(): 调用 OpenAI 的图像生成 API，生成指定的图像。
     * OpenAI::translate(): 调用 OpenAI 的翻译 API，翻译输入文本。
     * OpenAI::summarize(): 调用 OpenAI 的文本摘要 API，生成对输入文本的摘要。
     * OpenAI::intent(): 调用 OpenAI 的意图识别 API，识别输入文本的意图。
     * OpenAI::davinci(): 指定默认的模型为 Davinci 模型。
     * OpenAI::curie(): 指定默认的模型为 Curie 模型。
     * OpenAI::babbage(): 指定默认的模型为 Babbage 模型。
     * OpenAI::setDefaultModel($model): 设置默认的模型。
     * OpenAI::getDefaultModel(): 获取当前默认的模型。
     * OpenAI::setApiKey($apiKey): 设置 OpenAI 的 API 密钥。
     * OpenAI::files()->create(): 调用 OpenAI 的文件上传 API，上传文件至 OpenAI 服务器。
     */

    public function ChatGPT(Request $request)
    {
        // exit();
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
            'prompt' => 'A true international female star is dancing hot in her own backyard. She has long hair, brown eyes, a small mouth, and phoenix eyes, 4K',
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

        公司網站，內容有於我

        website, ABOUT US, OUR SERVICE, OUR WORK, ORIGIN
    }
}
