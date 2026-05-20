<?php
// ----------------------------
// register_user.php
// ----------------------------

require_once 'db.php'; // Uses shared DB connection from db.php

$error = '';

// Predefined regions and countries
$regions = [
    'Northern Africa' => ['Algeria','Egypt','Libya','Morocco','Sudan','Tunisia','Western Sahara'],
    'Southern Africa' => ['Botswana','Eswatini','Lesotho','Namibia','South Africa','Zambia','Zimbabwe','Malawi','Mozambique','Angola'],
    'Eastern Africa'  => ['Burundi','Comoros','Djibouti','Eritrea','Ethiopia','Kenya','Madagascar','Mauritius','Rwanda','Seychelles','Somalia','South Sudan','Tanzania','Uganda','Zambia','Zimbabwe'],
    'Western Africa'  => ['Benin','Burkina Faso','Cape Verde',"Côte d'Ivoire",'Gambia','Ghana','Guinea','Guinea-Bissau','Liberia','Mali','Mauritania','Niger','Nigeria','Senegal','Sierra Leone','Togo'],
    'Central Africa'  => ['Angola','Cameroon','Central African Republic','Chad','Congo (Brazzaville)','Congo (Kinshasa)','Equatorial Guinea','Gabon','Sao Tome and Principe']
];

$roles = ['Innovator', 'Stakeholder', 'Admin'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name       = trim($_POST['first_name']       ?? '');
    $last_name        = trim($_POST['last_name']        ?? '');
    $email            = trim($_POST['email']            ?? '');
    $password         = $_POST['password']              ?? '';
    $confirm_password = $_POST['confirm_password']      ?? '';
    $role             = $_POST['role']                  ?? '';
    $region           = $_POST['region']                ?? '';
    $country          = $_POST['country']               ?? '';

    // Validation
    if (!$first_name || !$last_name || !$email || !$password || !$confirm_password || !$role || !$region || !$country) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!in_array($role, $roles)) {
        $error = "Invalid role selected.";
    } elseif (!array_key_exists($region, $regions) || !in_array($country, $regions[$region])) {
        $error = "Invalid region or country selected.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            header("Location: login?already_registered=1");
            exit;
        }

        // Insert new user
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users
            (first_name, last_name, email, password, role, region, country, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$first_name, $last_name, $email, $hashed, $role, $region, $country]);

        header("Location: login?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register User – Community of Practice</title>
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
<main class="flex-grow flex flex-col items-center px-6 pt-36 pb-20 w-full">

  <div class="w-full max-w-3xl">

    <h2 class="text-3xl font-bold mb-2 text-blue-900 text-center animate-fade-in">
      Register User Account
    </h2>
    <p class="text-center text-gray-500 mb-8 animate-fade-in delay-200">
      Join the AI Innovators Community across Africa
    </p>

    <!-- Error Message -->
    <?php if ($error): ?>
    <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl shadow text-center">
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Registration Form -->
    <form method="POST"
          class="bg-white rounded-xl shadow-lg p-8 w-full animate-fade-in delay-200">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- ── Left Column: Personal Info ── -->
        <div>
          <h3 class="text-lg font-semibold text-blue-800 mb-4 border-b pb-2">
            Personal Information
          </h3>

          <label class="block mb-1 font-medium text-gray-700">First Name *</label>
          <input type="text" name="first_name" required
                 value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>"
                 class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

          <label class="block mb-1 font-medium text-gray-700">Last Name *</label>
          <input type="text" name="last_name" required
                 value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>"
                 class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

          <label class="block mb-1 font-medium text-gray-700">Email *</label>
          <input type="email" name="email" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

          <label class="block mb-1 font-medium text-gray-700">Password *</label>
          <input type="password" name="password" required
                 class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

          <label class="block mb-1 font-medium text-gray-700">Confirm Password *</label>
          <input type="password" name="confirm_password" required
                 class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

          <label class="block mb-1 font-medium text-gray-700">Role *</label>
          <select name="role" required
                  class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">Select Role</option>
            <?php foreach ($roles as $r): ?>
              <option value="<?= $r ?>"
                <?= (isset($_POST['role']) && $_POST['role'] === $r) ? 'selected' : '' ?>>
                <?= $r ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- ── Right Column: Location ── -->
        <div>
          <h3 class="text-lg font-semibold text-blue-800 mb-4 border-b pb-2">
            Location
          </h3>

          <label class="block mb-1 font-medium text-gray-700">Region *</label>
          <select id="region" name="region" required
                  class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">Select Region</option>
            <?php foreach ($regions as $regionName => $countriesList): ?>
              <option value="<?= $regionName ?>"
                <?= (isset($_POST['region']) && $_POST['region'] === $regionName) ? 'selected' : '' ?>>
                <?= $regionName ?>
              </option>
            <?php endforeach; ?>
          </select>

          <label class="block mb-1 font-medium text-gray-700">Country *</label>
          <select id="country" name="country" required
                  class="w-full p-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">Select Country</option>
            <?php
            if (isset($_POST['region']) && array_key_exists($_POST['region'], $regions)) {
                foreach ($regions[$_POST['region']] as $c) {
                    $selected = (isset($_POST['country']) && $_POST['country'] === $c) ? 'selected' : '';
                    echo "<option value=\"" . htmlspecialchars($c) . "\" $selected>" . htmlspecialchars($c) . "</option>";
                }
            }
            ?>
          </select>
        </div>

      </div>

      <!-- Submit -->
      <button type="submit"
              class="mt-4 w-full py-3 bg-green-600 text-white font-semibold
                     rounded-xl hover:bg-green-700 transition shadow-lg text-lg">
        Register
      </button>

      <p class="mt-4 text-center text-sm text-gray-600">
        Already have an account?
        <a href="login" class="text-blue-600 underline hover:text-blue-800">Login</a>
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

<!-- ── Country Dropdown JS ── -->
<script>
const regions = <?= json_encode($regions) ?>;
const regionSelect = document.getElementById('region');
const countrySelect = document.getElementById('country');

regionSelect.addEventListener('change', () => {
  const selected = regionSelect.value;
  countrySelect.innerHTML = '<option value="">Select Country</option>';
  if (selected && regions[selected]) {
    regions[selected].forEach(country => {
      const opt = document.createElement('option');
      opt.value = country;
      opt.textContent = country;
      countrySelect.appendChild(opt);
    });
  }
});
</script>

</body>
</html>