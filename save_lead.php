<?php
require_once __DIR__ . '/db.php';


// تحقق أساسي
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$country = trim($_POST['country'] ?? '');
$employee = trim($_POST['employee'] ?? '');
$comments = $_POST['comments'] ?? [];


if(!$name || !$phone || !$country || !$employee){
header('Location: index.php?error=1');
exit;
}


$pdo->beginTransaction();
try {
$stmt = $pdo->prepare("INSERT INTO leads (name, phone, country, employee) VALUES (?,?,?,?)");
$stmt->execute([$name, $phone, $country, $employee]);
$leadId = (int)$pdo->lastInsertId();


if(is_array($comments)){
$cStmt = $pdo->prepare("INSERT INTO comments (lead_id, comment_text) VALUES (?, ?)");
foreach($comments as $c){
$c = trim((string)$c);
if($c !== ''){ $cStmt->execute([$leadId, $c]); }
}
}
$pdo->commit();
header('Location: index.php?ok=1');
} catch (Throwable $e){
$pdo->rollBack();
http_response_code(500);
echo 'Error: '.htmlspecialchars($e->getMessage());
}

if(!$name || !$phone || !$country || !$employee){
  header('Location: index.php?error=1');
  exit;
}
