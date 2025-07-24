<template>
  <Head>
    <title>Kursus - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Kursus</h1>
        <Link href="/admin/courses/create" class="btn btn-sm btn-primary mb-0">
          Tambah Kursus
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
                  <th scope="col" class="border-0 rounded-start">#</th>
                  <th scope="col" class="border-0">Judul</th>
                  <th scope="col" class="border-0">Kategori</th>
                  <th scope="col" class="border-0">Level</th>
                  <th scope="col" class="border-0">Harga</th>
                  <th scope="col" class="border-0 rounded-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(course, index) in courses.data" :key="course.id">
                  <td>
                    {{ ++index + (courses.current_page - 1) * courses.per_page }}
                  </td>
                  <td>
                    <div class="d-flex align-items-center position-relative">
                      <div class="mb-0">
                        <h6 class="mb-0">
                          <Link :href="`/admin/courses/${course.id}`" class="stretched-link">
                            {{ course.title }}
                          </Link>
                        </h6>
                      </div>
                    </div>
                  </td>
                  <td>{{ course.category ? course.category.name : '-' }}</td>
                  <td>{{ course.level }}</td>
                  <td>
                    {{ formatCurrency(course.discount_price || course.price) }}
                  </td>
                  <td>
                    <Link
                      :href="`/admin/courses/${course.id}/edit`"
                      class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Edit"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </Link>

                    <Link
                        :href="`/admin/courses/${course.id}`"
                        class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="View"
                    >
                        <i class="bi bi-eye"></i>
                    </Link>
                    <button
                      class="btn btn-danger-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Delete"
                      @click="destroy(course.id)"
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
                Showing {{ courses.from }} to {{ courses.to }} of {{ courses.total }} entries
              </p>
              <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
                <Pagination :links="courses.links" />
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
import { useCurrency } from '@/composables/useCurrency';
import Swal from 'sweetalert2';

export default {
  layout: LayoutAdmin,

  components: {
    Head,
    Link,
    Pagination,
  },

  props: {
    courses: Object,
  },

  setup() {
    const { formatCurrency } = useCurrency();

    const destroy = (id) => {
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
          router.delete(`/admin/courses/${id}`, {
            onSuccess: () => {
              Swal.fire({
                title: 'Deleted!',
                text: 'Kursus berhasil dihapus.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
              });
            },
          });
        }
      });
    };

//     const destroy = (id) => {
//   // Assuming you have a condition to check if the user is on a demo account
//   const isDemoAccount = true; // Replace with your actual condition to check demo account status

//   if (isDemoAccount) {
//     Swal.fire({
//       title: 'Akun Demo',
//       text: 'Anda tidak dapat menghapus kursus di akun demo.',
//       icon: 'warning',
//       confirmButtonText: 'OK',
//       toast: true,
//       position: 'top-end',
//       showConfirmButton: false,
//       timer: 3000
//     });
//   } else {
//     Swal.fire({
//       title: 'Apakah Anda yakin?',
//       text: 'Anda tidak akan dapat mengembalikan ini!',
//       icon: 'warning',
//       showCancelButton: true,
//       confirmButtonColor: '#3085d6',
//       cancelButtonColor: '#d33',
//       confirmButtonText: 'Ya, hapus!',
//     }).then((result) => {
//       if (result.isConfirmed) {
//         router.delete(`/admin/courses/${id}`, {
//           onSuccess: () => {
//             Swal.fire({
//               title: 'Deleted!',
//               text: 'Kursus berhasil dihapus.',
//               icon: 'success',
//               timer: 2000,
//               showConfirmButton: false,
//             });
//           },
//         });
//       }
//     });
//   }
// };


    return {
      destroy,
      formatCurrency,
    };
  },
};
</script>
