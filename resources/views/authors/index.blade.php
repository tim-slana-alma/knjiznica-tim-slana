@extends('layouts.app')

@section('title', 'Avtorji')

@section('content')

<h1>Avtorji</h1>

<a href="{{ route('authors.create') }}" role="button">
    Nov avtor
</a>

<div class="table-container">
    <table class="striped">
        <thead>
            <tr>
                <th>Ime in priimek</th>
                <th>Letnica rojstva</th>
                <th>Število knjig</th>
                <th>Aktiven</th>
                <th>Dejanja</th>
            </tr>
        </thead>

        <tbody>
            @forelse($authors as $author)
                <tr>
                    <td>
                        <a href="{{ route('authors.show', $author) }}">
                            {{ $author->first_name }}
                            {{ $author->last_name }}
                        </a>
                    </td>

                    <td>{{ $author->birth_year ?? '–' }}</td>
                    <td>{{ $author->books_count }}</td>
                    <td>{{ $author->is_active ? 'Da' : 'Ne' }}</td>

                    <td>
                        <a href="{{ route('authors.edit', $author) }}">
                            Uredi
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Ni vpisanih avtorjev.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection