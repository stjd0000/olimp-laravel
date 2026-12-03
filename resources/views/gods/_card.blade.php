<article class="card god-card god-card-{{ ($index % 5) + 1 }} h-100">
    <div class="image-wrap">
        @if ($god->image_url)
            <img src="{{ $god->image_url }}" class="card-img-top god-image" alt="{{ $god->name }}" loading="lazy">
        @else
            <div class="god-image god-image-placeholder">
                <i class="fa-solid fa-image" aria-hidden="true"></i>
            </div>
        @endif
        <span class="god-type badge">{{ $god->epithet }}</span>
    </div>
    <div class="card-body d-flex flex-column">
        <h2 class="card-title h4">{{ $god->name }}</h2>
        <p class="card-text">{{ $god->description }}</p>
        @if ($god->festival_date_ru)
            <p class="card-meta small mb-2">
                <i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>{{ $god->festival_date_ru }}
            </p>
        @endif
        <div class="mt-auto d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('gods.show', $god) }}" class="btn btn-outline-brown">Подробнее</a>
            <a href="{{ route('gods.edit', $god) }}" class="btn btn-sm btn-outline-brown"
                title="Редактировать {{ $god->name }}" aria-label="Редактировать {{ $god->name }}">
                <i class="fa-solid fa-pen" aria-hidden="true"></i>
            </a>
            <form action="{{ route('gods.destroy', $god) }}" method="POST" class="d-inline"
                data-confirm="Удалить «{{ $god->name }}»? Объект будет перемещён в архив.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger"
                    title="Удалить {{ $god->name }}" aria-label="Удалить {{ $god->name }}">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </div>
</article>
