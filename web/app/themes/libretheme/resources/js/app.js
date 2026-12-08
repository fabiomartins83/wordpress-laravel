import { createApp, defineComponent, h } from 'vue';
import 'bootstrap/js/dist/collapse';
import 'bootstrap/js/dist/modal';

const target = document.querySelector('#libretheme-vue-app');

if (target) {
  const App = defineComponent({
    setup() {
      return () => h('div', { class: 'alert alert-success mt-3' }, 'Vue 3 + Bootstrap ativos no libretheme!');
    },
  });

  createApp(App).mount(target);
}
