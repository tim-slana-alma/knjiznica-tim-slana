@extends('layouts.app')
@section('title', 'Avtorji')
@section('content')
<header class="page-head"><div><div class="eyebrow">Katalog / Avtorji</div><h1>Avtorji</h1><p>Pregled avtorjev in njihovih del.</p></div><a class="button primary" href="{{ route('authors.create') }}">+ Nov avtor</a></header>
<section class="stats" aria-label="Povzetek avtorjev">
    <div class="stat"><small>Skupaj avtorjev</small><strong>{{ $authors->count() }}</strong></div>
    <div class="stat"><small>Aktivnih avtorjev</small><strong>{{ $authors->filter(fn ($author) => $author->is_active)->count() }}</strong></div>
    <div class="stat"><small>Knjige teh avtorjev</small><strong>{{ $authors->sum('books_count') }}</strong></div>
</section>
<section class="panel" aria-label="Seznam avtorjev">
    <div class="table-container"><table class="responsive">
        <thead><tr><th scope="col">Ime in priimek</th><th scope="col">Letnica rojstva</th><th scope="col">Število knjig</th><th scope="col">Status</th><th scope="col">Dejanja</th></tr></thead>
        <tbody>
        @forelse($authors as $author)
            <tr>
                <td data-label="Avtor"><a class="record-title" href="{{ route('authors.show', $author) }}">{{ $author->first_name }} {{ $author->last_name }}</a></td>
                <td data-label="Letnica rojstva">{{ $author->birth_year ?? '–' }}</td>
                <td data-label="Število knjig">{{ $author->books_count }}</td>
                <td data-label="Status"><span @class(['pill', 'good' => $author->is_active, 'bad' => !$author->is_active])>{{ $author->is_active ? 'Aktiven' : 'Neaktiven' }}</span></td>
                <td data-label="Dejanja"><a class="button secondary" href="{{ route('authors.edit', $author) }}">Uredi</a></td>
            </tr>
        @empty
            <tr><td colspan="5"><div class="empty"><strong>Ni vpisanih avtorjev.</strong>Dodajte prvega avtorja.</div></td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
