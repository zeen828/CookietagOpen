<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mega Man X Clone</title>
    <!-- 添加 Phaser.js CDN 链接 -->
    <script src="https://cdn.jsdelivr.net/npm/phaser@3.60.0/dist/phaser.min.js"></script>
    <!-- 添加自定义游戏的JS -->
    <script src="{{ asset('js/games/rockman.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('css/games/rockman.css') }}">
</head>
<body>
    <div id="game-container">
        <!-- 这里是游戏画布 -->
        <canvas id="gameCanvas"></canvas>
    </div>
</body>
</html>
