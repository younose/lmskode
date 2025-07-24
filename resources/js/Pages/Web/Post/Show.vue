<template>
  <section class="col-lg-12 col-xl-5 mx-auto pb-3 pt-5 px-3">
    <Breadcrumb :breadcrumbs="breadcrumbs" />

    <div class="pb-3 mb-4 border-bottom">
      <h1 class="mb-3 fw-bold">{{ post.title }}</h1>
      <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
         <div class="avatar avatar-xl me-3">
            <img class="avatar-img rounded-circle" :src="post.author.avatar" alt="avatar">
        </div>
          <div class="d-flex flex-column">
            <small class="fw-semibold">
              Oleh <a href="#" class="text-decoration-none">{{ post.author?.name }}</a>
            </small>
            <small class="text-muted fs-6">{{ post.author?.bio  }}</small>
            <small class="text-muted fs-6">Perkiraan waktu baca: {{ readTime }} menit</small>
          </div>
        </div>
      </div>
    </div>

     <!-- Konten artikel -->
    <div
      class="fs-6 line-height-md module-content"
      v-html="post.content"
      style="word-wrap: break-word"
    />

    <!-- Tags -->
    <div class="mt-4">
      <a
        v-for="tag in post.tags"
        :key="tag.id"
        :href="`/articles/tags/${tag.slug}`"
        class="badge bg-dark me-2 text-decoration-none"
      >
        {{ tag.name }}
      </a>
    </div>
  </section>
</template>

<script>
// Import Prism.js for syntax highlighting
import Prism from 'prismjs';
import Web from '../../../Layouts/Web.vue';

export default {
  layout: Web,
  props: {
    post: Object,
    readTime: Number,
    breadcrumbs: Array,
  },
  mounted() {
    // Highlight code blocks when the component is mounted
    this.highlightCode();
  },
  methods: {
    highlightCode() {
      // After the content is rendered, apply syntax highlighting
      const codeBlocks = this.$el.querySelectorAll('pre code');
      codeBlocks.forEach((block) => {
        Prism.highlightElement(block);
      });
    }
  }
}
</script>
