<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar Elegan</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* Navbar transparan */
    .navbar-custom {
      background: rgba(13, 110, 253, 0.8); /* biru bootstrap transparan */
      backdrop-filter: blur(6px); /* efek blur kaca */
    }
    /* Dropdown animasi */
    .dropdown-menu.fade-in {
      opacity: 0;
      transform: translateY(10px);
      transition: all 0.3s ease-in-out;
    }
    .dropdown-menu.fade-in.show {
      opacity: 1;
      transform: translateY(0);
    }
    /* Input search transparan */
    .form-control.search-box {
      background: rgba(255, 255, 255, 0.3);
      border: none;
      color: white;
    }
    .form-control.search-box::placeholder {
      color: rgba(255, 255, 255, 0.8);
    }
    /* Ikon search */
    .search-btn {
      background: transparent;
      border: none;
      color: white;
      font-size: 1.2rem;
    }
  </style>
</head>
<body>
  
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
  <div class="container">
    <!-- Kiri: Nama Website -->
    <a class="navbar-brand fw-bold text-white me-4" href="index.php">MyGallery</a>

    <!-- Tombol Hamburger (mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
      aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu di samping nama website -->
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- Menu Home -->
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="index.php">Home</a>
        </li>

        <!-- Dropdown Kelola Gambar -->
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="data_gambar.php">Data Gambar</a>
        </li>
      </ul>

      <!-- Kanan: Search -->
      <form class="d-flex" role="search">
        <input class="form-control me-2 search-box rounded-3" type="search" placeholder="Cari gambar..." aria-label="Search">
        <button class="search-btn" type="submit">
          <i class="bi bi-search"></i>
        </button>
      </form>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
