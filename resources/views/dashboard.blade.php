@extends('layouts.app')

@section('title', 'Pregled')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Pregled</h1>
        <a href="{{ route('computers.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg"></i> Sprejmi računalnik
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="{{ route('computers.index', ['status' => 'in_progress']) }}" class="card text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center">
                        <i class="bi bi-tools"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold">{{ $inProgress }}</div>
                        <div class="text-secondary">V delu</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('computers.index', ['status' => 'completed']) }}" class="card text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon rounded-circle bg-info-subtle text-info-emphasis d-flex align-items-center justify-content-center">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold">{{ $waiting }}</div>
                        <div class="text-secondary">Čaka na prevzem</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('computers.index', ['status' => 'picked_up']) }}" class="card text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold">{{ $pickedUp }}</div>
                        <div class="text-secondary">Prevzeti</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('customers.index') }}" class="card text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon rounded-circle bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold">{{ $customers }}</div>
                        <div class="text-secondary">Stranke</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white fw-semibold">
            <i class="bi bi-clock-history"></i> Zadnji prejeti računalniki
        </div>
        <ul class="list-group list-group-flush">
            @forelse ($latest as $computer)
                <a href="{{ route('computers.show', $computer) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-laptop text-secondary me-2"></i>
                        <strong>{{ $computer->name() }}</strong>
                        <span class="text-secondary">– {{ $computer->customer?->fullName() }}</span>
                        <div class="small text-secondary">Prejet {{ $computer->received_at->format('d. m. Y') }}</div>
                    </div>
                    @include('computers._status')
                </a>
            @empty
                <li class="list-group-item text-secondary">Ni še nobenega računalnika.</li>
            @endforelse
        </ul>
    </div>
@endsection
