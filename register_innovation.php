<?php
// ----------------------------
// register_innovation.php
// ----------------------------

require_once 'db.php';

$sectors = ['Health', 'Education', 'Agriculture', 'Energy', 'Technology'];
$stages  = ['Idea', 'Prototype', 'Pilot', 'Scale', 'Established'];

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $innovation_title  = trim($_POST['innovation_title']  ?? '');
    $sector            = trim($_POST['sector']            ?? '');
    $development_stage = trim($_POST['development_stage'] ?? '');
    $description       = trim($_POST['description']       ?? '');
    $problem_statement = trim($_POST['problem_statement'] ?? '');
    $executive_summary = trim($_POST['executive_summary'] ?? '');
    $objectives        = trim($_POST['objectives']        ?? '');
    $background        = trim($_POST['background']        ?? '');
    $links_available   = trim($_POST['links_available']   ?? '');

    $first_name       = trim($_POST['first_name']       ?? '');
    $last_name        = trim($_POST['last_name']        ?? '');
    $email            = trim($_POST['email']            ?? '');
    $institution_name = trim($_POST['institution_name'] ?? '');
    $region           = trim($_POST['region']           ?? '');
    $country          = trim($_POST['country']          ?? '');

    // Validation
    if (!$innovation_title || !$sector || !$development_stage ||
        !$first_name || !$last_name || !$email) {
        $error = "Please fill in all required fields (*)";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        // Check for duplicate email
        $check = $pdo->prepare("SELECT applicant_id FROM applicant WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "This email is already registered.";
        }

        if (!$error) {
            // Insert applicant
            $stmt = $pdo->prepare("
                INSERT INTO applicant
                    (first_name, last_name, email, institution_name, region, country)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $first_name,
                $last_name,
                $email,
                $institution_name,
                $region,
                $country
            ]);

            $applicant_id = $pdo->lastInsertId();

            // Insert innovation
            $stmt = $pdo->prepare("
                INSERT INTO innovation
                    (innovation_title, sector, development_stage, description,
                     problem_statement, executive_summary, objectives,
                     background, links_available, applicant_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $innovation_title,
                $sector,
                $development_stage,
                $description,
                $problem_statement,
                $executive_summary,
                $objectives,
                $background,
                $links_available,
                $applicant_id
            ]);

            header("Location: dashboards.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Innovation — Community of Practice</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen flex flex-col pt-40">

<!-- ── Header ── -->
<header class="fixed top-0 left-0 w-full bg-white shadow-lg z-50 h-28">
  <div class="max-w-7xl mx-auto flex justify-between items-center h-full px-6">

    <!-- Left Logo -->
    <div>
      <a href="index.php">
        <img src="pictures/AI4D.png" alt="AI4D" class="h-14 w-auto object-contain">
      </a>
    </div>

    <!-- Center Title -->
    <div class="flex-1 text-center">
      <h1 class="text-3xl font-extrabold text-blue-900">
        Community of Practice
      </h1>
    </div>

    <!-- Right: Logo + Nav -->
    <div class="flex items-center space-x-4">
      <img src="pictures/Logo.png" alt="Logo" class="h-20 w-auto object-contain">

      <div class="flex flex-col space-y-2">
        <a href="index.php"
           class="px-5 py-2 bg-green-600 text-white rounded-xl
                  hover:bg-green-700 transition shadow text-center text-sm font-semibold">
          Home
        </a>
        <a href="dashboards.php"
           class="px-5 py-2 bg-blue-600 text-white rounded-xl
                  hover:bg-blue-900 transition shadow text-center text-sm font-semibold">
          Dashboard
        </a>
      </div>
    </div>

  </div>
</header>

<!-- ── Main ── -->
<main class="flex-grow flex flex-col items-center px-6 pb-32">

  <h1 class="text-3xl font-bold mb-6 text-blue-900">
    Register Your Innovation
  </h1>

  <!-- Error message -->
  <?php if ($error): ?>
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded shadow
                w-full max-w-2xl text-center font-medium">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <!-- Success message -->
  <?php if ($success): ?>
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow
                w-full max-w-2xl text-center font-medium">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <form method="POST"
        class="bg-white rounded-xl shadow-lg p-8 w-full max-w-6xl">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

      <!-- ── LEFT: Innovation Details ── -->
      <div>
        <h2 class="text-xl font-semibold mb-4 text-blue-900">
          Innovation Details
        </h2>

        <label class="block mb-1 font-medium text-sm">Title *</label>
        <input type="text" name="innovation_title"
               value="<?= htmlspecialchars($_POST['innovation_title'] ?? '') ?>"
               class="w-full p-2 border rounded mb-4 focus:outline-none
                      focus:ring-2 focus:ring-blue-400">

        <label class="block mb-1 font-medium text-sm">Sector *</label>
        <select name="sector"
                class="w-full p-2 border rounded mb-4 focus:outline-none
                       focus:ring-2 focus:ring-blue-400">
          <option value="">Select Sector</option>
          <?php foreach ($sectors as $s): ?>
            <option value="<?= $s ?>"
              <?= (($_POST['sector'] ?? '') === $s) ? 'selected' : '' ?>>
              <?= $s ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label class="block mb-1 font-medium text-sm">Development Stage *</label>
        <select name="development_stage"
                class="w-full p-2 border rounded mb-4 focus:outline-none
                       focus:ring-2 focus:ring-blue-400">
          <option value="">Select Stage</option>
          <?php foreach ($stages as $st): ?>
            <option value="<?= $st ?>"
              <?= (($_POST['development_stage'] ?? '') === $st) ? 'selected' : '' ?>>
              <?= $st ?>
            </option>
          <?php endforeach; ?>
        </select>

        <!-- Collapsible: Innovation Narrative -->
        <div class="border rounded-lg overflow-hidden">
          <button type="button"
                  class="toggle w-full text-left px-4 py-3 bg-blue-100
                         font-medium text-blue-900 hover:bg-blue-200 transition">
            📝 Innovation Narrative
            <span class="float-right text-blue-500">▼</span>
          </button>

          <div class="content hidden p-4 space-y-3">

            <label class="block font-medium text-sm">Executive Summary</label>
            <textarea name="executive_summary" rows="2"
                      class="w-full border p-2 rounded focus:outline-none
                             focus:ring-2 focus:ring-blue-400"
            ><?= htmlspecialchars($_POST['executive_summary'] ?? '') ?></textarea>

            <label class="block font-medium text-sm">Background</label>
            <textarea name="background" rows="2"
                      class="w-full border p-2 rounded focus:outline-none
                             focus:ring-2 focus:ring-blue-400"
            ><?= htmlspecialchars($_POST['background'] ?? '') ?></textarea>

            <label class="block font-medium text-sm">Problem Statement</label>
            <textarea name="problem_statement" rows="2"
                      class="w-full border p-2 rounded focus:outline-none
                             focus:ring-2 focus:ring-blue-400"
            ><?= htmlspecialchars($_POST['problem_statement'] ?? '') ?></textarea>

            <label class="block font-medium text-sm">Objectives</label>
            <textarea name="objectives" rows="2"
                      class="w-full border p-2 rounded focus:outline-none
                             focus:ring-2 focus:ring-blue-400"
            ><?= htmlspecialchars($_POST['objectives'] ?? '') ?></textarea>

            <label class="block font-medium text-sm">Description</label>
            <textarea name="description" rows="2"
                      class="w-full border p-2 rounded focus:outline-none
                             focus:ring-2 focus:ring-blue-400"
            ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

            <label class="block font-medium text-sm">Links / URLs</label>
            <input type="url" name="links_available"
                   value="<?= htmlspecialchars($_POST['links_available'] ?? '') ?>"
                   placeholder="https://example.com"
                   class="w-full border p-2 rounded focus:outline-none
                          focus:ring-2 focus:ring-blue-400">
          </div>
        </div>
      </div>

      <!-- ── RIGHT: Innovator Information ── -->
      <div>
        <h2 class="text-xl font-semibold mb-4 text-blue-900">
          Innovator Information
        </h2>

        <label class="block mb-1 font-medium text-sm">First Name *</label>
        <input type="text" name="first_name" required
               value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>"
               class="w-full p-2 border rounded mb-4 focus:outline-none
                      focus:ring-2 focus:ring-blue-400">

        <label class="block mb-1 font-medium text-sm">Last Name *</label>
        <input type="text" name="last_name" required
               value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>"
               class="w-full p-2 border rounded mb-4 focus:outline-none
                      focus:ring-2 focus:ring-blue-400">

        <label class="block mb-1 font-medium text-sm">Email *</label>
        <input type="email" name="email" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               class="w-full p-2 border rounded mb-4 focus:outline-none
                      focus:ring-2 focus:ring-blue-400">

        <label class="block mb-1 font-medium text-sm">Institution</label>
        <input type="text" name="institution_name"
               value="<?= htmlspecialchars($_POST['institution_name'] ?? '') ?>"
               class="w-full p-2 border rounded mb-4 focus:outline-none
                      focus:ring-2 focus:ring-blue-400">

        <label class="block mb-1 font-medium text-sm">Region</label>
        <select id="region" name="region"
                class="w-full p-2 border rounded mb-4 focus:outline-none
                       focus:ring-2 focus:ring-blue-400">
          <option value="">Select Region</option>
          <?php
          $regions = [
            'Eastern Africa', 'Western Africa',
            'Southern Africa', 'Central Africa', 'Northern Africa'
          ];
          foreach ($regions as $r): ?>
            <option value="<?= $r ?>"
              <?= (($_POST['region'] ?? '') === $r) ? 'selected' : '' ?>>
              <?= $r ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label class="block mb-1 font-medium text-sm">Country</label>
        <select id="country" name="country"
                class="w-full p-2 border rounded mb-4 focus:outline-none
                       focus:ring-2 focus:ring-blue-400">
          <option value="">Select Country</option>
        </select>

      </div>
    </div>

    <!-- Submit -->
    <button type="submit"
            class="mt-8 w-full py-3 bg-green-600 text-white font-semibold
                   rounded-xl hover:bg-green-700 transition shadow-lg
                   text-lg tracking-wide">
      Register Innovation
    </button>

  </form>
</main>

<!-- ── Footer ── -->
<footer class="bg-blue-900 text-white py-6 text-center text-sm">
  <p class="text-blue-200">
    &copy; <?= date('Y') ?> Community of Practice. All rights reserved.
  </p>
</footer>

<!-- ── Scripts ── -->
<script>
// Collapsible toggle
document.querySelectorAll('.toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const content = btn.nextElementSibling;
    content.classList.toggle('hidden');
  });
});

// Country dropdown based on region
const countriesByRegion = {
  'Eastern Africa': [
    'Kenya','Tanzania','Uganda','Ethiopia','Rwanda',
    'Burundi','Somalia','Djibouti','Eritrea','South Sudan'
  ],
  'Western Africa': [
    'Nigeria','Ghana','Senegal','Côte d\'Ivoire','Mali',
    'Burkina Faso','Niger','Guinea','Sierra Leone','Liberia'
  ],
  'Southern Africa': [
    'South Africa','Zimbabwe','Zambia','Mozambique',
    'Botswana','Namibia','Lesotho','Eswatini','Malawi','Angola'
  ],
  'Central Africa': [
    'DR Congo','Cameroon','Chad','Central African Republic',
    'Republic of Congo','Gabon','Equatorial Guinea','São Tomé and Príncipe'
  ],
  'Northern Africa': [
    'Egypt','Morocco','Algeria','Tunisia','Libya','Sudan','Mauritania'
  ]
};

const regionSelect  = document.getElementById('region');
const countrySelect = document.getElementById('country');

regionSelect.addEventListener('change', function () {
  const countries = countriesByRegion[this.value] || [];
  countrySelect.innerHTML = '<option value="">Select Country</option>';
  countries.forEach(c => {
    const opt = document.createElement('option');
    opt.value = c;
    opt.textContent = c;
    countrySelect.appendChild(opt);
  });
});
</script>

</body>
</html>