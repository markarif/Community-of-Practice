
<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login");
    exit;
}

// Optional: allow only innovators
$role = strtolower(trim($_SESSION['role'] ?? ''));
if ($role !== 'innovator') {
    header("Location: login");
    exit;
}

// Use external DB connection
require_once 'db.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch logged-in user details from users table
$userStmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$userStmt->execute([$user_id]);
$loggedInUser = $userStmt->fetch(PDO::FETCH_ASSOC);

if (!$loggedInUser) {
    session_unset();
    session_destroy();
    header("Location: login");
    exit;
}

$email = $loggedInUser['email'] ?? '';

// Fetch applicant details using email
$applicantStmt = $pdo->prepare("SELECT * FROM applicant WHERE email = ?");
$applicantStmt->execute([$email]);
$applicant = $applicantStmt->fetch(PDO::FETCH_ASSOC);

if (!$applicant) {
    $error = "No applicant account found for this email.";
    $innovations = [];
} else {
    // Delete innovation
    if (isset($_GET['delete'])) {
        $innovation_id = (int) $_GET['delete'];

        $stmt = $pdo->prepare("
            DELETE FROM innovation
            WHERE innovation_id = ? AND applicant_id = ?
        ");
        $stmt->execute([$innovation_id, $applicant['applicant_id']]);

        header("Location: user_dashboard?deleted=1");
        exit;
    }

    if (isset($_GET['deleted'])) {
        $success = "Innovation deleted successfully.";
    }

    // Fetch only this user's innovations
    $stmt = $pdo->prepare("
        SELECT * FROM innovation
        WHERE applicant_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$applicant['applicant_id']]);
    $innovations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSectorIcon($sector) {
    $icons = [
        'health' => '🏥',
        'education' => '🎓',
        'agriculture' => '🌾',
        'energy' => '⚡',
        'technology' => '💻'
    ];
    return $icons[strtolower($sector)] ?? '💡';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen flex flex-col pt-36">

<header class="fixed top-0 left-0 w-full bg-white shadow-lg z-50 h-28">
  <div class="max-w-7xl mx-auto flex justify-between items-center h-full px-6">

    <div>
      <a href="index">
        <img src="pictures/AI4D.png" alt="Community Logo" class="h-14 w-auto object-contain">
      </a>
    </div>

    <div class="flex-1 text-center">
      <h1 class="text-3xl font-extrabold text-blue-900">Community of Practice</h1>
    </div>

    <div class="flex items-center space-x-4">
      <img src="pictures/Logo.png" alt="Funder Logo" class="h-20 w-auto object-contain">

      <div class="flex flex-col space-y-2">
        <a href="index" class="px-5 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition shadow text-center">
          Home
        </a>
        <a href="logout" class="px-5 py-2 bg-blue-900 text-white rounded-xl hover:bg-blue-800 transition shadow text-center">
          Logout
        </a>
      </div>
    </div>

  </div>
</header>

<main class="flex-grow px-6 pb-20">
  <div class="max-w-7xl mx-auto">

    <div class="mb-8">
      <h2 class="text-3xl font-bold text-blue-900">My Dashboard</h2>
      <p class="text-gray-600 mt-1">
        Welcome, <?= htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) ?>
      </p>
    </div>

    <?php if ($success): ?>
      <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg shadow">
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg shadow">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <div class="mb-6 flex justify-between items-center">
      <h3 class="text-2xl font-semibold text-blue-800">My Innovations</h3>
      <a href="register_innovation"
         class="px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition shadow-lg">
        + Add New Innovation
      </a>
    </div>

    <?php if (!empty($innovations)): ?>
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <?php foreach ($innovations as $row): ?>
          <div class="bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between border border-blue-100">
            <div>
              <div class="flex items-center gap-3 mb-4">
                <div class="text-4xl"><?= getSectorIcon($row['sector']) ?></div>
                <div>
                  <h4 class="text-xl font-bold text-blue-900">
                    <?= htmlspecialchars($row['innovation_title']) ?>
                  </h4>
                  <p class="text-sm text-gray-500">
                    <?= htmlspecialchars($row['sector']) ?> | <?= htmlspecialchars($row['development_stage']) ?>
                  </p>
                </div>
              </div>

              <div class="space-y-2 text-sm text-gray-700">
                <p>
                  <span class="font-semibold text-blue-800">Executive Summary:</span>
                  <?= !empty($row['executive_summary']) ? htmlspecialchars(mb_strimwidth($row['executive_summary'], 0, 100, '...')) : 'No data available' ?>
                </p>

                <p>
                  <span class="font-semibold text-blue-800">Problem Statement:</span>
                  <?= !empty($row['problem_statement']) ? htmlspecialchars(mb_strimwidth($row['problem_statement'], 0, 100, '...')) : 'No data available' ?>
                </p>

                <p>
                  <span class="font-semibold text-blue-800">Created:</span>
                  <?= htmlspecialchars($row['created_at'] ?? date('Y-m-d')) ?>
                </p>
              </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
              <a href="innovation_details?id=<?= (int)$row['innovation_id'] ?>"
                 class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                View
              </a>

              <a href="edit_innovation?id=<?= (int)$row['innovation_id'] ?>"
                 class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                Edit
              </a>

              <a href="user_dashboard?delete=<?= (int)$row['innovation_id'] ?>"
                 onclick="return confirm('Are you sure you want to delete this innovation?');"
                 class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                Delete
              </a>
            </div>

          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="bg-white rounded-xl shadow p-8 text-center text-gray-600">
        You have not registered any innovation yet.
      </div>
    <?php endif; ?>

  </div>
</main>

</body>
</html>