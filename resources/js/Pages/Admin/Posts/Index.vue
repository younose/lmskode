<template>
  <Head>
    <title>Daftar Post - Aplikasi Eduport</title>
  </Head>
  <div class="container-fluid mb-5 mt-5">
    <div class="row mb-3">
      <div class="col-12 d-sm-flex justify-content-between align-items-center">
        <h1 class="h3 mb-2 mb-sm-0">Daftar Post</h1>
        <Link href="/admin/posts/create" class="btn btn-sm btn-primary mb-0">
          Tambah Post
        </Link>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-body bg-transparent pb-0 border mb-4">
          <!-- Table START -->
          <div class="table-responsive border-0">
            <table
              class="table table-dark-gray align-middle p-4 mb-0 table-hover"
            >
              <thead>
                <tr>
                  <th scope="col" class="border-0 rounded-start">No</th>
                  <th scope="col" class="border-0">Judul Post</th>
                  <th scope="col" class="border-0">Tags</th>
                  <th scope="col" class="border-0">Gambar</th>
                  <th scope="col" class="border-0 rounded-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(post, index) in posts.data" :key="post.id">
                  <td>{{ ++index + (posts.current_page - 1) * posts.per_page }}</td>
                  <td>{{ post.title }}</td>
                  <td>
                    <span v-for="tag in post.tags" :key="tag.id" class="badge bg-primary me-1">
                      {{ tag.name }}
                    </span>
                  </td>
                  <td>
                    <img :src="`${post.image}`" alt="post image" class="img-thumbnail" width="50" />
                  </td>
                  <td>
                    <Link
                      :href="`/admin/posts/${post.id}/edit`"
                      class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Edit"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </Link>
                    <button
                      class="btn btn-danger-soft btn-round me-1 mb-1 mb-md-0"
                      data-bs-toggle="tooltip"
                      data-bs-placement="top"
                      title="Delete"
                      @click="deletePost(post.id)"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- Table END -->

          <!-- Card footer START -->
          <div class="card-footer bg-transparent px-0">
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
              <p class="mb-0 text-center text-sm-start">
                Showing {{ posts.from }} to {{ posts.to }} of {{ posts.total }} entries
              </p>
              <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
                <Pagination :links="posts.links" />
              </nav>
            </div>
          </div>
          <!-- Card footer END -->
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import Pagination from '../../../Components/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import Swal from 'sweetalert2';

export default {
  layout: LayoutAdmin,

  components: {
    Head,
    Link,
    Pagination,
  },

  props: {
    posts: Object,
  },

  setup(props) {
    const searchQuery = reactive('');
    const posts = props.posts;

    // Fungsi untuk menghapus post
    const deletePost = (id) => {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Anda tidak akan dapat mengembalikan ini!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
      }).then((result) => {
        if (result.isConfirmed) {
          router.delete(`/admin/posts/${id}`, {
            onSuccess: () => {
              // Menghapus post dari daftar setelah dihapus
              const index = posts.data.findIndex(post => post.id === id);
              if (index !== -1) {
                posts.data.splice(index, 1); // Menghapus post dari array posts
              }

              Swal.fire({
                title: 'Deleted!',
                text: 'Post berhasil dihapus.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
              });
            },
          });
        }
      });
    };

    return {
      posts,
      searchQuery,
      deletePost,
    };
  },
};
</script>
