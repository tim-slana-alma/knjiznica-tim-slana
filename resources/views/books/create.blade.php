@extends('layouts.app')
@section('title', 'Nova knjiga')
@section('content')
<header class="page-head"><div><div class="eyebrow"><a href="{{ route('books.index') }}">Knjige</a> / Nova knjiga</div><h1>Nova knjiga</h1><p>Polja, označena z *, so obvezna.</p></div></header>
<section class="panel form-panel">
    @if($errors->any())<div class="validation" role="alert">Preverite označena polja in poskusite znova.</div>@endif
    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        @include('books._form')
        <div class="actions"><button class="button primary" type="submit">Shrani knjigo</button><a class="button secondary" href="{{ route('books.index') }}">Prekliči</a></div>
    </form>
</section>
@endsection
