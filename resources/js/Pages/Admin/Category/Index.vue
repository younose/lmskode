<template>
  <Head>
    <title>Kategori - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Kategori</h1>
        <Link href="/admin/categories/create" class="btn btn-sm btn-primary mb-0">
          Tambah Kategori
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
                  <th scope="col" class="border-0">Nama Kategori</th>
                  <th scope="col" class="border-0">Ikon</th>
                  <th scope="col" class="border-0 rounded-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(category, index) in categories.data" :key="index">
                  <td>
                    {{ ++index + (categories.current_page - 1) * categories.per_page }}
                  </td>
                  <td>
                    <div class="d-flex align-items-center position-relative">
                      <div class="mb-0">
                        <h6 class="mb-0">
                          {{ category.name }}
                        </h6>
                      </div>
                    </div>
                  </td>
                  <td>
                    <i v-if="category.icon" :class="category.icon"></i>
                    <span v-else>-</span>
                  </td>
                  <td>
                    <Link
                      :href="`/admin/categories/${category.id}/edit`"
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
                      @click="deleteCategory(category.id)"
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
                Showing {{ categories.from }} to {{ categories.to }} of {{ categories.total }} entries
              </p>
              <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
                <Pagination :links="categories.links" />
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
    categories: Object,
  },

  setup(props) {
    const deleteCategory = (id) => {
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
          router.delete(`/admin/categories/${id}`, {
            onSuccess: () => {
              Swal.fire({
                title: 'Deleted!',
                text: 'Kategori berhasil dihapus.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
              });
            },
          });
        }
      });
  //   const deleteCategory = (id) => {
  // // Assuming you have a condition to check if the user is on a demo account
  // const isDemoAccount = true; // Replace with your actual condition to check demo account status

  // if (isDemoAccount) {
  //   Swal.fire({
  //     title: 'Akun Demo',
  //     text: 'Anda tidak dapat menghapus kategori di akun demo.',
  //     icon: 'warning',
  //     confirmButtonText: 'OK',
  //     toast: true,
  //     position: 'top-end',
  //     showConfirmButton: false,
  //     timer: 3000
  //   });
  // } else {
  //   Swal.fire({
  //     title: 'Apakah Anda yakin?',
  //     text: 'Anda tidak akan dapat mengembalikan ini!',
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonColor: '#3085d6',
  //     cancelButtonColor: '#d33',
  //     confirmButtonText: 'Ya, hapus!',
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       router.delete(`/admin/categories/${id}`, {
  //         onSuccess: () => {
  //           Swal.fire({
  //             title: 'Deleted!',
  //             text: 'Kategori berhasil dihapus.',
  //             icon: 'success',
  //             timer: 2000,
  //             showConfirmButton: false,
  //           });
  //         },
  //       });
  //     }
  //   });
  // }
    };

    return {
      deleteCategory,
    };
  },
};
</script>
