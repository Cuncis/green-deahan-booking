@props(['judul', 'sub'])

{{-- Heading of an auth card (Duralux minimal): big title, small bold subtitle, short muted note. --}}
<h1 class="mb-6 text-xl font-extrabold text-ink">{{ $judul }}</h1>
<h2 class="mb-1.5 text-[13px] font-bold text-ink">{{ $sub }}</h2>
@if (trim($slot) !== '')
    <p class="text-xs font-medium leading-relaxed text-ink-soft">{{ $slot }}</p>
@endif
