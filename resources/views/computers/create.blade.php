@extends('layouts.app')

@section('title', 'Sprejem računalnika')

@section('content')
    <h1 class="h3 mb-4"><i class="bi bi-box-arrow-in-down"></i> Sprejem računalnika</h1>

    <form action="{{ route('computers.store') }}" method="POST">
        @csrf
        @include('computers._form')

        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Shrani</button>
        <a href="{{ route('computers.index') }}" class="btn btn-link text-secondary">Prekliči</a>
    </form>
@endsection
