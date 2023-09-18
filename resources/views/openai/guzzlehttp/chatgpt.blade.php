@extends('openai.html.layout')

@section('title', $title)

@section('container')
            <!-- 工作區 -->
            <div class="row">
                <!-- 麵包屑 -->
                <div class="col-12 order-2 order-sm-1">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Open Ai</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="#">Guzzlehttp</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="#">ChatGPT</a></li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 order-2 row">
                    <div class="col-2">
                    </div>
                    <div class="col-8">
                        @isset($ai)
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">ID：{{ $ai['id'] }}</li>
                            <li class="list-group-item">Object：{{ $ai['object'] }}</li>
                            <li class="list-group-item">Created：{{ $ai['created'] }}</li>
                            <li class="list-group-item">Model：{{ $ai['model'] }}</li>
                            @if (isset($ai['choices']) && count($ai['choices']) >= 1)
                                @foreach ($ai['choices'] as $key=>$choice)
                                    <li class="list-group-item">Choice-text：{{ $choice['text'] }}</li>
                                    <li class="list-group-item">Choice-index：{{ $choice['index'] }}</li>
                                    <li class="list-group-item">Choice-logprobs：{{ $choice['logprobs'] }}</li>
                                    <li class="list-group-item">Choice-finish_reason：{{ $choice['finish_reason'] }}</li>
                                @endforeach
                            @endif
                        </ul>
                        @endisset
                    </div>
                    <div class="col-2">
                    </div>
                </div>
            </div>
@endsection

@section('footer-javascript')
        <script language="javascript">
            $(function() {
                console.log('目前 jQuery 版本：' + $().jquery);
            });
        </script>
@endsection
