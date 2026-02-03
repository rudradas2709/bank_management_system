<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($_POST['password'] !== $_POST['confirm_password']) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {

        $fullname = $_POST['fullname'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $dob = $_POST['dob'];
        $gender = $_POST['gender'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $pincode = $_POST['pincode'];
        $account_type = $_POST['account_type'];

        // ⚠️ PLAIN PASSWORD (NOT HASHED)
        $password = $_POST['password'];

        $sql = "INSERT INTO users 
        (fullname, phone, email, dob, gender, address, city, state, pincode, account_type, password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param(
                "sssssssssss",
                $fullname,
                $phone,
                $email,
                $dob,
                $gender,
                $address,
                $city,
                $state,
                $pincode,
                $account_type,
                $password
            );

            if ($stmt->execute()) {
                echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
                exit;
            } else {
                echo "<script>alert('Database Insert Failed');</script>";
            }

            $stmt->close();
        } else {
            echo "<script>alert('SQL Prepare Failed');</script>";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Register</title>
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

/* Input styling */
.input-focus:focus {
  outline: none;
  border-color: #38bdf8;
  box-shadow: 0 0 10px rgba(56,189,248,0.4);
}

/* Button glow */
.btn-glow:hover {
  box-shadow: 0 0 15px rgba(56,189,248,0.8);
  transform: translateY(-2px);
  transition: 0.3s;
}

/* Password toggle */
.password-toggle {
  cursor: pointer;
  width: 24px;
  height: 24px;
  color: white;
}
.password-toggle:hover {
  color: #b0b0b0;
}

/* Icon styling */
.input-icon {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  font-size: 1.25rem;
  color: #38bdf8;
}

/* Input box container */
.input-container {
  position: relative;
  width: 100%;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}
</style>

</head>
<body class="bg-primary text-gray-200 scroll-smooth">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 bg-primary/90 backdrop-blur border-b border-gray-800">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-accent">🏦 BMS</h1>
    <div class="space-x-6 text-sm md:text-base">
      <a href="index.php" class="hover:text-accent">Home</a>
      <a href="login.php" class="hover:text-accent">Login</a>
    </div>
  </div>
</nav>

<!-- REGISTER SECTION -->
<section class="min-h-screen flex items-center justify-center pt-24">
  <div class="fade w-full max-w-3xl bg-secondary/90 backdrop-blur-md rounded-3xl shadow-2xl border border-gray-800 p-10">

    <h2 class="text-4xl font-bold text-center text-accent mb-4">Create Your Account</h2>
    <p class="text-gray-400 text-center mb-8">Fill in your details to open a new BMS account</p>

    <form action="register.php" method="POST" class="space-y-6">

      <!-- Full Name & Phone Number -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Full Name -->
        <div class="input-container">
          <span class="input-icon">👤</span>
          <input type="text" name="fullname" placeholder="Full Name" required
                 class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
        </div>

        <!-- Phone Number -->
        <div class="input-container">
          <span class="input-icon">📞</span>
          <input type="tel" name="phone" placeholder="Phone Number" required
                 class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
        </div>
      </div>

      <!-- Email -->
      <div class="input-container">
        <span class="input-icon">📧</span>
        <input type="email" name="email" placeholder="Email Address" required
               class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
      </div>

      <!-- Date of Birth & Gender -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="input-container">
          <span class="input-icon">🎂</span>
          <input type="date" name="dob" placeholder="Date of Birth" required
                 class="w-full bg-primary/20 text-gray-200 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
        </div>
        <div class="input-container">
          <span class="input-icon">⚧</span>
          <select name="gender" required
                  class="w-full bg-primary/20 text-gray-200 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg appearance-none">
            <option value="" disabled selected>Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
      </div>

      <!-- Address -->
      <div class="input-container">
        <span class="input-icon">🏠</span>
        <input type="text" name="address" placeholder="Address" required
               class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
      </div>

      <!-- City, State, PIN -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="input-container">
          <span class="input-icon">🌆</span>
          <input type="text" name="city" placeholder="City" required
                 class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
        </div>
        <div class="input-container">
          <span class="input-icon">🏙️</span>
          <input type="text" name="state" placeholder="State" required
                 class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
        </div>
        <div class="input-container">
          <span class="input-icon">📮</span>
          <input type="text" name="pincode" placeholder="PIN Code" required
                 class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg">
        </div>
      </div>

      <!-- Account Type -->
      <div class="input-container">
        <span class="input-icon">🏦</span>
        <select name="account_type" required
                class="w-full bg-primary/20 text-gray-200 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg appearance-none">
          <option value="" disabled selected>Account Type</option>
          <option value="Savings">Savings</option>
          <option value="Current">Current</option>
        </select>
      </div>

      <!-- Password -->
      <div class="input-container relative">
        <span class="input-icon">🔒</span>
        <input type="password" id="password" name="password" placeholder="Password" required
               class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg pr-12">
        <span id="eyePassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 password-toggle" onclick="togglePassword('password','eyePasswordIcon')">
          <svg id="eyePasswordIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
        </span>
      </div>

      <!-- Confirm Password -->
      <div class="input-container relative">
        <span class="input-icon">🔒</span>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required
               class="w-full bg-primary/20 text-gray-200 placeholder-gray-400 rounded-xl px-12 py-4 border border-gray-700 input-focus text-lg pr-12">
        <span id="eyeConfirm" class="absolute right-4 top-1/2 transform -translate-y-1/2 password-toggle" onclick="togglePassword('confirm_password','eyeConfirmIcon')">
          <svg id="eyeConfirmIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
        </span>
      </div>

      <!-- Submit -->
      <div>
        <button type="submit" class="w-full bg-accent text-black py-3 rounded-xl font-semibold btn-glow text-lg hover:bg-blue-400 transition">
          📝 Sign Up
        </button>
      </div>

    </form>

    <p class="text-gray-400 text-center mt-6">
      Already have an account? <a href="login.php" class="text-accent hover:underline">Login</a>
    </p>

  </div>
</section>

<!-- FOOTER -->
<footer class="bg-primary border-t border-gray-800 mt-10">
  <div class="max-w-7xl mx-auto px-6 py-8 text-gray-400 text-center">
    © <?php echo date("Y"); ?> BMS – Bank Management System. All Rights Reserved.
  </div>
</footer>

<!-- JS -->
<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('show');
    else entry.target.classList.remove('show');
  });
},{ threshold: 0.15 });
document.querySelectorAll('.fade').forEach(el => observer.observe(el));

function togglePassword(inputId, eyeId) {
  const pass = document.getElementById(inputId);
  const eyeIcon = document.getElementById(eyeId);
  if(pass.type === "password") {
    pass.type = "text";
    eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.06 10.06 0 012.201-3.402M6.343 6.343A9.97 9.97 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.969 9.969 0 01-1.502 2.725M3 3l18 18" />`;
  } else {
    pass.type = "password";
    eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
  }
}
</script>

</body>
</html>
