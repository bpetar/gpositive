@extends('layouts.app')

@section('content')
<div class="w3-content" style="max-width:1170px;display:block;background-attachment: fixed;background-size:cover; width:100%;background-position:fixed;">
    <header class="w3-container w3-center w3-padding-32">
        <h1 class="djek" style="font-family: 'Gloria Hallelujah', cursive; padding-bottom: 10px;">@lang('various.programs')</h1>
    </header>

    <div class="w3-row" style="text-align: center;">
        @foreach ($articles as $article)
            <div class="w3-card-4 w3-margin w3-white sizzer">
                <div class="article_image sizzer-pic" style="background:url('{{ $article->image }}') no-repeat; background-size:cover; cursor: pointer; width:100%; background-position: 0px 0px;" onclick="window.location.href='{{ route('articles.show', $article) }}'"></div>
                <div class="w3-container w3-padding-8">
                    <h3 class="article_heading"><b><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></b></h3>
                    <h5 style="font-style: italic;">{{ $article->description }}</h5>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
