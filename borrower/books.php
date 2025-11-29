<?php
require_once __DIR__ . '/../init.php';
require_role('peminjam');
$user = current_user();
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Peminjam - Buku</title>

  <!-- BOOTSTRAP 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      font-family: 'Outfit', sans-serif;
      background: #F8F1DE;
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
    }

    .card-custom {
      background: rgba(255, 255, 255, 0.98);
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
      margin-bottom: 20px;
    }

    .book-cover {
      width: 120px;
      height: 160px;
      object-fit: cover;
      border-radius: 6px;
      cursor: pointer;
    }

    .book-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 16px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
      margin-bottom: 12px;
    }

    .book-info {
      flex: 1;
      margin-left: 16px;
    }

    .book-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin: 0;
      cursor: pointer;
    }

    .book-author {
      color: #555;
      margin: 2px 0 6px;
    }

    .book-availability {
      margin-top: 4px;
    }

    .cursor-pointer {
      cursor: pointer;
    }

    .navbar-custom {
      background-color: #A8BCA3 !important;
    }

    .btn-costume {
      background-color: #A8BCA3 !important;
      border-color: #A8BCA3 !important;
      color: white !important;
    }
  </style>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
    <div class="container">
      <a class="navbar-brand" href="/index.php"><i class="bi bi-book-half"></i> BacaYuk.id</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : '' ?>" href="/borrower/books.php">Buku</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'loans.php' ? 'active' : '' ?>" href="/borrower/loans.php">Riwayat Peminjaman</a>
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
    <div class="card card-custom">
      <h4><i class="bi bi-book"></i> Daftar Buku</h4>

      <!-- SEARCH BAR -->
      <div class="input-group mt-3 mb-3">
  
        <input type="text" id="searchInput" class="form-control" placeholder="Cari buku...">
      </div>

      <div id="books-area"></div>
    </div>

  <!-- Book Detail Modal -->
  <div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="bookModalTitle">Detail Buku</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body d-flex gap-3">
          <img id="bookModalCover" src="" alt="cover" style="width:140px;height:200px;object-fit:cover;border-radius:6px;">
          <div>
            <p><strong id="bookModalAuthor"></strong></p>
            <p id="bookModalDesc"></p>
            <p><small class="text-muted" id="bookModalCopies"></small></p>
          </div>
        </div>
        <div class="modal-footer">
          <button id="borrowBtn" class="btn btn-success"><i class="bi bi-cart-plus"></i> Pinjam</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const finePerDay = <?= (int)FINE_PER_DAY ?>;
    let selectedBookId = null;
    let allBooks = []; 

    function escapeHtml(text = '') {
      return String(text).replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      } [c]));
    }

    // Load data awal
    loadBooks();
    loadLoans();

    // Event untuk search
    document.getElementById('searchInput').addEventListener('input', function () {
      const keyword = this.value.toLowerCase();
      filterBooks(keyword);
    });

    // Borrow flow
    document.getElementById('borrowBtn').addEventListener('click', function() {
      if (!selectedBookId) return;
      if (!confirm('Pinjam buku ini?')) return;
      const fd = new FormData();
      fd.append('action', 'borrow');
      fd.append('book_id', selectedBookId);
      fetch('/api/loan_api.php', {
          method: 'POST',
          body: fd
        })
        .then(r => r.json()).then(res => {
          alert(res.message);
          bootstrap.Modal.getInstance(document.getElementById('bookModal')).hide();
          loadBooks();
          loadLoans();
        });
    });

    function borrowBookFromList(id) {
      if (!confirm('Pinjam buku ini?')) return;
      const fd = new FormData();
      fd.append('action', 'borrow');
      fd.append('book_id', id);
      fetch('/api/loan_api.php', {
          method: 'POST',
          body: fd
        })
        .then(r => r.json()).then(res => {
          alert(res.message);
          loadBooks();
          loadLoans();
        });
    }

    function returnBook(id) {
      if (!confirm('Kembalikan buku ini?')) return;
      const fd = new FormData();
      fd.append('action', 'return');
      fd.append('loan_id', id);
      fetch('/api/loan_api.php', {
          method: 'POST',
          body: fd
        })
        .then(r => r.json()).then(res => {
          if (res.ok) {
            if (res.fine && res.fine > 0) alert(res.message + '\nDenda: Rp ' + res.fine + ' (' + res.days_overdue + ' hari keterlambatan)');
            else alert(res.message);
          } else alert(res.message);
          loadBooks();
          loadLoans();
        });
    }

    function loadBooks() {
      fetch('/api/books_api.php').then(r => r.json()).then(data => {
        allBooks = data;          // simpan semua data
        renderBooks(data);        // render pertama kali
      });
    }

    function renderBooks(list) {
      const area = document.getElementById('books-area');

      if (!list || !list.length) {
        area.innerHTML = '<p>Tidak ada buku.</p>';
        return;
      }

      let html = '<div class="row">';
      list.forEach(b => {
        const cover = b.cover_url ? escapeHtml(b.cover_url) : 'https://via.placeholder.com/120x160?text=No+Cover';
        const avail = b.available_copies > 0 ?
          `<span class="badge bg-success">Tersedia (${b.available_copies})</span>` :
          `<span class="badge bg-danger">Habis</span>`;

        html += `
          <div class="col-md-6">
            <div class="book-card">
              <img src="${cover}" class="book-cover" onclick="showBookDetail(${b.id})">
              <div class="book-info">
                <h5 class="book-title" onclick="showBookDetail(${b.id})">${escapeHtml(b.title)}</h5>
                <div class="book-author">${escapeHtml(b.author || '')}</div>
                <div class="book-availability">${avail}</div>
              </div>
              <div>
                ${b.available_copies>0 ? `<button class="btn btn-sm btn-success" onclick="borrowBookFromList(${b.id})">
                <i class="bi bi-cart-plus"></i></button>` : ''}
              </div>
            </div>
          </div>
        `;
      });

      html += '</div>';
      area.innerHTML = html;
    }

    function filterBooks(keyword) {
      const filtered = allBooks.filter(b =>
        b.title.toLowerCase().includes(keyword) ||
        (b.author && b.author.toLowerCase().includes(keyword))
      );

      renderBooks(filtered);
    }

    function loadLoans() {
      fetch('/api/loan_api.php').then(r => r.json()).then(data => {
        const area = document.getElementById('loans-area');
        if (!area) return; 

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
                <th>Denda (saat ini)</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
      `;

        data.forEach(l => {
          const status = l.status === 'borrowed' ?
            '<span class="badge bg-warning">Dipinjam</span>' :
            '<span class="badge bg-success">Kembali</span>';
          const fine = l.calculated_fine ? 'Rp ' + l.calculated_fine : '-';
          const aksi = l.status === 'borrowed' ?
            `<button class="btn btn-sm btn-primary" onclick="returnBook(${l.id})">
            <i class="bi bi-arrow-counterclockwise"></i> Kembalikan</button>` :
            '-';

          html += `<tr>
        <td>
          <div class="d-flex align-items-center">
            <img src="${l.cover_url || 'https://via.placeholder.com/80x110?text=No+Cover'}" style="width:80px;height:110px;object-fit:cover;border-radius:4px;" class="me-2">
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

        html += '</tbody></table></div>';
        area.innerHTML = html;
      });
    }

    function showBookDetail(id) {
      fetch('/api/books_api.php?id=' + id).then(r => r.json()).then(b => {
        selectedBookId = b.id;
        document.getElementById('bookModalTitle').textContent = b.title;
        document.getElementById('bookModalCover').src = b.cover_url || 'https://via.placeholder.com/140x200?text=No+Cover';
        document.getElementById('bookModalAuthor').textContent = b.author || '';
        document.getElementById('bookModalDesc').textContent = b.description || 'Tidak ada deskripsi.';
        document.getElementById('bookModalCopies').textContent = 'Tersisa: ' + b.available_copies + ' / Total: ' + b.total_copies;
        new bootstrap.Modal(document.getElementById('bookModal')).show();
      });
    }
  </script>
</body>

</html>
