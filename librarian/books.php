<?php
require_once __DIR__ . '/../init.php';
require_role('pustakawan');
$user = current_user();
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Pustakawan - Buku</title>

  <!-- BOOTSTRAP 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      font-family: 'Outfit', sans-serif;
      background: #F8F1DE;
    }

    .card-custom {
      background: rgba(255, 255, 255, 0.98);
      padding: 18px;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
    }

    .book-thumb {
      width: 60px;
      height: 90px;
      object-fit: cover;
      border-radius: 4px;
    }

    .navbar-custom {
      background-color: #A8BCA3 !important;
    }

    .btn-tambah-buku {
      background-color: #A8BCA3 !important;
      border-color: #A8BCA3 !important;
      color: white !important;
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
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="/librarian/books.php">Buku</a></li>
          <li class="nav-item"><a class="nav-link" href="/librarian/reports.php">Laporan</a></li>
        </ul>
        <span class="navbar-text me-3">Halo, <?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></span>
        <a href="/logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </nav>

  <main class="container">

    <!-- CARD DAFTAR BUKU -->
    <div class="card card-custom ">
      <h4><i class="bi bi-book"></i> Daftar Buku</h4>

      <!-- SEARCH BAR (FIXED) -->
      <div class="row mb-4">
        <div class="col-md-12">
          <div class="input-group">
            <input
              type="text"
              id="searchInput"
              class="form-control"
              placeholder="Cari buku...">
            <button class="btn btn-outline-secondary" id="btnSearch">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>
      </div>


      <!-- TOMBOL TAMBAH BUKU -->
      <button class="btn btn-tambah-buku mb-3" data-bs-toggle="modal" data-bs-target="#modalBuku">
        <i class="bi bi-plus-circle"></i> Tambah Buku
      </button>

      </button>

      <div id="books-area" class="mt-3"></div>
    </div>

  </main>

  <!-- MODAL TAMBAH / EDIT BUKU -->
  <div class="modal fade" id="modalBuku" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Tambah Buku</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <form id="book-form">
          <div class="modal-body row g-3">
            <input type="hidden" name="id">

            <div class="col-md-6">
              <label class="form-label">Judul</label>
              <input name="title" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Penulis</label>
              <input name="author" class="form-control">
            </div>

            <div class="col-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">Cover (URL)</label>
              <input name="cover_url" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Jumlah Buku</label>
              <input type="number" name="total_copies" min="1" value="1" class="form-control">
            </div>

          </div>

          <div class="modal-footer">
            <button class="btn btn-tambah-buku" type="submit">
              <i class="bi bi-check-circle"></i> Simpan
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function escapeHtml(text = '') {
      return String(text).replace(/[&<>"']/g, function(c) {
        return {
          '&': '&amp;',
          '<': '&lt;',
          '>': '&gt;',
          '"': '&quot;',
          "'": '&#039;'
        } [c];
      });
    }

    loadBooks();

    // fungsi utk search
    function applySearchFilter() {
      const keyword = document.getElementById('searchInput').value.toLowerCase();
      document.querySelectorAll('#books-area table tbody tr').forEach(row => {
        const title = row.children[1].innerText.toLowerCase();
        const author = row.children[2].innerText.toLowerCase();
        row.style.display = (title.includes(keyword) || author.includes(keyword)) ? "" : "none"; // tenary
      });
    }

    document.getElementById('searchInput').addEventListener('input', applySearchFilter);
    document.getElementById('btnSearch').addEventListener('click', applySearchFilter);

    // handle submit form
    document.getElementById('book-form').addEventListener('submit', function(e) {
      e.preventDefault();
      const fd = new FormData(this);
      const id = fd.get('id');
      const action = id ? 'update' : 'create';
      fd.append('action', action);

      fetch('/api/books_api.php', {
          method: 'POST',
          body: fd
        })
        .then(r => r.json())
        .then(res => {
          alert(res.message);
          loadBooks();
          this.reset();
          bootstrap.Modal.getInstance(document.getElementById('modalBuku')).hide();
        });
    });

    function editBook(b) {
      const f = document.getElementById('book-form');
      f.id.value = b.id;
      f.title.value = b.title;
      f.author.value = b.author || '';
      f.description.value = b.description || '';
      f.cover_url.value = b.cover_url || '';
      f.total_copies.value = b.total_copies;

      document.getElementById('modalTitle').innerText = "Edit Buku";

      const modal = new bootstrap.Modal(document.getElementById('modalBuku'));
      modal.show();
    }

    function deleteBook(id) {
      if (!confirm('Hapus buku ini?')) return;
      const fd = new FormData();
      fd.append('action', 'delete');
      fd.append('id', id);
      fetch('/api/books_api.php', {
          method: 'POST',
          body: fd
        })
        .then(r => r.json())
        .then(res => {
          alert(res.message);
          loadBooks();
        });
    }

    function loadBooks() {
      fetch('/api/books_api.php')
        .then(r => r.json())
        .then(data => {
          const area = document.getElementById('books-area');
          if (!data.length) {
            area.innerHTML = '<p>Tidak ada buku.</p>';
            return;
          }

          let html = `
            <div class="table-responsive">
              <table class="table table-striped align-middle">
                <thead class="table-header-custom">
                  <tr>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Total</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
          `;

          data.forEach(b => {
            const thumb = b.cover_url ? escapeHtml(b.cover_url) : 'https://via.placeholder.com/60x90?text=No';
            const statusBadge = b.available_copies > 0 ?
              `<span class="badge bg-success">Tersedia</span>` :
              `<span class="badge bg-danger">Habis</span>`;

            html += `
              <tr>
                <td><img src="${thumb}" class="book-thumb"></td>
                <td>${escapeHtml(b.title)}</td>
                <td>${escapeHtml(b.author || '')}</td>
                <td>${b.total_copies}</td>
                <td>${statusBadge}</td>
                <td>
                  <button class="btn btn-sm btn-primary me-1" onclick='editBook(${JSON.stringify(b)})'>
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <button class="btn btn-sm btn-danger" onclick="deleteBook(${b.id})">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </td>
              </tr>
            `;
          });

          html += '</tbody></table></div>';
          area.innerHTML = html;

          applySearchFilter();
        });
    }

    document.querySelector('[data-bs-target="#modalBuku"]').addEventListener('click', () => {
      const f = document.getElementById('book-form');
      f.reset();
      f.id.value = "";
      document.getElementById('modalTitle').innerText = "Tambah Buku";
    });
  </script>

</body>

</html>