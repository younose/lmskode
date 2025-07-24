<template>
  <Head>
    <title>Dashboard - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <!-- Header -->
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Dashboard</h1>
      </div>
    </div>

    <!-- Statistik -->
    <div class="row g-4 mb-4">
      <div class="col-sm-6 col-lg-4">
        <div class="d-flex justify-content-center align-items-center p-4 bg-warning bg-opacity-15 rounded-3">
          <span class="display-6 text-warning mb-0"><i class="fas fa-tv fa-fw"></i></span>
          <div class="ms-4">
            <div class="d-flex">
              <h5 class="purecounter mb-0 fw-bold" ref="totalCourses">{{ totalCourses }}</h5>
            </div>
            <span class="mb-0 h6 fw-light">Total Courses</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="row row-cols-1 row-cols-md-2 g-3">
      <div class="col">
        <div class="card h-100 shadow border-0">
          <div class="card-body d-flex align-items-center">
            <div class="me-3 text-primary fs-2">
              <i class="bi bi-clock-history"></i>
            </div>
            <div class="flex-grow-1">
              <h5 class="card-title mb-1">Riwayat Transaksi</h5>
              <p class="card-text small text-muted mb-2">Lihat semua transaksi Anda sebelumnya.</p>
              <Link href="/member/transactions" class="btn btn-sm btn-outline-primary">
                Lihat Riwayat
              </Link>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card h-100 shadow border-0">
          <div class="card-body d-flex align-items-center">
            <div class="me-3 text-secondary fs-2">
              <i class="bi bi-person-circle"></i>
            </div>
            <div class="flex-grow-1">
              <h5 class="card-title mb-1">Profil Anda</h5>
              <p class="card-text small text-muted mb-2">Lihat dan edit informasi profil Anda.</p>
              <Link href="/member/profile" class="btn btn-sm btn-outline-secondary">
                Lihat Profil
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3';
import MemberLayout from '../../../Layouts/Member.vue';

export default {
  layout: MemberLayout,
  components: { Head, Link },
  props: {
    totalCourses: {
      type: Number,
      default: 0,
    },
  },
  mounted() {
    console.log('Total courses:', this.totalCourses);
  },
};
</script>
