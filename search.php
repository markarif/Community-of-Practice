<?php
// Database connection
$host = '127.0.0.1';
$db   = 'innovations';
$user = 'root';
$pass = ''; // XAMPP default root password is empty
$charset = 'utf8';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=$charset",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get filters from GET parameters
$sector = $_GET['sector'] ?? '';
$stage  = $_GET['stage'] ?? '';

// Prepare query to get all matching records
$query = "
    SELECT i.innovation_id, i.innovation_title, i.sector, i.development_stage,
           a.first_name, a.last_name, a.country, a.region
    FROM innovation i
    JOIN applicant a ON i.applicant_id = a.applicant_id
    WHERE (:sector = '' OR i.sector = :sector)
      AND (:stage = '' OR i.development_stage = :stage)
    ORDER BY i.innovation_title ASC
";

$stmt = $pdo->prepare($query);
$stmt->bindValue(':sector', $sector);
$stmt->bindValue(':stage', $stage);
$stmt->execute();

$results = $stmt->fetchAll();

// Return results as JSON for your dashboard JS to display
echo json_encode($results);
?>
