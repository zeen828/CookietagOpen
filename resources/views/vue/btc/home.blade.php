@extends('vue.html.layout')

@section('title', $title)

@section('container')
            <!-- 工作區 -->
            <div class="row">
                <!-- 麵包屑 -->
                <div class="col-12 order-2 order-sm-1">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">加密貨幣</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="#">首頁</a></li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 order-2 row">
                    <div class="col-2">
                    </div>
                    <div class="col-8">
                        <div id="app">{{ $message }}</div>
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
            const { createApp, ref } = Vue
                createApp({
                setup() {
                    const message = ref('Hello vue!')
                    return {
                    message
                    }
                }
                }).mount('#app')
        </script>
@endsection
