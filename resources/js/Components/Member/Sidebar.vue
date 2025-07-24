<template>
  <div class="col-xl-3">
    <!-- Responsive offcanvas body START -->
    <div class="offcanvas-xl offcanvas-end" tabindex="-1" id="offcanvasSidebar">
      <!-- Offcanvas header -->
      <div class="offcanvas-header bg-light">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">My Profile</h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="offcanvas"
          data-bs-target="#offcanvasSidebar"
          aria-label="Close"
        ></button>
      </div>
      <!-- Offcanvas body -->
      <div class="offcanvas-body p-3 p-xl-0">
        <div class="bg-dark border rounded-3 pb-0 p-3 w-100">
          <!-- Dashboard menu -->
          <div class="list-group list-group-dark list-group-borderless">
            <Link
              class="list-group-item"
              :class="{ 'active': $page.url.startsWith('/member/dashboard') }"
              href="/member/dashboard"
            >
              <i class="bi bi-ui-checks-grid fa-fw me-2"></i>Dashboard
            </Link>
            <Link
              class="list-group-item"
              :class="{ 'active': $page.url.startsWith('/member/courses') }"
              href="/member/courses"
            >
              <i class="bi bi-book fa-fw me-2"></i>Kursus
            </Link>
            <Link
              class="list-group-item"
              :class="{ 'active': $page.url.startsWith('/member/transactions') }"
              href="/member/transactions"
            >
              <i class="bi bi-credit-card fa-fw me-2"></i>Transaction
            </Link>
            <Link
              class="list-group-item"
              :class="{ 'active': $page.url.startsWith('/member/profile') }"
              href="/member/profile"
            >
              <i class="bi bi-person fa-fw me-2"></i>Profile
            </Link>
          </div>
        </div>
      </div>
    </div>
    <!-- Responsive offcanvas body END -->
  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3'

export default {
  name: 'SidebarMenu',
  components: {
    Link,
  },
}
</script>

<style scoped>
/* Add any component-specific styles here */
</style>
