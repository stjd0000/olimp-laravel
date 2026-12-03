@extends('layouts.app')

@section('title', $god->name.' — Олимп')

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('gods.index') }}">Боги</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $god->name }}</li>
        </ol>
    </nav>

    <article class="detail-panel">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="detail-image-wrap">
                    @if ($god->image_url)
                        <img src="{{ $god->image_url }}" class="detail-image" alt="{{ $god->name }}">
                    @else
                        <div class="god-image god-image-placeholder">
                            <i class="fa-solid fa-image" aria-hidden="true"></i>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-7">
                <span class="badge god-type-static mb-3">{{ $god->epithet }}</span>
                <h1 class="display-6 fw-bold page-title mb-3">{{ $god->name }}</h1>
                <p class="lead">{{ $god->description }}</p>
                <p class="mb-4">{{ $god->details }}</p>

                <dl class="row detail-meta gy-2 mb-4">
                    <dt class="col-sm-4">Главный праздник</dt>
                    <dd class="col-sm-8">
                        {{ $god->festival_date_ru }}
                        @if ($god->festival_date)
                            <span class="text-muted">({{ $god->festival_date->format('d.m.Y') }})</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Символы</dt>
                    <dd class="col-sm-8">{{ $god->symbols ?: '—' }}</dd>

                    <dt class="col-sm-4">Добавлено в каталог</dt>
                    <dd class="col-sm-8">
                        {{ $god->created_at?->locale('ru')->translatedFormat('j F Y, H:i') }}
                    </dd>

                    <dt class="col-sm-4">Последнее изменение</dt>
                    <dd class="col-sm-8">
                        {{ $god->updated_at?->locale('ru')->translatedFormat('j F Y, H:i') }}
                    </dd>
                </dl>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('gods.edit', $god) }}" class="btn btn-accent">
                        <i class="fa-solid fa-pen me-1" aria-hidden="true"></i>Редактировать
                    </a>
                    <form action="{{ route('gods.destroy', $god) }}" method="POST" class="d-inline"
                        data-confirm="Удалить «{{ $god->name }}»? Объект будет перемещён в архив.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fa-solid fa-trash me-1" aria-hidden="true"></i>Удалить
                        </button>
                    </form>
                    <a href="{{ route('gods.index') }}" class="btn btn-outline-brown">← К списку</a>
                </div>
            </div>
        </div>
    </article>
@endsection
