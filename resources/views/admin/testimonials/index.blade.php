@extends('admin.layouts.app')

@section('title', 'Testimonials')
@section('page_title', 'Customer Testimonials & Reviews')

@section('content')
    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <p class="text-xs text-slate-500">Google-style verified badges aur video reviews manage karein.</p>
            <a href="{{ route('admin.testimonials.create') }}"
               class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm">
                + Add Review
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @forelse ($testimonials as $item)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs flex flex-col justify-between hover:shadow-md transition-all">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                @if ($item->avatar_url)
                                    <img src="{{ $item->avatar_url }}" class="h-10 w-10 rounded-full object-cover border border-slate-200">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-indigo-50 text-indigo-700 font-bold text-xs flex items-center justify-center">
                                        {{ strtoupper(substr($item->client_name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
                                        {{ $item->client_name }}
                                        @if ($item->is_verified)
                                            <span class="rounded-full bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700">Verified</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-500">{{ $item->designation ?? ucfirst($item->source) }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-amber-500">
                                {{ str_repeat('★', $item->rating) }}{{ str_repeat('☆', 5 - $item->rating) }}
                            </span>
                        </div>

                        <p class="mt-3.5 text-xs leading-relaxed text-slate-600 line-clamp-4">{{ $item->review }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $item->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $item->status ? 'Active' : 'Hidden' }}
                        </span>
                        <div class="space-x-2">
                            <a href="{{ route('admin.testimonials.edit', $item) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" class="inline js-confirm-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                    Abhi koi testimonial add nahi hua hai.
                </div>
            @endforelse
        </div>

        <div>{{ $testimonials->links() }}</div>
    </div>
@endsection
