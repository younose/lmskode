<template>
  <div class="container mt-5">
    <h2 class="mb-4">Detail Transaksi</h2>
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Invoice: {{ transaction.invoice }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Tanggal:</strong> {{ transaction.created_at }}</p>
              <p class="fw-bold me-2">Rp {{ transaction.grand_total.toLocaleString() }}</p>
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
              class="btn btn-success mb-3"
            >
              Bayar Sekarang
            </a>
          </div>
        </div>
        <hr />
        <h5 class="mb-3">Daftar Kursus</h5>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead class="table-light">
              <tr>
                <th>Kursus</th>
                <th>Harga</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="course in transaction.courses" :key="course.course_id">
                <td>
                  <div class="d-flex align-items-center">
                    <img
                      :src="course.image"
                      :alt="course.title"
                      class="me-3"
                      style="width: 50px; height: 50px; object-fit: cover;"
                    />
                    <Link :href="`/courses/${course.slug}`">
                      {{ course.title }}
                    </Link>
                  </div>
                </td>
                  <td class="fw-bold me-2">Rp {{ course.price.toLocaleString() }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="mt-3">
    <Link href="/member/transactions" class="btn btn-secondary">
        Kembali ke Riwayat Transaksi
      </Link>
    </div>
  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import MemberLayout from '../../../Layouts/Member.vue';

export default {
  layout: MemberLayout,
  components: { Link },
  props: {
    transaction: {
      type: Object,
      required: true,
    },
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
</style>
