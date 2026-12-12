@extends('layouts.app')

@section('title', 'Urejanje avtorja')

@section('content')

<h1>Urejanje avtorja</h1>

<form method="POST"
      action="{{ route('authors.update', $author) }}">

    @csrf
    @method('PUT')

    @include('authors._form')

    <div class="actions">
        <button type="submit">Shrani spremembe</button>

        <a href="{{ route('authors.show', $author) }}"
           role="button" class="secondary">
            Prekliči
        </a>
    </div>

</form>

@endsection