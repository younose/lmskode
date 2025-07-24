<template>
  <Head>
    <title>Tambah Kategori - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Tambah Kategori</h1>
        <Link href="/admin/categories" class="btn btn-sm btn-primary mb-0">
          Kembali
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <form @submit.prevent="submit">
            <div class="mb-3">
              <label for="name" class="form-label">Nama Kategori</label>
              <input
                type="text"
                class="form-control"
                id="name"
                v-model="form.name"
                placeholder="Masukkan nama kategori"
              />
              <div v-if="errors.name" class="text-danger mt-2">
                {{ errors.name }}
              </div>
            </div>

            <div class="mb-3">
              <label for="icon" class="form-label">Ikon (Opsional)</label>
              <div class="input-group">
                <span class="input-group-text">
                  <i v-if="form.icon" :class="form.icon"></i>
                  <i v-else class="bi bi-image"></i>
                </span>
                <input
                  type="text"
                  class="form-control"
                  id="icon"
                  v-model="form.icon"
                  placeholder="Pilih ikon dari daftar di bawah atau ketik manual"
                  readonly
                />
                <button
                  type="button"
                  class="btn btn-outline-secondary"
                  @click="toggleIconPicker"
                >
                  {{ showIconPicker ? 'Tutup' : 'Pilih Ikon' }}
                </button>
              </div>
              <div v-if="errors.icon" class="text-danger mt-2">
                {{ errors.icon }}
              </div>
            </div>

            <!-- Icon Picker -->
            <div v-if="showIconPicker" class="mb-4">
              <div class="card">
                <div class="card-header">
                  <h6 class="mb-0">Pilih Ikon Bootstrap</h6>
                  <div class="mt-2">
                    <input
                      type="text"
                      class="form-control form-control-sm"
                      v-model="iconSearch"
                      placeholder="Cari ikon..."
                    />
                  </div>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                  <div class="row g-2">
                    <div
                      class="col-2 col-sm-1"
                      v-for="icon in filteredIcons"
                      :key="icon"
                    >
                      <button
                        type="button"
                        class="btn btn-outline-secondary w-100 p-2"
                        :class="{ 'btn-primary': form.icon === icon }"
                        @click="selectIcon(icon)"
                        :title="icon"
                      >
                        <i :class="icon" style="font-size: 1.2rem;"></i>
                      </button>
                    </div>
                  </div>
                  <div v-if="filteredIcons.length === 0" class="text-center py-4">
                    <p class="text-muted">Tidak ada ikon yang ditemukan</p>
                  </div>
                </div>
                <div class="card-footer text-end">
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-danger me-2"
                    @click="clearIcon"
                  >
                    Hapus Ikon
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-secondary"
                    @click="toggleIconPicker"
                  >
                    Tutup
                  </button>
                </div>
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
import { reactive, ref, computed } from 'vue';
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
      icon: '',
    });

    const showIconPicker = ref(false);
    const iconSearch = ref('');

    // Daftar icon Bootstrap Icons yang populer
    const bootstrapIcons = [
      'bi bi-house',
      'bi bi-book',
      'bi bi-laptop',
      'bi bi-code-slash',
      'bi bi-palette',
      'bi bi-graph-up',
      'bi bi-camera',
      'bi bi-music-note',
      'bi bi-heart',
      'bi bi-star',
      'bi bi-gear',
      'bi bi-person',
      'bi bi-people',
      'bi bi-envelope',
      'bi bi-telephone',
      'bi bi-calendar',
      'bi bi-clock',
      'bi bi-map',
      'bi bi-globe',
      'bi bi-cloud',
      'bi bi-download',
      'bi bi-upload',
      'bi bi-search',
      'bi bi-plus',
      'bi bi-dash',
      'bi bi-check',
      'bi bi-x',
      'bi bi-arrow-up',
      'bi bi-arrow-down',
      'bi bi-arrow-left',
      'bi bi-arrow-right',
      'bi bi-play',
      'bi bi-pause',
      'bi bi-stop',
      'bi bi-volume-up',
      'bi bi-volume-mute',
      'bi bi-image',
      'bi bi-file-text',
      'bi bi-folder',
      'bi bi-archive',
      'bi bi-tag',
      'bi bi-tags',
      'bi bi-bookmark',
      'bi bi-flag',
      'bi bi-trophy',
      'bi bi-award',
      'bi bi-shield',
      'bi bi-lock',
      'bi bi-unlock',
      'bi bi-key',
      'bi bi-eye',
      'bi bi-eye-slash',
      'bi bi-lightbulb',
      'bi bi-sun',
      'bi bi-moon',
      'bi bi-lightning',
      'bi bi-fire',
      'bi bi-droplet',
      'bi bi-snow',
      'bi bi-tree',
      'bi bi-flower1',
      'bi bi-gem',
      'bi bi-currency-dollar',
      'bi bi-credit-card',
      'bi bi-wallet',
      'bi bi-cart',
      'bi bi-bag',
      'bi bi-gift',
      'bi bi-hammer',
      'bi bi-wrench',
      'bi bi-screwdriver',
      'bi bi-brush',
      'bi bi-pencil',
      'bi bi-eraser',
      'bi bi-scissors',
      'bi bi-printer',
      'bi bi-phone',
      'bi bi-tablet',
      'bi bi-smartwatch',
      'bi bi-headphones',
      'bi bi-speaker',
      'bi bi-mic',
      'bi bi-webcam',
      'bi bi-cpu',
      'bi bi-memory',
      'bi bi-hdd',
      'bi bi-wifi',
      'bi bi-bluetooth',
      'bi bi-usb',
      'bi bi-battery',
      'bi bi-plug',
      'bi bi-tv',
      'bi bi-display',
      'bi bi-keyboard',
      'bi bi-mouse',
      'bi bi-joystick',
      'bi bi-controller',
      'bi bi-headset',
      'bi bi-router',
      'bi bi-modem',
      'bi bi-server',
      'bi bi-database',
      'bi bi-cloud-download',
      'bi bi-cloud-upload',
      'bi bi-inbox',
      'bi bi-send',
      'bi bi-reply',
      'bi bi-forward',
      'bi bi-share',
      'bi bi-link',
      'bi bi-paperclip',
      'bi bi-pin',
      'bi bi-bank',
      'bi bi-shop-window',
      'bi bi-display-fill'
    ];

    const filteredIcons = computed(() => {
      if (!iconSearch.value) {
        return bootstrapIcons;
      }
      return bootstrapIcons.filter(icon =>
        icon.toLowerCase().includes(iconSearch.value.toLowerCase())
      );
    });

    const toggleIconPicker = () => {
      showIconPicker.value = !showIconPicker.value;
      if (!showIconPicker.value) {
        iconSearch.value = '';
      }
    };

    const selectIcon = (icon) => {
      form.icon = icon;
      showIconPicker.value = false;
      iconSearch.value = '';
    };

    const clearIcon = () => {
      form.icon = '';
    };

    const submit = () => {
      router.post('/admin/categories', form, {
        onSuccess: () => {
          Swal.fire({
            title: 'Success!',
            text: 'Kategori berhasil ditambahkan.',
            icon: 'success',
            confirmButtonText: 'OK',
          });
          form.name = '';
          form.icon = '';
          showIconPicker.value = false;
          iconSearch.value = '';
        },
      });
    };

//     const submit = () => {
//   // Assuming you have a condition to check if the user is on a demo account
//   const isDemoAccount = true; // Replace with your actual condition to check demo account status

//   if (isDemoAccount) {
//     Swal.fire({
//       title: 'Akun Demo',
//       text: 'Anda tidak dapat membuat kategori di akun demo.',
//       icon: 'warning',
//       confirmButtonText: 'OK',
//       toast: true,
//       position: 'top-end',
//       showConfirmButton: false,
//       timer: 3000
//     });
//   } else {
//     // Proceed with category creation if not a demo account
//     router.post('/admin/categories', form, {
//       onSuccess: () => {
//         Swal.fire({
//           title: 'Success!',
//           text: 'Kategori berhasil ditambahkan.',
//           icon: 'success',
//           confirmButtonText: 'OK',
//         });
//         form.name = '';
//         form.icon = '';
//         showIconPicker.value = false;
//         iconSearch.value = '';
//       },
//     });
//   }
// };


    return {
      form,
      submit,
      showIconPicker,
      iconSearch,
      filteredIcons,
      toggleIconPicker,
      selectIcon,
      clearIcon,
    };
  },
};
</script>
