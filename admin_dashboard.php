<?php
session_start();
require_once "../db.php";

// Admin authentication
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit;
}

$admin_name = $_SESSION['fullname'] ?? "Admin";

// Summary stats
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalDeposits = $conn->query("SELECT IFNULL(SUM(amount),0) as total FROM transactions WHERE txn_type='deposit'")->fetch_assoc()['total'];
$totalWithdraws = $conn->query("SELECT IFNULL(SUM(amount),0) as total FROM transactions WHERE txn_type='withdraw'")->fetch_assoc()['total'];
$availableBalance = $totalDeposits - $totalWithdraws;

// Recent users
$recentUsers = $conn->query("SELECT id, fullname, phone, balance, created_at FROM users ORDER BY id DESC LIMIT 5");

// Recent transactions
$recentTxns = $conn->query("SELECT u.fullname, t.txn_type, t.amount, t.description, t.created_at 
                            FROM transactions t 
                            JOIN users u ON u.id = t.user_id
                            ORDER BY t.created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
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
    sidebarGradient: 'linear-gradient(90deg,#0f172a,#1e293b)'
   },
   animation: {
    'fade-in':'fadeIn 1s ease-in forwards'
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

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
/* Sidebar link hover effect */
.sidebar-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 20px;
  color: #cbd5e1;
  font-weight: 500;
  border-radius: 12px;
  transition: all 0.3s ease;
}
.sidebar-link i {
  font-size: 18px;
}
.sidebar-link:hover {
  background: rgba(56, 189, 248, 0.1);
  color: #38bdf8;
  transform: translateX(4px);
}
.sidebar-link.active {
  background: linear-gradient(90deg,#38bdf8,#0ea5e9);
  color: #fff;
  box-shadow: 0 4px 15px rgba(56,189,248,0.4);
  transform: translateX(0);
}
</style>
</head>
<body class="bg-primary text-gray-200 flex">

<!-- SIDEBAR -->
<aside id="sidebar" class="bg-secondary w-64 min-h-screen fixed top-0 left-0 border-r border-gray-700 transform -translate-x-64 md:translate-x-0 transition-transform z-50 shadow-lg">
  <div class="p-6 flex items-center justify-between border-b border-gray-700">
    <h2 class="text-2xl font-bold text-accent flex items-center gap-2"><i class="fas fa-shield-alt"></i> Admin</h2>
    <button id="closeSidebar" class="md:hidden text-gray-400 hover:text-accent"><i class="fas fa-times"></i></button>
  </div>
  <nav class="mt-6 flex flex-col gap-2">
    <a href="admin_dashboard.php" class="sidebar-link active"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="admin_users.php" class="sidebar-link"><i class="fas fa-users"></i> Manage Users</a>
    <a href="admin_transactions.php" class="sidebar-link"><i class="fas fa-receipt"></i> Manage Transactions</a>
    <a href="admin_reports.php" class="sidebar-link"><i class="fas fa-file-pdf"></i> Reports</a>
    <a href="admin_settings.php" class="sidebar-link"><i class="fas fa-cogs"></i> Settings</a>
    <a href="../logout.php" class="sidebar-link text-red-400 hover:text-red-500 mt-auto"><i class="fas fa-right-from-bracket"></i> Logout</a>
  </nav>
</aside>

<!-- MAIN CONTENT -->
<div class="flex-1 ml-0 md:ml-64 transition-all duration-300">
  <!-- TOP NAV -->
  <nav class="fixed top-0 left-0 md:left-64 w-full bg-secondary/95 backdrop-blur border-b border-gray-700 z-40 flex justify-between items-center p-4 shadow-lg">
    <button id="openSidebar" class="md:hidden text-gray-400 hover:text-accent"><i class="fas fa-bars"></i></button>
    <span class="text-gray-400 hidden sm:inline">Welcome, <?= htmlspecialchars($admin_name) ?></span>
  </nav>

  <main class="pt-20 px-6">

    <!-- DASHBOARD SECTION -->
    <section id="dashboard" class="grid md:grid-cols-4 gap-6 mb-10">
      <div class="bg-secondary p-6 rounded-xl border border-gray-700 hover:scale-105 transition transform shadow-lg flex items-center justify-between animate-fade-in">
        <div>
          <p class="text-gray-400 uppercase text-sm">Total Users</p>
          <h2 class="text-3xl font-bold text-accent mt-2"><?= $totalUsers ?></h2>
        </div>
        <i class="fas fa-users text-4xl text-yellow-400"></i>
      </div>

      <div class="bg-secondary p-6 rounded-xl border border-gray-700 hover:scale-105 transition transform shadow-lg flex items-center justify-between animate-fade-in delay-200">
        <div>
          <p class="text-gray-400 uppercase text-sm">Total Deposits</p>
          <h2 class="text-3xl font-bold text-green mt-2">₹<?= number_format($totalDeposits,2) ?></h2>
        </div>
        <i class="fas fa-arrow-down text-4xl text-green"></i>
      </div>

      <div class="bg-secondary p-6 rounded-xl border border-gray-700 hover:scale-105 transition transform shadow-lg flex items-center justify-between animate-fade-in delay-400">
        <div>
          <p class="text-gray-400 uppercase text-sm">Total Withdraws</p>
          <h2 class="text-3xl font-bold text-red mt-2">₹<?= number_format($totalWithdraws,2) ?></h2>
        </div>
        <i class="fas fa-arrow-up text-4xl text-red"></i>
      </div>

      <div class="bg-secondary p-6 rounded-xl border border-gray-700 hover:scale-105 transition transform shadow-lg flex items-center justify-between animate-fade-in delay-600">
        <div>
          <p class="text-gray-400 uppercase text-sm">Available Balance</p>
          <h2 class="text-3xl font-bold text-accent mt-2">₹<?= number_format($availableBalance,2) ?></h2>
        </div>
        <i class="fas fa-wallet text-4xl text-accent"></i>
      </div>
    </section>

    <!-- MANAGE USERS -->
    <section id="users" class="mb-10">
      <h2 class="text-xl font-bold text-accent mb-4 flex items-center gap-2"><i class="fas fa-users-cog"></i> Manage Users</h2>
      <div class="overflow-x-auto">
        <table class="w-full divide-y divide-gray-700 bg-secondary rounded-xl p-2">
          <thead class="bg-primary/40 text-gray-400">
            <tr>
              <th class="px-4 py-2">ID</th>
              <th class="px-4 py-2">Name</th>
              <th class="px-4 py-2">Phone</th>
              <th class="px-4 py-2">Balance</th>
              <th class="px-4 py-2">Joined</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-700">
            <?php if($recentUsers->num_rows): while($u = $recentUsers->fetch_assoc()): ?>
            <tr class="hover:bg-primary/30 transition">
              <td class="px-4 py-2"><?= $u['id'] ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($u['fullname']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($u['phone']) ?></td>
              <td class="px-4 py-2 font-bold text-green">₹<?= number_format($u['balance'],2) ?></td>
              <td class="px-4 py-2"><?= date("d M Y", strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" class="py-4 text-center text-gray-400">No users found</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- MANAGE TRANSACTIONS -->
    <section id="transactions" class="mb-10">
      <h2 class="text-xl font-bold text-accent mb-4 flex items-center gap-2"><i class="fas fa-receipt"></i> Recent Transactions</h2>
      <div class="overflow-x-auto">
        <table class="w-full divide-y divide-gray-700 bg-secondary rounded-xl p-2">
          <thead class="bg-primary/40 text-gray-400">
            <tr>
              <th class="px-4 py-2">User</th>
              <th class="px-4 py-2">Type</th>
              <th class="px-4 py-2">Description</th>
              <th class="px-4 py-2">Amount</th>
              <th class="px-4 py-2">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-700">
            <?php if($recentTxns->num_rows): while($t = $recentTxns->fetch_assoc()): ?>
            <tr class="hover:bg-primary/30 transition">
              <td class="px-4 py-2"><?= htmlspecialchars($t['fullname']) ?></td>
              <td class="px-4 py-2 font-semibold <?= $t['txn_type']=='deposit'?'text-green':'text-red' ?>"><?= ucfirst($t['txn_type']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($t['description']) ?></td>
              <td class="px-4 py-2 font-bold <?= $t['txn_type']=='deposit'?'text-green':'text-red' ?>">₹<?= number_format($t['amount'],2) ?></td>
              <td class="px-4 py-2"><?= date("d M Y h:i A", strtotime($t['created_at'])) ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" class="py-4 text-center text-gray-400">No transactions found</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- REPORTS -->
    <section id="reports" class="mb-10">
      <h2 class="text-xl font-bold text-accent mb-4 flex items-center gap-2"><i class="fas fa-file-pdf"></i> Reports</h2>
      <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-secondary p-6 rounded-xl border border-gray-700 hover:scale-105 transition shadow-lg flex items-center justify-between cursor-pointer">
          <div>
            <p class="text-gray-400 text-sm">Download User Report</p>
            <h3 class="text-lg font-bold text-accent mt-1">PDF</h3>
          </div>
          <i class="fas fa-file-pdf text-3xl text-red"></i>
        </div>
        <div class="bg-secondary p-6 rounded-xl border border-gray-700 hover:scale-105 transition shadow-lg flex items-center justify-between cursor-pointer">
          <div>
            <p class="text-gray-400 text-sm">Download Transactions</p>
            <h3 class="text-lg font-bold text-accent mt-1">PDF</h3>
          </div>
          <i class="fas fa-file-pdf text-3xl text-red"></i>
        </div>
        <div class="bg-secondary p-6 rounded-xl border border-gray-700 hover:scale-105 transition shadow-lg flex items-center justify-between cursor-pointer">
          <div>
            <p class="text-gray-400 text-sm">Download Summary</p>
            <h3 class="text-lg font-bold text-accent mt-1">PDF</h3>
          </div>
          <i class="fas fa-file-pdf text-3xl text-red"></i>
        </div>
      </div>
    </section>

    <!-- SETTINGS -->
    <section id="settings" class="mb-16">
      <h2 class="text-xl font-bold text-accent mb-4 flex items-center gap-2"><i class="fas fa-cogs"></i> Settings</h2>
      <div class="bg-secondary p-6 rounded-xl border border-gray-700 shadow-lg flex flex-col gap-4">
        <p class="text-gray-400">You can add admin settings here like change password, configure system, notifications, etc.</p>
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="border-t border-gray-700 py-6 text-center text-gray-400">
    © <?= date("Y") ?> BMS – Admin Panel
  </footer>
</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SIDEBAR TOGGLE -->
<script>
const sidebar = document.getElementById('sidebar');
document.getElementById('openSidebar').onclick = ()=> sidebar.classList.remove('-translate-x-64');
document.getElementById('closeSidebar').onclick = ()=> sidebar.classList.add('-translate-x-64');

// Active link highlight
document.querySelectorAll('.sidebar-link').forEach(link => {
  link.addEventListener('click', ()=> {
    document.querySelectorAll('.sidebar-link').forEach(l=>l.classList.remove('active'));
    link.classList.add('active');
  });
});
</script>
</body>
</html>
