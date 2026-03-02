<?php
$player_name = "Player 1";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Accelerating Bullet Hell</title>
    <style>
        body { background-color: #222; color: white; text-align: center; font-family: sans-serif; }
        canvas { background-color: #000; border: 2px solid #444; box-shadow: 0 0 20px #000; cursor: none; }
        #ui { margin-top: 10px; font-size: 1.2em; }
        .stat-box { display: inline-block; margin: 0 15px; padding: 5px 10px; background: #333; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>Bullet Hell: Accelerating Mode</h1>
    
    <div id="ui">
        <div class="stat-box">Score: <span id="scoreDisplay">0</span></div>
        <div class="stat-box" style="color: yellow;">Speed: <span id="speedDisplay">1.0x</span></div>
    </div>
    <br>
    
    <canvas id="gameCanvas" width="600" height="600"></canvas>
    
    <p>Use <strong>Arrow Keys</strong> to Move. Survive as long as you can!</p>

    <script>
        const canvas = document.getElementById('gameCanvas');
        const ctx = canvas.getContext('2d');
        const scoreEl = document.getElementById('scoreDisplay');
        const speedEl = document.getElementById('speedDisplay');

        // --- GAME VARIABLES ---
        let gameOver = false;
        let score = 0;
        let gameSpeed = 1.0;        // The master speed multiplier
        let difficultyRate = 0.0005; // How much speed increases per frame
        
        // Player Object
        const player = {
            x: canvas.width / 2,
            y: canvas.height - 100,
            size: 10,
            speed: 5,
            color: '#00f' 
        };

        // Inputs
        const keys = {};
        window.addEventListener('keydown', (e) => keys[e.key] = true);
        window.addEventListener('keyup', (e) => keys[e.key] = false);

        // Bullets Array
        const bullets = [];
        let frameCount = 0;

        function spawnBullet() {
            // NEW LOGIC: Base speed is lower (1 to 3), multiplied by gameSpeed
            const baseSpeedY = 1 + (Math.random() * 2); 
            
            const bullet = {
                x: Math.random() * canvas.width,
                y: -10, // Start slightly above screen
                size: 4 + (Math.random() * 2), // Varied sizes
                
                // Apply the multiplier here
                speedX: (Math.random() - 0.5) * 2 * gameSpeed, 
                speedY: baseSpeedY * gameSpeed,
                
                color: `hsl(${Math.random() * 60 + 300}, 100%, 50%)` // Random Purple/Pink colors
            };
            bullets.push(bullet);
        }

        function update() {
            if (gameOver) return;

            score++;
            frameCount++;
            
            // 1. INCREASE DIFFICULTY
            // Every frame, the game gets slightly faster
            gameSpeed += difficultyRate;

            // Update UI elements
            scoreEl.innerText = score;
            speedEl.innerText = gameSpeed.toFixed(2) + "x";

            // 2. Move Player
            // Player speed also increases slightly so you don't get outrun immediately
            let currentPlayerSpeed = player.speed + (gameSpeed * 0.5); 
            
            if (keys['ArrowUp'] && player.y > 0) player.y -= currentPlayerSpeed;
            if (keys['ArrowDown'] && player.y < canvas.height - player.size) player.y += currentPlayerSpeed;
            if (keys['ArrowLeft'] && player.x > 0) player.x -= currentPlayerSpeed;
            if (keys['ArrowRight'] && player.x < canvas.width - player.size) player.x += currentPlayerSpeed;

            // 3. Spawn Bullets 
            // Spawn rate gets faster as gameSpeed increases (minimum gap of 5 frames)
            let spawnRate = Math.max(5, Math.floor(60 / (gameSpeed * 2))); 
            if (frameCount % spawnRate === 0) {
                spawnBullet();
            }

            // 4. Move Bullets & Check Collision
            for (let i = 0; i < bullets.length; i++) {
                let b = bullets[i];
                b.x += b.speedX;
                b.y += b.speedY;

                // Collision Detection
                if (
                    player.x < b.x + b.size &&
                    player.x + player.size > b.x &&
                    player.y < b.y + b.size &&
                    player.y + player.size > b.y
                ) {
                    gameOver = true;
                    // Draw one last frame to show collision
                    draw(); 
                    setTimeout(() => {
                        alert("GAME OVER! \nFinal Score: " + score + "\nMax Speed: " + gameSpeed.toFixed(2) + "x");
                        location.reload(); 
                    }, 50);
                }
            }
            
            // Cleanup bullets that went off screen to save memory
            if (bullets.length > 200) {
                if (bullets[0].y > canvas.height) bullets.shift();
            }
        }

        function draw() {
            // Clear Screen with trail effect
            ctx.fillStyle = 'rgba(0, 0, 0, 0.2)'; 
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // Draw Player
            ctx.fillStyle = player.color;
            ctx.shadowBlur = 10;
            ctx.shadowColor = player.color;
            ctx.fillRect(player.x, player.y, player.size, player.size);
            ctx.shadowBlur = 0; // Reset shadow for other objects

            // Draw Bullets
            for (let i = 0; i < bullets.length; i++) {
                let b = bullets[i];
                ctx.fillStyle = b.color;
                ctx.beginPath();
                ctx.arc(b.x, b.y, b.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function gameLoop() {
            if (!gameOver) {
                update();
                draw();
                requestAnimationFrame(gameLoop);
            }
        }

        // Start
        gameLoop();

    </script>
</body>
</html>