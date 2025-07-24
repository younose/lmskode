<template>
  <nav class="navbar sidebar navbar-expand-xl navbar-dark bg-dark">
    <!-- Navbar brand for xl -->
    <div class="d-flex align-items-center">
      <Link class="navbar-brand" href="/">
        <img class="navbar-brand-item" src="/assets/logo/educlas.png" alt="Logo" />
      </Link>
    </div>

    <!-- Offcanvas Sidebar -->
    <div
      class="offcanvas offcanvas-start flex-row custom-scrollbar h-100"
      data-bs-backdrop="true"
      tabindex="-1"
      id="offcanvasSidebar"
    >
      <div class="offcanvas-body sidebar-content d-flex flex-column bg-dark">
        <!-- Sidebar Menu -->
        <ul class="navbar-nav flex-column" id="navbar-sidebar" style="padding-top: 0; padding-bottom: 0;">
          <!-- General Section: Dashboard & Home -->
          <li class="nav-item ms-2 my-1 text-muted">General</li>

          <li class="nav-item">
            <Link href="/admin/dashboard" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/dashboard') }">
              <i class="bi bi-house-door fa-fw me-2"></i>Dashboard
            </Link>
          </li>

          <li class="nav-item">
            <Link href="/" class="nav-link" data-bs-toggle="tooltip" data-bs-placement="top" title="Home">
              <i class="bi bi-house-door fa-fw me-2"></i>Home
            </Link>
          </li>

          <!-- Content Management Section: Courses, Posts, Tags -->
          <li class="nav-item ms-2 my-1 text-muted">Content Management</li>

          <li class="nav-item">
            <Link href="/admin/categories" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/categories') }">
              <i class="bi bi-tags fa-fw me-2"></i>Category
            </Link>
          </li>


          <li class="nav-item">
            <Link href="/admin/courses" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/courses') }">
              <i class="bi bi-book fa-fw me-2"></i>Course
            </Link>
          </li>

          <li class="nav-item">
            <Link href="/admin/posts" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/posts') }">
              <i class="bi bi-file-earmark-post fa-fw me-2"></i>Posts
            </Link>
          </li>

          <li class="nav-item">
            <Link href="/admin/tags" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/tags') }">
              <i class="bi bi-tags fa-fw me-2"></i>Tags
            </Link>
          </li>

          <!-- User Management Section: Users -->
          <li class="nav-item ms-2 my-1 text-muted">User Management</li>

          <li class="nav-item">
            <Link href="/admin/users" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/users') }">
              <i class="bi bi-person fa-fw me-2"></i>Members
            </Link>
          </li>

             <li class="nav-item">
            <Link href="/admin/profile" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/profile') }">
              <i class="bi bi-person fa-fw me-2"></i>My Profile
            </Link>
          </li>


          <!-- Transactions Section -->
          <li class="nav-item ms-2 my-1 text-muted">Transactions</li>

          <li class="nav-item">
            <Link href="/admin/transactions" class="nav-link" :class="{ 'active': $page.url.startsWith('/admin/transactions') }">
              <i class="bi bi-credit-card fa-fw me-2"></i>Transactions
            </Link>
          </li>

        </ul>
        <!-- Sidebar Menu End -->

        <!-- Sidebar Footer -->
        <div class="px-3 mt-auto pt-3">
          <div class="d-flex align-items-center justify-content-between text-primary-hover">
            <button
              class="h5 mb-0 text-body"
              @click="logout"
              data-bs-toggle="tooltip"
              data-bs-placement="top"
              title="Sign out"
            >
              <i class="bi bi-power"></i>
            </button>
          </div>
        </div>
        <!-- Sidebar Footer End -->
      </div>
    </div>
  </nav>
</template>

<script>
import { Link, router } from '@inertiajs/vue3';

export default {
  components: {
    Link,
  },
  setup() {
    const logout = () => {
      router.post('/logout');
    };

    return {
      logout,
    };
  },
};
</script>
