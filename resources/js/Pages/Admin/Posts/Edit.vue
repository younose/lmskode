<template>
  <Head>
    <title>Edit Post - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Edit Post</h1>
        <Link href="/admin/posts" class="btn btn-sm btn-primary mb-0">
          Kembali
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <form @submit.prevent="submit" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="title" class="form-label">Judul Post</label>
              <input
                type="text"
                class="form-control"
                id="title"
                v-model="form.title"
                placeholder="Masukkan judul post"
              />
              <div v-if="errors.title" class="text-danger mt-2">
                {{ errors.title }}
              </div>
            </div>

            <div class="mb-3">
              <label for="content" class="form-label">Isi Post</label>

             <Editor
                :api-key="TinymceApiKey"
                v-model="form.content"
                :init="{
                    menubar: false,
                    plugins: 'lists link image emoticons codesample code',
                    toolbar: 'styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link image emoticons | codesample code',
                    codesample_languages: [
                    { text: 'HTML/XML', value: 'markup' },
                    { text: 'JavaScript', value: 'javascript' },
                    { text: 'CSS', value: 'css' },
                    { text: 'PHP', value: 'php' },
                    { text: 'Python', value: 'python' },
                    { text: 'Java', value: 'java' },
                    { text: 'C', value: 'c' },
                    { text: 'C#', value: 'csharp' },
                    { text: 'C++', value: 'cpp' },
                    { text: 'SQL', value: 'sql' },
                    { text: 'JSON', value: 'json' },
                    { text: 'Bash', value: 'bash' }
                    ],
                    codesample_global_prismjs: true
                }"
                />
                <div v-if="errors.content" class="text-danger mt-2">
                {{ errors.content }}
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
              <div v-if="errors.image" class="text-danger mt-2">
                {{ errors.image }}
              </div>
            </div>

            <!-- Tags Selection with Checkbox -->
            <div class="mb-3">
              <label class="form-label">Pilih Tag</label>

              <!-- Selected Tags Preview -->
              <div v-if="selectedTagsNames.length > 0" class="mb-3">
                <small class="text-muted d-block mb-2">{{ selectedTagsNames.length }} tag dipilih:</small>
                <div class="d-flex flex-wrap gap-1">
                  <span
                    v-for="tagName in selectedTagsNames"
                    :key="tagName"
                    class="badge bg-primary rounded-pill"
                  >
                    {{ tagName }}
                  </span>
                </div>
              </div>

              <!-- Checkbox Grid -->
              <div class="border rounded p-3 bg-light">
                <div v-if="availableTags.length === 0" class="text-muted text-center py-3">
                  <i class="bi bi-tag me-2"></i>Tidak ada tag tersedia
                </div>
                <div v-else class="row g-2">
                  <div
                    v-for="tag in availableTags"
                    :key="tag.id"
                    class="col-sm-6 col-md-4 col-lg-3"
                  >
                    <div class="form-check h-100">
                      <input
                        class="form-check-input"
                        type="checkbox"
                        :id="`tag-${tag.id}`"
                        :value="tag.id"
                        v-model="form.tags"
                      />
                      <label
                        class="form-check-label d-block w-100 p-2 rounded border bg-white text-truncate"
                        :for="`tag-${tag.id}`"
                        :class="form.tags.includes(tag.id) ? 'border-primary bg-primary bg-opacity-10' : 'border-secondary'"
                      >
                        <i class="bi bi-tag-fill me-1" :class="form.tags.includes(tag.id) ? 'text-primary' : 'text-muted'"></i>
                        {{ tag.name }}
                      </label>
                    </div>
                  </div>
                </div>
              </div>

              <div v-if="errors.tags" class="text-danger mt-2">
                {{ errors.tags }}
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <button type="submit" class="btn btn-primary" :disabled="isSubmitting">
                <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-2" role="status"></span>
                <i v-else class="bi bi-check-circle me-2"></i>
                {{ isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
              </button>

              <div v-if="selectedTagsNames.length > 0" class="text-muted small">
                <i class="bi bi-info-circle me-1"></i>
                {{ selectedTagsNames.length }} dari {{ availableTags.length }} tag dipilih
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive, computed, ref } from 'vue';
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
    post: Object,
    tags: {
      type: Array,
      default: () => [],
    },
    errors: Object,
  },

  setup(props) {
    const isSubmitting = ref(false);

    // Available tags
    const availableTags = props.tags && Array.isArray(props.tags) ? props.tags : [];

    // Reactive form data
    const form = reactive({
      title: props.post.title || '',
      content: props.post.content || '',
      image: null,
      current_image: props.post.image || null,
      // Extract tag IDs from the post's tags relationship
      tags: props.post.tags ? props.post.tags.map(tag => tag.id) : [],
    });

    // Computed property untuk menampilkan nama tag yang dipilih
    const selectedTagsNames = computed(() => {
      return availableTags
        .filter(tag => form.tags.includes(tag.id))
        .map(tag => tag.name);
    });

    // Function to handle file upload
    const handleFileUpload = (event) => {
      const file = event.target.files[0];
      if (file) {
        form.image = file;
      }
    };

    // Submit form data
    const submit = () => {
      if (isSubmitting.value) return;

      isSubmitting.value = true;

      const formData = new FormData();
      formData.append('_method', 'PUT');
      formData.append('title', form.title);
      formData.append('content', form.content);

      if (form.image) {
        formData.append('image', form.image);
      }

      // Append each tag ID separately untuk array handling
      form.tags.forEach((tagId, index) => {
        formData.append(`tags[${index}]`, tagId);
      });

      router.post(`/admin/posts/${props.post.id}`, formData, {
        onSuccess: () => {
          isSubmitting.value = false;
          Swal.fire({
            title: 'Berhasil!',
            text: 'Post berhasil diperbarui.',
            icon: 'success',
            confirmButtonText: 'OK',
          });
        },
        onError: (errors) => {
          isSubmitting.value = false;
          console.error('Update errors:', errors);
          Swal.fire({
            title: 'Gagal!',
            text: 'Gagal memperbarui post. Silakan periksa form kembali.',
            icon: 'error',
            confirmButtonText: 'OK',
          });
        },
      });
    };

    return {
      form,
      submit,
      handleFileUpload,
      availableTags,
      selectedTagsNames,
      isSubmitting,
    };
  },
};
</script>
