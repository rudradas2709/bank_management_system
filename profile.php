<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

$user_id = $_SESSION['user_id'];

$query = "SELECT fullname, phone, email, gender, account_type, created_at 
          FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "User not found";
    exit;
}

$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        primary: '#020617',
        secondary: '#0f172a',
        accent: '#38bdf8'
      }
    }
  }
}
</script>
</head>

<body class="bg-primary text-gray-200">

<!-- NAVBAR -->
<nav class="fixed w-full top-0 bg-primary/90 backdrop-blur border-b border-gray-800 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-accent">🏦 BMS</h1>
    <div class="flex gap-6 items-center text-sm">
      <a href="dashboard.php" class="hover:text-accent">Dashboard</a>
      <a href="profile.php" class="text-accent">Profile</a>
      <a href="logout.php" class="px-4 py-2 bg-red-500/20 text-red-400 rounded-lg hover:bg-red-500/30">
        Logout
      </a>
    </div>
  </div>
</nav>

<main class="pt-28 max-w-5xl mx-auto px-6">

<!-- PROFILE CARD -->
<section class="bg-secondary border border-gray-800 rounded-2xl p-8">

  <h2 class="text-3xl font-bold mb-6">👤 My Profile</h2>

  <div class="grid md:grid-cols-2 gap-6">

    <div>
      <p class="text-gray-400 text-sm">Full Name</p>
      <p class="text-lg font-semibold"><?= htmlspecialchars($user['fullname']) ?></p>
    </div>

    <div>
      <p class="text-gray-400 text-sm">Phone Number</p>
      <p class="text-lg font-semibold"><?= htmlspecialchars($user['phone']) ?></p>
    </div>

    <div>
      <p class="text-gray-400 text-sm">Email</p>
      <p class="text-lg font-semibold"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <div>
      <p class="text-gray-400 text-sm">Gender</p>
      <p class="text-lg font-semibold"><?= htmlspecialchars($user['gender']) ?></p>
    </div>

    <div>
      <p class="text-gray-400 text-sm">Account Type</p>
      <p class="text-lg font-semibold"><?= htmlspecialchars($user['account_type']) ?></p>
    </div>

    <div>
      <p class="text-gray-400 text-sm">Member Since</p>
      <p class="text-lg font-semibold"><?= date("d M Y", strtotime($user['created_at'])) ?></p>
    </div>

  </div>

  <div class="mt-8">
    <a href="edit_profile.php" class="inline-block px-6 py-3 bg-accent text-primary font-semibold rounded-lg hover:opacity-90">
      Edit Profile
    </a>
  </div>

</section>

</main>

<footer class="border-t border-gray-800 py-6 text-center text-gray-400 mt-16">
© <?= date("Y") ?> BMS – Bank Management System
</footer>

</body>
</html>
