@extends('layouts.app')
@section('title', 'Podrobnosti avtorja')
@section('content')
<header class="page-head">
    <div><div class="eyebrow"><a href="{{ route('authors.index') }}">Avtorji</a> / Podrobnosti</div><h1>{{ $author->first_name }} {{ $author->last_name }}</h1><p>Profil avtorja in njegova dela.</p></div>
    <span @class(['pill', 'good' => $author->is_active, 'bad' => !$author->is_active])>{{ $author->is_active ? 'Aktiven' : 'Neaktiven' }}</span>
</header>
<section class="panel">
    <h2>Podatki o avtorju</h2>
    <dl class="detail-grid">
        <div><dt>E-pošta</dt><dd>{{ $author->email ?? '–' }}</dd></div>
        <div><dt>Letnica rojstva</dt><dd>{{ $author->birth_year ?? '–' }}</dd></div>
    </dl>
    <h2 style="margin-top: 1.3rem">Biografija</h2>
    <p class="preserve-lines">{{ $author->bio ?? 'Ni biografije.' }}</p>
</section>
<section class="panel">
    <h2>Knjige avtorja ({{ $author->books->count() }})</h2>
    <ul class="book-links">
        @forelse($author->books as $book)
            <li><a class="record-title" href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
        @empty
            <li class="muted">Avtor nima vpisanih knjig.</li>
        @endforelse
    </ul>
</section>
<div class="actions">
    <a class="button primary" href="{{ route('authors.edit', $author) }}">Uredi avtorja</a>
    <form method="POST" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Ali želiš izbrisati avtorja?')">
        @csrf
        @method('DELETE')
        <button class="button danger" type="submit">Izbriši</button>
    </form>
    <a class="button secondary" href="{{ route('authors.index') }}">‹ Nazaj na avtorje</a>
</div>
@endsection
