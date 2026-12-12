@extends('layouts.app')
@section('title', 'Nov avtor')
@section('content')
<header class="page-head"><div><div class="eyebrow"><a href="{{ route('authors.index') }}">Avtorji</a> / Nov avtor</div><h1>Nov avtor</h1><p>Polja, označena z *, so obvezna.</p></div></header>
<section class="panel form-panel">
    @if($errors->any())<div class="validation" role="alert">Preverite označena polja in poskusite znova.</div>@endif
    <form method="POST" action="{{ route('authors.store') }}">
        @csrf
        @include('authors._form')
        <div class="actions"><button class="button primary" type="submit">Shrani avtorja</button><a class="button secondary" href="{{ route('authors.index') }}">Prekliči</a></div>
    </form>
</section>
@endsection
