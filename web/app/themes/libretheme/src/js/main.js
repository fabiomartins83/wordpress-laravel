import { createApp } from 'vue';

const ExemploContador = {
  template: `
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 card-title">LibreTheme + Vue 3 + Bootstrap 5</h1>
        <p class="card-text">Cliques: <strong>{{ count }}</strong></p>
        <button type="button" class="btn btn-primary" @click="count++">
          Incrementar
        </button>
      </div>
    </div>
  `,
  data() {
    return { count: 0 };
  },
};

const app = createApp({});
app.component('exemplo-contador', ExemploContador);
app.mount('#app');