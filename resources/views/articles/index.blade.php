@extends('layouts.app')

@section('content')
<div class="w3-content" style="max-width:1400px;display:block;background-attachment: fixed;background-size:cover; width:100%;background-position:fixed;">
    <div class="w3-row">
        <p style="text-align: center;">
            <b><a href="{{ route('articles.create') }}">[@lang('various.add_article')]</a></b>
        </p>

        @forelse ($articles as $article)
            <div class="w3-col l4 m6 s12">
                <div class="w3-card-4 w3-margin w3-white">
                    @if ($article->image)
                        <a href="{{ route('articles.show', $article) }}">
                            <div class="article_image" style="background:url('{{ $article->image }}') no-repeat;display:block;margin-left:auto;margin-right:auto;background-size:cover; width:100%; background-position: 0px -50px; height:170px;"></div>
                        </a>
                    @endif
                    <div class="w3-container w3-padding-8">
                        <h3 class="article_heading"><b><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></b></h3>
                        <p>
                            {{ $article->author->name }}
                            <span class="w3-opacity" style="float:right;padding-right:25px;">{{ $article->updated_at->format('d M Y') }}</span>
                        </p>
                        <h5 style="font-style: italic;">{{ $article->description }}</h5>
                        <p><span class="w3-tag w3-light-grey">{{ $article->category }}</span></p>
                    </div>
                    <div style="text-align: center; margin-bottom: 10px;">
                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-primary">@lang('various.edit')</a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Obrisati članak?')">@lang('various.delete')</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="w3-card-4 w3-margin w3-white">
                <div class="w3-container w3-padding-8">
                    <h3><b>@lang('various.no_articles')</b></h3>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
