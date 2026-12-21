@props(['key', 'page', 'href' => '#', 'class' => null])
@php
    $value = \App\Models\PageContent::valueFor($key);
    $url = $value ?: $href;
    $editing = request()->boolean('edit') && session()->has('admin_id');
@endphp
<a
    href="{{ $url }}"
    {{ $attributes->merge($class ? ['class' => $class] : []) }}
    @if ($editing)
        data-editable="{{ $key }}"
        data-editable-page="{{ $page }}"
        data-editable-type="link"
    @endif
>{{ $slot }}</a>
