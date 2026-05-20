<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Require login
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

// DB connection
require_once 'db.php';

$user_id = (int) $_SESSION['user_id'];
$innovation_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($innovation_id <= 0) {
    die("Invalid innovation ID.");
}

$sectors = ['Health', 'Education', 'Agriculture', 'Energy', 'Technology'];
$stages = ['Idea', 'Prototype', 'Pilot', 'Scale', 'Established'];

// Get logged-in user's email from users table
$userStmt = $pdo->prepare("SELECT email FROM users WHERE user_id = ?");
$userStmt->execute([$user_id]);
$loggedInUser = $userStmt->fetch();

if (!$loggedInUser) {
    session_unset();
    session_destroy();
    header("Location: login");
    exit;
}

$email = $loggedInUser['email'];

// Fetch the innovation only if it belongs to the logged-in applicant
$stmt = $pdo->prepare("
    SELECT i.*, a.email
    FROM innovation i
    INNER JOIN applicant a ON i.applicant_id = a.applicant_id
    WHERE i.innovation_id = ? AND a.email = ?
");
$stmt->execute([$innovation_id, $email]);
$row = $stmt->fetch();

if (!$row) {
    die("Innovation not found or access denied.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $innovation_title = trim($_POST['innovation_title'] ?? '');
    $sector = trim($_POST['sector'] ?? '');
    $development_stage = trim($_POST['development_stage'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $problem_statement = trim($_POST['problem_statement'] ?? '');
    $executive_summary = trim($_POST['executive_summary'] ?? '');
    $objectives = trim($_POST['objectives'] ?? '');
    $background = trim($_POST['background'] ?? '');
    $links_available = trim($_POST['links_available'] ?? '');

    if ($innovation_title === '' || $sector === '' || $development_stage === '') {
        $error = "Please fill in all required fields.";
    } elseif (!in_array($sector, $sectors, true)) {
        $error = "Invalid sector selected.";
    } elseif (!in_array($development_stage, $stages, true)) {
        $error = "Invalid development stage selected.";
    } else {
        try {
            $update = $pdo->prepare("
                UPDATE innovation
                SET innovation_title = ?,
                    sector = ?,
                    development_stage = ?,
                    description = ?,
                    problem_statement = ?,
                    executive_summary = ?,
                    objectives = ?,
                    background = ?,
                    links_available = ?
                WHERE innovation_id = ?
            ");

            $update->execute([
                $innovation_title,
                $sector,
                $development_stage,
                $description,
                $problem_statement,
                $executive_summary,
                $objectives,
                $background,
                $links_available,
                $innovation_id
            ]);

            header("Location: user_dashboard?updated=1");
            exit;
        } catch (PDOException $e) {
            $error = "Update failed: " . $e->getMessage();
        }
    }

    // Keep entered values in the form if validation fails
    $row['innovation_title'] = $innovation_title;
    $row['sector'] = $sector;
    $row['development_stage'] = $development_stage;
    $row['description'] = $description;
    $row['problem_statement'] = $problem_statement;
    $row['executive_summary'] = $executive_summary;
    $row['objectives'] = $objectives;
    $row['background'] = $background;
    $row['links_available'] = $links_available;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Innovation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen p-6">

<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-8">
    <h1 class="text-3xl font-bold text-blue-900 mb-6">Edit Innovation</h1>

    <?php if ($error): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

        <div>
            <label class="block mb-2 font-medium">Title *</label>
            <input
                type="text"
                name="innovation_title"
                value="<?= htmlspecialchars($row['innovation_title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                class="w-full p-2 border rounded"
                required
            >
        </div>

        <div>
            <label class="block mb-2 font-medium">Sector *</label>
            <select name="sector" class="w-full p-2 border rounded" required>
                <?php foreach ($sectors as $s): ?>
                    <option value="<?= htmlspecialchars($s, ENT_QUOTES, 'UTF-8') ?>" <?= trim((string)($row['sector'] ?? '')) === $s ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-medium">Development Stage *</label>
            <select name="development_stage" class="w-full p-2 border rounded" required>
                <?php foreach ($stages as $st): ?>
                    <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= trim((string)($row['development_stage'] ?? '')) === $st ? 'selected' : '' ?>>
                        <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-medium">Executive Summary</label>
            <textarea name="executive_summary" rows="3" class="w-full p-2 border rounded"><?= htmlspecialchars($row['executive_summary'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">Background</label>
            <textarea name="background" rows="3" class="w-full p-2 border rounded"><?= htmlspecialchars($row['background'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">Problem Statement</label>
            <textarea name="problem_statement" rows="3" class="w-full p-2 border rounded"><?= htmlspecialchars($row['problem_statement'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">Objectives</label>
            <textarea name="objectives" rows="3" class="w-full p-2 border rounded"><?= htmlspecialchars($row['objectives'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">Description</label>
            <textarea name="description" rows="3" class="w-full p-2 border rounded"><?= htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">Links</label>
            <input
                type="url"
                name="links_available"
                value="<?= htmlspecialchars($row['links_available'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                class="w-full p-2 border rounded"
            >
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition">
                Save Changes
            </button>
            <a href="user_dashboard" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-xl hover:bg-gray-400 transition">
                Cancel
            </a>
        </div>

    </form>
</div>

</body>
</html>