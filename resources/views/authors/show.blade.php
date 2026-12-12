@extends('layouts.app')

@section('title', 'Podrobnosti avtorja')

@section('content')

<h1>
    {{ $author->first_name }} {{ $author->last_name }}
</h1>

<article>
    <p>
        <strong>E-pošta:</strong>
        {{ $author->email ?? '–' }}
    </p>

    <p>
        <strong>Letnica rojstva:</strong>
        {{ $author->birth_year ?? '–' }}
    </p>

    <p>
        <strong>Aktiven:</strong>
        {{ $author->is_active ? 'Da' : 'Ne' }}
    </p>

    <p><strong>Biografija:</strong></p>

    <p class="preserve-lines">{{ $author->bio ?? 'Ni biografije.' }}</p>
</article>

<h2>Knjige avtorja</h2>

<ul>
    @forelse($author->books as $book)
        <li>
            <a href="{{ route('books.show', $book) }}">
                {{ $book->title }}
            </a>
        </li>
    @empty
        <li>Avtor nima vpisanih knjig.</li>
    @endforelse
</ul>

<div class="actions">

    <a href="{{ route('authors.edit', $author) }}" role="button">
        Uredi
    </a>

    <form method="POST"
          action="{{ route('authors.destroy', $author) }}"
          onsubmit="return confirm('Ali želiš izbrisati avtorja?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="danger">Izbriši</button>

    </form>

    <a href="{{ route('authors.index') }}"
       role="button" class="secondary">
        Nazaj
    </a>

</div>

@endsection