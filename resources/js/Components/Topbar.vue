<template>
  <nav class="navbar top-bar navbar-light border-bottom py-0 py-xl-3">
    <div class="container-fluid p-0">
      <div class="d-flex align-items-center w-100">
        <!-- Logo START -->
        <div class="d-flex align-items-center d-xl-none">
          <Link class="navbar-brand" href="/">
             <img
            class=" navbar-brand-item"
            src="/assets/logo/educlas.png"
            alt="logo"
          />
          </Link>
        </div>
        <!-- Logo END -->

        <!-- Toggler for sidebar START -->
        <div class="navbar-expand-xl sidebar-offcanvas-menu">
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasSidebar"
            aria-controls="offcanvasSidebar"
            aria-expanded="false"
            aria-label="Toggle navigation"
            data-bs-auto-close="outside"
          >
            <span class="navbar-toggler-animation">
              <span></span>
              <span></span>
              <span></span>
            </span>
          </button>
        </div>
        <!-- Toggler for sidebar END -->

        <!-- Top bar right START -->
        <div class="ms-auto">
          <ul class="navbar-nav flex-row align-items-center">
            <!-- Profile dropdown START -->
            <li class="nav-item ms-2 ms-md-3 dropdown">
              <!-- Avatar -->
              <a
                class="avatar avatar-sm p-0"
                href="#"
                id="profileDropdown"
                role="button"
                data-bs-auto-close="outside"
                data-bs-display="static"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <img
                  class="avatar-img rounded-circle"
                  :src="user.avatar"
                  alt="avatar"
                />
              </a>

              <!-- Profile dropdown START -->
              <ul
                class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3"
                aria-labelledby="profileDropdown"
              >
                <!-- Profile info -->
                <li class="px-3">
                  <div class="d-flex align-items-center">
                    <!-- Avatar -->
                    <div class="avatar me-3 mb-3">
                      <img
                        class="avatar-img rounded-circle shadow"
                        :src="user.avatar"
                        alt="avatar"
                      />
                    </div>
                    <div>
                      <Link class="h6 mt-2 mt-sm-0" href="/profile">{{
                        user.name
                      }}</Link>
                      <p class="small m-0">{{ user.email }}</p>
                    </div>
                  </div>
                </li>
                <li><hr class="dropdown-divider" /></li>
                <!-- Logout -->
                <li>
                  <button
                    class="dropdown-item bg-danger-soft-hover"
                    @click="logout"
                  >
                    <i class="bi bi-power fa-fw me-2"></i>Sign Out
                  </button>
                </li>
              </ul>
              <!-- Profile dropdown END -->
            </li>
            <!-- Profile dropdown END -->
          </ul>
        </div>
        <!-- Top bar right END -->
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
  props: {
    user: {
      type: Object,
      default: () => ({}),
    },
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
