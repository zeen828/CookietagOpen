# OpenAi Admin

## 核心算體
Laravel 10
Laravel-Admin 1.*
openai-php/laravel

## Laravel Admin 操作

<details>
<summary>Admin Controller：</summary>
<pre><code>

```bash
```

```php
```

</code></pre>
</details>

## OpenAI 函式庫

<details>
<summary>openai-php/laravel 提供的方法包括：</summary>
<pre><code>

1. OpenAI::completions()->create():
    调用 OpenAI 的文本自动补全 API，生成自动补全文本。
2. OpenAI::davinciCompletion()->create():
    调用 OpenAI 的 Davinci 模型的文本自动补全 API，生成自动补全文本。
3. OpenAI::search()->create():
    调用 OpenAI 的文本搜索 API，查询相关的文本信息。
4. OpenAI::davinciSearch()->create():
    调用 OpenAI 的 Davinci 模型的文本搜索 API，查询相关的文本信息。
5. OpenAI::classification()->create():
    调用 OpenAI 的文本分类 API，对给定的文本进行分类。
6. OpenAI::davinciClassification()->create():
    调用 OpenAI 的 Davinci 模型的文本分类 API，对给定的文本进行分类。
7. OpenAI::answer()->create():
    调用 OpenAI 的文本问答 API，生成对于问题的回答。
8. OpenAI::davinciAnswer()->create():
    调用 OpenAI 的 Davinci 模型的文本问答 API，生成对于问题的回答。
9. OpenAI::images()->create():
    调用 OpenAI 的图像生成 API，生成指定的图像。
10. OpenAI::translate():
    调用 OpenAI 的翻译 API，翻译输入文本。
11. OpenAI::summarize():
    调用 OpenAI 的文本摘要 API，生成对输入文本的摘要。
12. OpenAI::intent():
    调用 OpenAI 的意图识别 API，识别输入文本的意图。
13. OpenAI::davinci():
    指定默认的模型为 Davinci 模型。
14. OpenAI::curie():
    指定默认的模型为 Curie 模型。
15. OpenAI::babbage():
    指定默认的模型为 Babbage 模型。
16. OpenAI::setDefaultModel($model):
    设置默认的模型。
17. OpenAI::getDefaultModel():
    获取当前默认的模型。
18. OpenAI::setApiKey($apiKey):
    设置 OpenAI 的 API 密钥。
19. OpenAI::files()->create():
    调用 OpenAI 的文件上传 API，上传文件至 OpenAI 服务器。

</code></pre>
</details>

### Completions範例

<details>
<summary>OpenAI::completions()->create():</summary>
<pre><code>

```php

```

</code></pre>
</details>

### Images範例

<details>
<summary>OpenAI::images()->create():</summary>
<pre><code>

```php

```

</code></pre>
</details>
