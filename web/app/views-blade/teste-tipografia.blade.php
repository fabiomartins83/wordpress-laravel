<div class="container my-4">
  @if (!empty($dataHoraFormatada))
    <p class="text-muted small mb-4">{{ $dataHoraFormatada }}</p>
  @endif
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white fw-semibold text-center">
      Laboratório de Tipografia em Tempo Real (Vue 3 + Font Stacks)
    </div>
    <div class="card-body">
      <div id="vue-typography-tester">
        <div class="alert alert-secondary mb-0">
          Carregando editor de tipografia Vue.js...
        </div>
      </div>
    </div>
  </div>
</div>