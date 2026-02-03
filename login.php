<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // 🔹 Admin Check First
    if($phone === "9999999999" && $password === "admin@123"){
        // Set admin session
        $_SESSION['user_id'] = 0; // you can keep 0 for admin
        $_SESSION['fullname'] = "Admin";
        $_SESSION['phone'] = $phone;
        $_SESSION['is_admin'] = 1;

        header("Location: admin/admin_dashboard.php");
        exit;
    }

    // 🔹 Normal user login
    $sql = "SELECT * FROM users WHERE phone = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // SAME TO SAME PASSWORD CHECK
        if ($password === $user['password']) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['phone'] = $user['phone'];
            $_SESSION['is_admin'] = 0; // normal user

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid Password";
        }
    } else {
        $error = "Phone number not registered";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        primary: '#020617',
        secondary: '#0f172a',
        accent: '#38bdf8',
        glow: '#22d3ee'
      }
    }
  }
}
</script>

<style>
.fade {
  opacity: 0;
  transform: translateY(40px);
  transition: all 1s ease-in-out;
}
.fade.show {
  opacity: 1;
  transform: translateY(0);
}
.input-focus:focus {
  outline: none;
  border-color: #38bdf8;
  box-shadow: 0 0 10px rgba(56,189,248,0.4);
}
.btn-glow:hover {
  box-shadow: 0 0 15px rgba(56,189,248,0.8);
  transform: translateY(-2px);
  transition: 0.3s;
}
.password-toggle {
  cursor: pointer;
  width: 24px;
  height: 24px;
  color: white;
}
</style>
</head>

<body class="bg-primary text-gray-200 scroll-smooth">

<!-- NAVBAR (SAME) -->
<nav class="fixed top-0 w-full z-50 bg-primary/90 backdrop-blur border-b border-gray-800">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-accent">🏦 BMS</h1>
    <div class="space-x-6">
      <a href="index.php" class="hover:text-accent">Home</a>
      <a href="register.php" class="hover:text-accent">Open Account</a>
    </div>
  </div>
</nav>

<!-- LOGIN -->
<section class="min-h-screen flex items-center justify-center pt-24">
  <div class="fade w-full max-w-lg bg-secondary/90 rounded-3xl shadow-2xl border border-gray-800 p-10">

    <h2 class="text-4xl font-bold text-center text-accent mb-4">Welcome Back</h2>

    <?php if($error): ?>
      <div class="bg-red-500/20 border border-red-500 text-red-300 p-3 rounded-xl mb-4 text-center">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <!-- 🔥 ACTION FIXED -->
    <form method="POST" class="space-y-6">

      <div class="relative">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-accent">📞</span>
        <input type="tel" name="phone" placeholder="Phone Number" required
          class="w-full bg-primary/20 rounded-xl px-12 py-4 border border-gray-700 input-focus">
      </div>

      <div class="relative">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-accent">🔒</span>
        <input type="password" id="password" name="password" placeholder="Password" required
          class="w-full bg-primary/20 rounded-xl px-12 py-4 border border-gray-700 input-focus pr-12">
        <span onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 password-toggle">👁️</span>
      </div>

      <button type="submit" class="w-full bg-accent text-black py-3 rounded-xl font-semibold btn-glow">
        🔑 Login
      </button>

    </form>

  </div>
</section>

<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('show');
    else entry.target.classList.remove('show');
  });
});
document.querySelectorAll('.fade').forEach(el => observer.observe(el));

function togglePassword() {
  const p = document.getElementById("password");
  p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
