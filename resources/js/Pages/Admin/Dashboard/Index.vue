<template>
  <div class="container-fluid p-4">
    <div class="row">
      <div class="col-12">
        <h1 class="h3 mb-4">Dashboard</h1>
        <p class="mb-4">Selamat datang di halaman dashboard!</p>
      </div>
    </div>

    <!-- Counter boxes START -->
    <div class="row g-4">
      <!-- Users with Success Transaction -->
      <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-warning bg-opacity-15 p-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <!-- Digit -->
            <div>
              <h2 class="mb-0 fw-bold">{{ stats.users_with_success_transaction }}</h2>
              <span class="mb-0 h6 fw-light">Members</span>
            </div>
            <!-- Icon -->
            <div class="icon-lg rounded-circle bg-warning text-white mb-0">
              <i class="fas fa-users fa-fw"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Courses -->
      <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-secondary bg-opacity-10 p-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <!-- Digit -->
            <div>
              <h2 class="mb-0 fw-bold">{{ stats.total_courses }}</h2>
              <span class="mb-0 h6 fw-light">Total Courses</span>
            </div>
            <!-- Icon -->
            <div class="icon-lg rounded-circle bg-purple text-white mb-0">
              <i class="fas fa-graduation-cap fa-fw"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Reviews -->
      <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-primary bg-opacity-10 p-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <!-- Digit -->
            <div>
              <h2 class="mb-0 fw-bold">{{ stats.total_reviews }}</h2>
              <span class="mb-0 h6 fw-light">Total Reviews</span>
            </div>
            <!-- Icon -->
            <div class="icon-lg rounded-circle bg-primary text-white mb-0">
              <i class="fas fa-star fa-fw"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Posts -->
      <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-success bg-opacity-10 p-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <!-- Digit -->
            <div>
              <h2 class="mb-0 fw-bold">{{ stats.total_posts }}</h2>
              <span class="mb-0 h6 fw-light">Total Posts</span>
            </div>
            <!-- Icon -->
            <div class="icon-lg rounded-circle bg-success text-white mb-0">
              <i class="fas fa-newspaper fa-fw"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Counter boxes END -->
  </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
  name: 'DashboardIndex',
  layout: LayoutAdmin,
  props: {
    stats: {
      type: Object,
      required: true
    }
  }
};
</script>

<style scoped>
.bg-purple {
  background-color: #6f42c1 !important;
}

.icon-lg {
  width: 3.5rem;
  height: 3.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
}
</style>
