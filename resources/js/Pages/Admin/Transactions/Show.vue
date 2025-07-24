<template>
  <Head>
    <title>Detail Transaksi - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Detail Transaksi: {{ transaction.invoice }}</h1>
        <Link href="/admin/transactions" class="btn btn-sm btn-secondary mb-0">
          Kembali ke Daftar Transaksi
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <!-- Informasi Transaksi -->
          <div class="row mb-4">
            <div class="col-md-6">
              <p><strong>Pengguna:</strong> {{ transaction.user.name }} ({{ transaction.user.email }})</p>
              <p><strong>Tanggal:</strong> {{ transaction.created_at }}</p>
              <p><strong>Total:</strong> Rp {{ formatPrice(transaction.grand_total) }}</p>
              <p>
                <strong>Status:</strong>
                <span
                  :class="{
                    'badge bg-warning': transaction.status === 'pending',
                    'badge bg-success': transaction.status === 'success',
                    'badge bg-danger': transaction.status === 'failed',
                    'badge bg-secondary': transaction.status === 'expired',
                  }"
                >
                  {{ transaction.status.charAt(0).toUpperCase() + transaction.status.slice(1) }}
                </span>
              </p>
              <p v-if="transaction.payment_gateway">
                <strong>Payment Gateway:</strong> {{ transaction.payment_gateway }}
              </p>
              <p v-if="transaction.paid_at">
                <strong>Dibayar Pada:</strong> {{ transaction.paid_at }}
              </p>
            </div>
            <div class="col-md-6 text-md-end">
              <a
                v-if="transaction.snap_url"
                :href="transaction.snap_url"
                target="_blank"
                class="btn btn-primary mb-3"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Lihat Pembayaran"
              >
                <i class="bi bi-credit-card me-2"></i>Lihat Pembayaran
              </a>
            </div>
          </div>

          <!-- Tabel Kursus -->
          <div class="table-responsive border-0">
            <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
              <thead>
                <tr>
                  <th scope="col" class="border-0 rounded-start">No</th>
                  <th scope="col" class="border-0">Kursus</th>
                  <th scope="col" class="border-0">Harga</th>
                  <th scope="col" class="border-0 rounded-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(course, index) in transaction.courses" :key="course.course_id">
                  <td>{{ ++index }}</td>
                  <td>
                    <div class="d-flex align-items-center position-relative">
                      <div class="mb-0">
                        <h6 class="mb-0">{{ course.title }}</h6>
                      </div>
                    </div>
                  </td>
                  <td>Rp {{ formatPrice(course.price) }}</td>
                  <td>
                    <Link
                      :href="`/courses/${course.slug}`"
                      class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Lihat Kursus"
                    >
                      <i class="bi bi-eye"></i>
                    </Link>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Card footer START -->
          <div class="card-footer bg-transparent px-0">
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
              <p class="mb-0 text-center text-sm-start">
                Showing {{ transaction.courses.length }} course(s)
              </p>
            </div>
          </div>
          <!-- Card footer END -->
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/Admin.vue';

export default {
  layout: AdminLayout,
  components: {
    Head,
    Link,
  },
  props: {
    transaction: {
      type: Object,
      required: true,
    },
  },
  setup() {
    const formatPrice = (value) => {
      return new Intl.NumberFormat('id-ID', {
        style: 'decimal',
        minimumFractionDigits: 0,
      }).format(value);
    };

    return {
      formatPrice,
    };
  },
};
</script>

<style scoped>
.card {
  margin-bottom: 2rem;
}
.badge {
  font-size: 0.9em;
  padding: 0.5em 1em;
}
.table-responsive {
  margin-bottom: 2rem;
}
</style>
