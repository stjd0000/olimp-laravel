@extends('layouts.app')

@section('title', 'Редактирование: '.$god->name.' — Олимп')

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('gods.index') }}">Боги</a></li>
            <li class="breadcrumb-item"><a href="{{ route('gods.show', $god) }}">{{ $god->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Редактирование</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
        <div>
            <p class="eyebrow mb-2">ИЗМЕНЕНИЕ ЗАПИСИ</p>
            <h1 class="display-6 fw-bold page-title mb-0">Редактировать: {{ $god->name }}</h1>
        </div>
    </div>

    @include('gods._form', ['god' => $god])
@endsection
