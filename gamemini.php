<!DOCTYPE html>
<html lang="vi">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Game Kaido</title>
    <link rel="icon" href="image/kaidoLogomini.png">
    <link rel="stylesheet" href="css/GameCss.css">
    <style>
        .game {
            width: 100%;
            height: 400px;
            position: relative;
            overflow: hidden;
        }
        /* Mặt đất */
        .ground {
            width: 100%;
            height: 100px;
            background: #444;
            position: absolute;
            bottom: 0;
        }
        /* Nhân vật */
        .player {
            width: 140px;
            height: 70px;
            position: absolute;
            bottom: 100px;
            left: 100px;
            background-image: url("image/KaidoGame.png");
            background-size: cover;
            background-position: center;
        }
        /* Chướng ngại vật */
        .tree {
            width: 30px;
            height: 140px;
            position: absolute;
            bottom: 100px;
            right: -100px;
            background-image: url("image/chuongvat.png");
            background-size: cover;
            background-position: center;
        }
        #jumpBtn {
            position: fixed;
            bottom: 30px;
            right: 80px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: none;
            font-size: 25px;
            font-weight: bold;
            background: orange;
            color: white;
            touch-action: manipulation; /* Chống delay chạm trên mobile */
            user-select: none;
            &:hover {
                background: linear-gradient(to right, #000000, #808080);
            }
        }

        #fastDownBtn {
    position: fixed;
    bottom: 30px;
    left: 80px;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: none;
    font-size: 25px;
    font-weight: bold;
    background: orange;
    color: white;
    touch-action: manipulation;
    user-select: none;
    &:hover {
                background: linear-gradient(to right, #000000, #808080);
            }
}
        /* Màn hình chờ bắt đầu / thua cuộc */
        .startScreen, .gameOverScreen {
            position: absolute;
            margin:50px;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            z-index: 20;
            text-align: center;
            color: white;
            font-size: 30px;
            margin-top: 10px;
        }
        .startScreen button, .gameOverScreen button {
            padding: 14px 34px;
            font-size: 22px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            background: orange;
            color: white;
            cursor: pointer;
            margin-bottom: -40px;
            &:hover {
                background: linear-gradient(
            90deg,
            red,
            orange,
            yellow
    );
            }
        }
        .gameOverScreen p {
            color: white;
            font-size: 20px;
            padding: 0 20px;
        }
    </style>
<link rel="stylesheet" href="css/glassy.css">
<script src="js/glassy-theme.js"></script>
</head>
<body class="glassy-page">
<?php $glassyBase = ''; require __DIR__ . '/layout/glassy-sidebar.php'; ?>
<div id="glassy-content" class="glassy-content" tabindex="-1">
    <!--TRANG LOADING-->
    <div id="loading">
        <img src="image/imgload.png">
        <p>Đang tải, gần xong rồi!!<span id="dots">.</span></p>
    </div>


    <div class="tittle">XE TẢI BAY</div>
    <div class="tittle" id="score">Điểm: 0</div>
<div class="back">
    <a href="index.php">Quay lại tổng quan</a>
</div>
    <div class="game" id="gameArea">
        <div class="player" id="player"></div>
        <div class="tree" id="tree"></div>
        <div class="ground"></div>
 
        <div class="startScreen" id="startScreen">
            <button id="startBtn">CHƠI</button>
            <p>Nhấn nút bay hoặc nhấn phím SPACE trên bàn phím<br>Nhấn nút xuống để cho xe xuống nhanh.</p>
        </div>
 
        <div class="gameOverScreen" id="gameOverScreen" style="display:none;">
            <p><b>BẠN ĐÃ BỊ TAI NẠN</b> :((((<br>Nhấn Chơi lại để làm lại.<br>Nhấn Quay lại trang chủ giới thiệu Kaido để quay lại mục Trang chủ</p>
            <p id="finalScore">Thành tựu đạt được: 0 <br>
            Khoe bạn bè người thân nào !!!</p>
            <button id="restartBtn">CHƠI LẠI</button>
        </div>
    </div>
    <button id="jumpBtn">BAY</button>
    <button id="fastDownBtn">XUỐNG</button>
 
    <script>
        const gameArea = document.getElementById("gameArea");
        const player = document.getElementById("player");
        const tree = document.getElementById("tree");
        const scoreEl = document.getElementById("score");
        const startScreen = document.getElementById("startScreen");
        const gameOverScreen = document.getElementById("gameOverScreen");
        const finalScoreEl = document.getElementById("finalScore");
        const startBtn = document.getElementById("startBtn");
        const restartBtn = document.getElementById("restartBtn");
        const jumpBtn = document.getElementById("jumpBtn");
        const fastDownBtn = document.getElementById("fastDownBtn");
        const GROUND = 100;
        const PLAYER_LEFT = 100;
        const PLAYER_WIDTH = 140;
        const TREE_WIDTH = 30;
        const TREE_HEIGHT = 140;
        const OBSTACLE_TOP = GROUND + TREE_HEIGHT;
        const GRAVITY = -2100;
        const JUMP_VELOCITY = 1050;
        const MAX_SPEED = 2500;
        let started = false;
        let gameOver = false;
        let playerBottom = GROUND;
        let velocity = 0;
        let isJumping = false;
        let treeRight = -100;
        let speed = 600;
        let score = 0;
        let scoreCounted = false;
        let lastTime = null;
        function resetGameState() {
            playerBottom = GROUND;
            velocity = 0;
            isJumping = false;
            treeRight = -100;
            speed = 600;
            score = 0;
            scoreCounted = false;
            lastTime = null;
            scoreEl.innerHTML = "Điểm: 0";
            player.style.bottom = GROUND + "px";
            tree.style.right = treeRight + "px";
        }
        function jump() {
            if (!started || gameOver) return;
            if (!isJumping) {
                isJumping = true;
                velocity = JUMP_VELOCITY;
            }
        }
        function fastDown() {
    if (!started || gameOver) return;
    if (isJumping) {
        playerBottom = GROUND;
        velocity = 0;
        isJumping = false;
        player.style.bottom = GROUND + "px";
    }
}
        function loop(timestamp) {
            if (!started || gameOver) return;
            if (lastTime === null) lastTime = timestamp;
            const dt = Math.min((timestamp - lastTime) / 1000, 0.05);
            lastTime = timestamp;
            if (isJumping) {
                velocity += GRAVITY * dt;
                playerBottom += velocity * dt;
                if (playerBottom <= GROUND) {
                    playerBottom = GROUND;
                    velocity = 0;
                    isJumping = false;
                }
                player.style.bottom = playerBottom + "px";
            }
            const gameWidth = gameArea.clientWidth;
            treeRight += speed * dt;
            if (treeRight > gameWidth + TREE_WIDTH) {
                treeRight = -100;
                scoreCounted = false;
            }
            tree.style.right = treeRight + "px";
            const treeLeft = gameWidth - treeRight - TREE_WIDTH;
            const treeRightEdge = gameWidth - treeRight;
            const playerRightEdge = PLAYER_LEFT + PLAYER_WIDTH;
            const horizontalOverlap = treeRightEdge > PLAYER_LEFT && treeLeft < playerRightEdge;
            const clearedVertically = playerBottom >= OBSTACLE_TOP;
            if (horizontalOverlap && !clearedVertically) {
                endGame();
                return;
            }
            if (!scoreCounted && treeRightEdge < PLAYER_LEFT) {
                score += 10;
                scoreEl.innerHTML = "Điểm: " + score;
                scoreCounted = true;
                speed = Math.min(speed + 25, MAX_SPEED);
            }
            requestAnimationFrame(loop);
        }
        function startGame() {
            resetGameState();
            started = true;
            gameOver = false;
            startScreen.style.display = "none";
            gameOverScreen.style.display = "none";
            requestAnimationFrame(loop);
        }
        function endGame() {
            gameOver = true;
            started = false;
            gameOverScreen.style.display = "flex";
            finalScoreEl.innerHTML = "Thành tựu đạt được: " + score;
        }
        startBtn.addEventListener("click", startGame);
        restartBtn.addEventListener("click", startGame);
        document.addEventListener("keydown", function (e) {
            if (e.code === "Space") {
                e.preventDefault();
                jump();
            }
            if (e.code === "ArrowDown") {
                e.preventDefault();
                fastDown();
            }
        });
        function handleJumpInput(e) {
            e.preventDefault();
            jump();
        }
        jumpBtn.addEventListener("touchstart", handleJumpInput, { passive: false });
        jumpBtn.addEventListener("click", jump);
        function handleFastDownInput(e) {
        e.preventDefault();
        fastDown();
        }
        fastDownBtn.addEventListener("touchstart", handleFastDownInput, { passive: false });
        fastDownBtn.addEventListener("click", fastDown);
        resetGameState();
    </script>
<script>
window.addEventListener("load", function() {
    const loading = document.getElementById("loading");
    loading.style.opacity = "0";
    setTimeout(function() {
        loading.style.display = "none";
    }, 500);
});
</script>
</div>
</body>
</html>