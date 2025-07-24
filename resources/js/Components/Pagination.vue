<template>
  <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft d-inline-block d-md-flex rounded mb-0">
      <li
        v-for="(link, index) in links"
        :key="index"
        class="page-item mb-0"
        :class="{ active: link.active, disabled: !link.url }"
      >
        <Link
          v-if="link.url"
          :href="link.url"
          class="page-link"
          v-html="link.label"
        ></Link>
        <span v-else class="page-link" v-html="link.label"></span>
      </li>
    </ul>
  </nav>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
  components: {
    Link,
  },
  props: {
    links: Array,
    align: String,
  },
};
</script>
