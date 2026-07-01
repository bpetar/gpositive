@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-default">
                <div class="panel-heading">@lang('various.add_article')</div>
                <div class="panel-body">
                    <form class="form-horizontal" method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
                        @csrf
                        @include('articles.partials.form')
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
