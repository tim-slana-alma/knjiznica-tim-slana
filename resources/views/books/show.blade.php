@extends('layouts.app')
@section('title', $book->title)
@section('content')
@php
    $languages = ['sl' => 'Slovenščina', 'hr' => 'Hrvaščina', 'en' => 'Angleščina', 'de' => 'Nemščina', 'it' => 'Italijanščina'];
@endphp
<header class="page-head">
    <div><div class="eyebrow"><a href="{{ route('books.index') }}">Knjige</a> / Podrobnosti</div><h1>{{ $book->title }}</h1>@if($book->subtitle)<p>{{ $book->subtitle }}</p>@endif</div>
    <span @class(['pill', 'good' => $book->is_available, 'bad' => !$book->is_available])>{{ $book->is_available ? 'Na voljo za izposojo' : 'Ni na voljo' }}</span>
</header>
<section class="panel">
    <h2>Podatki o knjigi</h2>
    <dl class="detail-grid">
        <div><dt>Avtor</dt><dd>@if($book->author)<a href="{{ route('authors.show', $book->author) }}">{{ $book->author?->first_name }} {{ $book->author?->last_name }}</a>@else Izbrisan avtor @endif</dd></div>
        <div><dt>ISBN</dt><dd>{{ $book->isbn }}</dd></div>
        <div><dt>Jezik</dt><dd>{{ $languages[$book->language] ?? $book->language }}</dd></div>
        <div><dt>Število strani</dt><dd>{{ $book->pages }}</dd></div>
        <div><dt>Število izvodov</dt><dd>{{ $book->copies }}</dd></div>
        <div><dt>Datum izida</dt><dd>{{ $book->published_at?->format('d.m.Y H:i') ?? '–' }}</dd></div>
    </dl>
</section>
<div class="actions">
    <a class="button primary" href="{{ route('books.edit', $book) }}">Uredi knjigo</a>
    <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Ali želiš izbrisati knjigo?')">
        @csrf
        @method('DELETE')
        <button class="button danger" type="submit">Izbriši</button>
    </form>
    <a class="button secondary" href="{{ route('books.index') }}">‹ Nazaj na knjige</a>
</div>
@endsection
