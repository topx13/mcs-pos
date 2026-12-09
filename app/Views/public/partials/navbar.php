<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top mcs-navbar">
 <div class="container">
  <a class="navbar-brand mcs-brand" href="<?= site_url('/') ?>" aria-label="MCS Computer & Security">
   <img src="<?= base_url('assets/images/logo-mcs-header.webp') ?>" alt="MCS Computer & Security">
  </a>
  <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mcsNav" aria-controls="mcsNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="mcsNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
   <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Beranda</a></li>
   <li class="nav-item"><a class="nav-link" href="<?= site_url('/#layanan') ?>">Layanan</a></li>
   <li class="nav-item"><a class="nav-link" href="<?= site_url('/#produk') ?>">Produk</a></li>
   <li class="nav-item"><a class="nav-link" href="<?= site_url('/#cek-servis') ?>">Cek Servis</a></li>
   <li class="nav-item ms-lg-2"><a class="btn btn-mcs-nav" href="<?= site_url('/#layanan') ?>">Kenali Layanan <i class="bi bi-arrow-up-right ms-1"></i></a></li>
    <li class="nav-item ms-lg-2">
        <a class="btn btn-mcs-login" href="<?= site_url('servis') ?>">
            <i class="bi bi-box-arrow-in-right me-1"></i>
            Login
        </a>
    </li>
  </ul></div>
 </div>
</nav>
