<?php
session_start();
require_once "../db.php";

// Admin authentication
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit;
}

// Admin name
$admin_name = $_SESSION['fullname'] ?? "Admin";

// Fetch system settings
$sysRes = $conn->query("SELECT * FROM system_settings LIMIT 1");
$sys = $sysRes->num_rows ? $sysRes->fetch_assoc() : [
    'maintenance_mode'=>0,
    'withdraw_enabled'=>1,
    'transfer_enabled'=>1
];

// Fetch some system metrics for charts
$totalUsers = $conn->query("SELECT COUNT(*) total FROM users")->fetch_assoc()['total'];
$totalActiveUsers = $conn->query("SELECT COUNT(DISTINCT user_id) total FROM transactions WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetch_assoc()['total'];
$totalWithdraws = $conn->query("SELECT IFNULL(SUM(amount),0) total FROM transactions WHERE txn_type='withdraw'")->fetch_assoc()['total'];
$totalTransfers = $conn->query("SELECT IFNULL(SUM(amount),0) total FROM transactions WHERE txn_type='transfer'")->fetch_assoc()['total'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maintenance = isset($_POST['maintenance_mode']) ? 1 : 0;
    $withdraw = isset($_POST['withdraw_enabled']) ? 1 : 0;
    $transfer = isset($_POST['transfer_enabled']) ? 1 : 0;

    if ($sysRes->num_rows) {
        $stmt = $conn->prepare("UPDATE system_settings SET maintenance_mode=?, withdraw_enabled=?, transfer_enabled=? WHERE id=?");
        $stmt->bind_param("iiii", $maintenance, $withdraw, $transfer, $sys['id']);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO system_settings (maintenance_mode, withdraw_enabled, transfer_enabled) VALUES (?,?,?)");
        $stmt->bind_param("iii", $maintenance, $withdraw, $transfer);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: admin_settings.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Admin Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    yellow:'#facc15'
   },
   animation: {
    'fade-in':'fadeIn 0.8s ease-in forwards'
   },
   keyframes: {
    fadeIn: {
      '0%': { opacity: '0', transform: 'translateY(20px)' },
      '100%': { opacity: '1', transform: 'translateY(0)' }
    }
   }
  }
 }
}
</script>

<style>
.fade{opacity:0;transform:translateY(20px);transition:0.7s}
.fade.show{opacity:1;transform:none}
.card-hover:hover{
 transform:translateY(-5px) scale(1.02);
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
    <a href="admin_reports.php" class="sidebar-link"><i class="fas fa-file-chart-line"></i> Reports</a>
    <a href="admin_settings.php" class="sidebar-link active"><i class="fas fa-gear"></i> Settings</a>
    <a href="../logout.php" class="sidebar-link text-red-400 mt-auto"><i class="fas fa-right-from-bracket"></i> Logout</a>
  </nav>
</aside>

<!-- MAIN -->
<div class="flex-1 ml-64 px-8 pt-24">

<section class="fade mb-6">
  <h1 class="text-4xl font-bold flex items-center gap-3 text-accent">
    <i class="fas fa-gear"></i> System Settings
  </h1>
  <p class="text-gray-400 mt-2">Manage key system features and view analytics.</p>
  <?php if(isset($_GET['success'])): ?>
    <p class="text-green mt-2 font-semibold">Settings updated successfully!</p>
  <?php endif; ?>
</section>

<!-- SETTINGS FORM -->
<section class="bg-secondary p-6 rounded-xl fade card-hover mb-10">
<form method="POST">
  <div class="flex flex-col md:flex-row gap-6">
    <div class="flex items-center gap-3">
      <input type="checkbox" id="maintenance_mode" name="maintenance_mode" <?= $sys['maintenance_mode'] ? 'checked' : '' ?> class="w-5 h-5 accent-accent">
      <label for="maintenance_mode" class="text-gray-400 font-semibold">Maintenance Mode</label>
    </div>
    <div class="flex items-center gap-3">
      <input type="checkbox" id="withdraw_enabled" name="withdraw_enabled" <?= $sys['withdraw_enabled'] ? 'checked' : '' ?> class="w-5 h-5 accent-green">
      <label for="withdraw_enabled" class="text-gray-400 font-semibold">Withdrawals Enabled</label>
    </div>
    <div class="flex items-center gap-3">
      <input type="checkbox" id="transfer_enabled" name="transfer_enabled" <?= $sys['transfer_enabled'] ? 'checked' : '' ?> class="w-5 h-5 accent-yellow">
      <label for="transfer_enabled" class="text-gray-400 font-semibold">Transfers Enabled</label>
    </div>
  </div>
  <button type="submit" class="mt-6 px-6 py-3 bg-accent text-black rounded-xl font-semibold hover:opacity-90 transition">
    <i class="fas fa-save"></i> Save Settings
  </button>
</form>
</section>

<!-- SYSTEM METRICS CARDS -->
<section class="grid md:grid-cols-4 gap-6 fade mb-10">
  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Total Users</p>
    <h2 class="text-3xl font-bold mt-2 text-accent"><?= $totalUsers ?></h2>
  </div>
  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Active Users (30 days)</p>
    <h2 class="text-3xl font-bold mt-2 text-green"><?= $totalActiveUsers ?></h2>
  </div>
  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Total Withdraws</p>
    <h2 class="text-3xl font-bold mt-2 text-red">₹<?= number_format($totalWithdraws,2) ?></h2>
  </div>
  <div class="bg-secondary p-6 rounded-xl card-hover">
    <p class="text-gray-400">Total Transfers</p>
    <h2 class="text-3xl font-bold mt-2 text-yellow">₹<?= number_format($totalTransfers,2) ?></h2>
  </div>
</section>

<!-- CHARTS -->
<section class="grid md:grid-cols-2 gap-6 fade mb-10">
  <div class="bg-secondary p-6 rounded-xl card-hover">
    <h3 class="text-xl font-semibold mb-4 text-accent"><i class="fas fa-chart-pie"></i> Transactions Overview</h3>
    <canvas id="txnChart" class="w-full h-64"></canvas>
  </div>
  <div class="bg-secondary p-6 rounded-xl card-hover">
    <h3 class="text-xl font-semibold mb-4 text-accent"><i class="fas fa-chart-line"></i> Users vs Active Users</h3>
    <canvas id="userChart" class="w-full h-64"></canvas>
  </div>
</section>

<footer class="text-center text-gray-500 mt-12 fade">
© <?= date("Y") ?> BMS Admin Settings
</footer>

</div>

<script>
// Intersection Observer for animations
const observer = new IntersectionObserver(e=>{
  e.forEach(i=>i.isIntersecting?i.target.classList.add('show'):null)
});
document.querySelectorAll('.fade').forEach(el=>observer.observe(el));

// Chart.js
const ctx1 = document.getElementById('txnChart').getContext('2d');
const txnChart = new Chart(ctx1, {
  type: 'doughnut',
  data: {
    labels: ['Withdrawals', 'Transfers'],
    datasets: [{
      label: 'Transactions',
      data: [<?= $totalWithdraws ?>, <?= $totalTransfers ?>],
      backgroundColor: ['#ef4444','#facc15']
    }]
  },
  options: { responsive:true, plugins:{ legend:{ position:'bottom', labels:{color:'#cbd5e1'} } } }
});

const ctx2 = document.getElementById('userChart').getContext('2d');
const userChart = new Chart(ctx2, {
  type: 'bar',
  data: {
    labels: ['Total Users','Active Users'],
    datasets:[{
      label:'Users',
      data:[<?= $totalUsers ?>, <?= $totalActiveUsers ?>],
      backgroundColor:['#38bdf8','#22c55e']
    }]
  },
  options: { responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{color:'#cbd5e1'} }, x:{ ticks:{color:'#cbd5e1'} } } }
});
</script>

</body>
</html>
