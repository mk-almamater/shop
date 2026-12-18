@extends('layouts.app')

@section('title', 'Nalog ' . $computer->number())

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <div class="text-secondary">Nalog {{ $computer->number() }}</div>
            <h1 class="h3 mb-1">{{ $computer->name() }}</h1>
            @include('computers._status')
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (! $computer->completed_at)
                <form action="{{ route('computers.complete', $computer) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-brand"><i class="bi bi-check2-circle"></i> Označi kot dokončan</button>
                </form>
            @elseif (! $computer->picked_up_at)
                <form action="{{ route('computers.pickUp', $computer) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success"><i class="bi bi-bag-check"></i> Označi kot prevzet</button>
                </form>
            @endif
            <a href="{{ route('computers.receipt', $computer) }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Prevzemni list</a>
            <a href="{{ route('computers.edit', $computer) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Uredi</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-wrench-adjustable"></i> Popravilo</div>
                <div class="card-body">
                    <h6 class="text-secondary">Kaj je treba narediti</h6>
                    <p style="white-space: pre-line">{{ $computer->problem }}</p>

                    <h6 class="text-secondary">Opravljeno delo</h6>
                    <p class="mb-0" style="white-space: pre-line">{{ $computer->work_done ?? '–' }}</p>
                </div>
            </div>

            @include('computers._extras')

            <div class="card">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-laptop"></i> Naprava</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><span class="text-secondary">Serijska številka:</span> {{ $computer->serial_number ?? '–' }}</li>
                    <li class="list-group-item"><span class="text-secondary">Priložena oprema:</span> {{ $computer->accessories ?? '–' }}</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-person"></i> Stranka</div>
                <div class="card-body">
                    @if ($computer->customer)
                        <a href="{{ route('customers.show', $computer->customer) }}" class="fw-semibold text-decoration-none">{{ $computer->customer->fullName() }}</a>
                        @if ($computer->customer->phone)
                            <div><a href="tel:{{ $computer->customer->phone }}" class="text-decoration-none"><i class="bi bi-telephone"></i> {{ $computer->customer->phone }}</a></div>
                        @endif
                        @if ($computer->customer->email)
                            <div><a href="mailto:{{ $computer->customer->email }}" class="text-decoration-none"><i class="bi bi-envelope"></i> {{ $computer->customer->email }}</a></div>
                        @endif
                    @else
                        <span class="text-secondary">Stranka je bila izbrisana.</span>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-event"></i> Časovnica</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <i class="bi bi-box-arrow-in-down text-warning"></i> Prejet
                        <div class="fw-semibold">{{ $computer->received_at->format('d. m. Y H:i') }}</div>
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-check2-circle text-info"></i> Dokončan
                        <div class="fw-semibold">{{ $computer->completed_at?->format('d. m. Y H:i') ?? '–' }}</div>
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-bag-check text-success"></i> Prevzet
                        <div class="fw-semibold">{{ $computer->picked_up_at?->format('d. m. Y H:i') ?? '–' }}</div>
                    </li>
                    <li class="list-group-item small text-secondary">
                        <i class="bi bi-stopwatch"></i>
                        Čas popravila: {{ $computer->daysLabel() }}
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <form action="{{ route('computers.destroy', $computer) }}" method="POST" class="mt-4"
          onsubmit="return confirm('Ali res želite izbrisati ta nalog?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Izbriši nalog</button>
    </form>
@endsection
