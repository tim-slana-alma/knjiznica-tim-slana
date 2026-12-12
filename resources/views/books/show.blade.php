@extends('layouts.app')

@section('title', $book->title)

@section('content')

<h1>{{ $book->title }}</h1>

@if($book->subtitle)
    <h2>{{ $book->subtitle }}</h2>
@endif

@php
    $languages = [
        'sl' => 'Slovenščina',
        'hr' => 'Hrvaščina',
        'en' => 'Angleščina',
        'de' => 'Nemščina',
        'it' => 'Italijanščina',
    ];
@endphp

<article>

    <p>
        <strong>Avtor:</strong>

        @if($book->author)
            <a href="{{ route('authors.show', $book->author) }}">
                {{ $book->author?->first_name }}
                {{ $book->author?->last_name }}
            </a>
        @else
            Izbrisan avtor
        @endif
    </p>

    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>

    <p>
        <strong>Jezik:</strong>
        {{ $languages[$book->language] ?? $book->language }}
    </p>

    <p><strong>Število strani:</strong> {{ $book->pages }}</p>

    <p><strong>Število izvodov:</strong> {{ $book->copies }}</p>

    <p>
        <strong>Na voljo za izposojo:</strong>
        {{ $book->is_available ? 'Da' : 'Ne' }}
    </p>

    <p>
        <strong>Datum izida:</strong>
        {{ $book->published_at?->format('d.m.Y H:i') ?? '–' }}
    </p>

</article>

<div class="actions">

    <a href="{{ route('books.edit', $book) }}" role="button">
        Uredi
    </a>

    <form method="POST"
          action="{{ route('books.destroy', $book) }}"
          onsubmit="return confirm('Ali želiš izbrisati knjigo?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="danger">Izbriši</button>

    </form>

    <a href="{{ route('books.index') }}"
       role="button" class="secondary">
        Nazaj
    </a>

</div>

@endsection