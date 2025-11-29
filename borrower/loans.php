<?php
require_once __DIR__ . '/../init.php';
require_role('peminjam');
$user = current_user();
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Peminjam - Riwayat Peminjaman</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      font-family: 'Outfit', sans-serif;
      background: #F8F1DE;
      background-size: 400% 400%;
    }
  
    .card-custom {
      background: rgba(255, 255, 255, 0.98);
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .navbar-custom {
      background-color: #A8BCA3 !important;
    }

    .table-header-custom th{
    background-color: #B87B4C !important;
    color: white !important;
  }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
  <div class="container">
    <a class="navbar-brand" href="/index.php"><i class="bi bi-book-half"></i> BacaYuk.id</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='books.php'?'active':'' ?>" href="/borrower/books.php">Buku</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='loans.php'?'active':'' ?>" href="/borrower/loans.php">Riwayat Peminjaman</a>
        </li>
      </ul>

      <span class="navbar-text me-3">
        Halo, <?= htmlspecialchars($user['full_name'] ?? $user['username']) ?>
      </span>

      <a href="/logout.php" class="btn btn-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </div>
</nav>

<main class="container">
  <div class="card card-custom mt-3">
    <h4><i class="bi bi-journal-check"></i> Riwayat Peminjaman</h4>
    <div id="loans-area" class="mt-3"></div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function escapeHtml(text='') {
  return String(text).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
}

// Load loan history
loadLoans();

function loadLoans() {
  fetch('/api/loan_api.php')
    .then(r => r.json())
    .then(data => {
      const area = document.getElementById('loans-area');

      if (!data || !data.length) {
        area.innerHTML = '<p>Belum ada peminjaman.</p>';
        return;
      }

      let html = `
        <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-header-custom">
            <tr>
              <th>Buku</th>
              <th>Pinjam</th>
              <th>Due</th>
              <th>Status</th>
              <th>Denda</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
      `;

      data.forEach(l => {
        const status = l.status === 'borrowed'
          ? '<span class="badge bg-warning">Dipinjam</span>'
          : '<span class="badge bg-success">Kembali</span>';

        const fine = l.calculated_fine ? ('Rp ' + l.calculated_fine) : '-';

        const aksi = l.status === 'borrowed'
          ? `<button class="btn btn-sm btn-primary" onclick="returnBook(${l.id})">
                <i class="bi bi-arrow-counterclockwise"></i> Kembalikan
             </button>`
          : '-';

        html += `
          <tr>
            <td>
              <div class="d-flex align-items-center">
                <img src="${l.cover_url || 'https://via.placeholder.com/80x110?text=No+Cover'}"
                     style="width:80px;
                     height:110px;
                     object-fit:cover;
                     border-radius:4px;" 
                     class="me-2">
                ${escapeHtml(l.title)}
              </div>
            </td>
            <td>${l.borrowed_at}</td>
            <td>${l.due_date ?? '-'}</td>
            <td>${status}</td>
            <td>${fine}</td>
            <td>${aksi}</td>
          </tr>`;
      });

      html += `</tbody></table></div>`;
      area.innerHTML = html;
    });
}

function returnBook(id) {
  if (!confirm('Kembalikan buku ini?')) return;
  const fd = new FormData();
  fd.append('action', 'return');
  fd.append('loan_id', id);

  fetch('/api/loan_api.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      if (res.ok) {
        if (res.fine > 0) alert(res.message + '\nDenda: Rp ' + res.fine);
        else alert(res.message);
      } else alert(res.message);
      loadLoans();
    });
}
</script>

</body>
</html>
