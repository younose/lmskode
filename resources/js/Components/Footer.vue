<!-- resources/js/Components/Footer.vue -->
<template>
  <footer class="pt-5">
    <div class="container">
      <!-- Row START -->
      <div class="row g-4">
        <!-- Widget 1 START -->
        <div class="col-lg-3">
          <!-- Logo -->
          <Link href="/" class="me-0">
            <img class=" h-40px" src="/assets/logo/educlas.png" alt="logo" />
          </Link>
          <p class="my-3">
            EduClass adalah platform belajar online yang menyediakan berbagai kursus berkualitas untuk semua kalangan. Dengan materi yang praktis, mudah dipahami, dan diajarkan oleh instruktur berpengalaman, EduClass membantu kamu mengembangkan keterampilan dan pengetahuan di mana saja, kapan saja.
          </p>
        </div>
        <!-- Widget 1 END -->

        <!-- Widget 2 START -->
        <div class="col-lg-6">
          <div class="row g-4">
            <!-- Link block -->
            <div class="col-6 col-md-4">
              <h5 class="mb-2 mb-md-4">Perusahaan</h5>
              <ul class="nav flex-column">
                <li class="nav-item"><Link class="nav-link" href="#">Tentang Kami</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Hubungi Kami</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Berita dan Blog</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Perpustakaan</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Karier</Link></li>
              </ul>
            </div>

            <!-- Link block -->
            <div class="col-6 col-md-4">
              <h5 class="mb-2 mb-md-4">Komunitas</h5>
              <ul class="nav flex-column">
                <li class="nav-item"><Link class="nav-link" href="#">Dokumentasi</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">FAQ</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Forum</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Peta Situs</Link></li>
              </ul>
            </div>

            <!-- Link block -->
            <div class="col-6 col-md-4">
              <h5 class="mb-2 mb-md-4">Pengajaran</h5>
              <ul class="nav flex-column">
                <li class="nav-item"><Link class="nav-link" href="#">Jadi Guru</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Panduan Cara</Link></li>
                <li class="nav-item"><Link class="nav-link" href="#">Syarat & Ketentuan</Link></li>
              </ul>
            </div>
          </div>
        </div>
        <!-- Widget 2 END -->

        <!-- Widget 3 START -->
        <div class="col-lg-3">
          <h5 class="mb-2 mb-md-4">Kontak</h5>
          <!-- Time -->
          <p class="mb-2">
            Bebas pulsa:<span class="h6 fw-light ms-2">+1234 568 963</span>
            <span class="d-block small">(09:00 - 20:00 WIB)</span>
          </p>

          <p class="mb-0">Email:<span class="h6 fw-light ms-2">contoh@gmail.com</span></p>

        </div>
        <!-- Widget 3 END -->
      </div>
      <!-- Row END -->

      <!-- Divider -->
      <hr class="mt-4 mb-0" />

      <!-- Bottom footer -->
      <div class="py-3">
        <div class="container px-0">
          <div class="d-lg-flex justify-content-between align-items-center py-3 text-center text-md-left">
            <!-- Copyright text -->
            <div class="text-body text-primary-hover">
              ©2025.
              <a href="https://www.kodemastery.com/" target="_blank" class="text-body">Kodemastery.com</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
  name: 'Footer',
  components: {
    Link,
  },
};
</script>

<style scoped>
/* Tidak ada gaya tambahan spesifik untuk komponen ini, karena menggunakan Bootstrap */
.h-40px {
  height: 40px;
}
</style>
