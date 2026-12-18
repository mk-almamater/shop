@extends('layouts.app')

@section('title', 'Stranke')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-people"></i> Stranke</h1>
        <a href="{{ route('customers.create') }}" class="btn btn-brand">
            <i class="bi bi-person-plus"></i> Nova stranka
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('customers.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" class="form-control"
                           placeholder="Ime, podjetje, telefon ali e-pošta" value="{{ request('search') }}">
                </div>
                <button class="btn btn-outline-secondary">Išči</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Stranka</th>
                        <th>Telefon</th>
                        <th>E-pošta</th>
                        <th>Računalniki</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('customers.show', $customer) }}" class="fw-semibold text-decoration-none">
                                    <i class="bi {{ $customer->isCompany() ? 'bi-building' : 'bi-person-circle' }} text-secondary"></i> {{ $customer->fullName() }}
                                </a>
                                @if ($customer->isCompany() && $customer->contactName())
                                    <div class="small text-secondary">{{ $customer->contactName() }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($customer->phone)
                                    <a href="tel:{{ $customer->phone }}" class="text-decoration-none">{{ $customer->phone }}</a>
                                @else
                                    –
                                @endif
                            </td>
                            <td>{{ $customer->email ?? '–' }}</td>
                            <td><span class="badge text-bg-light border"><i class="bi bi-laptop"></i> {{ $customer->computers_count }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('computers.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-outline-brand" title="Sprejmi računalnik"><i class="bi bi-plus-lg"></i></a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary" title="Uredi"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">
                                <i class="bi bi-people fs-1 d-block mb-2"></i>
                                Ni strank, ki bi ustrezale iskanju.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $customers->links('pagination::bootstrap-5') }}
    </div>
@endsection
