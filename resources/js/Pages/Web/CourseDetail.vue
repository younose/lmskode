<template>
  <Web>
    <section class="pt-3 pt-xl-5">
      <div class="container" data-sticky-container>
        <div class="row g-4">
          <!-- Main content START -->
          <div class="col-xl-8">
            <div class="row g-4">
              <!-- Title START -->
              <div class="col-12">
                <h2>{{ course.title }}</h2>
                <ul class="list-inline mb-0">
                  <li class="list-inline-item fw-light h6 me-3 mb-1 mb-sm-0">
                    <i class="fas fa-star me-2"></i>{{ averageRating }}/5.0
                  </li>
                  <li class="list-inline-item fw-light h6 me-3 mb-1 mb-sm-0">
                    <i class="fas fa-user-graduate me-2"></i>{{ enrolledCount }} Enrolled
                  </li>
                  <li class="list-inline-item fw-light h6 me-3 mb-1 mb-sm-0">
                    <i class="fas fa-signal me-2"></i>{{ course.level }}
                  </li>
                  <li class="list-inline-item fw-light h6 me-3 mb-1 mb-sm-0">
                    <i class="bi bi-patch-exclamation-fill me-2"></i>Last updated {{ course.created_at }}
                  </li>
                </ul>
              </div>
              <!-- Title END -->

              <!-- Image and video -->
              <div class="col-12 position-relative">
                <div class="video-player rounded-3 ratio ratio-16x9">
                  <iframe
                    :src="course.demo"
                    title="Demo Video"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    class="w-100 h-100 rounded-3">
                  </iframe>
                </div>
              </div>

              <!-- About course START -->
              <div class="col-12">
                <div class="card border">
                  <div class="card-header border-bottom">
                    <h3 class="mb-0">Course description</h3>
                  </div>
                  <div class="card-body">
                    <div class="mb-3" v-html="course.description"></div>
                  </div>
                </div>
              </div>
              <!-- About course END -->

              <!-- Curriculum START -->
              <div class="col-12">
                <div class="card border rounded-3">
                  <div class="card-header border-bottom">
                    <h3 class="mb-0">Curriculum</h3>
                  </div>
                  <div class="card-body">
                    <div class="accordion" id="curriculumAccordion">
                      <div
                        v-for="(module, index) in course.modules"
                        :key="module.id"
                        class="accordion-item border-0"
                      >
                        <h5 class="accordion-header" :id="`heading-${module.id}`">
                          <button
                            class="accordion-button"
                            :class="{ collapsed: index !== 0 }"
                            type="button"
                            data-bs-toggle="collapse"
                            :data-bs-target="`#collapse-${module.id}`"
                            :aria-expanded="index === 0 ? 'true' : 'false'"
                            :aria-controls="`collapse-${module.id}`"
                          >
                            {{ module.title }} ({{ module.lessons.length }} lectures)
                          </button>
                        </h5>
                        <div
                          :id="`collapse-${module.id}`"
                          class="accordion-collapse collapse"
                          :class="{ show: index === 0 }"
                          :aria-labelledby="`heading-${module.id}`"
                          data-bs-parent="#curriculumAccordion"
                        >
                          <div class="accordion-body">
                            <div
                              v-for="(lesson, lessonIndex) in module.lessons"
                              :key="lesson.id"
                              class="d-sm-flex justify-content-sm-between align-items-center mb-3"
                            >
                              <div class="d-flex">
                                <a
                                  :href="lesson.is_free ? `/member/courses/${course.slug}/lesson/${lesson.id}` : '#'"
                                  :class="[
                                    'btn',
                                    lesson.is_free ? 'btn-danger-soft' : 'btn-light',
                                    'btn-round mb-0 flex-shrink-0'
                                  ]"
                                >
                                  <i :class="lesson.is_free ? 'fas fa-play' : 'bi bi-lock-fill'"></i>
                                </a>
                                <div class="ms-2 ms-sm-3 mt-1 mt-sm-0">
                                  <h6 class="mb-0">{{ lesson.title }}</h6>
                                  <p class="mb-2 mb-sm-0 small">{{ lesson.duration || '10m 56s' }}</p>
                                </div>
                              </div>
                              <a
                                v-if="lesson.is_free"
                                :href="`/member/courses/${course.slug}/lesson/${lesson.id}`"
                                class="btn btn-sm mb-0 btn-success"
                              >
                                Preview
                              </a>
                              <a
                                v-else
                                href="#"
                                class="btn btn-sm mb-0 btn-orange"
                              >
                                Premium
                              </a>
                            </div>
                            <hr v-if="lessonIndex < module.lessons.length - 1" />
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Curriculum END -->

              <!-- Reviews START -->
              <div class="col-12">
                <div class="card border rounded-3">
                  <div class="card-header border-bottom">
                    <h3 class="mb-0">Reviews</h3>
                  </div>
                  <div class="card-body">
                    <!-- Form Review -->
                    <div v-if="canReview" class="mb-4">
                      <h5>Beri Ulasan</h5>
                      <form @submit.prevent="submitReview">
                        <div class="mb-3">
                          <label for="rating" class="form-label">Rating</label>
                          <select v-model="reviewForm.rating" class="form-select" id="rating" required>
                            <option value="" disabled>Pilih rating</option>
                            <option v-for="n in 5" :key="n" :value="n">{{ n }} Bintang</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label for="review" class="form-label">Ulasan</label>
                          <textarea
                            v-model="reviewForm.review"
                            class="form-control"
                            id="review"
                            rows="4"
                            required
                            maxlength="1000"
                          ></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" :disabled="reviewForm.processing">
                          {{ reviewForm.processing ? 'Mengirim...' : 'Kirim Ulasan' }}
                        </button>
                      </form>
                    </div>
                    <div v-else-if="auth.user" class="alert alert-info">
                      Anda tidak dapat memberikan ulasan karena belum membeli kursus ini atau sudah memberikan ulasan.
                    </div>
                    <div v-else class="alert alert-info">
                      Silakan login untuk memberikan ulasan.
                    </div>

                    <!-- Daftar Review -->
                    <div v-if="course.reviews.length" class="mt-4">
                      <h5>Ulasan Pengguna</h5>
                      <div v-for="review in course.reviews" :key="review.id" class="mb-3 border-bottom pb-3">
                        <div class="d-flex align-items-center mb-2">
                          <div class="avatar">
                            <img
                              class="avatar-img rounded-circle"
                              :src="review.user.avatar || 'assets/images/avatar/01.jpg'"
                              alt="avatar"
                            />
                          </div>
                          <div class="ms-2">
                            <h6 class="mb-0">{{ review.user.name }}</h6>
                            <small>{{ review.created_at }}</small>
                          </div>
                        </div>
                        <div class="d-flex mb-2">
                          <i v-for="n in 5" :key="n" :class="n <= review.rating ? 'fas fa-star text-warning' : 'far fa-star text-muted'" class="me-1"></i>
                        </div>
                        <p>{{ review.review }}</p>
                      </div>
                    </div>
                    <div v-else class="alert alert-warning">
                      Belum ada ulasan untuk kursus ini.
                    </div>
                  </div>
                </div>
              </div>
              <!-- Reviews END -->

              <!-- Tambahan: Section untuk tampilkan user yang sudah membeli (Enrolled Users) -->
              <div class="col-12 mt-4">
                <div class="card border rounded-3">
                  <div class="card-header border-bottom">
                    <h3 class="mb-0">User yang Sudah Membeli Kursus</h3>
                  </div>
                  <div class="card-body">
                    <div v-if="enrolledUsers.length > 0">
                      <ul class="list-group list-group-flush">
                        <li v-for="user in enrolledUsers" :key="user.id" class="list-group-item d-flex align-items-center">
                          <img
                            class="avatar-img rounded-circle me-3"
                            :src="user.avatar || 'assets/images/avatar/default.jpg'"
                            alt="avatar"
                            style="width: 40px; height: 40px;"
                          />
                          <h6 class="mb-0">{{ user.name }}</h6>
                        </li>
                      </ul>
                    </div>
                    <div v-else class="alert alert-info">
                      Belum ada user yang membeli kursus ini.
                    </div>
                  </div>
                </div>
              </div>
              <!-- Enrolled Users END -->
            </div>
          </div>
          <!-- Main content END -->

          <!-- Right sidebar START -->
          <div class="col-xl-4">
            <div data-sticky data-margin-top="80" data-sticky-for="768">
              <div class="row g-4">
                <div class="col-md-6 col-xl-12">
                  <!-- Course info START -->
                  <div class="card card-body border p-4">
                    <div class="d-flex justify-content-between align-items-center">
                      <h3 class="fw-bold mb-0 me-2">Rp {{ course.price.toLocaleString() }}</h3>
                      <div class="dropdown">
                        <a href="#" class="btn btn-sm btn-light rounded mb-0 small" role="button" id="dropdownShare" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="fas fa-fw fa-share-alt"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare">
                          <li><a class="dropdown-item" href="#"><i class="fab fa-twitter-square me-2"></i>Twitter</a></li>
                          <li><a class="dropdown-item" href="#"><i class="fab fa-facebook-square me-2"></i>Facebook</a></li>
                          <li><a class="dropdown-item" href="#"><i class="fab fa-linkedin me-2"></i>LinkedIn</a></li>
                          <li><a class="dropdown-item" href="#"><i class="fas fa-copy me-2"></i>Copy link</a></li>
                        </ul>
                      </div>
                    </div>
                    <div class="mt-3 d-grid">
                      <Link
                        v-if="hasPurchased"
                        :href="course.first_lesson_id ? `/member/courses/${course.slug}/lesson/${course.first_lesson_id}` : '#'"
                        class="btn btn-success"
                        :class="{ 'disabled': !course.first_lesson_id }"
                        :title="!course.first_lesson_id ? 'Kursus ini belum memiliki lesson' : 'Lanjutkan Belajar'"
                        @click.prevent="!course.first_lesson_id ? handleContinueLearning() : null"
                      >
                        <i class="fas fa-play me-2"></i>
                        {{ course.first_lesson_id ? 'Lanjutkan Belajar' : 'Tidak Ada Lesson' }}
                      </Link>
                      <button
                        v-else
                        class="btn btn-primary"
                        @click="addToCart"
                        :disabled="cartForm.processing"
                      >
                        <i class="fas fa-shopping-cart me-2"></i>
                        {{ cartForm.processing ? 'Menambahkan...' : 'Tambah ke Keranjang' }}
                      </button>
                    </div>
                    <hr>
                    <h5 class="mb-3">This course includes</h5>
                    <ul class="list-group list-group-borderless border-0">
                      <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-book-open text-primary"></i>Lectures</span>
                        <span>{{ totalLectures }}</span>
                      </li>
                      <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-signal text-primary"></i>Skills</span>
                        <span>{{ course.level }}</span>
                      </li>
                      <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-globe text-primary"></i>Language</span>
                        <span>Bahasa Indonesia</span>
                      </li>
                    </ul>
                    <hr>
                    <!-- Instructor info -->
                    <div class="d-sm-flex align-items-center">
                      <div class="avatar avatar-xl">
                        <img class="avatar-img rounded-circle" :src="course.user.avatar" alt="avatar">
                      </div>
                      <div class="ms-sm-3 mt-2 mt-sm-0">
                        <h5 class="mb-0"><a href="#">{{ course.user.name }}</a></h5>
                        <p class="mb-0 small">{{ course.user.bio }}</p>
                      </div>
                    </div>
                    <!-- Rating and follow -->
                    <div class="d-sm-flex justify-content-sm-between align-items-center mt-0 mt-sm-2">
                      <ul class="list-inline mb-0">
                        <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i></li>
                        <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i></li>
                        <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i></li>
                        <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i></li>
                        <li class="list-inline-item me-0 small"><i class="fas fa-star-half-alt text-warning"></i></li>
                        <li class="list-inline-item ms-2 h6 fw-light mb-0">{{ averageRating }}/5.0</li>
                      </ul>
                    </div>
                  </div>
                  <!-- Course info END -->
                </div>
              </div>
            </div>
          </div>
          <!-- Right sidebar END -->
        </div>
      </div>
    </section>
  </Web>
</template>

<script setup>
import { computed } from 'vue';
import { router, usePage, Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import Web from '../../Layouts/Web.vue';

const props = defineProps({
  course: Object,
  canReview: Boolean,
  averageRating: Number,
  hasPurchased: Boolean,
  enrolledCount: Number, // Tambahan prop untuk jumlah enrolled
  enrolledUsers: Array, // Tambahan prop untuk daftar user
});

const auth = usePage().props.auth;

const cartForm = useForm({
  course_id: props.course.id,
});

const reviewForm = useForm({
  rating: '',
  review: '',
});

const addToCart = () => {
  if (!auth?.user) {
    Swal.fire({
      title: 'Anda belum masuk',
      text: 'Anda perlu masuk untuk menambahkan kursus ini ke keranjang.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Log In',
      cancelButtonText: 'Cancel',
      buttonsStyling: false,
      customClass: {
        confirmButton: 'btn btn-primary me-2',
        cancelButton: 'btn btn-secondary',
      },
    }).then((result) => {
      if (result.isConfirmed) {
        router.visit('/login', {
          method: 'get',
          preserveState: true,
          preserveScroll: true,
        });
      }
    });
    return;
  }

  cartForm.post('/cart', {
    preserveScroll: true,
    onSuccess: () => {
      Swal.fire({
        title: 'Sukses!',
        text: 'Kursus berhasil ditambahkan ke keranjang.',
        icon: 'success',
        confirmButtonText: 'OK',
      }).then(() => {
        router.reload();
      });
    },
    onError: (errors) => {
      let message = 'Gagal menambahkan kursus ke keranjang.';
      if (errors.type === 'duplicate') {
        message = 'Kursus ini sudah ada di keranjang Anda.';
        Swal.fire({
          title: 'Sudah di Keranjang!',
          text: message,
          icon: 'info',
          showCancelButton: true,
          confirmButtonText: 'Lihat Keranjang',
          cancelButtonText: 'OK',
          buttonsStyling: false,
          customClass: {
            confirmButton: 'btn btn-primary me-2',
            cancelButton: 'btn btn-secondary',
          },
        }).then((result) => {
          if (result.isConfirmed) {
            router.visit('/cart');
          }
        });
      } else if (errors.type === 'owned') {
        message = 'Anda sudah memiliki kursus ini.';
        Swal.fire({
          title: 'Sudah Dimiliki!',
          text: message,
          icon: 'info',
          confirmButtonText: 'OK',
        });
      } else {
        Swal.fire({
          title: 'Gagal!',
          text: message,
          icon: 'error',
          confirmButtonText: 'OK',
        });
      }
    },
  });
};

const submitReview = () => {
  if (!auth?.user) {
    Swal.fire({
      title: 'Anda belum masuk',
      text: 'Silakan login untuk memberikan ulasan.',
      icon: 'warning',
      confirmButtonText: 'Log In',
    }).then(() => {
      router.visit('/login');
    });
    return;
  }

  reviewForm.post(`/courses/${props.course.slug}/review`, {
    preserveScroll: true,
    onSuccess: () => {
      Swal.fire({
        title: 'Sukses!',
        text: 'Ulasan berhasil dikirim.',
        icon: 'success',
        confirmButtonText: 'OK',
      }).then(() => {
        router.reload();
      });
      reviewForm.reset();
    },
    onError: (errors) => {
      let errorMessage = 'Gagal mengirim ulasan.';
      if (errors.message) {
        errorMessage = errors.message;
      }
      Swal.fire({
        title: 'Gagal!',
        text: errorMessage,
        icon: 'error',
        confirmButtonText: 'OK',
      });
    },
  });
};

const handleContinueLearning = () => {
  if (!props.course.first_lesson_id) {
    Swal.fire({
      title: 'Tidak Ada Lesson',
      text: 'Kursus ini belum memiliki lesson yang tersedia.',
      icon: 'info',
      confirmButtonText: 'OK',
    });
  }
};

const totalLectures = computed(() => {
  return props.course.modules.reduce((total, module) => total + module.lessons.length, 0);
});
</script>
