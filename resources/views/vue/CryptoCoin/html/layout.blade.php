<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>CryptoCoin - Free Cryptocurrency Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="/CryptoCoin/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="/CryptoCoin/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/CryptoCoin/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="/CryptoCoin/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="/CryptoCoin/css/style.css" rel="stylesheet">
@yield('head-style')
</head>

<body>

@include('vue.CryptoCoin.html.header')

@yield('container')

@include('vue.CryptoCoin.html.footer')

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/CryptoCoin/lib/wow/wow.min.js"></script>
    <script src="/CryptoCoin/lib/easing/easing.min.js"></script>
    <script src="/CryptoCoin/lib/waypoints/waypoints.min.js"></script>
    <script src="/CryptoCoin/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="/CryptoCoin/lib/counterup/counterup.min.js"></script>

    <!-- Template Javascript -->
    <script src="/CryptoCoin/js/main.js"></script>
@yield('footer-javascript')

</body>

</html>