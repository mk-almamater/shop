@extends('layouts.app')

@section('title', 'Nova stranka')

@section('content')
    <h1 class="h3 mb-4"><i class="bi bi-person-plus"></i> Nova stranka</h1>

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf
        @include('customers._form')

        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Shrani</button>
        <a href="{{ route('customers.index') }}" class="btn btn-link text-secondary">Prekliči</a>
    </form>
@endsection
