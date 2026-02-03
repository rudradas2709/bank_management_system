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
$type_filter = $_GET['type'] ?? '';
$min_amount = $_GET['min_amount'] ?? '';
$max_amount = $_GET['max_amount'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'created_at';
$sort_order = $_GET['sort_order'] ?? 'DESC';

$allowed_sorts = ['fullname','txn_type','amount','created_at'];
if(!in_array($sort_by,$allowed_sorts)) $sort_by='created_at';
$sort_order = strtoupper($sort_order) === 'ASC' ? 'ASC' : 'DESC';

// Build query
$where = "1=1";
$params = [];
$types = "";

if($search){
    $where .= " AND u.fullname LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}
if($type_filter && in_array($type_filter,['deposit','withdraw'])){
    $where .= " AND t.txn_type=?";
    $params[] = $type_filter;
    $types .= "s";
}
if($min_amount!==''){
    $where .= " AND t.amount >= ?";
    $params[] = $min_amount;
    $types .= "d";
}
if($max_amount!==''){
    $where .= " AND t.amount <= ?";
    $params[] = $max_amount;
    $types .= "d";
}

$sql = "SELECT t.id, u.fullname, u.phone, t.txn_type, t.amount, t.description, t.created_at 
        FROM transactions t 
        JOIN users u ON u.id = t.user_id 
        WHERE $where 
        ORDER BY $sort_by $sort_order";

$stmt = $conn->prepare($sql);
if($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Stats
$totalDeposits = $conn->query("SELECT IFNULL(SUM(amount),0) as total FROM transactions WHERE txn_type='deposit'")->fetch_assoc()['total'];
$totalWithdraws = $conn->query("SELECT IFNULL(SUM(amount),0) as total FROM transactions WHERE txn_type='withdraw'")->fetch_assoc()['total'];
$totalTxns = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Manage Transactions</title>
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
.row-hover:hover { transform:scale(1.02); box-shadow:0 4px 12px rgba(56,189,248,0.2); transition:all 0.2s ease-in-out; }
.deposit { color:#22c55e; font-weight:bold; }
.withdraw { color:#ef4444; font-weight:bold; }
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
    <a href="admin_users.php" class="sidebar-link"><i class="fas fa-users"></i> Manage Users</a>
    <a href="admin_transactions.php" class="sidebar-link active"><i class="fas fa-receipt"></i> Manage Transactions</a>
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
  <div><p class="text-gray-400">Total Transactions</p><h2 class="text-2xl font-bold text-accent mt-1"><?=$totalTxns?></h2></div>
  <i class="fas fa-exchange-alt text-3xl text-yellow-400"></i>
</div>
<div class="bg-secondary p-6 rounded-xl border border-gray-800 hover:scale-105 transition flex items-center justify-between shadow-lg">
  <div><p class="text-gray-400">Total Deposits</p><h2 class="text-2xl font-bold text-green mt-1">₹<?=number_format($totalDeposits,2)?></h2></div>
  <i class="fas fa-arrow-down text-3xl text-green"></i>
</div>
<div class="bg-secondary p-6 rounded-xl border border-gray-800 hover:scale-105 transition flex items-center justify-between shadow-lg">
  <div><p class="text-gray-400">Total Withdraws</p><h2 class="text-2xl font-bold text-red mt-1">₹<?=number_format($totalWithdraws,2)?></h2></div>
  <i class="fas fa-arrow-up text-3xl text-red"></i>
</div>
</section>

<!-- FILTERS -->
<section class="bg-secondary p-6 rounded-xl border border-gray-800 mb-6 fade">
<form class="grid md:grid-cols-6 gap-4 items-end" method="GET">
<input type="text" name="search" placeholder="User Name" value="<?=htmlspecialchars($search)?>" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<select name="type" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<option value="">All Types</option>
<option value="deposit" <?=$type_filter=='deposit'?'selected':''?>>Deposit</option>
<option value="withdraw" <?=$type_filter=='withdraw'?'selected':''?>>Withdraw</option>
</select>
<input type="number" name="min_amount" placeholder="Min Amount" value="<?=$min_amount?>" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<input type="number" name="max_amount" placeholder="Max Amount" value="<?=$max_amount?>" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<select name="sort_by" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<option value="fullname" <?=$sort_by=='fullname'?'selected':''?>>Name</option>
<option value="txn_type" <?=$sort_by=='txn_type'?'selected':''?>>Type</option>
<option value="amount" <?=$sort_by=='amount'?'selected':''?>>Amount</option>
<option value="created_at" <?=$sort_by=='created_at'?'selected':''?>>Date</option>
</select>
<select name="sort_order" class="bg-primary/20 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-accent">
<option value="ASC" <?=$sort_order=='ASC'?'selected':''?>>Ascending</option>
<option value="DESC" <?=$sort_order=='DESC'?'selected':''?>>Descending</option>
</select>
<button type="submit" class="bg-accent text-primary px-6 py-2 rounded-xl font-semibold hover:opacity-90">🔍 Apply</button>
</form>
</section>

<!-- TRANSACTIONS TABLE -->
<section class="bg-secondary rounded-xl border border-gray-800 overflow-x-auto fade">
<table class="w-full text-left">
<thead class="bg-primary/40 text-gray-400">
<tr>
<th class="px-6 py-4">User</th>
<th class="px-6 py-4">Phone</th>
<th class="px-6 py-4">Type</th>
<th class="px-6 py-4">Description</th>
<th class="px-6 py-4 text-right">Amount</th>
<th class="px-6 py-4">Date</th>
</tr>
</thead>
<tbody class="divide-y divide-gray-800">
<?php if($result->num_rows): while($row=$result->fetch_assoc()): ?>
<tr class="row-hover">
<td class="px-6 py-4"><?=htmlspecialchars($row['fullname'])?></td>
<td class="px-6 py-4"><?=htmlspecialchars($row['phone'])?></td>
<td class="px-6 py-4 <?= $row['txn_type']=='deposit'?'deposit':'withdraw' ?>"><?=ucfirst($row['txn_type'])?></td>
<td class="px-6 py-4"><?=htmlspecialchars($row['description'])?></td>
<td class="px-6 py-4 text-right font-bold <?= $row['txn_type']=='deposit'?'text-green':'text-red' ?>">₹<?=number_format($row['amount'],2)?></td>
<td class="px-6 py-4 text-gray-400"><?=date("d M Y h:i A", strtotime($row['created_at']))?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="6" class="py-8 text-center text-gray-400">No transactions found</td></tr>
<?php endif; ?>
</tbody>
</table>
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
