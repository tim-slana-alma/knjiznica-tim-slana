@extends('layouts.app')
@section('title', 'Urejanje avtorja')
@section('content')
<header class="page-head"><div><div class="eyebrow"><a href="{{ route('authors.index') }}">Avtorji</a> / Urejanje avtorja</div><h1>Urejanje avtorja</h1><p>Polja, označena z *, so obvezna.</p></div></header>
<section class="panel form-panel">
    @if($errors->any())<div class="validation" role="alert">Preverite označena polja in poskusite znova.</div>@endif
    <form method="POST" action="{{ route('authors.update', $author) }}">
        @csrf
        @method('PUT')
        @include('authors._form')
        <div class="actions"><button class="button primary" type="submit">Shrani spremembe</button><a class="button secondary" href="{{ route('authors.show', $author) }}">Prekliči</a></div>
    </form>
</section>
@endsection
