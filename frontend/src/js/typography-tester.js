import { createApp, ref } from 'vue';

const mountEl = document.getElementById('vue-typography-tester');

if (mountEl) {
  createApp({
    setup() {
      const rawText = ref(
        'Digite ou cole seu texto aqui.\n\nTodas as alterações de texto, fonte, tamanho, cor da letra, cor de fundo e estilos são aplicadas de forma reativa e instantânea no quadro de visualização ao lado.'
      );
      const selectedFont = ref('arial');
      const fontSize = ref(12);
      const textColor = ref('#212529');
      const bgColor = ref('#f8f9fa');
      const isItalic = ref(false);
      const isBold = ref(false);
      const isUnderline = ref(false);

      const fontOptions = [
        { label: 'Arial', value: 'arial' },
        { label: 'Verdana', value: 'verdana' },
        { label: 'Calibri', value: 'calibri' },
        { label: 'Helvetica', value: 'helvetica' },
        { label: 'Times New Roman', value: 'times-new-roman' },
        { label: 'Georgia', value: 'georgia' },
        { label: 'Garamond', value: 'garamond' },
        { label: 'Courier New', value: 'courier-new' },
      ];

      const fontSizeOptions = [8, 9, 10, 11, 12, 14, 16, 18, 20, 24, 28, 32, 36];

      return {
        rawText,
        selectedFont,
        fontSize,
        textColor,
        bgColor,
        isItalic,
        isBold,
        isUnderline,
        fontOptions,
        fontSizeOptions,
      };
    },
    template: `
      <div>
        <!-- Área superior: Coluna Esquerda (Entrada de Texto) e Coluna Direita (Visualização) -->
<!-- Área superior: Coluna Esquerda (Entrada de Texto) e Coluna Direita (Visualização) -->
        <div class="row g-4 mb-4">
          <!-- Caixa de Texto Comprida (Lado Esquerdo com Scrollbar à Esquerda) -->
          <div class="col-12 col-md-6 d-flex flex-column">
            <label for="input-texto-comprido" class="form-label d-block text-center fw-semibold text-muted small text-uppercase">
              Entrada de Texto
            </label>
            <textarea
              id="input-texto-comprido"
              v-model="rawText"
              class="form-control flex-grow-1"
              rows="12"
              placeholder="Escreva seu texto aqui..."
              style="overflow-y: auto; direction: rtl; unicode-bidi: plaintext; text-align: left; resize: vertical;"
            ></textarea>
          </div>

          <!-- Visualização (Lado Direito) -->
          <div class="col-12 col-md-6 d-flex flex-column">
            <label class="form-label d-block text-center fw-semibold text-muted small text-uppercase">
              Visualização Formatada
            </label>
            <div class="border rounded p-3 flex-grow-1" style="min-height: 300px; overflow-y: auto;">
              <span
                id="texto-formatado"
                :class="selectedFont"
                :style="{
                  color: textColor,
                  backgroundColor: bgColor,
                  fontSize: fontSize + 'pt',
                  fontStyle: isItalic ? 'italic' : 'normal',
                  fontWeight: isBold ? 'bold' : 'normal',
                  textDecoration: isUnderline ? 'underline' : 'none',
                  display: 'inline-block',
                  whiteSpace: 'pre-wrap',
                  padding: '0.5rem 0.75rem',
                  borderRadius: '0.25rem',
                  width: '100%'
                }"
              >{{ rawText }}</span>
            </div>
          </div>
        </div>

        <!-- Barra inferior: Fonte, Tamanho e Cores com mesma largura + Checkboxes à direita -->
        <div class="row g-3 align-items-start pt-3 border-top">
          <div class="col-12 col-md-4">
            <label for="select-fonte" class="form-label fw-semibold mb-2">
              Tipografia (Classe CSS)
            </label>
            <select
              id="select-fonte"
              v-model="selectedFont"
              class="form-select"
            >
              <option
                v-for="font in fontOptions"
                :key="font.value"
                :value="font.value"
              >
                {{ font.label }} (.{{ font.value }})
              </option>
            </select>
          </div>

          <!-- Largura igual: Tamanho da fonte -->
          <div class="col-4 col-md-2">
            <label for="select-tamanho" class="form-label fw-semibold mb-2">
              Tamanho
            </label>
            <select
              id="select-tamanho"
              v-model.number="fontSize"
              class="form-select"
            >
              <option
                v-for="size in fontSizeOptions"
                :key="size"
                :value="size"
              >
                {{ size }} pt
              </option>
            </select>
          </div>

          <!-- Largura igual: Cor do texto -->
          <div class="col-4 col-md-2">
            <label for="color-texto" class="form-label fw-semibold mb-2">
              Cor do Texto
            </label>
            <div class="d-flex align-items-center gap-2">
              <input
                id="color-texto"
                v-model="textColor"
                type="color"
                class="form-control form-control-color"
                title="Escolha a cor do texto"
              />
              <span class="font-monospace small text-muted text-truncate">{{ textColor }}</span>
            </div>
          </div>

          <!-- Largura igual: Cor de fundo -->
          <div class="col-4 col-md-2">
            <label for="color-fundo" class="form-label fw-semibold mb-2">
              Cor de Fundo
            </label>
            <div class="d-flex align-items-center gap-2">
              <input
                id="color-fundo"
                v-model="bgColor"
                type="color"
                class="form-control form-control-color"
                title="Escolha a cor de fundo do span"
              />
              <span class="font-monospace small text-muted text-truncate">{{ bgColor }}</span>
            </div>
          </div>

          <!-- Três checkboxes um abaixo do outro à direita da cor de fundo -->
          <div class="col-12 col-md-2 d-flex flex-column gap-1 pt-md-1">
            <div class="form-check mb-0">
              <input
                id="check-italico"
                v-model="isItalic"
                type="checkbox"
                class="form-check-input"
              />
              <label for="check-italico" class="form-check-label fw-normal">
                Itálico
              </label>
            </div>

            <div class="form-check mb-0">
              <input
                id="check-negrito"
                v-model="isBold"
                type="checkbox"
                class="form-check-input"
              />
              <label for="check-negrito" class="form-check-label fw-normal">
                Negrito
              </label>
            </div>

            <div class="form-check mb-0">
              <input
                id="check-sublinhado"
                v-model="isUnderline"
                type="checkbox"
                class="form-check-input"
              />
              <label for="check-sublinhado" class="form-check-label fw-normal">
                Sublinhado
              </label>
            </div>
          </div>
        </div>
      </div>
    `,
  }).mount(mountEl);
}