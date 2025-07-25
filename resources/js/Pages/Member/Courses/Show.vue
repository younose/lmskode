<template>
  <NavbarTop />
  <div class="container-fluid px-0">
    <div class="page-wrapper">
      <!-- Left sidebar START -->
      <nav class="navbar navbar-expand-sm navbar-light bg-light px-3">
        <a class="navbar-brand py-2 d-sm-none" href="#">{{ course.title }}</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#docNav"
          aria-controls="docNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="docNav">
          <div class="left-sidebar bg-light">
            <div class="content custom-scrollbar h-100">
              <div class="list-group list-group-borderless p-3 p-md-4">
                <b class="text-dark text-uppercase mb-2">Modul</b>
                <div v-for="module in course.modules" :key="module.id" class="mb-3">
                  <b class="text-dark mb-1">{{ module.title }}</b>
                  <Link
                    v-for="lesson in module.lessons"
                    :key="lesson.id"
                    :href="'/member/courses/' + course.slug + '/lesson/' + lesson.id"
                    class="list-group-item d-flex justify-content-between align-items-center"
                    :class="{ 'active': isActiveLesson(lesson) }"
                    @click="selectLesson(lesson)"
                    style="cursor: pointer;"
                  >
                    <span>{{ lesson.title }}</span>
                    <div>
                      <span v-if="lesson.is_free && !hasAccessToCourse" class="badge bg-success me-2">Gratis</span>
                      <span v-else-if="!lesson.is_free && !hasAccessToCourse" class="badge bg-warning me-2">Premium</span>
                      <span v-if="progress[lesson.id]" class="badge bg-primary">Selesai</span>
                    </div>
                  </Link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </nav>
      <!-- Left sidebar END -->

      <!-- Main content START -->
      <div class="main-content">
        <div class="row">
          <div class="col-12">
            <!-- Page title -->
            <div class="my-5">
              <h1>{{ currentLesson?.title || 'Pilih Pelajaran' }}</h1>
              <div class="lead">
                <!-- Jika pelajaran tidak dapat diakses (premium dan belum dibeli) -->
                <div v-if="lessonUnavailable">
                  <div class="alert alert-warning d-flex align-items-center">
                    <i class="fas fa-lock fa-2x me-3"></i>
                    <div>
                      Anda dapat membaca buku ini jika Anda memiliki akses. Silakan lakukan pembelian kursus ini untuk mengaksesnya.
                    </div>
                  </div>
                  <a :href="`/`" class="btn btn-warning">Beli Kursus</a>
                </div>
                <!-- Jika pelajaran tersedia -->
                <div v-else-if="currentLesson">
                  <div v-if="currentLesson.type === 'text'" v-html="currentLesson.content"></div>
                  <div v-else-if="currentLesson.type === 'video'">
                    <iframe
                      class="w-100"
                      style="max-height: 400px;"
                      :src="embedUrl(currentLesson.video_url)"
                      frameborder="0"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      allowfullscreen
                    ></iframe>
                  </div>
                  <div class="mt-4">
                    <button
                      v-if="!progress[currentLesson.id] && hasAccessToCourse"
                      class="btn btn-primary"
                      @click="markAsComplete"
                    >
                      Tandai sebagai Selesai
                    </button>
                    <span v-else-if="progress[currentLesson.id]" class="badge bg-success">Pelajaran Selesai</span>
                  </div>
                </div>
                <div v-else>
                  Silakan pilih pelajaran dari sidebar untuk melihat konten.
                </div>
              </div>
              <hr class="my-5" />
            </div>
          </div>
        </div>
      </div>
      <!-- Main content END -->
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, onUpdated } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import Swal from 'sweetalert2';
import NavbarTop from '../../../Components/Member/NavbarTop.vue';

export default {
  name: 'CourseShow',
  components: { Link, NavbarTop },
  props: {
    course: {
      type: Object,
      required: true,
    },
    selectedLesson: {
      type: Object,
      default: null,
    },
    lessonId: {
      type: [Number, String],
      default: null,
    },
    progress: {
      type: Object,
      default: () => ({}),
    },
    lessonUnavailable: {
      type: Boolean,
      default: false,
    },
    hasAccessToCourse: {
      type: Boolean,
      default: false,
    },
  },
  setup(props) {
    const currentLesson = ref(props.selectedLesson);
    const page = usePage();

    const firstLesson = computed(() => {
      const modules = props.course.modules;
      if (!modules?.length) return null;
      const lessons = modules[0]?.lessons;
      if (!lessons?.length) return null;
      return lessons.reduce((min, lesson) => (lesson.order < min.order ? lesson : min), lessons[0]);
    });

    if (!currentLesson.value && firstLesson.value) {
      currentLesson.value = firstLesson.value;
    }

    const highlightCode = () => {
      setTimeout(() => {
        if (window.Prism) {
          Prism.highlightAll();
        }
      }, 50);
    };

    onMounted(highlightCode);
    onUpdated(highlightCode);

    const selectLesson = (lesson) => {
      currentLesson.value = lesson;
    };

    const isActiveLesson = (lesson) => {
      return currentLesson.value?.id === lesson.id;
    };

    const embedUrl = (videoUrl) => {
      if (!videoUrl) return '';
      const videoId = videoUrl.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i);
      if (videoId) {
        return `https://www.youtube.com/embed/${videoId[1]}?rel=0&modestbranding=1&showinfo=0`;
      }
      return videoUrl;
    };

    const markAsComplete = async () => {
      try {
        const response = await axios.post(`/member/courses/${props.course.slug}/lesson/${currentLesson.value.id}/complete`);
        page.props.progress[currentLesson.value.id] = true;

        if (response.data.next_lesson_id) {
          Swal.fire({
            icon: 'success',
            title: 'Pelajaran Selesai!',
            text: 'Melanjutkan ke pelajaran berikutnya...',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {
            window.location.href = `/member/courses/${props.course.slug}/lesson/${response.data.next_lesson_id}`;
          });
        } else {
          Swal.fire({
            icon: 'success',
            title: 'Selamat!',
            text: 'Kursus telah selesai!',
            confirmButtonText: 'OK'
          });
        }
      } catch (error) {
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: 'Gagal menandai pelajaran sebagai selesai.'
        });
        console.error(error);
      }
    };

    return {
      currentLesson,
      firstLesson,
      selectLesson,
      isActiveLesson,
      embedUrl,
      markAsComplete,
      progress: computed(() => page.props.progress),
    };
  },
};
</script>
