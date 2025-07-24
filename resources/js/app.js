import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import '../css/styles.css'; // Import Tailwind
import '../css/doc.css'; // Import Tailwind
// Import JS Bootstrap (otomatis meng-include semua komponen JS-nya)
import 'bootstrap/dist/js/bootstrap.bundle.min.js';



createInertiaApp({
  resolve: name => {
    const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
    return pages[`./Pages/${name}.vue`]
  },
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el)
  },
})
