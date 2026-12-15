@extends('layouts.app')

@section('content')
    {{-- Test section to verify Header + Sticky Scroll + Tailwind Brand Colors --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-10 text-center">
            <span class="inline-block px-4 py-1.5 rounded-full bg-[#FFE9D6] text-[#A84B36] text-xs font-bold uppercase tracking-wider">
                Be A Dog Parent
            </span>
            <h1 class="mt-4 text-3xl md:text-5xl font-extrabold text-[#4A231E]">
                Amaira Pet Shop Header Ready!
            </h1>
            <p class="mt-3 text-[#6B443B] max-w-xl mx-auto text-sm md:text-base">
                Page source (Ctrl+U) check karke verify karo: Meta Title, Description, Keywords, Canonical URL, Open Graph aur PetStore JSON-LD Schema sab dynamically load ho raha hai.
            </p>
        </div>
    </section>
@endsection
