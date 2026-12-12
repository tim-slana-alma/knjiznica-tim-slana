@php
    $languages = ['sl' => 'Slovenščina', 'hr' => 'Hrvaščina', 'en' => 'Angleščina', 'de' => 'Nemščina', 'it' => 'Italijanščina'];
@endphp
<div class="form-grid">
    <div class="field full">
        <label for="author_id">Avtor *</label>
        <select id="author_id" name="author_id" @error('author_id') aria-invalid="true" @enderror>
            <option value="">Izberi avtorja</option>
            @foreach($authors as $author)
                <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>{{ $author->first_name }} {{ $author->last_name }}</option>
            @endforeach
        </select>
        @error('author_id')<small class="error">{{ $message }}</small>@enderror
    </div>
    <div class="field"><label for="title">Naslov *</label><input id="title" name="title" type="text" value="{{ old('title', $book->title) }}" @error('title') aria-invalid="true" @enderror>@error('title')<small class="error">{{ $message }}</small>@enderror</div>
    <div class="field"><label for="subtitle">Podnaslov</label><input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $book->subtitle) }}" @error('subtitle') aria-invalid="true" @enderror>@error('subtitle')<small class="error">{{ $message }}</small>@enderror</div>
    <div class="field"><label for="isbn">ISBN *</label><input id="isbn" name="isbn" type="text" inputmode="numeric" placeholder="13 števk" value="{{ old('isbn', $book->isbn) }}" @error('isbn') aria-invalid="true" @enderror>@error('isbn')<small class="error">{{ $message }}</small>@enderror</div>
    <div class="field"><label for="language">Jezik *</label><select id="language" name="language" @error('language') aria-invalid="true" @enderror>@foreach($languages as $code => $language)<option value="{{ $code }}" @selected(old('language', $book->language) == $code)>{{ $language }}</option>@endforeach</select>@error('language')<small class="error">{{ $message }}</small>@enderror</div>
    <div class="field"><label for="pages">Število strani *</label><input id="pages" name="pages" type="number" value="{{ old('pages', $book->pages) }}" @error('pages') aria-invalid="true" @enderror>@error('pages')<small class="error">{{ $message }}</small>@enderror</div>
    <div class="field"><label for="copies">Število izvodov *</label><input id="copies" name="copies" type="number" value="{{ old('copies', $book->copies) }}" @error('copies') aria-invalid="true" @enderror>@error('copies')<small class="error">{{ $message }}</small>@enderror</div>
    <div class="field full"><label for="published_at">Datum izida</label><input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $book->published_at?->format('Y-m-d\TH:i')) }}" @error('published_at') aria-invalid="true" @enderror>@error('published_at')<small class="error">{{ $message }}</small>@enderror</div>
    <div class="field full"><input type="hidden" name="is_available" value="0"><label><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $book->is_available))> Na voljo za izposojo</label>@error('is_available')<small class="error">{{ $message }}</small>@enderror</div>
</div>
