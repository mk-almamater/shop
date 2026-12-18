@extends('layouts.app')

@section('title', $customer->fullName())

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h1 class="h3 mb-0"><i class="bi {{ $customer->isCompany() ? 'bi-building' : 'bi-person-circle' }}"></i> {{ $customer->fullName() }}</h1>
            <span class="text-secondary">{{ $customer->isCompany() ? 'Podjetje' : 'Fizična oseba' }}</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('computers.create', ['customer_id' => $customer->id]) }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Sprejmi računalnik</a>
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Uredi</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-person-lines-fill"></i> Kontakt</div>
                <ul class="list-group list-group-flush">
                    @if ($customer->isCompany())
                        <li class="list-group-item">
                            <i class="bi bi-receipt text-secondary"></i> Davčna št.: {{ $customer->tax_number ?? '–' }}
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-person text-secondary"></i> Kontakt: {{ $customer->contactName() ?: '–' }}
                        </li>
                    @endif
                    <li class="list-group-item">
                        <i class="bi bi-telephone text-secondary"></i>
                        @if ($customer->phone)
                            <a href="tel:{{ $customer->phone }}" class="text-decoration-none">{{ $customer->phone }}</a>
                        @else
                            –
                        @endif
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-envelope text-secondary"></i>
                        @if ($customer->email)
                            <a href="mailto:{{ $customer->email }}" class="text-decoration-none">{{ $customer->email }}</a>
                        @else
                            –
                        @endif
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-sticky text-secondary"></i>
                        <span style="white-space: pre-line">{{ $customer->note ?? '–' }}</span>
                    </li>
                </ul>
            </div>

            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="mt-3"
                  onsubmit="return confirm('Ali res želite izbrisati to stranko in vse njene naloge?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Izbriši stranko</button>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-laptop"></i> Računalniki ({{ $customer->computers->count() }})</div>
                <ul class="list-group list-group-flush">
                    @forelse ($customer->computers as $computer)
                        <a href="{{ route('computers.show', $computer) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary">{{ $computer->number() }}</span>
                                <strong>{{ $computer->name() }}</strong>
                                <div class="small text-secondary">Prejet {{ $computer->received_at->format('d. m. Y') }}</div>
                            </div>
                            @include('computers._status')
                        </a>
                    @empty
                        <li class="list-group-item text-secondary">Stranka še ni prinesla nobenega računalnika.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
