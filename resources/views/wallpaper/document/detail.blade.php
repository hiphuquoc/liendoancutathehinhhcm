@extends('layouts.wallpaper')
@push('cssFirstView')
    @if(env('APP_ENV')=='local')
        @vite('resources/sources/main/page-first-view.scss')
    @else
        @php
            $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFirstView = $manifest['resources/sources/main/page-first-view.scss']['file'] ?? '';
        @endphp
        @if(!empty($cssFirstView))
        <style type="text/css">{!! file_get_contents(public_path('build/' . $cssFirstView)) !!}</style>
        @endif
    @endif
@endpush
@push('headCustom')
    @include('wallpaper.schema.social', ['item' => $item, 'lowPrice' => 0, 'highPrice' => 0])
    @include('wallpaper.schema.organization')
    @include('wallpaper.schema.article', compact('item'))
    @include('wallpaper.schema.faq', ['data' => []])
@endpush
@section('content')
    @php
        $documentTitle = $itemSeo->title ?? $item->seo->title ?? 'Tài liệu';
        $urlFile = !empty($item->file_cloud) ? \App\Helpers\Image::getUrlImageCloud($item->file_cloud) : '';
        $published = $itemSeo->created_at ?? $item->created_at ?? null;
    @endphp
    <div class="articleBox distanceBetweenBox">
        <div class="pagePageBox distanceBetweenSubbox">
            @include('wallpaper.template.breadcrumb')
            <h1 class="titlePage">{{ $documentTitle }}</h1>
            @if(!empty($published))
                <p>{{ date('d/m/Y', strtotime($published)) }}</p>
            @endif
            @if(!empty($itemSeo->contents))
                @php
                    $xhtmlContent = '';
                    foreach($itemSeo->contents as $content) $xhtmlContent .= $content->content;
                @endphp
                <div class="contentBox">{!! $xhtmlContent !!}</div>
            @endif
            @if($urlFile !== '')
                <p>
                    <a href="{{ $urlFile }}" target="_blank" rel="noopener">Xem tài liệu</a>
                    ·
                    <a href="{{ $urlFile }}" target="_blank" rel="noopener">Tải tài liệu</a>
                </p>
            @endif
            <p><a href="{{ url('/tai-lieu') }}">Về kho tài liệu</a></p>
        </div>
    </div>
@endsection
