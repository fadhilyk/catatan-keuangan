@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-income']) }}>
        {{ $status }}
    </div>
@endif
