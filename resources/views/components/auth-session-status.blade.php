@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-[5px] bg-green-pale px-3 py-2 font-medium text-sm text-green']) }}>
        {{ $status }}
    </div>
@endif
