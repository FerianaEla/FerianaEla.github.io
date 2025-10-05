<?php
session_start();

if (isset($_SESSION['login'])) {
  header("Location: index.php");
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  if ($username === 'admin' && $password === 'admin123') {
    $_SESSION['login'] = 'admin';
    header("Location: index.php");
    exit;
  } else {
    $error = 'Username atau password salah!';
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Sistem Pemasukan Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      overflow: hidden;
    }

    /* Background image */
    body {
      background: url('images/background.jpeg') no-repeat center center fixed;
      background-size: cover;
      position: relative;
      font-family: Arial, sans-serif;
    }

    /* Partikel efek */
    #particles-js {
      position: absolute;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    /* Kotak login */
    .login-container {
      position: relative;
      z-index: 1;
      max-width: 400px;
      margin: 100px auto;
      padding: 30px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }

    .login-title {
      text-align: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #007bff;
      padding-bottom: 10px;
      font-weight: bold;
    }

    @keyframes bounce-title {
      0%   { transform: translateY(0);}
      20%  { transform: translateY(-20px);}
      40%  { transform: translateY(0);}
      60%  { transform: translateY(-10px);}
      80%  { transform: translateY(0);}
      100% { transform: translateY(0);}
    }
    .bounce-title {
      display: inline-block;
      animation: bounce-title 2s infinite;
    }
    .bounce-title:hover {
      animation: bounce-title 1.2s;
    }

    @keyframes marquee {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }
  </style>
</head>
<body>

<!-- Partikel -->
<div id="particles-js"></div>

<!-- Form login -->
<div class="login-container">
  <h3 class="login-title">
    <span class="bounce-title">Login Admin</span><br>
    <span class="subtitle">ATK Inventory</span>
  </h3>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form action="" method="post">
    <div class="mb-3">
      <label for="username" class="form-label">Username</label>
      <input type="text" name="username" class="form-control" required autofocus>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>
</div>

<!-- Script CDN particles.js -->
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
particlesJS("particles-js", {
  particles: {
    number: { value: 100, density: { enable: true, value_area: 800 } },
    color: { value: "#2196f3" }, // Biru
    shape: { type: "circle" },
    opacity: { value: 0.8, random: false },
    size: { value: 4, random: true },
    line_linked: {
      enable: true,
      distance: 120,
      color: "#2196f3", // Biru juga untuk garis
      opacity: 0.5,
      width: 1.5
    },
    move: {
      enable: true,
      speed: 3,
      direction: "none",
      out_mode: "out"
    }
  },
  interactivity: {
    events: {
      onhover: { enable: true, mode: "grab" },
      onclick: { enable: true, mode: "push" }
    },
    modes: {
      grab: { distance: 200, line_linked: { opacity: 0.7 } },
      push: { particles_nb: 4 }
    }
  },
  retina_detect: true
});
</script>

</body>
</html>
