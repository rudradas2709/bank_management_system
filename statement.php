<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== FILTERS ===== */
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$search = $_GET['search'] ?? '';

$where = "WHERE user_id=?";
$params = [$user_id];
$types = "i";

if ($from && $to) {
    $where .= " AND DATE(created_at) BETWEEN ? AND ?";
    $params[] = $from;
    $params[] = $to;
    $types .= "ss";
}

if ($search) {
    $where .= " AND (description LIKE ? OR txn_type LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

/* ===== TRANSACTIONS ===== */
$sql = "SELECT txn_type, amount, description, created_at FROM transactions $where ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

/* ===== STORE TRANSACTIONS FOR PDF (ADDED, NOT REMOVED) ===== */
$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

/* ===== SUMMARY ===== */
$stmt2 = $conn->prepare("
    SELECT 
        IFNULL(SUM(CASE WHEN txn_type='deposit' THEN amount END),0),
        IFNULL(SUM(CASE WHEN txn_type='withdraw' THEN amount END),0)
    FROM transactions WHERE user_id=?
");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$stmt2->bind_result($totalDeposit, $totalWithdraw);
$stmt2->fetch();
$stmt2->close();

$balance = $totalDeposit - $totalWithdraw;
?>

<!DOCTYPE html>
<html>
<head>
<title>BMS – Statement</title>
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

<style>
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}
</style>
</head>

<body class="bg-primary text-gray-200">

<!-- NAV -->
<nav class="fixed w-full top-0 bg-primary/90 backdrop-blur border-b border-gray-800 z-50">
 <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between">
  <h1 class="text-2xl font-bold text-accent">🏦 BMS</h1>
  <div class="flex gap-6">
   <a href="dashboard.php" class="hover:text-accent">Dashboard</a>
   <a href="profile.php" class="hover:text-accent">Profile</a>
   <a href="logout.php" class="text-red-400">Logout</a>
  </div>
 </div>
</nav>

<main class="pt-28 max-w-7xl mx-auto px-6">

<!-- SUMMARY -->
<section class="grid md:grid-cols-3 gap-6 mb-4">
 <div class="bg-secondary p-6 rounded-xl border border-gray-800">
  <p class="text-gray-400">Total Deposit</p>
  <h2 class="text-2xl font-bold text-green-400 mt-2">₹<?=number_format($totalDeposit,2)?></h2>
 </div>
 <div class="bg-secondary p-6 rounded-xl border border-gray-800">
  <p class="text-gray-400">Total Withdraw</p>
  <h2 class="text-2xl font-bold text-red-400 mt-2">₹<?=number_format($totalWithdraw,2)?></h2>
 </div>
 <div class="bg-secondary p-6 rounded-xl border border-gray-800">
  <p class="text-gray-400">Available Balance</p>
  <h2 class="text-2xl font-bold text-accent mt-2">₹<?=number_format($balance,2)?></h2>
 </div>
</section>

<!-- PDF BUTTON -->
<div class="text-right mb-6">
 <button onclick="downloadPDF()"
  class="bg-accent text-primary px-6 py-2 rounded-lg font-semibold hover:opacity-90">
  ⬇ Download PDF Statement
 </button>
</div>

<!-- FILTER -->
<section class="bg-secondary p-6 rounded-xl border border-gray-800 mb-8">
 <form class="grid md:grid-cols-4 gap-4">
  <input type="date" name="from" value="<?=$from?>" class="bg-primary border border-gray-700 rounded px-4 py-2">
  <input type="date" name="to" value="<?=$to?>" class="bg-primary border border-gray-700 rounded px-4 py-2">
  <input type="text" name="search" value="<?=$search?>" placeholder="Search description"
   class="bg-primary border border-gray-700 rounded px-4 py-2">
  <button class="bg-accent text-primary rounded px-4 py-2 font-semibold hover:opacity-90">
   🔍 Filter
  </button>
 </form>
</section>

<!-- TABLE -->
<section class="bg-secondary rounded-xl border border-gray-800 overflow-hidden">
 <table class="w-full">
  <thead class="bg-primary/40 text-gray-400">
   <tr>
    <th class="px-6 py-4">Date</th>
    <th class="px-6 py-4">Type</th>
    <th class="px-6 py-4">Description</th>
    <th class="px-6 py-4 text-right">Amount</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-gray-800">
  <?php if(count($transactions)): foreach($transactions as $row): ?>
   <tr class="hover:bg-primary/30 transition">
    <td class="px-6 py-4 text-sm text-gray-400">
     <?=date("d M Y h:i A",strtotime($row['created_at']))?>
    </td>
    <td class="px-6 py-4 font-semibold">
     <span class="<?=$row['txn_type']=='deposit'?'text-green-400':'text-red-400'?>">
      <?=ucfirst($row['txn_type'])?>
     </span>
    </td>
    <td class="px-6 py-4"><?=$row['description']?></td>
    <td class="px-6 py-4 text-right font-bold">
     <span class="<?=$row['txn_type']=='deposit'?'text-green-400':'text-red-400'?>">
      <?=$row['txn_type']=='deposit'?'+':'-'?>₹<?=number_format($row['amount'],2)?>
     </span>
    </td>
   </tr>
  <?php endforeach; else: ?>
   <tr><td colspan="4" class="py-8 text-center text-gray-400">No data found</td></tr>
  <?php endif; ?>
  </tbody>
 </table>
</section>

</main>

<footer class="border-t border-gray-800 py-6 text-center text-gray-400 mt-16">
© <?=date("Y")?> BMS – Bank Management System
</footer>

<!-- PDF SCRIPT (FIXED) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
function downloadPDF(){
 const { jsPDF } = window.jspdf;
 const doc = new jsPDF();

 doc.setFont("helvetica");
 doc.setTextColor(0,0,0);
 doc.setFontSize(16);
 doc.text("BMS Account Statement", 14, 15);

 doc.setFontSize(11);
 doc.text("Generated on: <?=date('d M Y')?>", 14, 23);

 let y = 35;
 doc.setFontSize(10);

 <?php foreach($transactions as $row): ?>
 doc.text(
 "<?=date('d M Y',strtotime($row['created_at']))?> | <?=ucfirst($row['txn_type'])?> | <?=addslashes($row['description'])?> | <?=($row['txn_type']=='deposit'?'+':'-')?>Rs. <?=number_format($row['amount'],2)?>",
 14, y
 );
 y += 6;
 if(y > 280){
   doc.addPage();
   y = 20;
 }
 <?php endforeach; ?>

 doc.save("BMS_Statement.pdf");
}
</script>

</body>
</html>
