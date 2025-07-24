<template>
  <MemberLayout>
  <Head>
    <title>Profil Pengguna - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Profil Pengguna</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <!-- Informasi Pengguna -->
          <div class="row">
            <div class="col-md-4 text-center mb-4 mb-md-0">
              <div class="avatar avatar-xl mb-3">
                <img
                  :src="avatarPreview"
                  alt="Avatar"
                  class="avatar-img rounded-circle"
                  style="width: 150px; height: 150px; object-fit: cover;"
                />
              </div>
              <div class="mb-3">
                <label for="avatar" class="form-label">Ganti Avatar</label>
                <input
                  ref="avatarInput"
                  type="file"
                  id="avatar"
                  accept="image/*"
                  class="form-control"
                  @change="handleAvatarChange"
                />
              </div>
            </div>
            <div class="col-md-8">
              <form @submit.prevent="submit">
                <!-- Nama -->
                <div class="mb-3">
                  <label for="name" class="form-label">Nama</label>
                  <input
                    type="text"
                    id="name"
                    v-model="form.name"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.name }"
                    required
                  />
                  <div v-if="form.errors.name" class="invalid-feedback">
                    {{ form.errors.name }}
                  </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    id="email"
                    v-model="form.email"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.email }"
                    disabled
                  />
                  <div v-if="form.errors.email" class="invalid-feedback">
                    {{ form.errors.email }}
                  </div>
                </div>

                <!-- Bio -->
                <div class="mb-3">
                  <label for="bio" class="form-label">Bio</label>
                  <textarea
                    id="bio"
                    v-model="form.bio"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.bio }"
                    rows="4"
                    maxlength="1000"
                  ></textarea>
                  <div v-if="form.errors.bio" class="invalid-feedback">
                    {{ form.errors.bio }}
                  </div>
                </div>

                <!-- Tombol Submit -->
                <div class="d-flex justify-content-end">
                  <button
                    type="submit"
                    class="btn btn-primary"
                    :disabled="form.processing"
                  >
                    <i class="bi bi-save me-2"></i>
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
    </MemberLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import Swal from 'sweetalert2'
import MemberLayout from '../../../Layouts/Member.vue';

const props = defineProps({
  user: {
    type: Object,
    required: true,
  },
})

// Form setup
const form = useForm({
  name: props.user.name || '',
  email: props.user.email || '',
  bio: props.user.bio || '',
  avatar: null,
  _method: 'PUT',
})

const avatarPreview = ref(props.user.avatar)
const avatarInput = ref(null)

// Ketika user memilih file avatar baru
const handleAvatarChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.avatar = file

    // ✅ Preview gambar yang dipilih
    const reader = new FileReader()
    reader.onload = (e) => {
      avatarPreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const submit = () => {
  form.post('/member/profile', {
    forceFormData: true,
    onSuccess: (page) => {
      Swal.fire({
        icon: 'success',
        title: 'Sukses!',
        text: 'Profil berhasil diperbarui.',
        timer: 2000,
        showConfirmButton: false,
      })

      form.reset('avatar')
      if (avatarInput.value) avatarInput.value.value = ''

      if (page.props.user && page.props.user.avatar) {
        avatarPreview.value = page.props.user.avatar
      }
    },
    onError: () => {
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Terjadi kesalahan saat memperbarui profil.',
        timer: 2000,
        showConfirmButton: false,
      })
    },
  })
}
</script>

<style scoped>
.avatar-xl {
  width: 150px;
  height: 150px;
}
.card {
  margin-bottom: 2rem;
}
</style>
