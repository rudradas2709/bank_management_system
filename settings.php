<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>

<script>
tailwind.config = {
 theme: {
  extend: {
   colors: {
    primary:'#020617',
    secondary:'#0f172a',
    accent:'#38bdf8'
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
  <div class="flex gap-6">
   <a href="dashboard.php" class="hover:text-accent">Dashboard</a>
   <a href="profile.php" class="hover:text-accent">Profile</a>
   <a href="logout.php" class="text-red-400">Logout</a>
  </div>
 </div>
</nav>

<!-- CONTENT -->
<main class="pt-28 max-w-5xl mx-auto px-6">

<h2 class="text-3xl font-bold mb-8">⚙️ Settings</h2>

<div class="grid md:grid-cols-2 gap-6">

<!-- PROFILE SETTINGS -->
<a href="profile.php"
 class="bg-secondary p-6 rounded-xl border border-gray-800 hover:border-accent transition">
 <h3 class="text-xl font-semibold mb-2">👤 Profile</h3>
 <p class="text-gray-400">View and edit your personal details</p>
</a>

<!-- SECURITY SETTINGS -->
<a href="security.php"
 class="bg-secondary p-6 rounded-xl border border-gray-800 hover:border-accent transition">
 <h3 class="text-xl font-semibold mb-2">🔐 Security</h3>
 <p class="text-gray-400">Change password & PIN</p>
</a>

<!-- NOTIFICATIONS -->
<div class="bg-secondary p-6 rounded-xl border border-gray-800">
 <h3 class="text-xl font-semibold mb-4">🔔 Notifications</h3>

 <div class="flex items-center justify-between mb-3">
  <span>Email Alerts</span>
  <input type="checkbox" checked
   class="w-5 h-5 accent-sky-400 cursor-pointer">
 </div>

 <div class="flex items-center justify-between">
  <span>Transaction Alerts</span>
  <input type="checkbox" checked
   class="w-5 h-5 accent-sky-400 cursor-pointer">
 </div>
</div>

<!-- THEME -->
<div class="bg-secondary p-6 rounded-xl border border-gray-800">
 <h3 class="text-xl font-semibold mb-4">🎨 Theme</h3>
 <p class="text-gray-400 mb-4">Dark mode is enabled by default</p>
 <button disabled
  class="px-4 py-2 bg-gray-700 rounded cursor-not-allowed">
  Light Mode (Coming Soon)
 </button>
</div>

</div>

<!-- DANGER ZONE -->
<section class="mt-10 bg-red-500/10 border border-red-500/30 p-6 rounded-xl">
<h3 class="text-xl font-semibold text-red-400 mb-4">⚠️ Danger Zone</h3>

<div class="flex flex-col md:flex-row gap-4">
<a href="logout.php"
 class="px-6 py-2 bg-red-500 text-white rounded text-center">
 Logout Account
</a>

<button disabled
 class="px-6 py-2 bg-red-800/50 rounded cursor-not-allowed">
 Delete Account (Disabled)
</button>
</div>
</section>

</main>

<footer class="border-t border-gray-800 py-6 text-center text-gray-400 mt-16">
© <?=date("Y")?> BMS – Bank Management System
</footer>

</body>
</html>
