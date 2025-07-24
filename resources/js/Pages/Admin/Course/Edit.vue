<template>
  <Head>
    <title>Edit Kursus - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Edit Kursus</h1>
        <Link href="/admin/courses" class="btn btn-sm btn-primary mb-0">
          Kembali
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <form @submit.prevent="submit">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="user_id" class="form-label">Mentor</label>
                  <select
                    class="form-select"
                    id="user_id"
                    v-model="form.user_id"
                  >
                    <option value="" disabled>Pilih mentor</option>
                    <option v-for="user in users" :key="user.id" :value="user.id">
                      {{ user.name }}
                    </option>
                  </select>
                  <div v-if="errors.user_id" class="text-danger mt-2">
                    {{ errors.user_id }}
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="category_id" class="form-label">Kategori</label>
                  <select
                    class="form-select"
                    id="category_id"
                    v-model="form.category_id"
                  >
                    <option value="" disabled>Pilih kategori</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">
                      {{ category.name }}
                    </option>
                  </select>
                  <div v-if="errors.category_id" class="text-danger mt-2">
                    {{ errors.category_id }}
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">Judul</label>
              <input
                type="text"
                class="form-control"
                id="title"
                v-model="form.title"
                placeholder="Masukkan judul kursus"
              />
              <div v-if="errors.title" class="text-danger mt-2">
                {{ errors.title }}
              </div>
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Deskripsi</label>
                  <Editor
                    :api-key="TinymceApiKey"
                    v-model="form.description"
                    :init="{
                        menubar: false,
                        plugins: 'lists link image emoticons',
                        toolbar: 'styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link image emoticons'
                    }"
                />
              <div v-if="errors.description" class="text-danger mt-2">
                {{ errors.description }}
              </div>
            </div>
            <div class="mb-3">
              <label for="demo" class="form-label">Demo Video (Opsional)</label>
              <input
                type="url"
                class="form-control"
                id="demo"
                v-model="form.demo"
                placeholder="https://www.youtube.com/embed/xxxx"
              />
              <small class="text-muted">Masukkan URL embed YouTube</small>
              <div v-if="errors.demo" class="text-danger mt-2">
                {{ errors.demo }}
              </div>
            </div>

            <div class="mb-3">
              <label for="image" class="form-label">Gambar (Opsional)</label>
              <input
                type="file"
                class="form-control"
                id="image"
                @change="handleFileUpload"
              />
              <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
              <div v-if="course.image" class="mt-2">
                <img :src="course.image" alt="Current Image" class="img-fluid rounded" style="max-height: 100px;" />
              </div>
              <div v-if="errors.image" class="text-danger mt-2">
                {{ errors.image }}
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <label for="level" class="form-label">Level</label>
                  <select class="form-select" id="level" v-model="form.level">
                    <option value="" disabled>Pilih level</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                  </select>
                  <div v-if="errors.level" class="text-danger mt-2">
                    {{ errors.level }}
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label for="price" class="form-label">Harga</label>
                  <input
                    type="number"
                    class="form-control"
                    id="price"
                    v-model="form.price"
                    placeholder="Masukkan harga"
                  />
                  <div v-if="errors.price" class="text-danger mt-2">
                    {{ errors.price }}
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label for="discount_price" class="form-label">Harga Diskon (Opsional)</label>
                  <input
                    type="number"
                    class="form-control"
                    id="discount_price"
                    v-model="form.discount_price"
                    placeholder="Masukkan harga diskon"
                  />
                  <div v-if="errors.discount_price" class="text-danger mt-2">
                    {{ errors.discount_price }}
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select class="form-select" id="status" v-model="form.status">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
              </select>
              <div v-if="errors.status" class="text-danger mt-2">
                {{ errors.status }}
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
import Editor from '@tinymce/tinymce-vue'

export default {
  layout: LayoutAdmin,
  components: {
    Head,
    Link,
    Editor
  },
  props: {
    TinyMCEApiKey: String,
    errors: Object,
    course: Object,
    categories: Array,
    users: Array,
  },
  setup(props) {
    const form = reactive({
      user_id: props.course.user_id,
      category_id: props.course.category_id,
      title: props.course.title,
      description: props.course.description,
      image: null,
      level: props.course.level,
      price: props.course.price,
      discount_price: props.course.discount_price,
      status: props.course.status,
      demo: props.course.demo || '',
    });

    const handleFileUpload = (event) => {
      form.image = event.target.files[0];
    };

    const submit = () => {
        const payload = new FormData();
        payload.append('user_id', form.user_id);
        payload.append('category_id', form.category_id);
        payload.append('title', form.title);
        payload.append('description', form.description);

        // HANYA kirim image jika ada file baru yang dipilih
        if (form.image && form.image instanceof File) {
          payload.append('image', form.image);
        }

        payload.append('level', form.level);
        payload.append('price', form.price);
        payload.append('discount_price', form.discount_price || '');
        payload.append('status', form.status);
        payload.append('demo', form.demo || '');

        payload.append('_method', 'PUT');

        router.post(`/admin/courses/${props.course.id}`, payload, {
          onSuccess: () => {
            Swal.fire({
              title: 'Success!',
              text: 'Kursus berhasil diperbarui.',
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
//       text: 'Anda tidak dapat mengedit kursus di akun demo.',
//       icon: 'warning',
//       confirmButtonText: 'OK',
//       toast: true,
//       position: 'top-end',
//       showConfirmButton: false,
//       timer: 3000
//     });
//   } else {
//     const payload = new FormData();
//     payload.append('user_id', form.user_id);
//     payload.append('category_id', form.category_id);
//     payload.append('title', form.title);
//     payload.append('description', form.description);

//     // Only append the image if a new file is selected
//     if (form.image && form.image instanceof File) {
//       payload.append('image', form.image);
//     }

//     payload.append('level', form.level);
//     payload.append('price', form.price);
//     payload.append('discount_price', form.discount_price || '');
//     payload.append('status', form.status);
//     payload.append('demo', form.demo || '');

//     payload.append('_method', 'PUT');  // This is to simulate a PUT request for editing

//     router.post(`/admin/courses/${props.course.id}`, payload, {
//       onSuccess: () => {
//         Swal.fire({
//           title: 'Success!',
//           text: 'Kursus berhasil diperbarui.',
//           icon: 'success',
//           confirmButtonText: 'OK',
//         });
//       },
//     });
//   }
// };


    return {
      form,
      handleFileUpload,
      submit,
    };
  },
};
</script>
