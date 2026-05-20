<?php
session_start();

// Redirect if not logged in or not an innovator
if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='innovator'){
    header("Location: login");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=innovations;charset=utf8mb4",
               "root","",[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// Fetch innovations for this innovator
$stmt = $pdo->prepare("SELECT * FROM innovation WHERE applicant_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$innovations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Function for sector icon
function getSectorIcon($sector){
    $icons = [
        'health'=>'🏥',
        'education'=>'🎓',
        'agriculture'=>'🌾',
        'energy'=>'⚡',
        'technology'=>'💻'
    ];
    return $icons[strtolower($sector)] ?? '💡';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Innovator Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 min-h-screen">

<!-- Header -->
<header class="bg-white shadow-md p-5 flex justify-between items-center sticky top-0 z-50">
    <div class="flex items-center space-x-3">
        <a href="innovator_dashboard.php"><img src="pictures/Logo.png" class="h-16" alt="Logo"></a>
        <h1 class="text-2xl font-bold text-blue-700">Innovator Dashboard</h1>
    </div>
    <div class="flex items-center space-x-4">
        <span class="font-medium">Hello, <?= htmlspecialchars($user_name) ?></span>
        <a href="logout.php" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Logout</a>
    </div>
</header>

<!-- Main Content -->
<main class="max-w-7xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-blue-700">Your Innovations</h2>
        <a href="register_innovation.php" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            + Add Innovation
        </a>
    </div>

    <?php if($innovations): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($innovations as $row): ?>
            <div class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition flex flex-col justify-between h-full">
                <div class="text-center text-5xl mb-3"><?= getSectorIcon($row['sector']) ?></div>
                <div class="space-y-1">
                    <p><b>Title:</b> <?= htmlspecialchars($row['innovation_title']) ?></p>
                    <p><b>Stage:</b> <?= htmlspecialchars($row['development_stage']) ?></p>
                    <p><b>Description:</b> <?= htmlspecialchars(substr($row['description'],0,80)) ?>...</p>
                </div>
                <div class="mt-4 flex justify-between">
                    <a href="edit_innovation.php?id=<?= $row['innovation_id'] ?>"
                       class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition text-sm">Edit</a>
                    <a href="innovation_details.php?id=<?= $row['innovation_id'] ?>"
                       class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">View</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-gray-500 mt-10">You have not registered any innovations yet.</p>
    <?php endif; ?>

</main>
</body>
</html>