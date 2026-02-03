<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMS – Bank Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Tailwind -->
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
.fade {
  opacity: 0;
  transform: translateY(40px);
  transition: all 1.2s ease-in-out;
}
.fade.show {
  opacity: 1;
  transform: translateY(0);
}

/* CARD DESIGN */
.card {
  transition: all 0.4s ease;
  cursor: pointer;
}
.card:hover {
  transform: translateY(-12px) scale(1.05);
  box-shadow: 0 10px 40px rgba(56,189,248,0.5);
}

/* ICON BOX */
.icon-box {
  width: 60px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 16px;
  margin-bottom: 16px;
  font-size: 24px;
  color: #fff;
  transition: all 0.3s ease;
}
.icon-box:hover {
  transform: rotate(15deg) scale(1.1);
}

/* GRADIENTS */
.bg-debit { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
.bg-credit { background: linear-gradient(135deg, #6b21a8, #8b5cf6); }
.bg-security { background: linear-gradient(135deg, #991b1b, #f87171); }
</style>
</head>

<body class="bg-primary text-gray-200 scroll-smooth">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 bg-primary/90 backdrop-blur border-b border-gray-800">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-accent">🏦 BMS</h1>
    <div class="space-x-6 text-sm md:text-base">
      <a href="#accounts" class="hover:text-accent">Accounts</a>
      <a href="#digital" class="hover:text-accent">Digital Banking</a>
      <a href="#cards" class="hover:text-accent">Cards</a>
      <a href="#loans" class="hover:text-accent">Loans</a>
      <a href="#security" class="hover:text-accent">Security</a>
      <a href="login.php" class="hover:text-accent">Login</a>
      <a href="register.php" class="bg-accent text-black px-4 py-2 rounded-lg">
        Open Account
      </a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="min-h-screen flex items-center pt-24">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

    <div class="fade">
      <h2 class="text-5xl font-extrabold leading-tight">
        Welcome to <span class="text-accent">BMS</span><br>
        Your Trusted Digital Bank
      </h2>
      <p class="text-gray-400 mt-6 text-lg">
        BMS provides secure, fast and reliable banking services including
        account management, fund transfers, digital banking and financial tracking.
      </p>

      <div class="mt-8 space-x-4">
        <a href="register.php" class="bg-accent text-black px-8 py-3 rounded-xl glow">
          🏦 Open Account
        </a>
        <a href="#accounts" class="border border-accent px-8 py-3 rounded-xl hover:bg-accent hover:text-black">
          📊 Explore Services
        </a>
      </div>
    </div>

    <div class="fade">
      <img
        src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80"
        class="rounded-3xl shadow-2xl border border-gray-800"
        alt="BMS Banking">
    </div>

  </div>
</section>

<!-- ACCOUNTS -->
<section id="accounts" class="py-28 bg-secondary">
  <div class="max-w-7xl mx-auto px-6">
    <h3 class="text-4xl font-bold text-center mb-20 fade">🏦 Bank Accounts</h3>

    <div class="grid md:grid-cols-3 gap-12">
      <div class="fade bg-primary p-8 rounded-2xl border border-gray-800 hover:border-accent">
        <h4 class="text-xl font-semibold text-accent mb-3">💰 Savings Account</h4>
        <p class="text-gray-400">Safe and flexible account with real-time balance tracking.</p>
      </div>

      <div class="fade bg-primary p-8 rounded-2xl border border-gray-800 hover:border-accent">
        <h4 class="text-xl font-semibold text-accent mb-3">🏢 Current Account</h4>
        <p class="text-gray-400">Designed for businesses with high transaction limits.</p>
      </div>

      <div class="fade bg-primary p-8 rounded-2xl border border-gray-800 hover:border-accent">
        <h4 class="text-xl font-semibold text-accent mb-3">📄 Account Statements</h4>
        <p class="text-gray-400">Download detailed statements anytime from dashboard.</p>
      </div>
    </div>
  </div>
</section>

<!-- DIGITAL BANKING -->
<section id="digital" class="py-28">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">

    <div class="fade">
      <img
        src="https://images.unsplash.com/photo-1589758438368-0ad531db3366?auto=format&fit=crop&w=1200&q=80"
        class="rounded-3xl shadow-2xl border border-gray-800">
    </div>

    <div class="fade">
      <h3 class="text-4xl font-bold mb-6">📱 Digital Banking</h3>
      <ul class="space-y-4 text-gray-300 text-lg">
        <li>✔ 24x7 Online Banking Access</li>
        <li>✔ Instant Fund Transfer</li>
        <li>✔ Secure Login Dashboard</li>
        <li>✔ Real-Time Transaction Updates</li>
      </ul>
    </div>

  </div>
</section>

<!-- CARDS -->
<section id="cards" class="py-28 bg-secondary">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <h3 class="text-4xl font-bold mb-16 fade">💳 Debit & Credit Cards</h3>

    <div class="grid md:grid-cols-3 gap-10">

      <!-- Debit Card -->
      <div class="fade card rounded-xl p-8 bg-debit">
        <div class="icon-box mx-auto">💳</div>
        <h4 class="text-xl font-semibold mt-3 text-white">Debit Card</h4>
        <p class="mt-2 text-gray-200">Direct access to your account balance.</p>
      </div>

      <!-- Credit Card -->
      <div class="fade card rounded-xl p-8 bg-credit">
        <div class="icon-box mx-auto">💳</div>
        <h4 class="text-xl font-semibold mt-3 text-white">Credit Card</h4>
        <p class="mt-2 text-gray-200">Flexible credit limit with secure usage.</p>
      </div>

      <!-- Card Security -->
      <div class="fade card rounded-xl p-8 bg-security">
        <div class="icon-box mx-auto">🔒</div>
        <h4 class="text-xl font-semibold mt-3 text-white">Card Security</h4>
        <p class="mt-2 text-gray-200">Block or manage cards anytime online.</p>
      </div>

    </div>
  </div>
</section>

<!-- LOANS -->
<section id="loans" class="py-28">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <h3 class="text-4xl font-bold mb-16 fade">🏠 Loans & Finance</h3>

    <div class="grid md:grid-cols-4 gap-8">
      <div class="fade bg-secondary p-6 rounded-xl">🏠 Home Loan</div>
      <div class="fade bg-secondary p-6 rounded-xl">🚗 Vehicle Loan</div>
      <div class="fade bg-secondary p-6 rounded-xl">🎓 Education Loan</div>
      <div class="fade bg-secondary p-6 rounded-xl">💼 Personal Loan</div>
    </div>
  </div>
</section>

<!-- SECURITY -->
<section id="security" class="py-28 bg-secondary">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">

    <div class="fade">
      <h3 class="text-4xl font-bold mb-6">🔐 Bank-Grade Security</h3>
      <ul class="space-y-4 text-gray-300 text-lg">
        <li>✔ Encrypted Passwords</li>
        <li>✔ Secure Sessions</li>
        <li>✔ Transaction Validation</li>
        <li>✔ Admin Monitoring</li>
      </ul>
    </div>

    <div class="fade">
      <img
        src="https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80"
        class="rounded-3xl shadow-2xl border border-gray-800">
    </div>

  </div>
</section>

<!-- FOOTER -->
<footer class="bg-primary border-t border-gray-800">
  <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-3 gap-10 text-gray-400">

    <div>
      <h4 class="text-accent font-semibold mb-3">🏦 BMS</h4>
      <p>Secure digital banking platform providing reliable financial services.</p>
    </div>

    <div>
      <h4 class="text-accent font-semibold mb-3">Quick Links</h4>
      <ul class="space-y-2">
        <li>Accounts</li>
        <li>Digital Banking</li>
        <li>Loans</li>
        <li>Security</li>
      </ul>
    </div>

    <div>
      <h4 class="text-accent font-semibold mb-3">Customer Support</h4>
      <p>📧 support@bmsbank.com</p>
      <p>☎ +91 98765 43210</p>
    </div>

  </div>

  <div class="text-center py-4 text-gray-500 border-t border-gray-800">
    © <?php echo date("Y"); ?> BMS – Bank Management System. All Rights Reserved.
  </div>
</footer>

<!-- SCROLL ANIMATION -->
<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('show');
    } else {
      entry.target.classList.remove('show'); // repeat animation
    }
  });
},{ threshold: 0.15 });

document.querySelectorAll('.fade').forEach(el => observer.observe(el));
</script>

</body>
</html>
