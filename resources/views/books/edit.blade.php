@extends('layouts.app')

@section('title', 'Urejanje knjige')

@section('content')

<h1>Urejanje knjige</h1>

<form method="POST"
      action="{{ route('books.update', $book) }}">

    @csrf
    @method('PUT')

    @include('books._form')

    <div class="actions">

        <button type="submit">Shrani spremembe</button>

        <a href="{{ route('books.show', $book) }}"
           role="button" class="secondary">
            Prekliči
        </a>

    </div>

</form>

@endsection