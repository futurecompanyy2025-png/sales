
<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Future Data CRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="icon" href="future.png">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Future Company Sales</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">إضافة عميل</a></li>
        <li class="nav-item"><a class="nav-link" href="leads.php">عرض العملاء</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="card p-4 shadow-soft">
    <h4 class="mb-3">إضافة عميل جديد</h4>
<form method="post" action="save_lead.php">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">الاسم</label>
          <input type="text" name="name" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">رقم الهاتف</label>
          <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">البلد</label>
          <input type="text" name="country" class="form-control">
        </div>
       <div class="col-md-6">
  <label class="form-label">اسم الموظف</label>
  <select name="employee" class="form-select" required>
    <option value="">-- اختر موظف --</option>
    <option value="هالة">هالة</option>
    <option value="هاجر">هاجر</option>
    <option value="مي">مي</option>
    <option value="رحمة">رحمة</option>
    <option value="ياسمين">ياسمين</option>

  </select>
</div>


        <div class="col-12">
          <label class="form-label">الكومنتات</label>
          <div id="commentsList" class="vstack gap-2">
            <div class="input-group">
              <span class="input-group-text">#1</span>
              <input type="text" name="comments[]" class="form-control" placeholder="أول ملاحظة عن العميل" required>
              <button type="button" class="btn btn-outline-light" onclick="removeComment(this)">حذف</button>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-secondary mt-2" id="addCommentBtn">+ إضافة كومنت</button>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a class="btn btn-outline-light" href="leads.php">عرض العملاء</a>
      </div>
    </form>
  </div>
</div>

<script>
const list = document.getElementById('commentsList');
const addBtn = document.getElementById('addCommentBtn');

function updateLabels(){
  [...list.querySelectorAll('.input-group-text')].forEach((el,idx)=>el.textContent = '#' + (idx+1));
}
function removeComment(btn){
  const group = btn.closest('.input-group');
  if(list.children.length > 1){
    group.remove();
    updateLabels();
  } else {
    group.querySelector('input').value='';
  }
}
addBtn.addEventListener('click', ()=>{
  const group = document.createElement('div');
  group.className = 'input-group';
  group.innerHTML = `
    <span class="input-group-text">#</span>
    <input type="text" name="comments[]" class="form-control" placeholder="ملاحظة أخرى">
    <button type="button" class="btn btn-outline-light" onclick="removeComment(this)">حذف</button>
  `;
  list.appendChild(group);
  updateLabels();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```
