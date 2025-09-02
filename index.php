<?php
include 'config.php';

$sql = "SELECT * FROM galeri ORDER BY tanggal DESC";
$result = $conn->query($sql);
?>


<div id="customCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/a1.jpg" class="d-block w-100" alt="Slide 1">
    </div>
    <div class="carousel-item">
      <img src="images/a2.jpg" class="d-block w-100" alt="Slide 2">
    </div>
    <div class="carousel-item">
      <img src="images/a3.jpg" class="d-block w-100" alt="Slide 3">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#customCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon custom-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#customCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon custom-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<?php
include 'components/navbar.php';
?>

<div class="container my-5">
  <h1 class="text-center">Selamat Datang di MyGallery</h1>
  <p class="text-center text-muted">Kelola gambar dengan mudah dan cepat.</p>
</div>

<div class="container py-5">
  <h2 class="text-center mb-4">Galeri Foto</h2>
  <div class="row g-4">
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 col-sm-6">
          <div class="card shadow-sm h-100">
            <img src="uploads/<?php echo $row['file_foto']; ?>" class="card-img-top" alt="<?php echo $row['nama_foto']; ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo $row['nama_foto']; ?></h5>
              <p class="card-text text-muted mb-1">
                <?php echo date("d M Y", strtotime($row['tanggal'])); ?>
              </p>
              <p class="card-text"><?php echo $row['deskripsi']; ?></p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-center">Belum ada foto di galeri.</p>
    <?php endif; ?>
  </div>
</div>


<?php
// panggil file footer
include 'components/footer.php';
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom Style -->
<style>
  #customCarousel .carousel-control-prev-icon,
  #customCarousel .carousel-control-next-icon {
    background-color: #2E4738; /* ganti sesuai warna navbar/footer kamu */
    border-radius: 50%;
    padding: 15px;
  }

  #customCarousel img {
    max-height: 450px; /* biar lebih pendek */
    object-fit: cover;
  }

  .card-img-top {
      aspect-ratio: 4/3; /* bikin foto fix 4:3 */
      object-fit: cover; /* biar ga ketarik */
    }
    .card {
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
    }
</style>