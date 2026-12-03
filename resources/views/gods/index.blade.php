@extends('layouts.app')

@section('title', 'Боги Древней Греции — Олимп')

@section('content')
    <div class="intro mb-4 mb-md-5">
        <p class="eyebrow mb-2">МИФЫ • ЛЕГЕНДЫ • ОЛИМП</p>
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
            <div>
                <h1 class="display-5 fw-bold page-title">Боги Древней Греции</h1>
                <p class="lead intro-text mb-0">
                    Познакомьтесь с владыками Олимпа и героями древних мифов.
                </p>
            </div>
            <a href="{{ route('gods.create') }}" class="btn btn-accent rounded-pill align-self-start">
                <i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Добавить бога
            </a>
        </div>
    </div>

    @if ($gods->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon mb-3"><i class="fa-solid fa-mountain-sun" aria-hidden="true"></i></div>
            <h2 class="h4 mb-2">Здесь пока пусто</h2>
            <p class="mb-4">В каталоге ещё нет ни одного бога. Добавьте первого жителя Олимпа.</p>
            <a href="{{ route('gods.create') }}" class="btn btn-accent">Добавить бога</a>
        </div>
    @else
        <section class="row g-4 gods-grid" id="godsGrid" aria-label="Карточки богов">
            @foreach ($gods as $god)
                <div class="col-12 col-sm-6 col-lg-4">
                    @include('gods._card', ['god' => $god, 'index' => $loop->index])
                </div>
            @endforeach
        </section>
    @endif

    <section class="about-panel mt-5 p-4 p-md-5" id="about">
        <h2 class="h3">Мифология, которая пережила века</h2>
        <p class="mb-0">
            Древнегреческие мифы рассказывают о богах, героях и происхождении мира.
            Этот небольшой каталог знакомит с пятью известными божествами Олимпа.
        </p>
    </section>
@endsection
