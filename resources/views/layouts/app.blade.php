<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Knjižnica')</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">

    <style>
        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .error {
            color: #d32f2f;
        }

        .success {
            padding: 15px;
            border: 1px solid #388e3c;
            border-radius: 6px;
            color: #388e3c;
        }

        .danger {
            background-color: #b71c1c;
            border-color: #b71c1c;
            color: white;
        }

        .table-container {
            overflow-x: auto;
        }

        .preserve-lines {
            white-space: pre-wrap;
        }
    </style>
</head>
<body>

    <header class="container">
        <nav>
            <ul>
                <li><strong>Knjižnica</strong></li>
            </ul>

            <ul>
                <li>
                    <a href="{{ route('books.index') }}">Knjige</a>
                </li>
                <li>
                    <a href="{{ route('authors.index') }}">Avtorji</a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container">

        @if(session('success'))
            <p class="success" role="status">
                {{ session('success') }}
            </p>
        @endif

        @yield('content')

    </main>

    <footer class="container">
        <hr>
        <small>Knjižnica – Spletne tehnologije</small>
    </footer>

</body>
</html>