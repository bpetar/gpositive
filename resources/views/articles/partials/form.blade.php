<div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">
    <label for="title" class="col-md-4 control-label">Naslov</label>
    <div class="col-md-6">
        <input id="title" type="text" class="form-control" name="title" value="{{ old('title', $article?->title) }}" required>
        @if ($errors->has('title'))
            <span class="help-block"><strong>{{ $errors->first('title') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group{{ $errors->has('category') ? ' has-error' : '' }}">
    <label for="category" class="col-md-4 control-label">Kategorija</label>
    <div class="col-md-6">
        <select id="category" name="category" class="form-control" required>
            <option value="text" @selected(old('category', $article?->category) === 'text')>Tekst</option>
            <option value="program" @selected(old('category', $article?->category) === 'program')>Program</option>
        </select>
        @if ($errors->has('category'))
            <span class="help-block"><strong>{{ $errors->first('category') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">
    <label for="description" class="col-md-4 control-label">Opis</label>
    <div class="col-md-6">
        <input id="description" type="text" class="form-control" name="description" value="{{ old('description', $article?->description) }}" required>
        @if ($errors->has('description'))
            <span class="help-block"><strong>{{ $errors->first('description') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group{{ $errors->has('price') ? ' has-error' : '' }}">
    <label for="price" class="col-md-4 control-label">Cena</label>
    <div class="col-md-6">
        <input id="price" type="text" class="form-control" name="price" value="{{ old('price', $article?->price) }}">
        @if ($errors->has('price'))
            <span class="help-block"><strong>{{ $errors->first('price') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group{{ $errors->has('video') ? ' has-error' : '' }}">
    <label for="video" class="col-md-4 control-label">Video URL</label>
    <div class="col-md-6">
        <input id="video" type="text" class="form-control" name="video" value="{{ old('video', $article?->video) }}">
        @if ($errors->has('video'))
            <span class="help-block"><strong>{{ $errors->first('video') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group{{ $errors->has('image') ? ' has-error' : '' }}">
    <label for="image" class="col-md-4 control-label">Slika</label>
    <div class="col-md-6">
        <input id="image" type="file" class="form-control" name="image">
        @if ($article?->image)
            <p class="help-block">Trenutna: {{ $article->image }}</p>
        @endif
        @if ($errors->has('image'))
            <span class="help-block"><strong>{{ $errors->first('image') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group{{ $errors->has('body') ? ' has-error' : '' }}">
    <label for="technig" class="col-md-12">Sadržaj</label>
    <div class="col-md-12">
        <textarea id="technig" class="form-control" name="body" rows="10">{{ old('body', $article?->body) }}</textarea>
        @if ($errors->has('body'))
            <span class="help-block"><strong>{{ $errors->first('body') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group">
    <div class="col-md-6 col-md-offset-4">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-btn fa-shield"></i> Sačuvaj
        </button>
    </div>
</div>
