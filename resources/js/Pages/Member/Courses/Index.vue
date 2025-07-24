<template>
  <Head>
    <title>Kursus Saya - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Kursus Saya</h1>
      </div>
    </div>
    <div class="row">
      <div v-if="courses?.data?.length" class="col-md-12">
        <div class="row">
          <div v-for="course in courses.data" :key="course.id" class="col-md-4 mb-4">
            <div class="card h-100">
              <img
                :src="course.image"
                class="card-img-top"
                :alt="course.title"
                style="height: 200px; object-fit: cover;"
              />
              <div class="card-body">
                <h5 class="card-title">{{ course.title }}</h5>
                <div class="progress mb-3">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :style="{ width: course.progress_percentage + '%' }"
                    :aria-valuenow="course.progress_percentage"
                    aria-valuemin="0"
                    aria-valuemax="100"
                  >
                    {{ course.progress_percentage }}%
                  </div>
                </div>
                <p class="card-text">
                  {{ course.completed_lessons }} dari {{ course.total_lessons }} pelajaran selesai
                </p>
                <Link
                  :href="course.first_lesson_id ? `/member/courses/${course.slug}/lesson/${course.first_lesson_id}` : `/member/courses/${course.slug}`"
                  class="btn btn-primary"
                >
                  Belajar
                </Link>
              </div>
            </div>
          </div>
        </div>
        <!-- Card footer START -->
        <div class="card-footer bg-transparent px-0">
          <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
            <p class="mb-0 text-center text-sm-start">
              Showing {{ courses.from }} to {{ courses.to }} of {{ courses.total }} entries
            </p>
            <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
              <Pagination :links="courses.links" />
            </nav>
          </div>
        </div>
        <!-- Card footer END -->
      </div>
      <div v-else class="col-md-12">
        <div class="alert alert-info text-center">
          Anda belum memiliki kursus.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3';
import Pagination from '../../../Components/Pagination.vue';
import MemberLayout from '../../../Layouts/Member.vue';

export default {
  name: 'CourseIndex',
  layout: MemberLayout,
  components: {
    Head,
    Link,
    Pagination,
  },
  props: {
    courses: {
      type: Object,
      default: () => ({}),
    },
  },
};
</script>
