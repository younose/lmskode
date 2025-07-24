<template>
  <Head>
    <title>Daftar Pengguna - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Daftar Pengguna</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div v-if="users?.data?.length" class="card card-body bg-transparent pb-0 border mb-4">
          <!-- Table START -->
          <div class="table-responsive border-0">
            <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
              <thead>
                <tr>
                  <th scope="col" class="border-0 rounded-start">No</th>
                  <th scope="col" class="border-0">Nama</th>
                  <th scope="col" class="border-0">Email</th>
                  <th scope="col" class="border-0">Bio</th>
                  <th scope="col" class="border-0">Avatar</th>
                  <th scope="col" class="border-0">Terdaftar</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(user, index) in users.data" :key="user.id">
                  <td>
                    {{ ++index + (users.current_page - 1) * users.per_page }}
                  </td>
                  <td>
                    <div class="d-flex align-items-center position-relative">
                      <div class="mb-0">
                        <h6 class="mb-0">{{ user.name }}</h6>
                      </div>
                    </div>
                  </td>
                  <td>{{ user.email }}</td>
                  <td>{{ user.bio || '-' }}</td>
                  <td>
                    <div v-if="user.avatar" class="avatar avatar-sm">
                      <img
                        :src="user.avatar"
                        :alt="user.name"
                        class="avatar-img rounded-circle"
                        style="width: 40px; height: 40px; object-fit: cover;"
                      />
                    </div>
                    <span v-else>-</span>
                  </td>
                  <td>{{ user.created_at }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- Table END -->

          <!-- Card footer START -->
          <div class="card-footer bg-transparent px-0">
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
              <p class="mb-0 text-center text-sm-start">
                Showing {{ users.from }} to {{ users.to }} of {{ users.total }} entries
              </p>
              <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
                <Pagination :links="users.links" />
              </nav>
            </div>
          </div>
          <!-- Card footer END -->
        </div>
        <div v-else class="alert alert-info text-center">
          Tidak ada pengguna yang ditemukan.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Head, router } from '@inertiajs/vue3';
import Pagination from '../../../Components/Pagination.vue';
import AdminLayout from '../../../Layouts/Admin.vue';
import { ref, watch } from 'vue';
import { debounce } from 'lodash';

export default {
  layout: AdminLayout,
  components: {
    Head,
    Pagination,
  },
  props: {
    users: {
      type: Object,
      default: () => ({}),
    },
  },
  setup(props) {
    const search = ref('');

    // Debounce pencarian untuk mengurangi permintaan ke server
    const handleSearch = debounce(() => {
      router.get(
        route('admin.users.index'),
        { search: search.value },
        { preserveState: true, preserveScroll: true }
      );
    }, 300);

    // Pantau perubahan pada search
    watch(search, () => {
      handleSearch();
    });

    return {
      search,
      handleSearch,
    };
  },
};
</script>

<style scoped>
.table-responsive {
  margin-bottom: 2rem;
}
.badge {
  font-size: 0.9em;
  padding: 0.5em 1em;
}
.avatar-sm {
  width: 40px;
  height: 40px;
}
</style>
