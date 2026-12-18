@extends('layouts.app')

@section('title', 'Uredi stranko')

@section('content')
    <h1 class="h3 mb-4"><i class="bi bi-pencil-square"></i> Uredi stranko: {{ $customer->fullName() }}</h1>

    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')
        @include('customers._form')

        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Shrani spremembe</button>
        <a href="{{ route('customers.show', $customer) }}" class="btn btn-link text-secondary">Prekliči</a>
    </form>
@endsection
