@extends('layouts.app')

@section('title', 'Računalniki')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-laptop"></i> Računalniki</h1>
        <a href="{{ route('computers.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg"></i> Sprejmi računalnik
        </a>
    </div>

    <div class="card">
        <div class="card-body d-flex flex-wrap gap-3 justify-content-between">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a href="{{ route('computers.index', ['search' => request('search')]) }}"
                       class="nav-link {{ request('status') ? '' : 'active' }}">Vsi</a>
                </li>
                @foreach (\App\Models\Computer::STATUSES as $key => $label)
                    <li class="nav-item">
                        <a href="{{ route('computers.index', ['status' => $key, 'search' => request('search')]) }}"
                           class="nav-link {{ request('status') === $key ? 'active' : '' }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            <form action="{{ route('computers.index') }}" method="GET" class="d-flex gap-2">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" class="form-control"
                           placeholder="Nalog, naprava, stranka" value="{{ request('search') }}">
                </div>
                <button class="btn btn-outline-secondary">Išči</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Št.</th>
                        <th>Naprava</th>
                        <th>Stranka</th>
                        <th>Prejet</th>
                        <th>Status</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($computers as $computer)
                        <tr>
                            <td class="text-secondary">{{ $computer->number() }}</td>
                            <td>
                                <a href="{{ route('computers.show', $computer) }}" class="fw-semibold text-decoration-none">{{ $computer->name() }}</a>
                                <div class="small text-secondary text-truncate" style="max-width: 300px">{{ $computer->problem }}</div>
                            </td>
                            <td>
                                @if ($computer->customer)
                                    <a href="{{ route('customers.show', $computer->customer) }}" class="text-decoration-none">{{ $computer->customer->fullName() }}</a>
                                    @if ($computer->customer->phone)
                                        <div class="small"><a href="tel:{{ $computer->customer->phone }}" class="text-secondary text-decoration-none"><i class="bi bi-telephone"></i> {{ $computer->customer->phone }}</a></div>
                                    @endif
                                @else
                                    –
                                @endif
                            </td>
                            <td>
                                {{ $computer->received_at->format('d. m. Y') }}
                                @if (! $computer->completed_at)
                                    <div class="small text-secondary">v servisu {{ $computer->daysLabel() }}</div>
                                @endif
                            </td>
                            <td>@include('computers._status')</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('computers.show', $computer) }}" class="btn btn-sm btn-outline-secondary" title="Odpri"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('computers.edit', $computer) }}" class="btn btn-sm btn-outline-secondary" title="Uredi"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Ni računalnikov, ki bi ustrezali izbiri.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $computers->links('pagination::bootstrap-5') }}
    </div>
@endsection
