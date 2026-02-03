<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";
$error = "";

/* ===== CORRECT BALANCE (FROM TRANSACTIONS) ===== */
$stmt = $conn->prepare("
    SELECT 
        IFNULL(SUM(CASE WHEN txn_type='deposit' THEN amount ELSE 0 END),0)
      - IFNULL(SUM(CASE WHEN txn_type='withdraw' THEN amount ELSE 0 END),0)
    AS balance
    FROM transactions
    WHERE user_id=?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($sender_balance);
$stmt->fetch();
$stmt->close();

/* ===== TRANSFER LOGIC ===== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $receiver_phone = trim($_POST['phone']);
    $amount = floatval($_POST['amount']);
    $pin = $_POST['pin'];

    if ($amount <= 0) {
        $error = "Invalid amount";
    } else {

        /* ===== CHECK USER PIN ===== */
        $stmt = $conn->prepare("SELECT txn_pin FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($hashed_pin);
        $stmt->fetch();
        $stmt->close();

        if (!$hashed_pin) {
            $error = "Transaction PIN not set";
        } elseif (!password_verify($pin, $hashed_pin)) {
            $error = "Incorrect Transaction PIN";
        } else {

            /* FIND RECEIVER */
            $stmt = $conn->prepare("SELECT id FROM users WHERE phone=?");
            $stmt->bind_param("s", $receiver_phone);
            $stmt->execute();
            $receiver = $stmt->get_result()->fetch_assoc();

            if (!$receiver) {
                $error = "Receiver not found";
            } elseif ($receiver['id'] == $user_id) {
                $error = "You cannot transfer to yourself";
            } elseif ($sender_balance < $amount) {
                $error = "Insufficient balance";
            } else {

                $conn->begin_transaction();

                try {

                    /* sender withdraw */
                    $desc = "Transfer to ".$receiver_phone;
                    $stmt = $conn->prepare("
                        INSERT INTO transactions (user_id, txn_type, amount, description)
                        VALUES (?, 'withdraw', ?, ?)
                    ");
                    $stmt->bind_param("ids", $user_id, $amount, $desc);
                    $stmt->execute();

                    /* receiver deposit */
                    $desc2 = "Received from ".$_SESSION['phone'];
                    $stmt = $conn->prepare("
                        INSERT INTO transactions (user_id, txn_type, amount, description)
                        VALUES (?, 'deposit', ?, ?)
                    ");
                    $stmt->bind_param("ids", $receiver['id'], $amount, $desc2);
                    $stmt->execute();

                    $conn->commit();

                    $message = "₹".number_format($amount,2)." transferred successfully";
                    $sender_balance -= $amount;

                } catch (Exception $e) {
                    $conn->rollback();
                    $error = "Transfer failed";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Transfer Money</title>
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
</head>

<body class="bg-primary text-gray-200">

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

<main class="pt-28 max-w-lg mx-auto px-6">

<section class="bg-secondary border border-gray-800 rounded-2xl p-8">
  <h2 class="text-3xl font-bold mb-4">💸 Transfer Money</h2>

  <p class="text-gray-400 mb-6">
    Available Balance:
    <span class="text-accent font-bold">₹<?= number_format($sender_balance,2) ?></span>
  </p>

  <?php if ($message): ?>
    <div class="mb-4 bg-green-500/20 text-green-400 p-3 rounded">
      <?= $message ?>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="mb-4 bg-red-500/20 text-red-400 p-3 rounded">
      <?= $error ?>
    </div>
  <?php endif; ?>

  <form method="POST" class="space-y-5">
    <div>
      <label class="text-gray-400 text-sm">Receiver Phone Number</label>
      <input type="text" name="phone" required
        class="w-full mt-1 bg-primary/30 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:border-accent">
    </div>

    <div>
      <label class="text-gray-400 text-sm">Amount</label>
      <input type="number" name="amount" min="1" step="0.01" required
        class="w-full mt-1 bg-primary/30 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:border-accent">
    </div>

    <div>
      <label class="text-gray-400 text-sm">Transaction PIN</label>
      <input type="password" name="pin" required maxlength="6"
        class="w-full mt-1 bg-primary/30 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:border-accent">
    </div>

    <button type="submit"
      class="w-full bg-accent text-primary py-3 rounded-lg font-semibold hover:opacity-90">
      🚀 Transfer Now
    </button>
  </form>
</section>

</main>

<footer class="border-t border-gray-800 py-6 text-center text-gray-400 mt-16">
© <?= date("Y") ?> BMS – Bank Management System
</footer>

</body>
</html>
