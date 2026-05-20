<?php
$host = '127.0.0.1';
$db   = 'innovations';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];
$pdo = new PDO($dsn, $user, $pass, $options);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = "SELECT i.*, a.first_name, a.last_name, a.email, a.institution_name, a.region, a.country
          FROM innovation i
          JOIN applicant a ON i.applicant_id = a.applicant_id
          WHERE i.innovation_id = :id";

$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if(!$data) {
    echo "Innovation not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Innovation Details</title>
<style>
body { font-family: Arial; padding: 20px; }
h2 { margin-bottom: 10px; }
p { margin: 5px 0; }
</style>
</head>
<body>

<h2>Innovation Details</h2>
<p><strong>Innovator:</strong> <?= $data['first_name'] . ' ' . $data['last_name'] ?></p>
<p><strong>Email:</strong> <?= $data['email'] ?></p>
<p><strong>Institution:</strong> <?= $data['institution_name'] ?></p>
<p><strong>Country:</strong> <?= $data['country'] ?></p>
<p><strong>Region:</strong> <?= $data['region'] ?></p>
<p><strong>Innovation Title:</strong> <?= $data['innovation_title'] ?></p>
<p><strong>Sector / Focus Area:</strong> <?= $data['sector'] ?></p>
<p><strong>Development Stage:</strong> <?= $data['development_stage'] ?></p>
<p><strong>Executive Summary:</strong> <?= $data['executive_summary'] ?></p>
<p><strong>Background:</strong> <?= $data['background'] ?></p>
<p><strong>Problem Statement:</strong> <?= $data['problem_statement'] ?></p>
<p><strong>Objectives:</strong> <?= $data['objectives'] ?></p>
<p><strong>Description:</strong> <?= $data['description'] ?></p>
<p><strong>Target Beneficiaries:</strong> <?= $data['target_beneficiaries'] ?></p>
<p><strong>Expected Impact / Use Cases:</strong> <?= $data['expected_impact_use_cases'] ?></p>
<p><strong>Scaling Innovation:</strong> <?= $data['scaling_innovation'] ?></p>

</body>
</html>
