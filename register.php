<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Particle Background</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      overflow: hidden;
      background: #0f172a;
    }

    canvas {
      position: fixed;
      top: 0;
      left: 0;
      z-index: 0;
    }

    .login-container {
      position: relative;
      z-index: 1;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      padding: 40px;
      border-radius: 20px;
      width: 320px;
      box-shadow: 0 0 40px rgba(0, 255, 255, 0.2);
      text-align: center;
      color: white;
    }

    .login-box h2 {
      margin-bottom: 20px;
      font-weight: 600;
    }

    .input-group {
      margin-bottom: 15px;
      text-align: left;
    }

    .input-group label {
      font-size: 14px;
      margin-bottom: 5px;
      display: block;
    }

    .input-group input {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 10px;
      outline: none;
    }

    .login-box button {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 10px;
      background: #06b6d4;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-box button:hover {
      background: #0891b2;
    }
  </style>
</head>
<body>
<canvas id="particles"></canvas>
<?php
$alert = "";

if (isset($_POST['submit'])) {

    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    if ($username === "" || $password === "") {
        $alert = "Silahkan isi username dan password";
    } 
    elseif ($username === "fahri" && $password === "090909") {
        header("Location: hello.php");
        exit;
    } 
    else {
        $alert = "Login gagal";
    }
};
if (isset($_POST['regis'])){
    header("Location: login.php");
}
?>

<div class="login-container">
  <form class="login-box" action="" method="POST">
    <h2>Login</h2>
    <div class="input-group">
      <label>Username</label>
      <input type="text" placeholder="Masukkan username" name="username" />
      <p><?php echo $alert ?></p>
    </div>
    <div class="input-group">
      <label>Password</label>
      <input type="password" placeholder="Masukkan password" name="password"/>
      <p><?php echo $alert ?></p>
    </div>
    <button type="submit" value="PROSES" name="submit">Masuk</button>
    <button type="submit" value="REGIS" name="regis">Masuk</button>
  </form>
</div>

<script>
  const canvas = document.getElementById('particles');
  const ctx = canvas.getContext('2d');

  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;

  let particlesArray = [];
  let time = 0;
  const mouse = { x: null, y: null, radius: 150 };

  window.addEventListener('mousemove', function(event) {
    mouse.x = event.x;
    mouse.y = event.y;
  });

  class Particle {
    constructor(x, y, size, speedX, speedY) {
      this.baseX = x;
      this.baseY = y;
      this.x = x;
      this.y = y;
      this.size = size;
      this.speedX = speedX;
      this.speedY = speedY;
      this.angle = Math.random() * Math.PI * 2;
    }

    update() {
      this.angle += 0.02;

      // efek gelombang (wave motion)
      this.x = this.baseX + Math.sin(this.angle + time) * 20;
      this.y = this.baseY + Math.cos(this.angle + time) * 20;

      // interaksi mouse
      const dx = mouse.x - this.x;
      const dy = mouse.y - this.y;
      const distance = Math.sqrt(dx * dx + dy * dy);

      if (distance < mouse.radius) {
        this.x -= dx / 20;
        this.y -= dy / 20;
      }
    }

    draw() {
      ctx.fillStyle = 'rgba(0,255,255,0.8)';
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fill();
    }
  }

  function connectParticles() {
    for (let a = 0; a < particlesArray.length; a++) {
      for (let b = a; b < particlesArray.length; b++) {
        const dx = particlesArray[a].x - particlesArray[b].x;
        const dy = particlesArray[a].y - particlesArray[b].y;
        const distance = dx * dx + dy * dy;

        if (distance < 9000) {
          ctx.strokeStyle = 'rgba(0,255,255,0.1)';
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
          ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
          ctx.stroke();
        }
      }
    }
  }

  function init() {
    particlesArray = [];
    for (let i = 0; i < 220; i++) { // partikel lebih banyak
      let size = Math.random() * 2 + 1;
      let x = Math.random() * canvas.width;
      let y = Math.random() * canvas.height;
      particlesArray.push(new Particle(x, y, size, 0, 0));
    }
  }

  function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    time += 0.01;

    for (let i = 0; i < particlesArray.length; i++) {
      particlesArray[i].update();
      particlesArray[i].draw();
    }

    connectParticles();
    requestAnimationFrame(animate);
  }

  window.addEventListener('resize', function() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    init();
  });

  init();
  animate();
</script>

</body>
</html>
