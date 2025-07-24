<template>
  <Head>
    <title>Edit Voucher - Aplikasi Eduport</title>
  </Head>

  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Edit Voucher</h1>
        <Link href="/admin/vouchers" class="btn btn-sm btn-primary mb-0">
          Kembali
        </Link>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent border mb-4">
          <form @submit.prevent="submit">
            <div class="row">
              <!-- Kode Voucher -->
              <div class="col-md-6 mb-3">
                <label for="code" class="form-label">Kode Voucher</label>
                <input
                  type="text"
                  id="code"
                  class="form-control"
                  v-model="form.code"
                  placeholder="Masukkan kode voucher"
                />
                <div v-if="errors.code" class="text-danger mt-2">
                  {{ errors.code }}
                </div>
              </div>

              <!-- Tipe Voucher -->
              <div class="col-md-6 mb-3">
                <label for="type" class="form-label">Tipe Voucher</label>
                <select
                  id="type"
                  class="form-control"
                  v-model="form.type"
                >
                  <option value="">Pilih tipe voucher</option>
                  <option value="fixed">Fixed</option>
                  <option value="percentage">Percentage</option>
                </select>
                <div v-if="errors.type" class="text-danger mt-2">
                  {{ errors.type }}
                </div>
              </div>
            </div>

            <div class="row">
              <!-- Nilai Voucher -->
              <div class="col-md-6 mb-3">
                <label for="value" class="form-label">
                  {{ form.type === 'percentage' ? 'Nilai Persentase (%)' : 'Nilai Fixed (Rp)' }}
                </label>
                <input
                  type="number"
                  id="value"
                  class="form-control"
                  v-model="form.value"
                  :placeholder="form.type === 'percentage' ? 'Masukkan persentase (1-100)' : 'Masukkan nilai dalam rupiah'"
                  :max="form.type === 'percentage' ? 100 : null"
                  :min="form.type === 'percentage' ? 1 : 0"
                />
                <small v-if="form.type === 'percentage'" class="form-text text-muted">
                  Masukkan angka 1-100 untuk persentase
                </small>
                <small v-if="form.type === 'fixed'" class="form-text text-muted">
                  Masukkan nilai dalam rupiah
                </small>
                <div v-if="errors.value" class="text-danger mt-2">
                  {{ errors.value }}
                </div>
              </div>

              <!-- Minimal Pembelian -->
              <div class="col-md-6 mb-3">
                <label for="min_amount" class="form-label">Minimal Pembelian (Opsional)</label>
                <input
                  type="number"
                  id="min_amount"
                  class="form-control"
                  v-model="form.min_amount"
                  placeholder="Masukkan minimal pembelian"
                />
                <div v-if="errors.min_amount" class="text-danger mt-2">
                  {{ errors.min_amount }}
                </div>
              </div>
            </div>

            <div class="row">
              <!-- Tanggal Kadaluarsa -->
              <div class="col-md-6 mb-3">
                <label for="expiry_date" class="form-label">Tanggal Kadaluarsa (Opsional)</label>
                <input
                  type="date"
                  id="expiry_date"
                  class="form-control"
                  v-model="form.expiry_date"
                />
                <div v-if="errors.expiry_date" class="text-danger mt-2">
                  {{ errors.expiry_date }}
                </div>
              </div>

              <!-- Maksimal Penggunaan -->
              <div class="col-md-6 mb-3">
                <label for="max_uses" class="form-label">Maksimal Penggunaan</label>
                <input
                  type="number"
                  id="max_uses"
                  class="form-control"
                  v-model="form.max_uses"
                  placeholder="Masukkan maksimal penggunaan"
                />
                <div v-if="errors.max_uses" class="text-danger mt-2">
                  {{ errors.max_uses }}
                </div>
              </div>
            </div>

            <!-- Pilih Kursus -->
            <div class="row">
              <div class="col-md-12 mb-3">
                <label for="courses" class="form-label">Pilih Kursus</label>
                <select
                  ref="coursesSelect"
                  id="courses"
                  class="form-select"
                  multiple
                  v-model="form.course_ids"
                  size="5"
                >
                  <option
                    v-for="course in courses"
                    :key="course.id"
                    :value="course.id"
                  >
                    {{ course.title }}
                  </option>
                </select>
                <small class="form-text text-muted">
                  Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih beberapa kursus
                </small>
                <div v-if="errors.course_ids" class="text-danger mt-2">
                  {{ errors.course_ids }}
                </div>
              </div>
            </div>

            <!-- Submit -->
            <div class="row">
              <div class="col-md-12 text-right">
                <button type="submit" class="btn btn-sm btn-primary mb-0">
                  Update
                </button>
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
import { reactive, ref, onMounted, watch } from 'vue';
import Choices from 'choices.js';
import 'choices.js/public/assets/styles/choices.min.css';
import Swal from 'sweetalert2';

export default {
  layout: LayoutAdmin,

  components: {
    Head,
    Link,
  },

  props: {
    voucher: {
      type: Object,
      required: true
    },
    courses: {
      type: Array,
      required: true
    },
    selectedCourses: {
      type: Array,
      required: true
    },
    errors: {
      type: Object,
      default: () => ({})
    }
  },

  setup(props) {
    // Function untuk format nilai berdasarkan tipe
    const formatValue = (value, type) => {
      if (!value) return '';

      if (type === 'percentage') {
        // Hapus trailing zeros untuk persentase
        const numValue = parseFloat(value);
        return numValue % 1 === 0 ? numValue.toString() : numValue.toString();
      }

      return value;
    };

    const form = reactive({
      code: props.voucher.code || '',
      type: props.voucher.type || '',
      value: formatValue(props.voucher.value, props.voucher.type) || '',
      min_amount: props.voucher.min_amount || '',
      expiry_date: props.voucher.expiry_date || '',
      max_uses: props.voucher.max_uses || '',
      course_ids: [...props.selectedCourses]
    });

    const coursesSelect = ref(null);
    let choicesInstance = null;

    onMounted(() => {
      if (coursesSelect.value) {
        choicesInstance = new Choices(coursesSelect.value, {
          removeItemButton: true,
          searchEnabled: true,
          placeholderValue: 'Pilih kursus',
          noResultsText: 'Tidak ada hasil ditemukan',
          maxItemCount: -1
        });

        // Set selected courses
        if (props.selectedCourses.length > 0) {
          choicesInstance.setChoiceByValue(props.selectedCourses.map(String));
        }

        coursesSelect.value.addEventListener('change', (e) => {
          form.course_ids = Array.from(e.target.selectedOptions).map(opt => parseInt(opt.value));
        });
      }
    });

    // Watch untuk reset value ketika type berubah
    watch(() => form.type, (newType) => {
      // Jika type berubah, reset value
      if (newType !== props.voucher.type) {
        form.value = '';
      }
    });

    const submit = () => {
      // Reset value jika type berubah
      if (form.type === 'percentage' && form.value > 100) {
        form.value = 100;
      }

      router.put(`/admin/vouchers/${props.voucher.id}`, form, {
        onSuccess: () => {
          Swal.fire({
            title: 'Success!',
            text: 'Voucher berhasil diupdate.',
            icon: 'success',
            confirmButtonText: 'OK',
          });
        }
      });
    };

    return {
      form,
      coursesSelect,
      submit,
    };
  },
};
</script>
