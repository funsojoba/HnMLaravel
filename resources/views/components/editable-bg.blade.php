@props(['key', 'page', 'src', 'tag' => 'section', 'class' => null, 'gradient' => 'var(--grad-hero)'])
@php
    $value = \App\Models\PageContent::valueFor($key);
    $url = $value ?: $src;
    $editing = request()->boolean('edit') && session()->has('admin_id');
@endphp
<{{ $tag }}
    {{ $attributes->merge($class ? ['class' => $class] : []) }}
    style="background: {{ $gradient }}, url('{{ $url }}') center/cover no-repeat;"
    @if ($editing)
        data-editable="{{ $key }}"
        data-editable-page="{{ $page }}"
        data-editable-type="image"
        data-editable-bg="1"
        data-editable-gradient="{{ $gradient }}"
    @endif
>{{ $slot }}</{{ $tag }}>
