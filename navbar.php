<nav class="navbar navbar-expand-lg navbar-dark" style="background:#1b263b;">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"> Future Company Sales</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="index.php">
            إضافة عميل
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='leads.php'?'active':'' ?>" href="leads.php">
            عرض العملاء
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
