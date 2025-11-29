<?php
require_once __DIR__ . '/../init.php';
require_role('pustakawan');
$user = current_user();
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<style>
    body {
        min-height: 100vh;
        font-family: 'Outfit', sans-serif;
        background: #FFF0DD;
    }

    .table-rounded {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #E3A16F;
    }

    .table-rounded thead {
        border-radius: 12px 12px 0 0;
        overflow: hidden;
    }

    .card {
        border-radius: 12px;
    }
    
    .navbar-custom {
      background-color: #A8BCA3 !important;
    }

    .btn-cari {
    background-color: #A8BCA3 !important; 
    border-color: #A8BCA3 !important;
    color: white !important; 

    }

.table-header-custom th {
    color: white !important; 
    background-color: #B87B4C !important; 
}

</style>

<body>
   <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand" href="/index.php"><i class="bi bi-book-half"></i> BacaYuk.id</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/librarian/books.php">Buku</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/librarian/reports.php">Laporan</a></li>
                </ul>
                <span class="navbar-text me-3">Halo, <?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></span>
                <a href="/logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>

    <main class="container">

        <!-- CARD FORM -->
        <div class="card p-3 mb-3">
            <h5 class="mb-3">Laporan Peminjaman</h5>
            <form id="report-form" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label">Dari</label>
                    <input type="date" name="from" class="form-control">
                </div>
                <div class="col-auto">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="to" class="form-control">
                </div>
                <div class="col-auto">
                   <button class="btn btn-cari" id="btnRun">Cari</button>
                </div>
            </form>
        </div>

        <!-- REPORT RESULT -->
        <div id="report-area"></div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function loadReport(fd = null) {
            if (!fd) {
                fd = new FormData();
                fd.append('action', 'report');
            }

            fetch('/api/loan_api.php', {
                    method: 'POST',
                    body: fd
                })
                .then(r => r.json())
                .then(res => {
                    const area = document.getElementById('report-area');

                    if (!res.ok) {
                        area.innerHTML = '<p>Gagal memuat laporan.</p>';
                        return;
                    }

                    if (!res.rows.length) {
                        area.innerHTML = '<p>Tidak ada data.</p>';
                        return;
                    }

                    let html = `
                <div class="table-responsive table-rounded">
                    <table class="table mb-0">
                        <thead class="table-header-custom">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Buku</th>
                                <th>Pinjam</th>
                                <th>Tenggat</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                    res.rows.forEach((r, i) => {
                        html += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${r.full_name} (${r.username})</td>
                            <td>${r.title}</td>
                            <td>${r.borrowed_at}</td>
                            <td>${r.due_date ?? '-'}</td>
                            <td>${r.returned_at ?? '-'}</td>
                            <td>${r.status}</td>
                            <td>Rp ${r.fine_amount}</td>
                        </tr>
                    `;
                    });

                    html += `
                        </tbody>
                    </table>
                </div>

                <div class="mt-3"><strong>Total denda: Rp ${res.total_fine}</strong></div>
                `;

                    area.innerHTML = html;
                });
        }

        // filter tanggal
        document.getElementById('report-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fd.append('action', 'report');
            loadReport(fd);
        });

        // load semua laporan
        window.onload = function() {
            loadReport();
        };
    </script>

</body>
</html>