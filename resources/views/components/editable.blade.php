@props(['key', 'page', 'type' => 'text', 'tag' => 'div', 'class' => null])
@php
    $value = \App\Models\PageContent::valueFor($key);
    $editing = request()->boolean('edit') && session()->has('admin_id');
@endphp
<{{ $tag }}
    {{ $attributes->merge($class ? ['class' => $class] : []) }}
    @if ($editing)
        data-editable="{{ $key }}"
        data-editable-page="{{ $page }}"
        data-editable-type="{{ $type }}"
    @endif
>@if (! is_null($value))
    @if ($type === 'richtext'){!! $value !!}@else{{ $value }}@endif
@else
    {!! $slot !!}
@endif</{{ $tag }}>
