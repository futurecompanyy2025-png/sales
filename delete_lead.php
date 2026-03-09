<?php
require_once __DIR__ . '/db.php';

$id = (int)($_POST['id'] ?? 0);

if($id > 0){
  try {
    $pdo->beginTransaction();
    $pdo->prepare("DELETE FROM comments WHERE lead_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM leads WHERE id=?")->execute([$id]);
    $pdo->commit();
  } catch(Throwable $e){
    $pdo->rollBack();
    die("Error: ".htmlspecialchars($e->getMessage()));
  }
}

header("Location: leads.php");
exit;
