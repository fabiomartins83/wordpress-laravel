import { createApp, ref, computed } from 'vue';

const mountEl = document.getElementById('vue-typography-tester');

const DEFAULT_TEXT =
  'Digite ou cole seu texto aqui.\n\nTodas as alterações de texto, fonte, tamanho, cor da letra, cor de fundo e estilos são aplicadas de forma reativa e instantânea no quadro de visualização ao lado.';

const FONT_GROUPS = [
  {
    label: 'Sans-Serif',
    options: [
      { label: 'Arial', value: 'arial' },
      { label: 'Calibri', value: 'calibri' },
      { label: 'Helvetica', value: 'helvetica' },
      { label: 'Padrão do sistema', value: 'system-ui' },
      { label: 'Segoe UI', value: 'segoe-ui' },
      { label: 'Verdana', value: 'verdana' },
    ],
  },
  {
    label: 'Serif',
    options: [
      { label: 'Garamond', value: 'garamond' },
      { label: 'Georgia', value: 'georgia' },
      { label: 'Times New Roman', value: 'times-new-roman' },
    ],
  },
  {
    label: 'Mono',
    options: [
      { label: 'Courier New', value: 'courier-new' },
    ],
  },
];

const FONT_SIZE_OPTIONS = [8, 9, 10, 11, 12, 14, 16, 18, 20, 24, 28, 32, 36];

if (mountEl) {
  createApp({
    setup() {
      const rawText = ref(DEFAULT_TEXT);
      const selectedFont = ref('system-ui');
      const fontSize = ref(12);
      const textColor = ref('#212529');
      const bgColor = ref('#f8f9fa');
      const isItalic = ref(false);
      const isBold = ref(false);
      const isUnderline = ref(false);

      const colorPickers = [
        {
          id: 'color-texto',
          label: 'Cor do Texto',
          title: 'Escolha a cor do texto',
          model: textColor,
        },
        {
          id: 'color-fundo',
          label: 'Cor de Fundo',
          title: 'Escolha a cor de fundo do span',
          model: bgColor,
        },
      ];

      const styleToggles = [
        { id: 'check-italico', label: 'Itálico', model: isItalic },
        { id: 'check-negrito', label: 'Negrito', model: isBold },
        { id: 'check-sublinhado', label: 'Sublinhado', model: isUnderline },
      ];

      const previewStyle = computed(() => ({
        color: textColor.value,
        backgroundColor: bgColor.value,
        fontSize: `${fontSize.value}pt`,
        fontStyle: isItalic.value ? 'italic' : 'normal',
        fontWeight: isBold.value ? 'bold' : 'normal',
        textDecoration: isUnderline.value ? 'underline' : 'none',
        display: 'block',
        whiteSpace: 'pre-wrap',
        overflowWrap: 'anywhere',
        wordBreak: 'break-word',
        margin: '0',
        padding: '0.375rem 0.75rem',
        lineHeight: '1.5',
        width: '100%',
        maxWidth: '100%',
        minWidth: '0',
        flex: '1 1 auto',
      }));

      return {
        rawText,
        selectedFont,
        fontSize,
        colorPickers,
        styleToggles,
        fontGroups: FONT_GROUPS,
        fontSizeOptions: FONT_SIZE_OPTIONS,
        previewStyle,
      };
    },
    template: `
      <div>
        <div class="row g-4 mb-4">
          <div class="col-12 col-md-6 d-flex flex-column" style="min-width: 0;">
            <label for="input-texto-comprido" class="form-label d-block text-center fw-semibold text-muted small text-uppercase">
              Entrada de Texto
            </label>
            <textarea
              id="input-texto-comprido"
              v-model="rawText"
              class="form-control flex-grow-1 w-100"
              rows="12"
              placeholder="Escreva seu texto aqui..."
              style="overflow-y: auto; direction: rtl; unicode-bidi: plaintext; text-align: left; resize: vertical; min-width: 0; max-width: 100%; margin: 0; padding: 0.375rem 0.75rem; line-height: 1.5;"
            ></textarea>
          </div>

          <div class="col-12 col-md-6 d-flex flex-column" style="min-width: 0;">
            <label class="form-label d-block text-center fw-semibold text-muted small text-uppercase">
              Visualização Formatada
            </label>
            <div
              class="form-control flex-grow-1 d-flex flex-column p-0 m-0 w-100"
              style="min-height: 300px; min-width: 0; max-width: 100%; overflow-y: auto; overflow-x: hidden;"
            >
              <span
                id="texto-formatado"
                :class="selectedFont"
                :style="previewStyle"
              >{{ rawText }}</span>
            </div>
          </div>
        </div>

        <div
          class="pt-3 border-top"
          style="display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 1rem; align-items: start;"
        >
          <div style="grid-column: span 2; min-width: 0;">
            <label for="select-fonte" class="form-label fw-semibold mb-2">
              Tipografia
            </label>
            <select id="select-fonte" v-model="selectedFont" class="form-select">
              <optgroup
                v-for="group in fontGroups"
                :key="group.label"
                :label="group.label"
              >
                <option
                  v-for="font in group.options"
                  :key="font.value"
                  :value="font.value"
                >
                  {{ font.label }}
                </option>
              </optgroup>
            </select>
          </div>

          <div style="grid-column: span 1; min-width: 0;">
            <label for="select-tamanho" class="form-label fw-semibold mb-2">
              Tamanho
            </label>
            <select id="select-tamanho" v-model.number="fontSize" class="form-select">
              <option
                v-for="size in fontSizeOptions"
                :key="size"
                :value="size"
              >
                {{ size }} pt
              </option>
            </select>
          </div>

          <div
            v-for="picker in colorPickers"
            :key="picker.id"
            style="grid-column: span 1; min-width: 0;"
          >
            <label :for="picker.id" class="form-label fw-semibold mb-2">
              {{ picker.label }}
            </label>
            <div class="d-flex flex-column align-items-start gap-1">
              <input
                :id="picker.id"
                v-model="picker.model.value"
                type="color"
                class="form-control form-control-color"
                :title="picker.title"
              />
              <span class="font-monospace small text-muted text-truncate w-100">{{ picker.model.value }}</span>
            </div>
          </div>

          <div class="d-flex flex-column gap-1 pt-md-1" style="grid-column: span 1; min-width: 0;">
            <div
              v-for="toggle in styleToggles"
              :key="toggle.id"
              class="form-check mb-0"
            >
              <input
                :id="toggle.id"
                v-model="toggle.model.value"
                type="checkbox"
                class="form-check-input"
              />
              <label :for="toggle.id" class="form-check-label fw-normal">
                {{ toggle.label }}
              </label>
            </div>
          </div>
        </div>
      </div>
    `,
  }).mount(mountEl);
}