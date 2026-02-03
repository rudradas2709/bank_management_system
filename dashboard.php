<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];
$phone    = $_SESSION['phone'];

/* BALANCE: transactions se calculate karna */
$balQ = $conn->prepare("
    SELECT 
        IFNULL(SUM(CASE WHEN txn_type='deposit' THEN amount ELSE 0 END),0)
        -
        IFNULL(SUM(CASE WHEN txn_type='withdraw' THEN amount ELSE 0 END),0)
    AS balance
    FROM transactions
    WHERE user_id=?
");
$balQ->bind_param("i", $user_id);
$balQ->execute();
$balQ->bind_result($balance);
$balQ->fetch();
$balQ->close();

/* TOTAL DEPOSIT */
$depQ = $conn->prepare("SELECT IFNULL(SUM(amount),0) FROM transactions WHERE user_id=? AND txn_type='deposit'");
$depQ->bind_param("i", $user_id);
$depQ->execute();
$depQ->bind_result($totalDeposit);
$depQ->fetch();
$depQ->close();

/* TOTAL WITHDRAW */
$witQ = $conn->prepare("SELECT IFNULL(SUM(amount),0) FROM transactions WHERE user_id=? AND txn_type='withdraw'");
$witQ->bind_param("i", $user_id);
$witQ->execute();
$witQ->bind_result($totalWithdraw);
$witQ->fetch();
$witQ->close();

/* TOTAL TRANSACTIONS */
$countQ = $conn->prepare("SELECT COUNT(*) FROM transactions WHERE user_id=?");
$countQ->bind_param("i", $user_id);
$countQ->execute();
$countQ->bind_result($totalTxn);
$countQ->fetch();
$countQ->close();

/* RECENT ACTIVITY */
$actQ = $conn->prepare(
    "SELECT txn_type, amount, description, created_at 
     FROM transactions 
     WHERE user_id=? 
     ORDER BY id DESC 
     LIMIT 5"
);
$actQ->bind_param("i", $user_id);
$actQ->execute();
$activity = $actQ->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
.card {
  transition: 0.35s ease;
}
.card:hover {
  transform: translateY(-8px) scale(1.01);
  box-shadow: 0 0 30px rgba(56,189,248,0.35);
}
.fade {
  opacity: 0;
  transform: translateY(30px);
  transition: 0.8s ease;
}
.fade.show {
  opacity: 1;
  transform: translateY(0);
}
</style>
</head>

<body class="bg-primary text-gray-200">

<!-- NAVBAR -->
<nav class="fixed w-full top-0 bg-primary/90 backdrop-blur border-b border-gray-800 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-accent">🏦 BMS</h1>

    <div class="flex gap-6 items-center text-sm">
      <a href="dashboard.php" class="hover:text-accent">Dashboard</a>
      <a href="profile.php" class="hover:text-accent">Profile</a>
      <a href="transfer.php" class="hover:text-accent">Transfer</a>
      <a href="deposite.php" class="hover:text-accent">Deposite</a>
      <a href="withdraw.php" class="hover:text-accent">Withdraw</a>
      <a href="logout.php" class="px-4 py-2 bg-red-500/20 text-red-400 rounded-lg hover:bg-red-500/30">
        Logout
      </a>
    </div>
  </div>
</nav>

<main class="pt-28 max-w-7xl mx-auto px-6">

<!-- WELCOME -->
<section class="fade mb-12">
  <h2 class="text-4xl font-bold">Welcome, <span class="text-accent"><?= $fullname ?></span></h2>
  <p class="text-gray-400 mt-1">Manage your finances securely</p>
</section>

<!-- PROFILE OVERVIEW -->
<section class="fade grid md:grid-cols-3 gap-6 mb-12">
  <div class="card bg-secondary border border-gray-800 rounded-2xl p-6 col-span-2">
    <h3 class="text-xl font-semibold mb-4">👤 Profile Overview</h3>
    <p><span class="text-gray-400">Name:</span> <?= $fullname ?></p>
    <p><span class="text-gray-400">Phone:</span> <?= $phone ?></p>
    <p><span class="text-gray-400">Account Status:</span> <span class="text-green-400">Active</span></p>

    <a href="profile.php" class="inline-block mt-4 text-accent hover:underline">
      View Full Profile →
    </a>
  </div>

  <div class="card bg-secondary border border-gray-800 rounded-2xl p-6">
    <h3 class="text-xl font-semibold mb-4">💳 Balance</h3>
    <p class="text-4xl font-bold text-accent">₹<?= number_format($balance,2) ?></p>
    <p class="text-sm text-gray-400 mt-1">Updated just now</p>
  </div>
</section>

<!-- STATS -->
<section class="fade grid md:grid-cols-4 gap-6 mb-12">
  <div class="card bg-secondary border border-gray-800 p-6 rounded-xl text-center">
    <p class="text-gray-400">Total Deposits</p>
    <p class="text-2xl font-bold text-green-400">₹<?= number_format($totalDeposit,2) ?></p>
  </div>
  <div class="card bg-secondary border border-gray-800 p-6 rounded-xl text-center">
    <p class="text-gray-400">Total Withdrawals</p>
    <p class="text-2xl font-bold text-red-400">₹<?= number_format($totalWithdraw,2) ?></p>
  </div>
  <div class="card bg-secondary border border-gray-800 p-6 rounded-xl text-center">
    <p class="text-gray-400">Transactions</p>
    <p class="text-2xl font-bold"><?= $totalTxn ?></p>
  </div>
  <div class="card bg-secondary border border-gray-800 p-6 rounded-xl text-center">
    <p class="text-gray-400">Account Type</p>
    <p class="text-2xl font-bold text-glow">Savings</p>
  </div>
</section>

<!-- QUICK SERVICES -->
<section class="fade mb-12">
  <h3 class="text-2xl font-bold mb-6">⚡ Banking Services</h3>

  <div class="grid md:grid-cols-5 gap-6">
    <a href="transfer.php" class="card bg-secondary border border-gray-800 rounded-xl p-5 text-center">💸 Transfer</a>
    <a href="statement.php" class="card bg-secondary border border-gray-800 rounded-xl p-5 text-center">📄 Statement</a>
    <a href="profile.php" class="card bg-secondary border border-gray-800 rounded-xl p-5 text-center">🏦 Account</a>
    <a href="security.php" class="card bg-secondary border border-gray-800 rounded-xl p-5 text-center">🔐 Security</a>
    <a href="settings.php" class="card bg-secondary border border-gray-800 rounded-xl p-5 text-center">⚙ Settings</a>
  </div>
</section>

<!-- TRANSACTION PIN -->
<section class="fade mb-12">
  <h3 class="text-2xl font-bold mb-6">🔑 Set Transaction PIN</h3>

  <?php
  if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txn_pin'])){
      $pin = $_POST['txn_pin'];
      if(preg_match('/^\d{4,6}$/', $pin)){
          $hashed = password_hash($pin, PASSWORD_DEFAULT);
          $stmt = $conn->prepare("UPDATE users SET txn_pin=? WHERE id=?");
          $stmt->bind_param("si", $hashed, $user_id);
          $stmt->execute();
          $stmt->close();
          echo '<p class="text-green-400 mb-4 font-semibold">Transaction PIN updated successfully!</p>';
      } else {
          echo '<p class="text-red-400 mb-4 font-semibold">PIN must be 4-6 digits.</p>';
      }
  }
  ?>

  <form method="POST" class="flex flex-col md:flex-row gap-4 items-center">
    <input type="password" name="txn_pin" placeholder="Enter 4-6 digit PIN" required
      class="p-3 rounded-lg bg-secondary border border-gray-800 w-full md:w-64 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-accent">
    <button type="submit" 
      class="px-6 py-3 bg-accent text-black rounded-xl font-semibold hover:opacity-90 transition">
      Set PIN
    </button>
  </form>
</section>

<!-- RECENT ACTIVITY -->
<section class="fade mb-12">
<h3 class="text-2xl font-bold mb-6">📊 Recent Activity</h3>
<div class="bg-secondary border border-gray-800 rounded-xl overflow-hidden">
<table class="w-full">
<thead class="bg-primary">
<tr>
<th class="p-4 text-left">Date</th>
<th class="p-4 text-left">Description</th>
<th class="p-4 text-left">Amount</th>
<th class="p-4 text-left">Status</th>
</tr>
</thead>
<tbody>
<?php if($activity->num_rows > 0): ?>
<?php while($row = $activity->fetch_assoc()): ?>
<tr class="border-t border-gray-800">
<td class="p-4"><?= date("d M Y", strtotime($row['created_at'])) ?></td>
<td class="p-4"><?= htmlspecialchars($row['description']) ?></td>
<td class="p-4 <?= $row['txn_type']=='deposit'?'text-green-400':'text-red-400' ?>">
<?= $row['txn_type']=='deposit'?'+':'-' ?>₹<?= number_format($row['amount'],2) ?>
</td>
<td class="p-4 text-green-400">Success</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="4" class="p-4 text-center text-gray-400">No transactions found</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</section>

</main>

<footer class="border-t border-gray-800 py-6 text-center text-gray-400">
© <?= date("Y") ?> BMS – Bank Management System
</footer>

<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => e.isIntersecting && e.target.classList.add("show"));
});
document.querySelectorAll(".fade").forEach(el => observer.observe(el));
</script>

</body>
</html>
