@props(['key', 'page', 'src', 'alt' => '', 'class' => null])
@php
    $value = \App\Models\PageContent::valueFor($key);
    $url = $value ?: $src;
    $editing = request()->boolean('edit') && session()->has('admin_id');
@endphp
<img
    src="{{ $url }}"
    alt="{{ $alt }}"
    {{ $attributes->merge($class ? ['class' => $class] : []) }}
    @if ($editing)
        data-editable="{{ $key }}"
        data-editable-page="{{ $page }}"
        data-editable-type="image"
    @endif
>
