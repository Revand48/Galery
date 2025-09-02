<?php
include 'config.php';
include 'functions.php';

// Handler tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id']) && $_POST['id'] != '') {
        // Edit data
        if (editFoto($conn, $_POST, $_FILES)) {
            header("Location: data_gambar.php?status=edit_sukses");
            exit;
        } else {
            header("Location: data_gambar.php?status=edit_gagal");
            exit;
        }
    } else {
        if (tambahFoto($conn, $_POST, $_FILES)) {
            header("Location: data_gambar.php?status=sukses");
            exit;
        } else {
            header("Location: data_gambar.php?status=gagal");
            exit;
        }
    }
}

// Search logic
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM galeri WHERE nama_foto LIKE '%$search%' ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CRUD Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php
include 'components/navbar.php';
?>

<div class="container py-4">

  <?php if (isset($_GET['status'])): ?>
    <div class="alert alert-<?= ($_GET['status']=='sukses' || $_GET['status']=='edit_sukses') ? 'success' : 'danger' ?> alert-dismissible fade show">
      <?= ($_GET['status']=='sukses') ? 'Foto berhasil ditambahkan!' : '' ?>
      <?= ($_GET['status']=='edit_sukses') ? 'Foto berhasil diedit!' : '' ?>
      <?= ($_GET['status']=='gagal') ? 'Gagal menambahkan foto.' : '' ?>
      <?= ($_GET['status']=='edit_gagal') ? 'Gagal mengedit foto.' : '' ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <form class="d-flex" method="get">
      <input type="text" name="search" class="form-control me-2" placeholder="Cari foto..." value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-outline-primary">Search</button>
    </form>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalForm">+ Tambah Gambar</button>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle shadow-sm rounded">
      <thead class="table-dark">
        <tr>
          <th>Foto</th>
          <th>Nama Foto</th>
          <th>Tanggal</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td>
            <img src="uploads/<?= $row['file_foto'] ?>" class="img-thumbnail" style="width:120px; aspect-ratio:4/3; object-fit:cover;">
          </td>
          <td><?= htmlspecialchars($row['nama_foto']) ?></td>
          <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
          <td><?= htmlspecialchars($row['deskripsi']) ?></td>
          <td>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm" 
              onclick="setEditData(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_foto']) ?>', '<?= htmlspecialchars($row['deskripsi']) ?>')">Edit</button>
            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</div>

<?php include 'modal_form.php'; ?>

<?php
include 'components/footer.php';
?>
<script>
function setEditData(id, nama, deskripsi) {
    document.querySelector('#modalForm input[name=id]').value = id;
    document.querySelector('#modalForm input[name=nama_foto]').value = nama;
    document.querySelector('#modalForm textarea[name=deskripsi]').value = deskripsi;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
