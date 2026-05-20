<?php
// DB connection
$host = 'localhost';
$db = 'innovations';
$user = 'root';
$pass = '';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB Connection failed: ".$e->getMessage());
}

// Fetch distinct regions and countries
$regions = $pdo->query("SELECT DISTINCT region FROM applicant ORDER BY region ASC")->fetchAll(PDO::FETCH_COLUMN);
$countries = $pdo->query("SELECT DISTINCT country FROM applicant ORDER BY country ASC")->fetchAll(PDO::FETCH_COLUMN);

// Fetch unique sectors and stages
$sectors = $pdo->query("SELECT DISTINCT sector FROM innovation ORDER BY sector ASC")->fetchAll(PDO::FETCH_COLUMN);
$stages = $pdo->query("SELECT DISTINCT development_stage FROM innovation ORDER BY development_stage ASC")->fetchAll(PDO::FETCH_COLUMN);

// Handle filters
$region = $_GET['region'] ?? '';
$country = $_GET['country'] ?? '';
$sector = $_GET['sector'] ?? '';
$stage = $_GET['stage'] ?? '';

// Base SQL
$sql = "SELECT i.*, a.first_name, a.last_name, a.institution_name, a.country, a.region
        FROM innovation i
        JOIN applicant a ON i.innovation_id = a.applicant_id
        WHERE 1";

$params = [];

if ($region) { $sql .= " AND a.region = :region"; $params[':region'] = $region; }
if ($country) { $sql .= " AND a.country = :country"; $params[':country'] = $country; }
if ($sector) { $sql .= " AND i.sector = :sector"; $params[':sector'] = $sector; }
if ($stage) { $sql .= " AND i.development_stage = :stage"; $params[':stage'] = $stage; }

$sql .= " ORDER BY i.innovation_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getSectorIcon($sector) {
    $icons = [
        'health' => '🏥',
        'education' => '🎓',
        'agriculture' => '🌾',
        'energy' => '⚡',
        'technology' => '💻',
    ];
    return $icons[strtolower($sector)] ?? '💡';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community of Innovators</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen flex flex-col pt-28">

<!-- Header -->
<header class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-4 sm:p-5">
        <div class="flex items-center space-x-3">
            <img src="pictures/Logo.png" alt="Community of Practice Logo" class="h-14 sm:h-16 md:h-20 w-auto object-contain hover:scale-105 transition duration-300">
            <h1 class="text-xl sm:text-2xl font-extrabold text-blue-700">Community of Practice</h1>
        </div>
        <nav class="space-x-2 sm:space-x-4">
            <a href="index" class="px-4 sm:px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow">Home</a>
        </nav>
    </div>
</header>

<!-- Page Title -->
<h1 class="text-4xl sm:text-5xl font-extrabold mb-6 text-blue-800 text-center">Collaborate with Innovators</h1>

<!-- Filters -->
<form method="GET" class="mb-6 flex gap-4 flex-wrap justify-center">
    <select name="region" class="p-2 border rounded">
        <option value="">All Regions</option>
        <?php foreach($regions as $r): ?>
            <option value="<?= htmlspecialchars($r) ?>" <?= $region==$r?'selected':'' ?>><?= htmlspecialchars($r) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="country" class="p-2 border rounded">
        <option value="">All Countries</option>
        <?php foreach($countries as $c): ?>
            <option value="<?= htmlspecialchars($c) ?>" <?= $country==$c?'selected':'' ?>><?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="sector" class="p-2 border rounded">
        <option value="">All Sectors</option>
        <?php foreach($sectors as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>" <?= $sector==$s?'selected':'' ?>><?= htmlspecialchars($s) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="stage" class="p-2 border rounded">
        <option value="">All Stages</option>
        <?php foreach($stages as $st): ?>
            <option value="<?= htmlspecialchars($st) ?>" <?= $stage==$st?'selected':'' ?>><?= htmlspecialchars($st) ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="bg-blue-600 text-white px-4 rounded">Filter</button>
</form>

<!-- Innovators Grid -->
<?php if (!empty($results)): ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6">
        <?php foreach($results as $row): ?>
            <a href="innovation_details?id=<?= $row['innovation_id'] ?>" class="block h-full">
                <div class="flex flex-col justify-between h-full p-6 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 cursor-pointer">
                    
                    <div class="text-5xl mb-4 text-center"><?= getSectorIcon($row['sector']) ?></div>

                    <div class="flex-1 flex flex-col justify-between space-y-2 text-left">
                        <p class="text-gray-800"><span class="font-semibold">Innovation Title:</span> <?= htmlspecialchars($row['innovation_title']) ?></p>
                        <p class="text-gray-800"><span class="font-semibold">Development Stage:</span> <?= htmlspecialchars($row['development_stage']) ?></p>
                        <p class="text-gray-800"><span class="font-semibold">Name:</span> <?= htmlspecialchars($row['first_name'].' '.$row['last_name']) ?></p>
                        <p class="text-gray-800"><span class="font-semibold">Institution:</span> <?= htmlspecialchars($row['institution_name']) ?></p>
                        <p class="text-gray-500 text-sm"><span class="font-semibold">Country:</span> <?= htmlspecialchars($row['country']) ?></p>
                        <p class="text-gray-500 text-sm"><span class="font-semibold">Region:</span> <?= htmlspecialchars($row['region']) ?></p>
                    </div>

                    <div class="mt-4 text-center">
                        <span class="inline-block px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition shadow">
                            View Details
                        </span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="text-center text-gray-500 mt-12 text-lg">No innovators found for the selected filters.</div>
<?php endif; ?>

<!-- Footer -->
<footer class="py-8 bg-blue-700 text-white text-center">
    <div class="max-w-7xl mx-auto space-y-4 px-6">
        <a href="https://acts-net.org/programme/acaii/" class="inline-block px-6 py-2 bg-white text-blue-700 font-semibold rounded-lg hover:bg-gray-100 transition shadow">Who We Are</a>
        <p class="text-sm md:text-base">We are a continental community of innovators, project builders, and change-makers collaborating to drive impact across Africa.</p>
        <h2 class="text-2xl font-bold">Let’s Connect</h2>
        <p class="text-sm md:text-base">Let’s collaborate, partner, or grow together.</p>
        <a href="contact" class="inline-block px-6 py-2 bg-white text-blue-700 font-semibold rounded-lg hover:bg-gray-100 transition shadow">Connect With Us</a>
        <p class="text-xs text-blue-200">&copy; <?= date('Y') ?> Community of Practice. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
