@extends('layouts.app')
@section('title', 'Urejanje knjige')
@section('content')
<header class="page-head"><div><div class="eyebrow"><a href="{{ route('books.index') }}">Knjige</a> / Urejanje knjige</div><h1>Urejanje knjige</h1><p>Polja, označena z *, so obvezna.</p></div></header>
<section class="panel form-panel">
    @if($errors->any())<div class="validation" role="alert">Preverite označena polja in poskusite znova.</div>@endif
    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        @include('books._form')
        <div class="actions"><button class="button primary" type="submit">Shrani spremembe</button><a class="button secondary" href="{{ route('books.show', $book) }}">Prekliči</a></div>
    </form>
</section>
@endsection
