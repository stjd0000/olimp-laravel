@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss" role="alert">
        <i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i>{{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Проверьте форму.</strong> Некоторые поля заполнены неверно.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
    </div>
@endif
