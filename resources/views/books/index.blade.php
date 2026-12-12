@extends('layouts.app')

@section('title', 'Knjige')

@section('content')

<h1>Knjige</h1>

<a href="{{ route('books.create') }}" role="button">
    Nova knjiga
</a>

<form method="GET" action="{{ route('books.index') }}">

    <fieldset role="group">

        <input type="search"
               name="search"
               aria-label="Iskanje po naslovu"
               placeholder="Iskanje po naslovu..."
               value="{{ request('search') }}">

        <button type="submit">Išči</button>

    </fieldset>

    @if(request()->filled('search'))
        <a href="{{ route('books.index') }}">
            Počisti iskanje
        </a>
    @endif

</form>

@php
    $languages = [
        'sl' => 'Slovenščina',
        'hr' => 'Hrvaščina',
        'en' => 'Angleščina',
        'de' => 'Nemščina',
        'it' => 'Italijanščina',
    ];
@endphp

<div class="table-container">
    <table class="striped">

        <thead>
            <tr>
                <th>Naslov</th>
                <th>Avtor</th>
                <th>Jezik</th>
                <th>Strani</th>
                <th>Izvodi</th>
                <th>Na voljo</th>
                <th>Dejanja</th>
            </tr>
        </thead>

        <tbody>

            @forelse($books as $book)

                <tr>

                    <td>
                        <a href="{{ route('books.show', $book) }}">
                            {{ $book->title }}
                        </a>
                    </td>

                    <td>
                        @if($book->author)
                            {{ $book->author?->first_name }}
                            {{ $book->author?->last_name }}
                        @else
                            Izbrisan avtor
                        @endif
                    </td>

                    <td>
                        {{ $languages[$book->language] ?? $book->language }}
                    </td>

                    <td>{{ $book->pages }}</td>

                    <td>{{ $book->copies }}</td>

                    <td>
                        {{ $book->is_available ? 'Da' : 'Ne' }}
                    </td>

                    <td>
                        <a href="{{ route('books.edit', $book) }}">
                            Uredi
                        </a>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7">Ni najdenih knjig.</td>
                </tr>

            @endforelse

        </tbody>

    </table>
</div>

<nav aria-label="Paginacija">

    <ul>
        <li>
            @if($books->previousPageUrl())
                <a href="{{ $books->previousPageUrl() }}"
                   role="button" class="secondary">
                    Prejšnja
                </a>
            @else
                <button class="secondary" disabled>
                    Prejšnja
                </button>
            @endif
        </li>
    </ul>

    <ul>
        <li>
            Stran {{ $books->currentPage() }}
            od {{ $books->lastPage() }}
        </li>
    </ul>

    <ul>
        <li>
            @if($books->nextPageUrl())
                <a href="{{ $books->nextPageUrl() }}"
                   role="button" class="secondary">
                    Naslednja
                </a>
            @else
                <button class="secondary" disabled>
                    Naslednja
                </button>
            @endif
        </li>
    </ul>

</nav>

<p>
    Skupno število knjig: {{ $books->total() }}
</p>

@endsection