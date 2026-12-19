@extends('admin.layouts.app')

@section('title', 'Create Custom SEO Page')

@section('content')
<div class="p-4 sm:p-6 max-w-7xl mx-auto space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Add New Custom / Location Page</h1>
        <p class="text-sm text-slate-500">Publish city-targeted SEO pages to rank higher on Google.</p>
    </div>

    <form action="{{ route('admin.custom-pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.custom-pages._form', ['submitLabel' => 'Publish Custom Page'])
    </form>
</div>
@endsection
