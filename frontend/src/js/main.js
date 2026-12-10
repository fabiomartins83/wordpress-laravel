import { createApp } from 'vue';
import './stack-playground.js';
import './typography-tester.js';

const ExemploContador = {
  template: `
    <div class="card shadow-sm my-3">
      <div class="card-body">
        <h2 class="h5 card-title">Vue 3 + Bootstrap 5 Global</h2>
        <p class="card-text">Cliques: <strong>{{ count }}</strong></p>
        <button type="button" class="btn btn-primary btn-sm" @click="count++">
          Incrementar
        </button>
      </div>
    </div>
  `,
  data() {
    return { count: 0 };
  },
};

function mountGlobalVueApps() {
  const targets = document.querySelectorAll('#app, [data-vue-app]');
  targets.forEach((el) => {
    if (el.__vue_app__) {
      return;
    }
    const app = createApp({});
    app.component('exemplo-contador', ExemploContador);
    app.mount(el);
    el.__vue_app__ = app;
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', mountGlobalVueApps);
} else {
  mountGlobalVueApps();
}