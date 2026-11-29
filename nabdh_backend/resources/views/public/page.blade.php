@extends('public.layout')

@section('title', $page->title_ar)

@section('content')
    {{-- Content is written by admins in the dashboard ("Pages"), same source as the apps. --}}
    <div class="card">
        {!! $page->content_ar !!}
    </div>
    @if($page->content_en)
        <div class="card en" dir="ltr">
            {!! $page->content_en !!}
        </div>
    @endif
    <p class="muted" style="text-align:center">آخر تحديث · Last updated: {{ $page->updated_at?->format('Y-m-d') }}</p>
@endsection
