<template>
<Web>
  <section class="py-5">
    <div class="container">
      <div class="row g-4">
        <!-- List Keranjang -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-lg rounded-4 p-4">
            <h4 class="mb-4 fw-bold">Keranjang Anda</h4>
            <div v-if="cartItems.length" class="list-group list-group-flush mb-4">
              <div
                v-for="item in cartItems"
                :key="item.id"
                class="list-group-item d-flex justify-content-between align-items-center border-0 border-bottom py-3"
              >
                <div class="d-flex align-items-center">
                  <img
                    :src="item.course.image || '/assets/images/courses/default.jpg'"
                    style="width:80px;height:48px;object-fit:cover;border-radius:8px;"
                    class="me-3 shadow-sm"
                  />
                  <div>
                    <div class="fw-semibold">{{ item.course.title }}</div>
                    <div class="text-muted small">
                      <template v-if="item.discounted_price !== item.price">
                        <del>Rp {{ (item.price || 0).toLocaleString() }}</del>
                        <span class="text-danger ms-2">Rp {{ (item.discounted_price || 0).toLocaleString() }}</span>
                      </template>
                      <template v-else>
                        Rp {{ (item.price || 0).toLocaleString() }}
                      </template>
                    </div>
                  </div>
                </div>
                <button class="btn btn-sm btn-outline-danger" @click="removeItem(item.id)">
                  <i class="bi bi-trash"></i> Hapus
                </button>
              </div>
            </div>
            <div v-else class="text-center py-5">
              <i class="bi bi-cart-x display-4 text-muted"></i>
              <p class="mt-3 text-muted">Keranjang Anda kosong.</p>
              <Link href="/courses" class="btn btn-outline-primary rounded-pill">Jelajahi Kursus</Link>
            </div>
          </div>
        </div>

        <!-- Ringkasan -->
        <div class="col-lg-4">
          <div class="card border-0 shadow-lg rounded-4 p-4 position-sticky" style="top:20px;">
            <h5 class="fw-bold">Ringkasan</h5>
            <div class="d-flex justify-content-between mt-3">
              <span>Harga Awal</span>
              <span>Rp {{ (originalPrice || 0).toLocaleString() }}</span>
            </div>
            <hr class="my-3">
            <div class="d-flex justify-content-between fw-bold fs-5">
              <span>Total</span>
              <span>Rp {{ (totalPrice || 0).toLocaleString() }}</span>
            </div>
            <button
              v-if="cartItems.length"
              class="btn btn-success btn-lg w-100 mt-4 rounded-pill"
              @click="submitCheckout"
              :disabled="form.processing"
            >
              {{ form.processing ? 'Memproses...' : 'Checkout' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
  </Web>
</template>

<script setup>
import { watch, onBeforeUnmount } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { router, usePage } from '@inertiajs/vue3';
import Web from '../../Layouts/Web.vue';

const props = defineProps({
  cartItems: { type: Array, default: () => [] },
  originalPrice: { type: Number, default: 0 },
  totalPrice: { type: Number, default: 0 },
});

const form = useForm({
  code: '',
});

const Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.addEventListener('mouseenter', Swal.stopTimer);
    toast.addEventListener('mouseleave', Swal.resumeTimer);
  },
});

const unwatchFlash = watch(() => usePage().props.flash, (flash) => {
  if (flash) showToast(flash);
}, { immediate: true });

onBeforeUnmount(() => {
  unwatchFlash();
});

function showToast(flash) {
  if (flash.success) {
    Toast.fire({ icon: 'success', title: flash.success });
  } else if (flash.error) {
    Toast.fire({ icon: 'error', title: flash.error });
  } else if (flash.info) {
    Toast.fire({ icon: 'info', title: flash.info });
  }
}

function removeItem(id) {
  Swal.fire({
    title: 'Hapus Kursus?',
    text: 'Yakin ingin menghapus kursus dari keranjang?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus!',
    cancelButtonText: 'Batal',
  }).then((result) => {
    if (result.isConfirmed) {
      router.delete(`/cart/${id}`, { preserveScroll: true });
    }
  });
}

function submitCheckout() {
  // Cek apakah harga total valid sebelum melanjutkan
  if (form.processing) return;

  if (props.totalPrice <= 0) {
    Swal.fire({
      title: 'Gagal!',
      text: 'Total keranjang tidak boleh nol.',
      icon: 'error',
      confirmButtonText: 'OK',
    });
    return;
  }

  form.processing = true;

  // Kirim data form ke endpoint checkout
  form.post('/checkout', {
    onSuccess: () => {
      Swal.fire({
        title: 'Berhasil!',
        text: 'Pembayaran dapat dilakukan sekarang.',
        icon: 'success',
        confirmButtonText: 'OK',
      }).then(() => {
        router.push('/member/transactions');
      });
    },
    onFinish: () => {
      form.processing = false; // Reset status processing
    },
  });
}
</script>
