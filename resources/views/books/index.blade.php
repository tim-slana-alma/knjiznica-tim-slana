@extends('layouts.app')
@section('title', 'Knjige')
@section('content')
@php
    $languages = ['sl' => 'Slovenščina', 'hr' => 'Hrvaščina', 'en' => 'Angleščina', 'de' => 'Nemščina', 'it' => 'Italijanščina'];
@endphp
<header class="page-head">
    <div><div class="eyebrow">Katalog / Knjige</div><h1>Zbirka knjig</h1><p>Pregledujte, iščite in urejajte knjižnično zbirko.</p></div>
    <a class="button primary" href="{{ route('books.create') }}">+ Nova knjiga</a>
</header>
<section class="stats" aria-label="Povzetek knjig">
    <div class="stat"><small>{{ request()->filled('search') ? 'Najdenih knjig' : 'Skupaj knjig' }}</small><strong>{{ $books->total() }}</strong></div>
    <div class="stat"><small>Prikazanih na strani</small><strong>{{ $books->count() }}</strong></div>
    <div class="stat"><small>Na voljo na tej strani</small><strong>{{ $books->getCollection()->filter(fn ($book) => $book->is_available)->count() }}</strong></div>
</section>
<section class="panel" aria-label="Seznam knjig">
    <form class="toolbar" method="GET" action="{{ route('books.index') }}">
        <input type="search" name="search" aria-label="Iskanje po naslovu" placeholder="Poišči knjigo po naslovu ..." value="{{ request('search') }}">
        <button class="button primary" type="submit">Išči</button>
        @if(request()->filled('search'))<a class="button secondary" href="{{ route('books.index') }}">Počisti</a>@endif
    </form>
    <div class="table-container">
        <table class="responsive">
            <thead><tr><th scope="col">Naslov</th><th scope="col">Avtor</th><th scope="col">Jezik</th><th scope="col">Strani</th><th scope="col">Izvodi</th><th scope="col">Status</th><th scope="col">Dejanja</th></tr></thead>
            <tbody>
            @forelse($books as $book)
                <tr>
                    <td data-label="Naslov"><div><a class="record-title" href="{{ route('books.show', $book) }}">{{ $book->title }}</a>@if($book->subtitle)<small class="record-subtitle">{{ $book->subtitle }}</small>@endif</div></td>
                    <td data-label="Avtor">@if($book->author){{ $book->author?->first_name }} {{ $book->author?->last_name }}@else Izbrisan avtor @endif</td>
                    <td data-label="Jezik">{{ $languages[$book->language] ?? $book->language }}</td>
                    <td data-label="Strani">{{ $book->pages }}</td>
                    <td data-label="Izvodi">{{ $book->copies }}</td>
                    <td data-label="Status"><span @class(['pill', 'good' => $book->is_available, 'bad' => !$book->is_available])>{{ $book->is_available ? 'Na voljo' : 'Ni na voljo' }}</span></td>
                    <td data-label="Dejanja"><a class="button secondary" href="{{ route('books.edit', $book) }}">Uredi</a></td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty"><strong>Ni najdenih knjig.</strong>@if(request()->filled('search'))Poskusite z drugim iskalnim izrazom.@else Dodajte prvo knjigo v katalog. @endif</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination" aria-label="Paginacija">
        <small class="muted">@if($books->count())Prikaz {{ $books->firstItem() }}–{{ $books->lastItem() }} od {{ $books->total() }}@else Ni rezultatov @endif</small>
        <div class="actions">
            @if($books->previousPageUrl())<a class="button secondary" href="{{ $books->previousPageUrl() }}">‹ Prejšnja</a>@else<button class="button secondary" disabled>‹ Prejšnja</button>@endif
            <small class="muted">Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</small>
            @if($books->nextPageUrl())<a class="button secondary" href="{{ $books->nextPageUrl() }}">Naslednja ›</a>@else<button class="button secondary" disabled>Naslednja ›</button>@endif
        </div>
    </div>
</section>
@endsection
