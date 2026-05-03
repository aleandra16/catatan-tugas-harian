<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tasks WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Tugas</h3>

    <form method="POST" action="update.php">
        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
        <input type="text" name="tugas" class="form-control mb-2" value="<?php echo $d['nama_tugas']; ?>">
        <button class="btn btn-primary">Update</button>
    </form>
</div>

</body>
</html>