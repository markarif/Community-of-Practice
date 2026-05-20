<?php
session_start();
require_once 'db.php'; // Shared DB connection

// ----------------------------
// Helper: redirect by role
// ----------------------------
function redirectByRole(string $role): void
{
    $normalizedRole = strtolower(trim($role));

    switch ($normalizedRole) {
        case 'innovator':
            header("Location: user_dashboard");
            exit;

        case 'stakeholder':
            header("Location: dashboards");
            exit;

        case 'admin':
            header("Location: admin_dashboard");
            exit;

        default:
            session_unset();
            session_destroy();
            header("Location: login?error=unauthorized");
            exit;
    }
}

// ----------------------------
// If already logged in
// ----------------------------
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    redirectByRole($_SESSION['role']);
}

$error = '';
$info  = '';

// ----------------------------
// Info messages from redirects
// ----------------------------
if (isset($_GET['already_registered'])) {
    $info = "You are already registered. Please login below.";
}
if (isset($_GET['registered'])) {
    $info = "Registration successful! Please login below.";
}
if (isset($_GET['error']) && $_GET['error'] === 'unauthorized') {
    $error = "Your account role is not recognized. Please contact the administrator.";
}

// ----------------------------
// Handle login form
// ----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password =      $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Please fill in both email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $pdo->prepare("
            SELECT user_id, first_name, last_name, email, password, role
            FROM users
            WHERE email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $foundUser = $stmt->fetch();

        if (!$foundUser) {
            $error = "No account found with this email.";
        } elseif (!password_verify($password, $foundUser['password'])) {
            $error = "Incorrect password.";
        } else {
            session_regenerate_id(true);

            $_SESSION['user_id']   = $foundUser['user_id'];
            $_SESSION['first_name'] = $foundUser['first_name'];
            $_SESSION['last_name']  = $foundUser['last_name'];
            $_SESSION['role']       = trim($foundUser['role']);

            redirectByRole($_SESSION['role']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – Community of Practice</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .animate-fade-in { opacity: 0; animation: fadeIn 1.2s forwards; }
    .delay-200 { animation-delay: 0.2s; }
    @keyframes fadeIn { to { opacity: 1; } }
  </style>
</head>

<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex flex-col">

<!-- ── Header (matches index.php) ── -->
<header class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
  <div class="max-w-7xl mx-auto relative flex items-center justify-between h-24 px-6">

    <!-- Left Logo -->
    <div class="flex items-center h-full">
      <img src="pictures/AI4D.png"
           alt="AI4D Logo"
           class="h-14 w-auto object-contain">
    </div>

    <!-- Center Title -->
    <h1 class="absolute left-1/2 transform -translate-x-1/2
               text-3xl sm:text-4xl font-extrabold
               text-blue-900 tracking-wide text-center whitespace-nowrap">
      Community of Practice
    </h1>

    <!-- Right Logo -->
    <div class="flex items-center h-full">
      <img src="pictures/Logo.png"
           alt="Organisation Logo"
           class="h-20 w-auto object-contain">
    </div>

  </div>
</header>

<!-- ── Page Content ── -->
<main class="flex-grow flex flex-col items-center justify-center px-6 pt-36 pb-20 w-full">

  <div class="w-full max-w-md">

    <h2 class="text-3xl font-bold mb-2 text-blue-900 text-center animate-fade-in">
      Login to Your Account
    </h2>
    <p class="text-center text-gray-500 mb-8 animate-fade-in delay-200">
      Welcome back to the AI Innovators Community
    </p>

    <!-- Error / Info Messages -->
    <?php if ($error): ?>
      <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl shadow text-center">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php elseif ($info): ?>
      <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl shadow text-center">
        <?= htmlspecialchars($info, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST"
          class="bg-white rounded-xl shadow-lg p-8 w-full animate-fade-in delay-200">

      <label class="block mb-1 font-medium text-gray-700" for="email">Email *</label>
      <input type="email"
             id="email"
             name="email"
             required
             value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
             class="w-full p-2 border border-gray-300 rounded-lg mb-4
                    focus:outline-none focus:ring-2 focus:ring-blue-400">

      <label class="block mb-1 font-medium text-gray-700" for="password">Password *</label>
      <input type="password"
             id="password"
             name="password"
             required
             class="w-full p-2 border border-gray-300 rounded-lg mb-4
                    focus:outline-none focus:ring-2 focus:ring-blue-400">

      <button type="submit"
              class="mt-4 w-full py-3 bg-green-600 text-white font-semibold
                     rounded-xl hover:bg-green-700 transition shadow-lg text-lg">
        Login
      </button>

      <p class="mt-4 text-center text-sm text-gray-600">
        Don't have an account?
        <a href="register_user" class="text-blue-600 underline hover:text-blue-800">Register</a>
      </p>

    </form>
  </div>
</main>

<!-- ── Footer (matches index.php) ── -->
<footer class="bg-blue-900 text-white py-10">
  <div class="max-w-7xl mx-auto px-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10
                text-center sm:text-left">

      <!-- About -->
      <div>
        <h3 class="font-bold text-lg mb-3">About</h3>
        <p class="text-blue-200 text-sm leading-relaxed">
          We are a continental community of innovators, project builders,
          and change-makers collaborating to drive impact across Africa.
        </p>
        <a href="https://acts-net.org/programme/acaii/"
           target="_blank" rel="noopener noreferrer"
           class="inline-block mt-4 px-5 py-2 bg-white text-blue-700
                  font-semibold rounded-lg hover:bg-gray-100 transition shadow text-sm">
          Who We Are
        </a>
      </div>

      <!-- Connect -->
      <div>
        <h3 class="font-bold text-lg mb-3">Connect</h3>
        <p class="text-blue-200 text-sm">
          Let's collaborate, partner, or grow together.
        </p>
        <a href="contact.php"
           class="inline-block mt-4 px-5 py-2 bg-white text-blue-700
                  font-semibold rounded-lg hover:bg-gray-100 transition shadow text-sm">
          Connect With Us
        </a>
      </div>

      <!-- Resources -->
      <div>
        <h3 class="font-bold text-lg mb-3">Resources</h3>
        <ul class="space-y-2 text-blue-200 text-sm">
          <li><a href="#" class="hover:text-white transition">Programs</a></li>
          <li><a href="#" class="hover:text-white transition">Research</a></li>
          <li><a href="#" class="hover:text-white transition">Events</a></li>
          <li><a href="#" class="hover:text-white transition">Blog</a></li>
        </ul>
      </div>

      <!-- Funders -->
      <div>
        <h3 class="font-bold text-lg mb-4">Funders</h3>
        <div class="flex flex-wrap justify-center sm:justify-start gap-6">
          <div class="h-20 w-32 flex items-center justify-center bg-white p-2 rounded shadow">
            <img src="pictures/idrc.jpg" alt="IDRC" class="max-h-full max-w-full object-contain">
          </div>
          <div class="h-20 w-32 flex items-center justify-center bg-white p-2 rounded shadow">
            <img src="pictures/fcdouk.jpg" alt="FCDO UK" class="max-h-full max-w-full object-contain">
          </div>
        </div>
      </div>

    </div>

    <!-- Footer Bottom -->
    <div class="mt-10 border-t border-blue-500 pt-4 text-center text-blue-200 text-xs">
      &copy; <?= date('Y') ?> Community of Practice. All rights reserved.
    </div>

  </div>
</footer>

</body>
</html>