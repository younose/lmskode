<template>
  <Head>
    <title>Tambah Tag - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Tambah Tag</h1>
        <Link href="/admin/tags" class="btn btn-sm btn-primary mb-0">
          Kembali
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <form @submit.prevent="submit">
            <div class="mb-3">
              <label for="name" class="form-label">Nama Tag</label>
              <input
                type="text"
                class="form-control"
                id="name"
                v-model="form.name"
                placeholder="Masukkan nama tag"
              />
              <div v-if="errors.name" class="text-danger mt-2">
                {{ errors.name }}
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
  },

  setup() {
    const form = reactive({
      name: '',
    });

    const submit = () => {
      router.post('/admin/tags', form, {
        onSuccess: () => {
          Swal.fire({
            title: 'Success!',
            text: 'Tag berhasil ditambahkan.',
            icon: 'success',
            confirmButtonText: 'OK',
          });
          form.name = '';  // Clear the form after success
        },
        onError: (error) => {
          Swal.fire({
            title: 'Error!',
            text: 'Gagal menambahkan tag.',
            icon: 'error',
            confirmButtonText: 'OK',
          });
        }
      });
    };

    return {
      form,
      submit,
    };
  },
};
</script>
