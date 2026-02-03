<?php
session_start();
require_once "../db.php";

// Admin authentication
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit;
}

$admin_name = $_SESSION['fullname'] ?? "Admin";

// Filters
$search = $_GET['search'] ?? '';
$min_balance = $_GET['min_balance'] ?? '';
$max_balance = $_GET['max_balance'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'created_at';
$sort_order = $_GET['sort_order'] ?? 'DESC';

$allowed_sorts = ['fullname','phone','balance','created_at'];
if(!in_array($sort_by,$allowed_sorts)) $sort_by='created_at';
$sort_order = strtoupper($sort_order) === 'ASC' ? 'ASC' : 'DESC';

// Build query
$where = "1=1";
$params = [];
$types = "";

if($search){
    $where .= " AND (fullname LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}
if($min_balance !== ''){
    $where .= " AND balance >= ?";
    $params[] = $min_balance;
    $types .= "d";
}
if($max_balance !== ''){
    $where .= " AND balance <= ?";
    $params[] = $max_balance;
    $types .= "d";
}

$sql = "SELECT id, fullname, phone, balance, created_at FROM users WHERE $where ORDER BY $sort_by $sort_order";
$stmt = $conn->prepare($sql);
if($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Additional stats
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$avgBalance = $conn->query("SELECT IFNULL(AVG(balance),0) as avg_bal FROM users")->fetch_assoc()['avg_bal'];
$lowBalanceUsers = $conn->query("SELECT COUNT(*) as low FROM users WHERE balance<1000")->fetch_assoc()['low'];

// Top 5 richest users
$topRich = $conn->query("SELECT fullname, phone, balance FROM users ORDER BY balance DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Manage Users</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
    yellow:'#facc15'
   },
   animation: {
    'fade-in':'fadeIn 0.7s ease-in forwards'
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
.fade { opacity:0; transform:translateY(20px); transition:all 0.7s ease-in-out; }
.fade.show { opacity:1; transform:translateY(0); }
.row-hover:hover { transform:scale(1.02); box-shadow:0 4px 12px rgba(56,189,248,0.2); transition:all 0.2s ease-in-out; background-color: rgba(56,189,248,0.05);}
.low-balance { background-color: rgba(248,113,113,0.2);}
.sidebar-link { display:flex; align-items:center; gap:12px; padding:12px 20px; color:#cbd5e1; font-weight:500; border-radius:12px; transition:all 0.3s ease;}
.sidebar-link i { font-size:18px; }
.sidebar-link:hover { background: rgba(56, 189, 248, 0.1); color:#38bdf8; transform:translateX(4px);}
.sidebar-link.active { background: linear-gradient(90deg,#38bdf8,#0ea5e9); color:#fff; box-shadow:0 4px 15px rgba(56,189,248,0.4);}
</style>
</head>
<body class="bg-primary text-gray-200 flex">

<!-- SIDEBAR -->
<aside class="bg-secondary w-64 min-h-screen fixed top-0 left-0 border-r border-gray-700 transform -translate-x-64 md:translate-x-0 transition-transform z-50 shadow-lg">
  <div class="p-6 flex items-center justify-between border-b border-gray-700">
    <h2 class="text-2xl font-bold text-accent flex items-center gap-2"><i class="fas fa-shield-alt"></i> Admin</h2>
    <button id="closeSidebar" class="md:hidden text-gray-400 hover:text-accent"><i class="fas fa-times"></i></button>
  </div>
  <nav class="mt-6 flex flex-col gap-2">
    <a href="admin_dashboard.php" class="sidebar-link"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="admin_users.php" class="sidebar-link active"><i class="fas fa-users"></i> Manage Users</a>
    <a href="admin_transactions.php" class="sidebar-link"><i class="fas fa-receipt"></i> Manage Transactions</a>
    <a href="admin_reports.php" class="sidebar-link"><i class="fas fa-file-pdf"></i> Reports</a>
    <a href="admin_settings.php" class="sidebar-link"><i class="fas fa-cogs"></i> Settings</a>
    <a href="../logout.php" class="sidebar-link text-red-400 hover:text-red-500 mt-auto"><i class="fas fa-right-from-bracket"></i> Logout</a>
  </nav>
</aside>

<div class="flex-1 ml-0 md:ml-64 transition-all duration-300">
<main class="pt-28 px-6">

<!-- STATS CARDS -->
<section class="grid md:grid-cols-3 gap-6 mb-6 fade">
  <div class="bg-secondary p-6 rounded-xl border border-gray-800 hover:scale-105 transition flex items-center justify-between shadow-lg">
    <div><p class="text-gray-400">Total Users</p><h2 class="text-2xl font-bold text-accent mt-1"><?=$totalUsers?></h2></div>
    <i class="fas fa-users text-3xl text-yellow-400"></i>
  </div>
  <div class="bg-secondary p-6 rounded-xl border border-gray-800 hover:scale-105 transition flex items-center justify-between shadow-lg">
    <div><p class="text-gray-400">Average Balance</p><h2 class="text-2xl font-bold text-green mt-1">₹<?=number_format($avgBalance,2)?></h2></div>
    <i class="fas fa-wallet text-3xl text-green"></i>
  </div>
  <div class="bg-secondary p-6 rounded-xl border border-gray-800 hover:scale-105 transition flex items-center justify-between shadow-lg">
    <div><p class="text-gray-400">Users &lt; ₹1000</p><h2 class="text-2xl font-bold text-red mt-1"><?=$lowBalanceUsers?></h2></div>
    <i class="fas fa-exclamation-triangle text-3xl text-red"></i>
  </div>
</section>

<!-- FILTERS -->
<section class="bg-secondary p-6 rounded-xl border border-gray-800 mb-6 fade">
<form class="grid md:grid-cols-5 gap-4 items-end" method="GET">
<input type="text" name="search" placeholder="Search Name or Phone" value="<?=htmlspecialchars($search)?>" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<input type="number" name="min_balance" placeholder="Min Balance" value="<?=$min_balance?>" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<input type="number" name="max_balance" placeholder="Max Balance" value="<?=$max_balance?>" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<select name="sort_by" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<option value="fullname" <?=$sort_by=='fullname'?'selected':''?>>Name</option>
<option value="phone" <?=$sort_by=='phone'?'selected':''?>>Phone</option>
<option value="balance" <?=$sort_by=='balance'?'selected':''?>>Balance</option>
<option value="created_at" <?=$sort_by=='created_at'?'selected':''?>>Joined</option>
</select>
<select name="sort_order" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<option value="ASC" <?=$sort_order=='ASC'?'selected':''?>>Ascending</option>
<option value="DESC" <?=$sort_order=='DESC'?'selected':''?>>Descending</option>
</select>
<button type="submit" class="bg-accent text-primary px-6 py-2 rounded-xl font-semibold hover:opacity-90">🔍 Apply</button>
</form>
</section>

<!-- USERS TABLE -->
<section class="bg-secondary rounded-xl border border-gray-800 overflow-x-auto fade">
<table class="w-full text-left">
<thead class="bg-primary/40 text-gray-400">
<tr>
<th class="px-6 py-4">ID</th>
<th class="px-6 py-4">Full Name</th>
<th class="px-6 py-4">Phone</th>
<th class="px-6 py-4 text-right">Balance</th>
<th class="px-6 py-4">Joined</th>
</tr>
</thead>
<tbody class="divide-y divide-gray-800">
<?php if($result->num_rows): while($row=$result->fetch_assoc()): ?>
<tr class="row-hover <?= $row['balance']<1000?'low-balance':'' ?>">
<td class="px-6 py-4 font-medium"><?= $row['id'] ?></td>
<td class="px-6 py-4"><?= htmlspecialchars($row['fullname']) ?></td>
<td class="px-6 py-4"><?= htmlspecialchars($row['phone']) ?></td>
<td class="px-6 py-4 text-right font-bold <?= $row['balance']<1000?'text-red':'text-green' ?>">₹<?= number_format($row['balance'],2) ?></td>
<td class="px-6 py-4 text-gray-400"><?= date("d M Y", strtotime($row['created_at'])) ?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="5" class="py-8 text-center text-gray-400">No users found</td></tr>
<?php endif; ?>
</tbody>
</table>
</section>

<!-- TOP 5 RICHEST USERS -->
<section class="grid md:grid-cols-5 gap-4 mt-6 fade">
<?php while($rich = $topRich->fetch_assoc()): ?>
<div class="bg-secondary p-4 rounded-xl border border-gray-800 hover:scale-105 transition shadow-lg flex flex-col gap-2 items-center justify-center">
<i class="fas fa-user-tie text-2xl text-yellow-400"></i>
<p class="text-gray-400"><?=$rich['fullname']?></p>
<p class="font-bold text-green">₹<?=number_format($rich['balance'],2)?></p>
</div>
<?php endwhile; ?>
</section>

</main>

<footer class="border-t border-gray-700 py-6 text-center text-gray-400 fade">
© <?=date("Y")?> BMS – Admin Panel
</footer>
</div>

<script>
const observer = new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting) entry.target.classList.add('show');
    else entry.target.classList.remove('show');
  });
});
document.querySelectorAll('.fade').forEach(el=>observer.observe(el));

// Sidebar toggle
const sidebar = document.querySelector('aside');
document.getElementById('closeSidebar').onclick = ()=> sidebar.classList.add('-translate-x-64');
document.querySelector('#openSidebar')?.addEventListener('click',()=> sidebar.classList.remove('-translate-x-64'));
</script>
</body>
</html>
