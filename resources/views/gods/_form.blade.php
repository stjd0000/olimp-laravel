@php
    $isEdit = isset($god) && $god !== null;
    $namePattern = "[A-Za-zА-Яа-яЁё]+([ '\\-][A-Za-zА-Яа-яЁё]+)*";
    $symbolsPattern = "[A-Za-zА-Яа-яЁё]+([ ,'\\-]+[A-Za-zА-Яа-яЁё]+)*";
@endphp

<form action="{{ $isEdit ? route('gods.update', $god) : route('gods.store') }}"
    method="POST" enctype="multipart/form-data"
    class="form-panel needs-validation {{ $errors->any() ? 'was-validated' : '' }}"
    novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Имя бога <span class="required-mark">*</span></label>
            <input type="text" id="name" name="name"
                value="{{ old('name', $isEdit ? $god->name : '') }}"
                class="form-control @error('name') is-invalid @enderror"
                required minlength="2" maxlength="80"
                pattern="{{ $namePattern }}"
                title="Только буквы, пробел и дефис. Цифры и специальные символы недопустимы."
                placeholder="Например, Зевс">
            <div class="form-text">Только буквы, пробел и дефис — без цифр и символов.</div>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Имя может содержать только буквы, пробел и дефис.</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="epithet" class="form-label">Титул / звание <span class="required-mark">*</span></label>
            <input type="text" id="epithet" name="epithet"
                value="{{ old('epithet', $isEdit ? $god->epithet : '') }}"
                class="form-control @error('epithet') is-invalid @enderror"
                required minlength="3" maxlength="80"
                pattern="{{ $namePattern }}"
                title="Только буквы, пробел и дефис. Цифры и специальные символы недопустимы."
                placeholder="Например, Бог неба">
            <div class="form-text">Например: «Бог неба», «Богиня мудрости».</div>
            @error('epithet')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Титул может содержать только буквы, пробел и дефис.</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="festival_date" class="form-label">Дата главного праздника <span class="required-mark">*</span></label>
            <input type="date" id="festival_date" name="festival_date"
                value="{{ old('festival_date', $isEdit ? $god->festival_date?->format('Y-m-d') : '') }}"
                class="form-control @error('festival_date') is-invalid @enderror"
                required min="1900-01-01" max="{{ now()->format('Y-m-d') }}"
                title="Укажите реальную дату не в будущем.">
            <div class="form-text">Реальная дата в диапазоне с 1900 года до сегодняшнего дня.</div>
            @error('festival_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Укажите корректную дату не в будущем.</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="symbols" class="form-label">Символы и атрибуты</label>
            <input type="text" id="symbols" name="symbols"
                value="{{ old('symbols', $isEdit ? $god->symbols : '') }}"
                class="form-control @error('symbols') is-invalid @enderror"
                maxlength="255"
                pattern="{{ $symbolsPattern }}"
                title="Только буквы, запятые, пробелы и дефисы."
                placeholder="Например, гром, молния, эгида">
            <div class="form-text">Перечислите атрибуты через запятую.</div>
            @error('symbols')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Символы могут содержать только буквы, запятые, пробелы и дефисы.</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Краткое описание для карточки <span class="required-mark">*</span></label>
            <textarea id="description" name="description" rows="3"
                class="form-control @error('description') is-invalid @enderror"
                required minlength="20" maxlength="500"
                data-require-letter data-no-html
                placeholder="Одно-два предложения, которые появятся на карточке">{{ old('description', $isEdit ? $god->description : '') }}</textarea>
            <div class="form-text">От 20 до 500 символов, без HTML-тегов.</div>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Добавьте осмысленный текст от 20 до 500 символов без HTML-тегов.</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="details" class="form-label">Подробное описание <span class="required-mark">*</span></label>
            <textarea id="details" name="details" rows="6"
                class="form-control @error('details') is-invalid @enderror"
                required minlength="40" maxlength="3000"
                data-require-letter data-no-html
                placeholder="Полный рассказ о боге для детальной страницы">{{ old('details', $isEdit ? $god->details : '') }}</textarea>
            <div class="form-text">От 40 до 3000 символов, без HTML-тегов.</div>
            @error('details')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Добавьте осмысленный текст от 40 до 3000 символов без HTML-тегов.</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="image" class="form-label">
                Изображение @unless ($isEdit)<span class="required-mark">*</span>@endunless
            </label>
            <input type="file" id="image" name="image"
                class="form-control @error('image') is-invalid @enderror"
                accept="image/jpeg,image/png,image/webp"
                data-preview="#imagePreview"
                data-max-size="4194304"
                data-allowed-types="image/jpeg,image/png,image/webp"
                @unless ($isEdit) required @endunless>
            <div class="form-text">
                JPG, PNG или WebP, до 4 МБ. Изображение автоматически обрезается под пропорции карточки (900×600).
            </div>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Загрузите изображение JPG, PNG или WebP размером до 4 МБ.</div>
            @enderror

            <img id="imagePreview"
                class="image-preview mt-3 {{ $isEdit && $god->image_url ? '' : 'd-none' }}"
                src="{{ $isEdit && $god->image_url ? $god->image_url : '' }}"
                alt="Предпросмотр изображения">
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-accent">
            <i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i>
            {{ $isEdit ? 'Сохранить изменения' : 'Добавить бога' }}
        </button>
        <a href="{{ $isEdit ? route('gods.show', $god) : route('gods.index') }}" class="btn btn-outline-brown">
            Отмена
        </a>
    </div>
</form>
