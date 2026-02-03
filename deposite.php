<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$msg = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $amount  = floatval($_POST['amount']);
    $pin     = $_POST['pin'];
    $user_id = intval($_SESSION['user_id']);

    if ($amount <= 0) {
        $error = "Invalid amount!";
    } else {

        /* ===== VERIFY TRANSACTION PIN ===== */
        $pinStmt = $conn->prepare("SELECT txn_pin FROM users WHERE id=?");
        $pinStmt->bind_param("i", $user_id);
        $pinStmt->execute();
        $pinStmt->bind_result($hashed_pin);
        $pinStmt->fetch();
        $pinStmt->close();

        if (!$hashed_pin) {
            $error = "Transaction PIN not set!";
        } elseif (!password_verify($pin, $hashed_pin)) {
            $error = "Incorrect Transaction PIN!";
        } else {

            // balance update
            $update = $conn->prepare(
                "UPDATE users SET balance = IFNULL(balance,0) + ? WHERE id = ?"
            );
            if (!$update) {
                die("Update Error: " . $conn->error);
            }

            $update->bind_param("di", $amount, $user_id);
            $update->execute();

            // insert transaction
            $stmt = $conn->prepare(
                "INSERT INTO transactions (user_id, txn_type, amount, description)
                 VALUES (?, ?, ?, ?)"
            );
            if (!$stmt) {
                die("Insert Error: " . $conn->error);
            }

            $type = "deposit";
            $desc = "Cash Deposit";

            $stmt->bind_param("isds", $user_id, $type, $amount, $desc);
            $stmt->execute();

            $msg = "Deposit Successful!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Deposit</title>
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

<style>
.card {
  transition: 0.35s ease;
}
.card:hover {
  transform: translateY(-6px);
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
    <a href="dashboard.php" class="hover:text-accent">← Back to Dashboard</a>
  </div>
</nav>

<main class="pt-28 max-w-5xl mx-auto px-6">

<!-- HEADING -->
<section class="fade mb-10 text-center">
  <h2 class="text-4xl font-bold text-accent">💰 Deposit Money</h2>
  <p class="text-gray-400 mt-2">Add funds securely to your BMS account</p>
</section>

<!-- DEPOSIT CARD -->
<section class="fade flex justify-center">
  <div class="card bg-secondary border border-gray-800 rounded-2xl p-10 w-full max-w-lg">

    <h3 class="text-2xl font-semibold mb-6 text-center">Enter Deposit Amount</h3>

    <form method="POST" class="space-y-6">

      <div class="relative">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-accent text-xl">₹</span>
        <input
          type="number"
          name="amount"
          min="1"
          placeholder="Amount (INR)"
          required
          class="w-full bg-primary/30 border border-gray-700 rounded-xl px-12 py-4 text-lg focus:outline-none focus:ring-2 focus:ring-accent"
        >
      </div>

      <div>
        <input
          type="password"
          name="pin"
          placeholder="Transaction PIN"
          maxlength="6"
          required
          class="w-full bg-primary/30 border border-gray-700 rounded-xl px-4 py-4 text-lg focus:outline-none focus:ring-2 focus:ring-accent"
        >
      </div>

      <button
        type="submit"
        class="w-full bg-accent text-black py-4 rounded-xl font-semibold text-lg hover:bg-blue-400 transition"
      >
        ➕ Deposit Now
      </button>

    </form>

    <?php if($msg): ?>
      <p class="mt-6 text-center text-green-400 font-semibold">
        <?= $msg ?>
      </p>
    <?php endif; ?>

    <?php if($error): ?>
      <p class="mt-6 text-center text-red-400 font-semibold">
        <?= $error ?>
      </p>
    <?php endif; ?>

  </div>
</section>

</main>

<footer class="border-t border-gray-800 py-6 mt-20 text-center text-gray-400">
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
