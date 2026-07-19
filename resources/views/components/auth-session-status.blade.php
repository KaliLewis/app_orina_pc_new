@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-md border border-green-200 bg-green-50 p-3 text-sm font-semibold text-green-700']) }}>
        {{ $status }}
    </div>
@endif
