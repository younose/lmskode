<template>
  <Head>
    <title>Transaksi - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Daftar Transaksi</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div v-if="transactions?.data?.length" class="card card-body bg-transparent pb-0 border mb-4">
          <!-- Table START -->
          <div class="table-responsive border-0">
            <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
              <thead>
                <tr>
                  <th scope="col" class="border-0 rounded-start">No</th>
                  <th scope="col" class="border-0">Invoice</th>
                  <th scope="col" class="border-0">Pengguna</th>
                  <th scope="col" class="border-0">Total</th>
                  <th scope="col" class="border-0">Status</th>
                  <th scope="col" class="border-0 rounded-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(transaction, index) in transactions.data" :key="transaction.id">
                  <td>
                    {{ ++index + (transactions.current_page - 1) * transactions.per_page }}
                  </td>
                  <td>
                    <div class="d-flex align-items-center position-relative">
                      <div class="mb-0">
                        <h6 class="mb-0">{{ transaction.invoice }}</h6>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex align-items-center position-relative">
                      <div class="mb-0">
                        <h6 class="mb-0">{{ transaction.user.name }}</h6>
                        <small>{{ transaction.user.email }}</small>
                      </div>
                    </div>
                  </td>
                  <td class="fw-bold mb-0 me-2">Rp {{ transaction.grand_total.toLocaleString() }}</td>
                  <td>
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
                  </td>
                  <td>
                    <Link
                      :href="`/admin/transactions/${transaction.invoice}`"
                      class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Detail"
                    >
                      <i class="bi bi-eye"></i>
                    </Link>
                    <a
                      v-if="transaction.snap_url"
                      :href="transaction.snap_url"
                      target="_blank"
                      class="btn btn-primary-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Lihat Pembayaran"
                    >
                      <i class="bi bi-credit-card"></i>
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- Table END -->

          <!-- Card footer START -->
          <div class="card-footer bg-transparent px-0">
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
              <p class="mb-0 text-center text-sm-start">
                Showing {{ transactions.from }} to {{ transactions.to }} of {{ transactions.total }} entries
              </p>
              <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
                <Pagination :links="transactions.links" />
              </nav>
            </div>
          </div>
          <!-- Card footer END -->
        </div>
        <div v-else class="alert alert-info text-center">
          Tidak ada transaksi yang ditemukan.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3';
import Pagination from '../../../Components/Pagination.vue';
import AdminLayout from '../../../Layouts/Admin.vue';

export default {
  layout: AdminLayout,
  components: {
    Head,
    Link,
    Pagination,
  },
  props: {
    transactions: {
      type: Object,
      default: () => ({}),
    },
  },
};
</script>
