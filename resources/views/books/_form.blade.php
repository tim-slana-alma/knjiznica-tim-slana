<label for="author_id">Avtor</label>

<select id="author_id" name="author_id">

    <option value="">Izberi avtorja</option>

    @foreach($authors as $author)
        <option value="{{ $author->id }}"
            @selected(old('author_id', $book->author_id) == $author->id)>

            {{ $author->first_name }} {{ $author->last_name }}

        </option>
    @endforeach

</select>

@error('author_id')
    <small class="error">{{ $message }}</small>
@enderror


<label for="title">Naslov</label>

<input type="text"
       id="title"
       name="title"
       value="{{ old('title', $book->title) }}">

@error('title')
    <small class="error">{{ $message }}</small>
@enderror


<label for="subtitle">Podnaslov</label>

<input type="text"
       id="subtitle"
       name="subtitle"
       value="{{ old('subtitle', $book->subtitle) }}">

@error('subtitle')
    <small class="error">{{ $message }}</small>
@enderror


<label for="isbn">ISBN</label>

<input type="text"
       id="isbn"
       name="isbn"
       value="{{ old('isbn', $book->isbn) }}">

@error('isbn')
    <small class="error">{{ $message }}</small>
@enderror


<label for="language">Jezik</label>

<select id="language" name="language">

    <option value="sl"
        @selected(old('language', $book->language) == 'sl')>
        Slovenščina
    </option>

    <option value="hr"
        @selected(old('language', $book->language) == 'hr')>
        Hrvaščina
    </option>

    <option value="en"
        @selected(old('language', $book->language) == 'en')>
        Angleščina
    </option>

    <option value="de"
        @selected(old('language', $book->language) == 'de')>
        Nemščina
    </option>

    <option value="it"
        @selected(old('language', $book->language) == 'it')>
        Italijanščina
    </option>

</select>

@error('language')
    <small class="error">{{ $message }}</small>
@enderror


<label for="pages">Število strani</label>

<input type="number"
       id="pages"
       name="pages"
       value="{{ old('pages', $book->pages) }}">

@error('pages')
    <small class="error">{{ $message }}</small>
@enderror


<label for="copies">Število izvodov</label>

<input type="number"
       id="copies"
       name="copies"
       value="{{ old('copies', $book->copies) }}">

@error('copies')
    <small class="error">{{ $message }}</small>
@enderror


<label for="published_at">Datum izida</label>

<input type="datetime-local"
       id="published_at"
       name="published_at"
       value="{{ old('published_at', $book->published_at?->format('Y-m-d\TH:i')) }}">

@error('published_at')
    <small class="error">{{ $message }}</small>
@enderror


<input type="hidden" name="is_available" value="0">

<label>
    <input type="checkbox"
           name="is_available"
           value="1"
           @checked(old('is_available', $book->is_available))>

    Na voljo za izposojo
</label>

@error('is_available')
    <small class="error">{{ $message }}</small>
@enderror