@extends('layouts.app')

@section('title', 'Nov avtor')

@section('content')

<h1>Nov avtor</h1>

<form method="POST" action="{{ route('authors.store') }}">

    @csrf

    @include('authors._form')

    <div class="actions">
        <button type="submit">Shrani</button>

        <a href="{{ route('authors.index') }}"
           role="button" class="secondary">
            Prekliči
        </a>
    </div>

</form>

@endsection