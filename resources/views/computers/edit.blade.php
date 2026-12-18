@extends('layouts.app')

@section('title', 'Uredi ' . $computer->number())

@section('content')
    <h1 class="h3 mb-4"><i class="bi bi-pencil-square"></i> Uredi nalog {{ $computer->number() }}</h1>

    <form action="{{ route('computers.update', $computer) }}" method="POST">
        @csrf
        @method('PUT')
        @include('computers._form')

        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Shrani spremembe</button>
        <a href="{{ route('computers.show', $computer) }}" class="btn btn-link text-secondary">Prekliči</a>
    </form>

    <h2 class="h5 mt-5 mb-3"><i class="bi bi-wrench"></i> Dodatna popravila</h2>
    @include('computers._extras')
@endsection
