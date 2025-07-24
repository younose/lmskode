<template>
  <Banner />
  <section>
    <div class="container">
      <!-- Title -->
      <div class="row mb-4">
        <div class="col-lg-8 mx-auto text-center">
          <h2 class="fs-1">Most Popular Courses</h2>
          <p class="mb-0">Choose from hundreds of courses from specialist organizations</p>
        </div>
      </div>

      <!-- Tampilkan semua kategori -->
      <ul class="nav nav-pills nav-pills-bg-soft justify-content-sm-center mb-4 px-3"
          id="course-pills-tab"
          role="tablist">
        <li class="nav-item me-2 me-sm-5" v-for="(category, index) in categories" :key="category.id">
          <button
            class="nav-link mb-2 mb-md-0"
            :class="{ active: index === 0 }"
            :id="`course-pills-tab-${category.id}`"
            data-bs-toggle="pill"
            :data-bs-target="`#course-pills-tabs-${category.id}`"
            type="button"
            role="tab"
            :aria-controls="`course-pills-tabs-${category.id}`"
            :aria-selected="index === 0"
          >
            <template v-if="category.icon">
              <i :class="category.icon" class="me-2"></i>
            </template>
            {{ category.name }}
          </button>
        </li>
      </ul>
      <!-- Tabs END -->

      <!-- Tabs content START -->
      <div class="tab-content" id="course-pills-tabContent">
        <div
          class="tab-pane fade"
          :class="{ 'show active': index === 0 }"
          v-for="(category, index) in categories"
          :key="category.id"
          :id="`course-pills-tabs-${category.id}`"
          role="tabpanel"
          :aria-labelledby="`course-pills-tab-${category.id}`"
        >
          <div class="row g-4">
            <template v-if="courses[category.id] && courses[category.id].length">
              <div class="col-sm-6 col-lg-4 col-xl-3" v-for="course in courses[category.id]" :key="course.id">
                <div class="card shadow h-100">
                  <!-- Image -->
                  <img
                    :src="course.image ? `${course.image}` : '/assets/images/courses/4by3/default.jpg'"
                    class="card-img-top"
                    :alt="course.title"
                  />
                  <!-- Card body -->
                  <div class="card-body pb-0">
                    <div class="d-flex justify-content-between mb-2">
                      <a
                        href="#"
                        :class="{
                          'badge bg-success bg-opacity-10 text-success': course.level === 'beginner',
                          'badge bg-info bg-opacity-10 text-info': course.level === 'intermediate',
                          'badge bg-purple bg-opacity-10 text-purple': course.level === 'advanced',
                        }"
                      >
                        {{ course.level.charAt(0).toUpperCase() + course.level.slice(1) }}
                      </a>
                    </div>

                    <h5 class="card-title fw-normal">
                      <Link :href="`/courses/${course.slug}`">{{ course.title }}</Link>
                    </h5>
                    <p class="mb-2 text-truncate-2" v-html="truncateDescription(course.description, 100)"></p>

                    <!-- Rating -->
                    <ul class="list-inline mb-0">
                      <li class="list-inline-item me-0 small" v-for="i in 5" :key="i">
                        <i class="fas fa-star text-warning"></i>
                      </li>
                      <li class="list-inline-item ms-2 h6 fw-light mb-0">{{ course.average_rating }}/5.0</li>
                    </ul>
                  </div>

                  <div class="card-footer pt-0 pb-3">
                    <hr />
                    <div class="d-flex justify-content-between">
                      <span class="h6 fw-light mb-0">
                        <i class="far fa-clock text-danger me-2"></i>{{ course.total_lessons }} lessons
                      </span>
                      <span class="h6 fw-light mb-0">
                        <i class="fas fa-table text-orange me-2"></i>{{ course.modules.length }} modules
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </template>
            <!-- Jika tidak ada course -->
            <div class="col-12" v-else>
              <p class="text-center">No courses available in this category.</p>
            </div>
          </div>
        </div>
      </div>
      <!-- Tabs content END -->
    </div>
  </section>

  <!-- Artikel Terbaru START -->
  <section class="py-5">
    <div class="container">
      <!-- Title -->
      <div class="row mb-4">
        <div class="col-lg-8 mx-auto text-center">
          <h2 class="fs-1">Latest Articles</h2>
          <p class="mb-0">Discover the latest insights and information about the world of learning.</p>
        </div>
      </div>

      <!-- Artikel Grid -->
      <div class="row g-4">
        <div class="col-md-6 col-lg-3" v-for="article in articles" :key="article.id">
          <div class="card bg-transparent">
            <img
              :src="article.image"
              class="card-img-top"
              :alt="article.title"
            />
            <div class="card-body">
              <h5 class="card-title">
                <Link :href="`/articles/${article.slug}`">{{ article.title }}</Link>
              </h5>
              <p class="text-truncate-2" v-html="truncateDescription(article.content, 100)"></p>
              <div class="d-flex justify-content-between">
                <h6 class="mb-0"><a href="#">{{ article.author.name }}</a></h6>
                <span class="small">{{ article.created_at }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Message when no articles -->
      <div v-if="!articles.length" class="col-12">
        <p class="text-center">No articles available at the moment.</p>
      </div>
    </div>
  </section>
  <!-- Artikel Terbaru END -->
  <ActionBox />
</template>


<script>
import { Link } from '@inertiajs/vue3';
import Banner from '../../Components/Banner.vue';
import ActionBox from '../../Components/ActionBox.vue';
import Web from '../../Layouts/Web.vue';

export default {
  layout: Web,
  components: {
    Link,
    Banner,
    ActionBox,
  },
  props: {
    categories: Array,
    courses: Object,
    articles: Array,
  },
  methods: {
    truncateDescription(description, limit) {
      const text = description.replace(/<[^>]+>/g, ''); // Strip HTML tags
      return text.length > limit ? text.substring(0, limit) + '...' : text;
    },
  },
};
</script>
