@extends('layouts.app')

@section('title', 'Nova knjiga')

@section('content')

<h1>Nova knjiga</h1>

<form method="POST" action="{{ route('books.store') }}">

    @csrf

    @include('books._form')

    <div class="actions">

        <button type="submit">Shrani knjigo</button>

        <a href="{{ route('books.index') }}"
           role="button" class="secondary">
            Prekliči
        </a>

    </div>

</form>

@endsection