@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-default">
                <div class="panel-heading">@lang('various.edit'): {{ $article->title }}</div>
                <div class="panel-body">
                    <form class="form-horizontal" method="POST" action="{{ route('articles.update', $article) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('articles.partials.form', ['article' => $article])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('jscode')
    @include('articles.partials.summernote-script')
@endsection
