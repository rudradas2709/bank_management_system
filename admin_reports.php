<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit;
}

// Basic stats
$totalUsers = $conn->query("SELECT COUNT(*) total FROM users")->fetch_assoc()['total'];
$totalBalance = $conn->query("SELECT IFNULL(SUM(balance),0) total FROM users")->fetch_assoc()['total'];
$totalDeposit = $conn->query("SELECT IFNULL(SUM(amount),0) total FROM transactions WHERE txn_type='deposit'")->fetch_assoc()['total'];
$totalWithdraw = $conn->query("SELECT IFNULL(SUM(amount),0) total FROM transactions WHERE txn_type='withdraw'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Admin Reports</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<script>
tailwind.config = {
 theme: {
  extend: {
   colors: {
    primary:'#0a0e23',
    secondary:'#12172e',
    accent:'#38bdf8',
    green:'#22c55e',
    red:'#ef4444',
    yellow:'#facc15',
    purple:'#a78bfa'
   }
  }
 }
}
</script>

<style>
.fade{opacity:0;transform:translateY(20px);transition:0.7s}
.fade.show{opacity:1;transform:none}
.card-hover:hover{
 transform:translateY(-6px) scale(1.02);
 box-shadow:0 10px 25px rgba(56,189,248,.25);
 transition:.3s;
}
.sidebar-link{
 display:flex;align-items:center;gap:12px;
 padding:12px 20px;border-radius:12px;
 color:#cbd5e1;font-weight:500;
 transition:.3s
}
.sidebar-link:hover{
 background:rgba(56,189,248,.1);
 color:#38bdf8;transform:translateX(4px)
}
.sidebar-link.active{
 background:linear-gradient(90deg,#38bdf8,#0ea5e9);
 color:#fff;box-shadow:0 5px 20px rgba(56,189,248,.5)
}
</style>
</head>

<body class="bg-primary text-gray-200 flex">

<!-- SIDEBAR -->
<aside class="bg-secondary w-64 min-h-screen fixed border-r border-gray-800">
  <div class="p-6 border-b border-gray-800">
    <h2 class="text-2xl font-bold text-accent flex gap-2">
      <i class="fas fa-shield-halved"></i> Admin
    </h2>
  </div>
  <nav class="mt-6 flex flex-col gap-2">
    <a href="admin_dashboard.php" class="sidebar-link"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="admin_users.php" class="sidebar-link"><i class="fas fa-users"></i> Manage Users</a>
    <a href="admin_transactions.php" class="sidebar-link"><i class="fas fa-receipt"></i> Transactions</a>
    <a href="admin_reports.php" class="sidebar-link active"><i class="fas fa-file-chart-line"></i> Reports</a>
    <a href="admin_settings.php" class="sidebar-link"><i class="fas fa-gear"></i> Settings</a>
    <a href="../logout.php" class="sidebar-link text-red-400 mt-auto"><i class="fas fa-right-from-bracket"></i> Logout</a>
  </nav>
</aside>

<!-- MAIN -->
<div class="flex-1 ml-64 px-8 pt-24">

<!-- HEADER -->
<section class="fade mb-8">
  <h1 class="text-4xl font-bold flex items-center gap-3 text-accent">
    <i class="fas fa-file-chart-line"></i> Reports & Analytics
  </h1>
  <p class="text-gray-400 mt-2">System-wide financial & user reports overview</p>
</section>

<!-- STAT CARDS -->
<section class="grid md:grid-cols-4 gap-6 mb-10 fade">
  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Total Users</p>
    <h2 class="text-3xl font-bold mt-2 text-accent"><?= $totalUsers ?></h2>
    <i class="fas fa-users text-4xl text-accent float-right opacity-30"></i>
  </div>

  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Total Bank Balance</p>
    <h2 class="text-3xl font-bold mt-2 text-green">₹<?= number_format($totalBalance,2) ?></h2>
    <i class="fas fa-piggy-bank text-4xl text-green float-right opacity-30"></i>
  </div>

  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Total Deposits</p>
    <h2 class="text-3xl font-bold mt-2 text-green">₹<?= number_format($totalDeposit,2) ?></h2>
    <i class="fas fa-arrow-down text-4xl text-green float-right opacity-30"></i>
  </div>

  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Total Withdrawals</p>
    <h2 class="text-3xl font-bold mt-2 text-red">₹<?= number_format($totalWithdraw,2) ?></h2>
    <i class="fas fa-arrow-up text-4xl text-red float-right opacity-30"></i>
  </div>
</section>

<!-- FILTER REPORT -->
<section class="bg-secondary p-6 rounded-xl border border-gray-800 mb-10 fade">
  <h3 class="text-xl font-semibold mb-4 flex gap-2">
    <i class="fas fa-filter text-accent"></i> Generate Report
  </h3>

  <div class="grid md:grid-cols-5 gap-4">
    <input type="date" class="bg-primary/20 border border-gray-700 rounded px-4 py-2">
    <input type="date" class="bg-primary/20 border border-gray-700 rounded px-4 py-2">
    <select class="bg-primary/20 border border-gray-700 rounded px-4 py-2">
      <option>All Transactions</option>
      <option>Deposits</option>
      <option>Withdrawals</option>
    </select>
    <select class="bg-primary/20 border border-gray-700 rounded px-4 py-2">
      <option>All Users</option>
    </select>
    <button class="bg-accent text-black rounded-xl font-semibold hover:opacity-90">
      <i class="fas fa-chart-simple"></i> Generate
    </button>
  </div>
</section>

<!-- EXPORT -->
<section class="bg-secondary p-6 rounded-xl border border-gray-800 fade">
  <h3 class="text-xl font-semibold mb-4 flex gap-2">
    <i class="fas fa-download text-accent"></i> Export Reports
  </h3>

  <div class="flex gap-4">
    <button class="bg-red px-6 py-3 rounded-xl font-semibold hover:scale-105 transition">
      <i class="fas fa-file-pdf"></i> Export PDF
    </button>
    <button class="bg-green px-6 py-3 rounded-xl font-semibold hover:scale-105 transition">
      <i class="fas fa-file-csv"></i> Export CSV
    </button>
  </div>
</section>

<footer class="text-center text-gray-500 mt-12 fade">
© <?=date("Y")?> BMS Admin Reports
</footer>

</div>

<script>
const observer=new IntersectionObserver(e=>{
 e.forEach(i=>i.isIntersecting?i.target.classList.add('show'):null)
})
document.querySelectorAll('.fade').forEach(el=>observer.observe(el))
</script>

</body>
</html>
