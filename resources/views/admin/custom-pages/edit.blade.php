@extends('admin.layouts.app')

@section('title', 'Edit Custom SEO Page')

@section('content')
<div class="p-4 sm:p-6 max-w-7xl mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Edit Custom Page</h1>
            <p class="text-sm text-slate-500">Live URL: <a href="{{ url('/locations/' . $page->slug_url) }}" target="_blank" class="text-orange-600 font-mono hover:underline">/locations/{{ $page->slug_url }} ↗</a></p>
        </div>
    </div>

    <form action="{{ route('admin.custom-pages.update', $page) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.custom-pages._form', ['submitLabel' => 'Update Custom Page'])
    </form>
</div>
@endsection
