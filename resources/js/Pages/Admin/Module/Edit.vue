<template>
  <Head>
    <title>Edit Modul - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Edit Modul untuk {{ course.title }}</h1>
        <Link :href="`/admin/courses/${course.id}`" class="btn btn-sm btn-primary mb-0">
          Kembali
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <form @submit.prevent="submit">
            <div class="mb-3">
              <label for="title" class="form-label">Judul Modul</label>
              <input
                type="text"
                class="form-control"
                id="title"
                v-model="form.title"
                placeholder="Masukkan judul modul"
              />
              <div v-if="errors.title" class="text-danger mt-2">
                {{ errors.title }}
              </div>
            </div>
            <div class="mb-3">
              <label for="order" class="form-label">Urutan</label>
              <input
                type="number"
                class="form-control"
                id="order"
                v-model="form.order"
                placeholder="Masukkan urutan modul"
              />
              <div v-if="errors.order" class="text-danger mt-2">
                {{ errors.order }}
              </div>
            </div>
            <button type="submit" class="btn btn-sm btn-primary mb-0">
              Simpan
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import Swal from 'sweetalert2';

export default {
  layout: LayoutAdmin,

  components: {
    Head,
    Link,
  },

  props: {
    errors: Object,
    course: Object,
    module: Object,
  },

  setup(props) {
    const form = reactive({
      title: props.module.title,
      order: props.module.order,
    });

    const submit = () => {
      router.put(`/admin/courses/${props.course.id}/modules/${props.module.id}`, form, {
        onSuccess: () => {
          Swal.fire({
            title: 'Success!',
            text: 'Modul berhasil diperbarui.',
            icon: 'success',
            confirmButtonText: 'OK',
          });
        },
      });
    };
//     const submit = () => {
//   // Assuming you have a condition to check if the user is on a demo account
//   const isDemoAccount = true; // Replace with your actual condition to check demo account status

//   if (isDemoAccount) {
//     Swal.fire({
//       title: 'Akun Demo',
//       text: 'Anda tidak dapat mengedit modul di akun demo.',
//       icon: 'warning',
//       confirmButtonText: 'OK',
//       toast: true,
//       position: 'top-end',
//       showConfirmButton: false,
//       timer: 3000
//     });
//   } else {
//     router.put(`/admin/courses/${props.course.id}/modules/${props.module.id}`, form, {
//       onSuccess: () => {
//         Swal.fire({
//           title: 'Success!',
//           text: 'Modul berhasil diperbarui.',
//           icon: 'success',
//           confirmButtonText: 'OK',
//         });
//       },
//     });
//   }
// };


    return {
      form,
      submit,
    };
  },
};
</script>
