<?php
// ----------------------------
// dashboards.php
// ----------------------------

require_once 'db.php';

// Fetch filter options
$regions   = $pdo->query("SELECT DISTINCT region FROM applicant ORDER BY region ASC")->fetchAll(PDO::FETCH_COLUMN);
$countries = $pdo->query("SELECT DISTINCT country FROM applicant ORDER BY country ASC")->fetchAll(PDO::FETCH_COLUMN);
$sectors   = $pdo->query("SELECT DISTINCT sector FROM innovation ORDER BY sector ASC")->fetchAll(PDO::FETCH_COLUMN);
$stages    = $pdo->query("SELECT DISTINCT development_stage FROM innovation ORDER BY development_stage ASC")->fetchAll(PDO::FETCH_COLUMN);

// Handle filters
$sector  = $_GET['sector']  ?? '';
$stage   = $_GET['stage']   ?? '';
$region  = $_GET['region']  ?? '';
$country = $_GET['country'] ?? '';

// Pagination
$page   = max(1, (int)($_GET['page']  ?? 1));
$limit  = (int)($_GET['limit'] ?? 9);
$offset = ($page - 1) * $limit;

// Base SQL
$sql = "FROM innovation i
        JOIN applicant a ON i.applicant_id = a.applicant_id
        WHERE 1";

$params = [];

if ($sector) {
    $sql .= " AND i.sector = :sector";
    $params[':sector'] = $sector;
}
if ($stage) {
    $sql .= " AND i.development_stage = :stage";
    $params[':stage'] = $stage;
}
if ($region) {
    $sql .= " AND a.region = :region";
    $params[':region'] = $region;
}
if ($country) {
    $sql .= " AND a.country = :country";
    $params[':country'] = $country;
}

// Count total matching records
$countStmt = $pdo->prepare("SELECT COUNT(*) " . $sql);
$countStmt->execute($params);
$totalRecords = (int)$countStmt->fetchColumn();
$totalPages   = max(1, ceil($totalRecords / $limit));

// Fetch paginated data
$dataSql = "SELECT i.*, a.first_name, a.last_name,
                   a.institution_name, a.country, a.region
            " . $sql . "
            ORDER BY i.created_at DESC
            LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($dataSql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sector icons helper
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Innovator Dashboard — Community of Practice</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen flex flex-col pt-28">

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
           class="px-5 py-2 bg-blue-900 text-white rounded-lg
                  hover:bg-blue-800 transition shadow text-sm
                  font-semibold text-center">
          Home
        </a>
        <a href="register_innovation.php"
           class="px-5 py-2 bg-green-600 text-white rounded-lg
                  hover:bg-green-700 transition shadow text-sm
                  font-semibold text-center">
          Register
        </a>
      </div>
    </div>

  </div>
</header>

<!-- ── Page Title ── -->
<div class="max-w-7xl mx-auto px-6 mt-6 mb-2">
  <h2 class="text-2xl sm:text-3xl font-extrabold text-blue-900">
    AI Innovations Search
  </h2>
  <p class="text-gray-500 text-sm mt-1">
    <?= number_format($totalRecords) ?> innovation<?= $totalRecords !== 1 ? 's' : '' ?> found
  </p>
</div>

<!-- ── Filters ── -->
<form method="GET"
      class="flex flex-wrap gap-4 justify-center mb-8
             items-end px-6 max-w-7xl mx-auto">

  <?php
  $filters = [
    'sector'  => [$sectors,   'Sector'],
    'stage'   => [$stages,    'Development Stage'],
    'region'  => [$regions,   'Region'],
    'country' => [$countries, 'Country'],
  ];
  foreach ($filters as $name => [$list, $label]):
  ?>
  <div class="flex flex-col">
    <label class="text-sm font-medium mb-1 text-gray-700">
      <?= $label ?>
    </label>
    <select name="<?= $name ?>"
            class="p-2 border rounded focus:outline-none
                   focus:ring-2 focus:ring-blue-400 bg-white">
      <option value="">All</option>
      <?php foreach ($list as $item): ?>
        <option value="<?= htmlspecialchars($item) ?>"
          <?= (($_GET[$name] ?? '') === $item) ? 'selected' : '' ?>>
          <?= htmlspecialchars($item) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php endforeach; ?>

  <!-- Results per page -->
  <div class="flex flex-col">
    <label class="text-sm font-medium mb-1 text-gray-700">
      Per page
    </label>
    <select name="limit"
            class="p-2 border rounded focus:outline-none
                   focus:ring-2 focus:ring-blue-400 bg-white">
      <?php foreach ([6, 9, 12, 18, 24] as $l): ?>
        <option value="<?= $l ?>"
          <?= $limit === $l ? 'selected' : '' ?>>
          <?= $l ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <input type="hidden" name="page" value="1">

  <button type="submit"
          class="bg-green-600 text-white px-6 py-2 rounded-lg
                 hover:bg-green-700 transition shadow font-semibold">
    Filter
  </button>

  <a href="dashboards.php"
     class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg
            hover:bg-gray-300 transition shadow font-semibold">
    Clear
  </a>

</form>

<!-- ── Results Grid ── -->
<?php if ($results): ?>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3
              gap-8 px-6 max-w-7xl mx-auto">
    <?php foreach ($results as $row): ?>
      <a href="innovation_details.php?id=<?= (int)$row['innovation_id'] ?>"
         class="block h-full">
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl
                    transition h-full flex flex-col justify-between
                    hover:scale-[1.02] duration-200">

          <!-- Sector Icon -->
          <div class="text-5xl text-center mb-4">
            <?= getSectorIcon($row['sector']) ?>
          </div>

          <!-- Details -->
          <div class="space-y-2 text-sm flex-1">
            <p>
              <span class="font-semibold text-gray-700">Title:</span>
              <?= htmlspecialchars($row['innovation_title']) ?>
            </p>
            <p>
              <span class="font-semibold text-gray-700">Sector:</span>
              <?= htmlspecialchars($row['sector']) ?>
            </p>
            <p>
              <span class="font-semibold text-gray-700">Stage:</span>
              <?= htmlspecialchars($row['development_stage']) ?>
            </p>
            <p>
              <span class="font-semibold text-gray-700">Innovator:</span>
              <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
            </p>
            <p>
              <span class="font-semibold text-gray-700">Institution:</span>
              <?= htmlspecialchars($row['institution_name']) ?>
            </p>
            <p class="text-gray-500">
              <span class="font-semibold">Country:</span>
              <?= htmlspecialchars($row['country']) ?>
            </p>
            <p class="text-gray-500">
              <span class="font-semibold">Region:</span>
              <?= htmlspecialchars($row['region']) ?>
            </p>
          </div>

          <!-- CTA -->
          <div class="mt-5 text-center">
            <span class="inline-block px-5 py-2 bg-green-600 text-white
                         font-semibold rounded-lg hover:bg-green-700
                         transition shadow text-sm">
              View Details →
            </span>
          </div>

        </div>
      </a>
    <?php endforeach; ?>
  </div>

<?php else: ?>
  <div class="text-center mt-16 text-gray-400">
    <div class="text-6xl mb-4">🔍</div>
    <p class="text-xl font-semibold">No innovations found.</p>
    <p class="text-sm mt-2">Try adjusting your filters or
      <a href="dashboards.php" class="text-blue-600 underline">clear all</a>.
    </p>
  </div>
<?php endif; ?>

<!-- ── Pagination ── -->
<?php if ($totalPages > 1): ?>
  <div class="flex justify-center mt-10 mb-6 gap-2 flex-wrap">

    <?php
    $query = $_GET;

    // Prev
    if ($page > 1):
      $query['page'] = $page - 1;
    ?>
      <a href="?<?= http_build_query($query) ?>"
         class="px-4 py-2 border rounded bg-white hover:bg-gray-100
                transition font-medium">
        ← Prev
      </a>
    <?php endif; ?>

    <!-- Page numbers -->
    <?php for ($p = 1; $p <= $totalPages; $p++):
      $query['page'] = $p;
    ?>
      <a href="?<?= http_build_query($query) ?>"
         class="px-4 py-2 border rounded transition font-medium
                <?= $p === $page
                    ? 'bg-blue-600 text-white border-blue-600'
                    : 'bg-white hover:bg-gray-100' ?>">
        <?= $p ?>
      </a>
    <?php endfor; ?>

    <!-- Next -->
    <?php if ($page < $totalPages):
      $query['page'] = $page + 1;
    ?>
      <a href="?<?= http_build_query($query) ?>"
         class="px-4 py-2 border rounded bg-white hover:bg-gray-100
                transition font-medium">
        Next →
      </a>
    <?php endif; ?>

  </div>
<?php endif; ?>

<!-- ── Footer ── -->
<footer class="bg-blue-900 text-white py-10 mt-12">
  <div class="max-w-7xl mx-auto px-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4
                gap-10 text-center sm:text-left">

      <!-- About -->
      <div>
        <h3 class="font-bold text-lg mb-3">About</h3>
        <p class="text-blue-200 text-sm leading-relaxed">
          We are a continental community of AI innovators, project builders,
          and change-makers collaborating to drive impact across Africa.
        </p>
        <a href="https://acts-net.org/programme/acaii/"
           target="_blank" rel="noopener noreferrer"
           class="inline-block mt-4 px-5 py-2 bg-white text-blue-700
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
           class="inline-block mt-4 px-5 py-2 bg-white text-blue-700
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

    <div class="mt-10 border-t border-blue-500 pt-4
                text-center text-blue-200 text-xs">
      &copy; <?= date('Y') ?> Community of Practice. All rights reserved.
    </div>

  </div>
</footer>

</body>
</html>