import { createApp, ref, computed } from 'vue';

const mountEl = document.getElementById('vue-stack-playground');

if (mountEl) {
  let initialData = {};
  try {
    initialData = JSON.parse(mountEl.dataset.stackPayload || '{}');
  } catch (e) {
    initialData = {};
  }

  createApp({
    setup() {
      const count = ref(0);
      const itemText = ref('');
      const items = ref(['Bootstrap 5 grid & utilitários', 'Reatividade Vue 3']);

      const statusLabel = computed(() =>
        count.value >= 5 ? 'Meta de testes atingida' : 'Pronto para testar'
      );

      const addItem = () => {
        const trimmed = itemText.value.trim();
        if (!trimmed) return;
        items.value.push(trimmed);
        itemText.value = '';
      };

      return {
        initialData,
        count,
        itemText,
        items,
        statusLabel,
        addItem,
      };
    },
    template: `
      <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
          <button type="button" class="btn btn-primary btn-sm" @click="count++">
            Contador Vue: {{ count }}
          </button>
          <button type="button" class="btn btn-outline-secondary btn-sm" @click="count = 0">
            Resetar
          </button>
          <span class="badge text-bg-success">{{ statusLabel }}</span>
        </div>

        <form class="input-group input-group-sm mb-3" @submit.prevent="addItem">
          <input
            v-model="itemText"
            type="text"
            class="form-control"
            placeholder="Adicionar item de teste na lista reativa..."
          />
          <button class="btn btn-outline-primary" type="submit">Adicionar</button>
        </form>

        <ul class="list-group mb-3">
          <li v-for="(item, idx) in items" :key="idx" class="list-group-item d-flex justify-content-between align-items-center">
            <span>{{ item }}</span>
            <span class="badge rounded-pill text-bg-light border">#{{ idx + 1 }}</span>
          </li>
        </ul>

        <pre class="bg-light p-2 rounded border small mb-0">{{ JSON.stringify(initialData, null, 2) }}</pre>
      </div>
    `,
  }).mount(mountEl);
}
