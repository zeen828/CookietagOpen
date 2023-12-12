@extends('vue.CryptoCoin.html.layout')

@section('title', $title)

@section('container')
    <!-- Header Start -->
    <div class="container-fluid hero-header bg-light py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 mb-3 animated slideInDown">Roadmap</h1>
                    <nav aria-label="breadcrumb animated slideInDown">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Roadmap</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 animated fadeIn">
                    <img class="img-fluid animated pulse infinite" style="animation-duration: 3s;" src="/CryptoCoin/img/hero-2.png"
                        alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Roadmap Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h1 class="display-6">Roadmap</h1>
                <p class="text-primary fs-5 mb-5">We Translate Your Dream Into Reality</p>
            </div>
            <div class="owl-carousel roadmap-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-09</h5>
                    <span>號招傻子五萬入群</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-09</h5>
                    <span>市場惡鬥</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-09</h5>
                    <span>團隊之亂(一)</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-09</h5>
                    <span>屎哥單之亂</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-10</h5>
                    <span>搞笑大會</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-11</h5>
                    <span>團隊之亂(二)</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-11</h5>
                    <span>傻人特工</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-12</h5>
                    <span>傻人選舉</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-12</h5>
                    <span>團隊之亂(三)</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2023-12</h5>
                    <span>傻人尾牙</span>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-point"><span></span></div>
                    <h5>2024</h5>
                    <span>給傻人更美好的未來</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Roadmap End -->
@endsection

@section('footer-javascript')
        <script language="javascript">
            $(function() {
                console.log('目前 jQuery 版本：' + $().jquery);
            });
            const { createApp, ref } = Vue;
            createApp({
                setup() {
                    const message = ref('Hello vue!');
                    return {
                    message
                    }
                }
            }).mount('#app')
        </script>
@endsection
