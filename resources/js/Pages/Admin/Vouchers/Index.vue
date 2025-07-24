<template>
  <Head>
    <title>Voucher - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Voucher</h1>
        <Link href="/admin/vouchers/create" class="btn btn-sm btn-primary mb-0">
          Tambah Voucher
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent pb-0 border mb-4">
          <!-- Table START -->
          <div class="table-responsive border-0">
            <table
              class="table table-dark-gray align-middle p-4 mb-0 table-hover"
            >
              <thead>
                <tr>
                  <th scope="col" class="border-0 rounded-start">No</th>
                  <th scope="col" class="border-0">Code</th>
                  <th scope="col" class="border-0">Type</th>
                  <th scope="col" class="border-0">Value</th>
                  <th scope="col" class="border-0">Min Amount</th>
                  <th scope="col" class="border-0">Expiry Date</th>
                  <th scope="col" class="border-0">Max Uses</th>
                  <th scope="col" class="border-0">Courses</th>
                  <th scope="col" class="border-0 rounded-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(voucher, index) in vouchers.data" :key="index">
                  <td>
                    {{ ++index + (vouchers.current_page - 1) * vouchers.per_page }}
                  </td>
                  <td>
                    <div class="d-flex align-items-center position-relative">
                      <div class="mb-0">
                        <h6 class="mb-0">
                          {{ voucher.code }}
                        </h6>
                      </div>
                    </div>
                  </td>
                  <td>{{ voucher.type }}</td>
                  <td>{{ voucher.value }}</td>
                  <td>{{ voucher.min_amount || '-' }}</td>
                  <td>{{ voucher.expiry_date || '-' }}</td>
                  <td>{{ voucher.max_uses }}</td>
                  <td>{{ voucher.courses.map(course => course.name || course.title).join(', ') || '-' }}</td>
                  <td>
                    <Link
                      :href="`/admin/vouchers/${voucher.id}/edit`"
                      class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Edit"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </Link>
                    <button
                      class="btn btn-danger-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Delete"
                      @click="deleteVoucher(voucher.id)"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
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
                Showing {{ vouchers.from }} to {{ vouchers.to }} of {{ vouchers.total }} entries
              </p>
              <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
                <Pagination :links="vouchers.links" />
              </nav>
            </div>
          </div>
          <!-- Card footer END -->
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import Pagination from '../../../Components/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

export default {
  layout: LayoutAdmin,

  components: {
    Head,
    Link,
    Pagination,
  },

  props: {
    vouchers: Object,
  },

  setup(props) {
    const deleteVoucher = (id) => {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Anda tidak akan dapat mengembalikan ini!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
      }).then((result) => {
        if (result.isConfirmed) {
          router.delete(`/admin/vouchers/${id}`, {
            onSuccess: () => {
              Swal.fire({
                title: 'Deleted!',
                text: 'Voucher berhasil dihapus.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
              });
            },
          });
        }
      });
    };

    return {
      deleteVoucher,
    };
  },
};
</script>
