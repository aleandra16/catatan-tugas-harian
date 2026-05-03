<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tasky - Catatan Tugas Harian</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background: #f5f6fa;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #6c5ce7;
            color: white;
            position: fixed;
            padding: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 8px;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }
        .content {
            margin-left: 270px;
            padding: 30px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <img src="assets/logo.png" width="60">
    <h4 class="mt-2">Tasky</h4>
    <small>Catatan Tugas Harian</small>

    <hr>

    <a href="#">Dashboard</a>
    <a href="#">Semua Tugas</a>
    <a href="#">Tugas Selesai</a>
    <a href="#">Statistik</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- HEADER -->
    <h3>Selamat datang di <b>Tasky</b></h3>
    <p class="text-muted">Kelola tugasmu dengan mudah dan tetap produktif! 🫶🏻</p>

    <!-- FORM -->
    <div class="card p-3 mb-3">
        <form method="POST" action="tambah.php" class="d-flex">
            <input type="text" name="tugas" class="form-control me-2" placeholder="Masukkan tugas..." required>
            <button class="btn btn-primary">+Tambah</button>
        </form>
    </div>

    <!-- TABEL -->
    <div class="card p-3">
        <h5>Daftar Tugas</h5>

        <table class="table table-bordered">
            <tr class="table-dark">
                <th>No</th>
                <th>Tugas</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $data = mysqli_query($conn, "SELECT * FROM tasks");

            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama_tugas']; ?></td>
                <td><?php echo $d['tanggal']; ?></td>

                <td>
                    <?php if($d['status']=="selesai"){ ?>
                        <span class="badge bg-success">Selesai</span>
                    <?php } else { ?>
                        <span class="badge bg-warning">Belum</span>
                    <?php } ?>
                </td>

                <td>
                    <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="status.php?id=<?php echo $d['id']; ?>" class="btn btn-success btn-sm">✔</a>
                    <a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>