<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

/* ===== CHANGE PASSWORD ===== */
if (isset($_POST['change_password'])) {

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $error = "New password and confirm password do not match";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($hash);
        $stmt->fetch();
        $stmt->close();

        if (!password_verify($old, $hash)) {
            $error = "Old password is incorrect";
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $newHash, $user_id);
            $stmt->execute();
            $stmt->close();

            $success = "Password changed successfully";
        }
    }
}

/* ===== CHANGE PIN ===== */
if (isset($_POST['change_pin'])) {

    $old_pin = $_POST['old_pin'];
    $new_pin = $_POST['new_pin'];
    $confirm_pin = $_POST['confirm_pin'];

    if ($new_pin !== $confirm_pin) {
        $error = "New PIN and confirm PIN do not match";
    } else {
        $stmt = $conn->prepare("SELECT pin FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($db_pin);
        $stmt->fetch();
        $stmt->close();

        if ($db_pin != $old_pin) {
            $error = "Old PIN is incorrect";
        } else {
            $stmt = $conn->prepare("UPDATE users SET pin=? WHERE id=?");
            $stmt->bind_param("ii", $new_pin, $user_id);
            $stmt->execute();
            $stmt->close();

            $success = "PIN changed successfully";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Security</title>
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

<main class="pt-28 max-w-4xl mx-auto px-6">

<h2 class="text-3xl font-bold mb-6">🔐 Security Settings</h2>

<?php if($success): ?>
<div class="mb-6 bg-green-500/20 text-green-400 p-4 rounded-lg">
 <?= $success ?>
</div>
<?php endif; ?>

<?php if($error): ?>
<div class="mb-6 bg-red-500/20 text-red-400 p-4 rounded-lg">
 <?= $error ?>
</div>
<?php endif; ?>

<div class="grid md:grid-cols-2 gap-6">

<!-- CHANGE PASSWORD -->
<section class="bg-secondary p-6 rounded-xl border border-gray-800">
<h3 class="text-xl font-semibold mb-4">🔑 Change Password</h3>

<form method="POST" class="space-y-4">
<input type="password" name="old_password" placeholder="Old Password" required
 class="w-full bg-primary border border-gray-700 rounded px-4 py-2">

<input type="password" name="new_password" placeholder="New Password" required
 class="w-full bg-primary border border-gray-700 rounded px-4 py-2">

<input type="password" name="confirm_password" placeholder="Confirm New Password" required
 class="w-full bg-primary border border-gray-700 rounded px-4 py-2">

<button type="submit" name="change_password"
 class="w-full bg-accent text-primary py-2 rounded font-semibold">
 Update Password
</button>
</form>
</section>

<!-- CHANGE PIN -->
<section class="bg-secondary p-6 rounded-xl border border-gray-800">
<h3 class="text-xl font-semibold mb-4">🔢 Change PIN</h3>

<form method="POST" class="space-y-4">
<input type="number" name="old_pin" placeholder="Old PIN" required
 class="w-full bg-primary border border-gray-700 rounded px-4 py-2">

<input type="number" name="new_pin" placeholder="New PIN" required
 class="w-full bg-primary border border-gray-700 rounded px-4 py-2">

<input type="number" name="confirm_pin" placeholder="Confirm New PIN" required
 class="w-full bg-primary border border-gray-700 rounded px-4 py-2">

<button type="submit" name="change_pin"
 class="w-full bg-accent text-primary py-2 rounded font-semibold">
 Update PIN
</button>
</form>
</section>

</div>
</main>

<footer class="border-t border-gray-800 py-6 text-center text-gray-400 mt-16">
© <?=date("Y")?> BMS – Bank Management System
</footer>

</body>
</html>
