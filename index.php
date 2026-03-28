<?php
session_start();
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMW – Legend on Wheels</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>

<body>

  <!-- HOME PAGE -->
  <div id="home" class="page active">
    <div class="home-bg">
      <div class="home-bg-left"></div>
      <div class="home-bg-right">
        <img src="assets/figma ki M5.jpeg" alt="BMW"
          onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
      </div>
    </div>

    <nav class="navbar">
      <ul class="nav-links">
        <li><a onclick="showPage('home')">CAR DETAILS</a></li>
      </ul>

      <ul class="nav-links">
        <li><a href="#">PRICING</a></li>
        <li><a onclick="showPage('home')" style="color:#fff">HOME</a></li>
        <li><a href="#">PERFORMANCE</a></li>

        <?php if (isset($_SESSION['user'])): ?>
          <li style="color:#fff; font-weight:500;">
            👋
            <?php echo $_SESSION['user']; ?>
          </li>
          <li>
            <a href="logout.php">Logout</a>
          </li>
        <?php else: ?>
          <li>
            <a onclick="showPage('login')">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>

    <div class="home-content">
      <h1 class="home-title">LEGEND ON WHEELS 617<br />REASONS TO LOOK BACK!</h1>
      <a class="btn-get-started" onclick="showPage('signup', 'from-home')">Get Started</a>
    </div>
  </div>

  <!-- LOGIN PAGE -->
  <div id="login" class="page">
    <div class="login-container">
      <form action="login.php" method="POST">
        <div class="login-form-side">
          <h2 class="form-title">Login</h2>
          <div class="input-group">
            <input type="email" name="email" id="login-email" placeholder="Email" />
            <span class="error"><?php echo $name_error ?? ''; ?></span>
            <span class="input-icon">✉</span>
          </div>
          <div class="input-group">
            <input type="password" name="password" id="login-password" placeholder="Password" />
            <span class="error"><?php echo $password_error ?? ''; ?></span>
            <span class="input-icon">🔒</span>
          </div>
          <button type="submit" class="btn-form">Login</button>
          <p class="switch-text">
            Do not have an account?
            <a onclick="showPage('signup', 'from-login')">Signup</a>
          </p>
        </div>
      </form>
      <div class="login-img-side">
        <img src="assets/black red M5.jfif" alt="BMW"
          onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
        <div class="img-fallback" style="display:none">BMW M4</div>
      </div>

    </div>
  </div>

  <!-- SIGNUP PAGE -->
  <div id="signup" class="page">
    <div class="signup-container">

      <div class="signup-img-side">
        <img src="./assets/black red M5.jfif" alt="BMW"
          onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
        <div class="img-fallback" style="display:none">BMW M4</div>
      </div>
      <form action="signup.php" method="POST">
        <div class="signup-form-side">
          <h2 class="form-title">Signup</h2>
          <div class="input-group">
            <input type="text" name="name" placeholder="Name">
            <span class="error"><?php echo $name_error ?? ''; ?></span>
            <span class="input-icon">👤</span>
          </div>
          <div class="input-group">
            <input type="email" name="email" placeholder="Email">
            <span class="error"><?php echo $email_error ?? ''; ?></span>
            <span class="input-icon">✉</span>
          </div>
          <div class="input-group">
            <input type="password" name="password" placeholder="Password">
            <span class="error"><?php echo $password_error ?? ''; ?></span>
            <span class="input-icon">🔒</span>
          </div>
          <div class="input-group">
            <input type="password" name="confirm_password" id="signup-confirm-password"
              placeholder="Confirm Password" />
          </div>
          <button type="submit" class="btn-form">Signup</button>
          <p class="switch-text">
            Already have an account?
            <a onclick="showPage('login', 'from-signup')">Login</a>
          </p>
        </div>
      </form>
    </div>
  </div>

  <script src="app.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <script>
    let currentPage = "home";

    function showPage(pageId, direction) {
      if (currentPage === pageId) return;

      const currentEl = document.getElementById(currentPage);
      const nextEl = document.getElementById(pageId);

      if (!currentEl || !nextEl) return;

      currentEl.classList.remove("active");
      nextEl.classList.remove("from-home", "from-login", "from-signup");

      if (direction) nextEl.classList.add(direction);

      requestAnimationFrame(() => {
        nextEl.classList.add("active");
        currentPage = pageId;
      });
    }

    window.onload = function () {
      let msg = localStorage.getItem("toast");
      let page = localStorage.getItem("page");

      if (msg) {
        toastr.success(msg);
        localStorage.removeItem("toast");
      }

      if (page) {
        showPage(page);
        localStorage.removeItem("page");
      }
    };
  </script>
</body>

</html>