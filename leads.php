<?php require_once __DIR__ . '/db.php'; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>عرض العملاء — Mini CRM</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="icon" href="future.png">

<style>
html, body {
  height: 100%;
  min-height: 100vh;
  margin: 0;
  background: linear-gradient(135deg, #0f172a, #1e3a8a, #1e40af);
  background-attachment: fixed;
  background-size: cover;
  color: #e0f2fe;
  font-family: 'Tajawal', sans-serif;
}
.card { background: #1b263b; border-radius: 1rem; border: 1px solid #415a77; }
.table { color: #e0f2fe; }
.table thead th { color: #fff; background: #1b263b; }
.badge { font-size: .75rem; background: #2563eb !important; color: #e0f2fe !important; padding: 0.4em 0.6em; border-radius: 0.5rem; }
.btn { border: none; border-radius: 0.5rem; font-weight: 500; }
.btn-primary { background: linear-gradient(90deg,#06b6d4,#3b82f6,#8b5cf6); color:#e0f2fe; }
.btn-primary:hover { background: linear-gradient(90deg,#06b6d4,#3b82f6,#8b5cf6); }
.btn-info { background: linear-gradient(90deg,#06b6d4,#3b82f6,#8b5cf6); color:#f1f5f9 !important; }
.btn-success { background: #0ea5e9; color:#f0f9ff; }
.btn-danger { background: linear-gradient(90deg,#ef4444,#dc2626,#991b1b); color:#f1f5f9; }
.modal-content { background: #1b263b; color:#e0f2fe; border:1px solid #415a77; }
.modal-header { border-bottom:1px solid #415a77; }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-4">
  <div class="card p-3 shadow mb-3">
    <div class="row g-2 align-items-center">
      <div class="col-md-3">
        <input id="q" class="form-control" placeholder="ابحث بالاسم أو الهاتف أو البلد">
      </div>
      <div class="col-md-3">
        <select id="sort" class="form-select">
          <option value="created_at_desc" <?= ($_GET['sort']??'')=='created_at_desc'?'selected':'' ?>>الأحدث أولًا</option>
          <option value="created_at_asc" <?= ($_GET['sort']??'')=='created_at_asc'?'selected':'' ?>>الأقدم أولًا</option>
          <option value="name_asc" <?= ($_GET['sort']??'')=='name_asc'?'selected':'' ?>>الاسم (أ-ي)</option>
        </select>
      </div>
      <div class="col-md-6 text-end">
        <a href="index.php" class="btn btn-primary">+ إضافة عميل</a>
      </div>
    </div>
  </div>

<?php
// تحديد ترتيب الفرز
$sort = $_GET['sort'] ?? 'created_at_desc';
switch($sort){
  case 'created_at_asc': $orderBy = "l.created_at ASC"; break;
  case 'name_asc':       $orderBy = "l.name ASC"; break;
  default:               $orderBy = "l.created_at DESC"; break;
}

// جلب البيانات
$stmt = $pdo->query("SELECT l.*,
 (SELECT COUNT(*) FROM comments c WHERE c.lead_id = l.id) AS comments_count
 FROM leads l ORDER BY $orderBy");
$leads = $stmt->fetchAll();
?>

<div class="card p-0 overflow-hidden">
  <div class="table-responsive">
    <table class="table align-middle mb-0" id="leadsTable">
      <thead style="background-color:#3b82f6;">
        <tr>
          <th>م</th>
          <th>الاسم</th>
          <th>رقم الهاتف</th>
          <th>البلد</th>
          <th>الموظف</th>
          <th>ملاحظات</th>
          <th>إضافة تعليق</th>
          <th> التاريخ والساعة</th>
          <th>الشهر</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($leads as $i => $lead): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($lead['name']) ?></td>
            <td><?= htmlspecialchars($lead['phone']) ?></td>
            <td><?= htmlspecialchars($lead['country']) ?></td>
            <td><?= htmlspecialchars($lead['employee']) ?></td>
            <td>
              <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#commentsModal<?= $lead['id'] ?>">
                Comment
              </button>
            </td>
            <td>
              <?php if($lead['comments_count'] > 0): ?>
                <span class="ms-2 text-decoration-underline text-info" style="cursor:pointer"
                      data-bs-toggle="modal" data-bs-target="#commentsModal<?= $lead['id'] ?>">
                  عرض الكل (<?= $lead['comments_count'] ?>)
                </span>
              <?php endif; ?>
            </td>
            <td>
              <?php 
                $dt = new DateTime($lead['created_at']); 
                echo $dt->format('Y-m-d h:i A'); 
              ?>
            </td>
            <td>
              <?php 
                $dt = new DateTime($lead['created_at']); 
                echo $dt->format('F'); // اسم الشهر
              ?>
            </td>
            <td>
              <form method="post" action="delete_lead.php" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                <input type="hidden" name="id" value="<?= $lead['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php foreach($leads as $lead): ?>
  <!-- مودال عرض الكومنتات -->
  <div class="modal fade" id="commentsModal<?= $lead['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">كل الكومنتات للعميل: <?= htmlspecialchars($lead['name']) ?></h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php
            $all = $pdo->prepare("SELECT * FROM comments WHERE lead_id=? ORDER BY id DESC");
            $all->execute([$lead['id']]);
            foreach($all as $c){
              echo "<span class='badge me-1 mb-1'>".htmlspecialchars($c['comment_text'])."</span> ";
            }
          ?>
          <hr>
          <!-- إضافة كومنت جديد -->
          <form method="post" action="add_comment.php">
            <input type="hidden" name="lead_id" value="<?= $lead['id'] ?>">
            <div class="input-group">
              <input type="text" name="comment" class="form-control" placeholder="اكتب كومنت جديد..." required>
              <button class="btn btn-success" type="submit">إضافة</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// تغيير الفرز
document.getElementById('sort').addEventListener('change', function(){
  window.location = "?sort=" + this.value;
});

// البحث في الجدول
document.getElementById('q').addEventListener('keyup', function(){
  let filter = this.value.toLowerCase();
  document.querySelectorAll("#leadsTable tbody tr").forEach(function(row){
    let text = row.innerText.toLowerCase();
    row.style.display = text.includes(filter) ? "" : "none";
  });
});
</script>
</body>
</html>
