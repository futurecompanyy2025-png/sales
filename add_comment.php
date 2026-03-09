<?php
require_once __DIR__ . '/db.php';

// تحقق من وجود البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lead_id = isset($_POST['lead_id']) ? intval($_POST['lead_id']) : 0;
    $comment = trim($_POST['comment'] ?? '');

    if ($lead_id > 0 && $comment !== '') {
        $stmt = $pdo->prepare("INSERT INTO comments (lead_id, comment_text) VALUES (?, ?)");
        $stmt->execute([$lead_id, $comment]);

        // رجع للصفحة اللي جاي منها
        header("Location: leads.php");
        exit;
    } else {
        echo "⚠️ البيانات ناقصة!";
    }
} else {
    echo "❌ طريقة الطلب غير صحيحة";
}
