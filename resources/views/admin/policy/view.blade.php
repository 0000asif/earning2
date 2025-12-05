@extends('webview.master')

@section('title')
{{ env('APP_NAME') }} - {{ $title }}
@endsection

@section('maincontent')
<div class="body-content outer-top-xs">


    <div class="container my-4">
        <div class="row">
            <div class="col-12">
                <div class="p-4" style="background-color: #fff; border: 1px solid #ddd; border-radius: 4px;">
                    <h2 class="mb-3">{{ $title }}</h2>
                    <div class="content">
                        {!! $policy->value !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb {
        padding: 5px 0;
        border-bottom: 1px solid #e9e9e9;
        background-color: #fafafa;
    }

    .content p {
        line-height: 1.8;
        color: #444;
    }
</style>
@endsection