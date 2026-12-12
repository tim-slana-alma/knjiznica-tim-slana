<label for="first_name">Ime</label>

<input type="text"
       id="first_name"
       name="first_name"
       value="{{ old('first_name', $author->first_name) }}">

@error('first_name')
    <small class="error">{{ $message }}</small>
@enderror


<label for="last_name">Priimek</label>

<input type="text"
       id="last_name"
       name="last_name"
       value="{{ old('last_name', $author->last_name) }}">

@error('last_name')
    <small class="error">{{ $message }}</small>
@enderror


<label for="email">E-pošta</label>

<input type="email"
       id="email"
       name="email"
       value="{{ old('email', $author->email) }}">

@error('email')
    <small class="error">{{ $message }}</small>
@enderror


<label for="birth_year">Letnica rojstva</label>

<input type="number"
       id="birth_year"
       name="birth_year"
       value="{{ old('birth_year', $author->birth_year) }}">

@error('birth_year')
    <small class="error">{{ $message }}</small>
@enderror


<label for="bio">Biografija</label>

<textarea id="bio" name="bio" rows="5">{{ old('bio', $author->bio) }}</textarea>

@error('bio')
    <small class="error">{{ $message }}</small>
@enderror


<input type="hidden" name="is_active" value="0">

<label>
    <input type="checkbox"
           name="is_active"
           value="1"
           @checked(old('is_active', $author->is_active))>

    Aktiven avtor
</label>

@error('is_active')
    <small class="error">{{ $message }}</small>
@enderror