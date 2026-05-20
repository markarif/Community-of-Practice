<?php
// ----------------------------
// innovation_details.php
// ----------------------------

require_once 'db.php';

function getSectorIcon($sector) {
    $icons = [
        'health'      => '🏥',
        'education'   => '🎓',
        'agriculture' => '🌾',
        'energy'      => '⚡',
        'technology'  => '💻',
    ];
    return $icons[strtolower($sector)] ?? '💡';
}

// Validate ID
$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("
        <div style='font-family:Arial;max-width:600px;margin:80px auto;
                    padding:30px;background:#fff0f0;border-left:5px solid #e74c3c;
                    border-radius:8px;text-align:center;'>
            <h2 style='color:#c0392b;'>Invalid Innovation</h2>
            <p>No valid innovation ID was provided.</p>
            <a href='dashboards.php'
               style='display:inline-block;margin-top:16px;padding:10px 20px;
                      background:#1e3a5f;color:white;border-radius:8px;
                      text-decoration:none;'>← Back to Dashboard</a>
        </div>
    ");
}

// Fetch innovation + applicant
$stmt = $pdo->prepare("
    SELECT i.*, a.first_name, a.last_name,
           a.institution_name, a.country, a.region
    FROM innovation i
    JOIN applicant a ON i.applicant_id = a.applicant_id
    WHERE i.innovation_id = ?
");
$stmt->execute([(int)$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die("
        <div style='font-family:Arial;max-width:600px;margin:80px auto;
                    padding:30px;background:#fff0f0;border-left:5px solid #e74c3c;
                    border-radius:8px;text-align:center;'>
            <h2 style='color:#c0392b;'>Innovation Not Found</h2>
            <p>This innovation does not exist or has been removed.</p>
            <a href='dashboards.php'
               style='display:inline-block;margin-top:16px;padding:10px 20px;
                      background:#1e3a5f;color:white;border-radius:8px;
                      text-decoration:none;'>← Back to Dashboard</a>
        </div>
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($row['innovation_title']) ?> — Innovation Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 min-h-screen flex flex-col pt-28">

<!-- ── Header ── -->
<header class="fixed top-0 left-0 w-full bg-white shadow z-50">
  <div class="max-w-7xl mx-auto flex justify-between items-center px-6 h-28">

    <!-- Left Logo -->
    <a href="index.php" class="flex items-center h-full">
      <img src="pictures/AI4D.png" alt="AI4D Logo"
           class="h-14 w-auto object-contain">
    </a>

    <!-- Center Title -->
    <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-900
               text-center flex-1">
      Community of Practice
    </h1>

    <!-- Right: Logo + Nav -->
    <div class="flex items-center space-x-4 h-full">
      <img src="pictures/Logo.png" alt="Logo"
           class="h-20 w-auto object-contain">

      <div class="flex flex-col space-y-2">
        <a href="index.php"
           class="px-4 py-2 bg-blue-900 text-white rounded-lg
                  hover:bg-blue-800 transition shadow text-sm
                  font-semibold text-center">
          Home
        </a>
        <a href="dashboards.php"
           class="px-4 py-2 bg-green-600 text-white rounded-lg
                  hover:bg-green-700 transition shadow text-sm
                  font-semibold text-center">
          Dashboard
        </a>
      </div>
    </div>

  </div>
</header>

<!-- ── Main Content ── -->
<main class="flex-grow max-w-4xl mx-auto w-full mt-10 mb-16 px-4">

  <div class="bg-white rounded-2xl shadow-lg p-8">

    <!-- Innovation Header -->
    <div class="flex items-start gap-4 mb-4">
      <div class="text-6xl flex-shrink-0">
        <?= getSectorIcon($row['sector']) ?>
      </div>
      <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-blue-900 leading-tight">
          <?= htmlspecialchars($row['innovation_title']) ?>
        </h1>
        <div class="mt-2 flex flex-wrap gap-2">
          <span class="px-3 py-1 text-xs font-semibold bg-blue-100
                       text-blue-700 rounded-full">
            <?= htmlspecialchars($row['sector']) ?>
          </span>
          <span class="px-3 py-1 text-xs font-semibold bg-green-100
                       text-green-700 rounded-full">
            Stage: <?= htmlspecialchars($row['development_stage']) ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Innovator Info Card -->
    <div class="mb-6 p-5 bg-blue-50 rounded-xl border border-blue-100">
      <h2 class="text-base font-bold text-blue-900 mb-3 uppercase
                 tracking-wide text-sm">
        Innovator
      </h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-gray-700">
        <p>
          <span class="font-semibold">Name:</span>
          <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
        </p>
        <p>
          <span class="font-semibold">Institution:</span>
          <?= htmlspecialchars($row['institution_name'] ?: 'N/A') ?>
        </p>
        <p>
          <span class="font-semibold">Region:</span>
          <?= htmlspecialchars($row['region'] ?: 'N/A') ?>
        </p>
        <p>
          <span class="font-semibold">Country:</span>
          <?= htmlspecialchars($row['country'] ?: 'N/A') ?>
        </p>
      </div>
    </div>

    <!-- Collapsible Sections -->
    <?php
    $sections = [
      'Executive Summary'  => $row['executive_summary'],
      'Background'         => $row['background'],
      'Description'        => $row['description'],
      'Problem Statement'  => $row['problem_statement'],
      'Objectives'         => $row['objectives'],
    ];

    foreach ($sections as $title => $content):
      $isEmpty = empty(trim($content ?? ''));
    ?>
      <div class="mb-3 border border-blue-100 rounded-xl overflow-hidden">

        <button type="button"
                class="toggle-section w-full text-left px-5 py-3
                       bg-blue-50 hover:bg-blue-100 transition
                       font-semibold text-blue-900 flex justify-between
                       items-center">
          <span><?= $title ?></span>
          <span class="toggle-icon text-blue-400 text-lg">▼</span>
        </button>

        <div class="section-content hidden px-5 py-4 text-sm
                    text-gray-700 leading-relaxed bg-white">
          <?php if ($isEmpty): ?>
            <span class="text-gray-400 italic">No information provided.</span>
          <?php else: ?>
            <?= nl2br(htmlspecialchars($content)) ?>
          <?php endif; ?>
        </div>

      </div>
    <?php endforeach; ?>

    <!-- Links Section -->
    <div class="mb-3 border border-blue-100 rounded-xl overflow-hidden">
      <button type="button"
              class="toggle-section w-full text-left px-5 py-3
                     bg-blue-50 hover:bg-blue-100 transition
                     font-semibold text-blue-900 flex justify-between
                     items-center">
        <span>🔗 Links / References</span>
        <span class="toggle-icon text-blue-400 text-lg">▼</span>
      </button>

      <div class="section-content hidden px-5 py-4 text-sm bg-white">
        <?php if (!empty($row['links_available'])): ?>
          <a href="<?= htmlspecialchars($row['links_available']) ?>"
             target="_blank"
             rel="noopener noreferrer"
             class="text-blue-600 hover:underline break-all">
            <?= htmlspecialchars($row['links_available']) ?>
          </a>
        <?php else: ?>
          <span class="text-gray-400 italic">No links provided.</span>
        <?php endif; ?>
      </div>
    </div>

    <!-- Date Added -->
    <p class="text-xs text-gray-400 mt-6">
      Added on:
      <?= !empty($row['created_at'])
          ? date('F j, Y', strtotime($row['created_at']))
          : date('F j, Y') ?>
    </p>

    <!-- Back Button -->
    <a href="dashboards.php"
       class="inline-block mt-5 px-6 py-3 bg-blue-900 text-white
              font-semibold rounded-xl hover:bg-blue-800 transition
              shadow-md text-sm">
      ← Back to Dashboard
    </a>

  </div>
</main>

<!-- ── Footer ── -->
<footer class="bg-blue-900 text-white py-10 w-full">
  <div class="max-w-7xl mx-auto px-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4
                gap-10 text-center sm:text-left">

      <!-- About -->
      <div>
        <h3 class="font-bold text-lg mb-3">About</h3>
        <p class="text-blue-200 text-sm leading-relaxed">
          We are a continental community of innovators, project builders,
          and change-makers collaborating to drive impact across Africa.
        </p>
        <a href="https://acts-net.org/programme/acaii/"
           target="_blank" rel="noopener noreferrer"
           class="inline-block mt-3 px-5 py-2 bg-white text-blue-700
                  font-semibold rounded-lg hover:bg-gray-100
                  transition shadow text-sm">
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
           class="inline-block mt-3 px-5 py-2 bg-white text-blue-700
                  font-semibold rounded-lg hover:bg-gray-100
                  transition shadow text-sm">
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
          <div class="h-20 w-32 flex items-center justify-center
                      bg-white p-2 rounded shadow">
            <img src="pictures/idrc.jpg" alt="IDRC"
                 class="max-h-full max-w-full object-contain">
          </div>
          <div class="h-20 w-32 flex items-center justify-center
                      bg-white p-2 rounded shadow">
            <img src="pictures/fcdouk.jpg" alt="FCDO UK"
                 class="max-h-full max-w-full object-contain">
          </div>
        </div>
      </div>

    </div>

    <div class="mt-8 border-t border-blue-500 pt-4
                text-center text-blue-200 text-xs">
      &copy; <?= date('Y') ?> Community of Practice. All rights reserved.
    </div>

  </div>
</footer>

<!-- ── Scripts ── -->
<script>
document.querySelectorAll('.toggle-section').forEach(button => {
  button.addEventListener('click', () => {
    const content = button.nextElementSibling;
    const icon    = button.querySelector('.toggle-icon');

    content.classList.toggle('hidden');
    icon.textContent = content.classList.contains('hidden') ? '▼' : '▲';
  });
});
</script>

</body>
</html>