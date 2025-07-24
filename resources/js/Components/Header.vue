<template>
<header id="main-header" class="navbar-light navbar-sticky header-scroll">
    <nav class="navbar navbar-expand-xl">
      <div class="container-fluid px-3 px-xl-5">
        <!-- Logo -->
        <Link class="navbar-brand" to="/">
          <img
            class=" navbar-brand-item"
            src="/assets/logo/educlas.png"
            alt="logo"
          />
        </Link>

        <!-- Mobile Toggle -->
        <button
          class="navbar-toggler ms-auto"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarCollapse"
          aria-controls="navbarCollapse"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-animation">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>

        <!-- Navbar Links -->
        <div class="navbar-collapse w-100 collapse" id="navbarCollapse">
          <ul class="navbar-nav navbar-nav-scroll mx-auto">
            <li class="nav-item">
              <Link
                class="nav-link"
                href="/"
                :class="{ 'active': $page.url === '/' }"
              >
                <i class="bi bi-house-door me-1"></i>
                Homepage
              </Link>
            </li>
            <li class="nav-item">
              <Link
                class="nav-link"
                href="/articles"
                :class="{ 'active': $page.url.startsWith('/articles') }"
              >
                <i class="bi bi-journal-text me-1"></i>
                Artikel
              </Link>
            </li>
            <li
              v-if="$page.props.auth.user?.roles.includes('admin')"
              class="nav-item"
            >
              <Link
                class="nav-link"
                href="/admin/dashboard"
                :class="{ 'active': $page.url.startsWith('/admin/dashboard') }"
              >
                <i class="bi bi-speedometer2 me-1"></i>
                Admin Dashboard
              </Link>
            </li>
            <li
              v-else-if="$page.props.auth.user?.roles.includes('member')"
              class="nav-item"
            >
              <Link
                class="nav-link"
                href="/member/dashboard"
                :class="{ 'active': $page.url.startsWith('/member/dashboard') }"
              >
                <i class="bi bi-person-badge me-1"></i>
                Member Dashboard
              </Link>
            </li>
          </ul>
        </div>

        <!-- Cart Icon -->
        <div class="ms-2 ms-lg-3 me-3">
          <Link class="nav-link position-relative" href="/cart" title="View Cart">
            <i class="bi bi-cart fs-5"></i>
            <span
              v-if="$page.props.cart.count > 0"
              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
            >
              {{ $page.props.cart.count }}
              <span class="visually-hidden">items in cart</span>
            </span>
          </Link>
        </div>

        <!-- Profile / Login -->
        <div class="dropdown ms-1 ms-lg-2">
          <!-- Jika login: tampilkan avatar -->
          <template v-if="$page.props.auth.user">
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
                :src="$page.props.auth.user.avatar || 'https://ui-avatars.com/api/?name=Guest&background=4e73df&color=ffffff&size=100'"
                alt="avatar"
              />
            </a>

            <!-- Dropdown untuk user login -->
            <ul
              class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3"
              aria-labelledby="profileDropdown"
            >
              <li class="px-3 mb-3">
                <div class="d-flex align-items-center">
                  <div class="avatar me-3">
                    <img
                      class="avatar-img rounded-circle shadow"
                      :src="$page.props.auth.user.avatar"
                      alt="avatar"
                    />
                  </div>
                  <div>
                    <a class="h6" href="#">{{ $page.props.auth.user.name }}</a>
                    <p class="small m-0">{{ $page.props.auth.user.email }}</p>
                  </div>
                </div>
              </li>
              <li><hr class="dropdown-divider" /></li>
              <li v-if="$page.props.auth.user.roles.includes('admin')">
                <Link class="dropdown-item" href="/admin/dashboard">
                  <i class="bi bi-speedometer2 fa-fw me-2"></i>Admin Dashboard
                </Link>
              </li>
              <li v-else-if="$page.props.auth.user.roles.includes('member')">
                <Link class="dropdown-item" href="/member/dashboard">
                  <i class="bi bi-person-badge fa-fw me-2"></i>Member Dashboard
                </Link>
              </li>
              <li><hr class="dropdown-divider" /></li>
              <li>
                <Link class="dropdown-item bg-danger-soft-hover" href="/logout" method="post">
                  <i class="bi bi-power fa-fw me-2"></i>Sign Out
                </Link>
              </li>
            </ul>
          </template>

          <!-- Jika belum login: tampilkan tombol Login -->
          <template v-else>
            <Link class="btn btn-sm btn-primary" href="/login">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </Link>
          </template>
        </div>
      </div>
    </nav>
  </header>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
  components: {
    Link,
  },
  name: 'Header',
};
</script>
