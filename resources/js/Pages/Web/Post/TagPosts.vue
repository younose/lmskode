<template>
    <Web>
  <section class="position-relative pt-0 pt-lg-5">
    <div class="container">
      <h2 class="mb-4 text-center">Artikel dengan tag: <span class="badge bg-dark">{{ tag.name }}</span></h2>

      <div class="row g-4">
        <div v-for="post in posts.data" :key="post.id" class="col-sm-6 col-lg-4 col-xl-3">
          <div class="card bg-transparent">
            <div class="overflow-hidden rounded-3 position-relative">
              <img :src="`${post.image}`" class="card-img" :alt="post.title">
              <div class="bg-overlay bg-dark opacity-4"></div>
              <div class="card-img-overlay d-flex align-items-start p-3">
                <span
                  v-for="tag in post.tags"
                  :key="tag.id"
                  class="badge me-1"
                  :class="badgeClass(tag.name)"
                >
                  {{ tag.name }}
                </span>
              </div>
            </div>
            <div class="card-body">
              <h5 class="card-title">
                <Link :href="`/articles/${post.slug}`">{{ post.title }}</Link>
              </h5>
              <p class="text-truncate-2" v-html="truncate(post.content, 100)" />
              <div class="d-flex justify-content-between">
                <h6 class="mb-0">{{ post.author.name }}</h6>
                <span class="small">{{ formatDate(post.created_at) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center mt-5">
        <Pagination :links="posts.links" />
      </div>
    </div>
  </section>
      </Web>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import Pagination from '@/Components/Pagination.vue'
import Web from '../../../Layouts/Web.vue'

const props = defineProps({
  tag: Object,
  posts: Object
})

function truncate(content, limit) {
  const plain = content.replace(/(<([^>]+)>)/gi, "")
  return plain.length > limit ? plain.slice(0, limit) + "..." : plain
}

function formatDate(dateStr) {
  const date = new Date(dateStr)
  return date.toLocaleDateString('id-ID', {
    year: 'numeric', month: 'short', day: 'numeric'
  })
}

function badgeClass(name) {
  const map = {
    'Student life': 'text-bg-danger',
    'Research': 'text-bg-success',
    'Travel': 'text-bg-purple',
    'Sports': 'text-bg-primary',
    'Student story': 'text-bg-info',
    'Marketing': 'text-bg-orange',
  }
  return map[name] || 'text-bg-secondary'
}
</script>
