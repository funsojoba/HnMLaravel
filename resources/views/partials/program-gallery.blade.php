{{--
    Reusable per-program photo gallery.

    Usage:
        @include('partials.program-gallery', [
            'images' => $galleryImages,
            'program' => $slug,
            'editable' => request()->boolean('edit') && session()->has('admin_id'),
        ])

    Each item in $images needs 'id' and 'image_url' — works with either a
    ProgramImage model or a plain array thanks to ArrayAccess.
--}}
<div class="grid grid-3">
    @foreach ($images as $img)
        <div class="gallery-photo reveal" @if ($editable ?? false) data-gallery-card="{{ $img['id'] }}" @endif>
            @if ($editable ?? false)
                <button type="button" class="gallery-remove" data-gallery-delete="{{ $img['id'] }}" aria-label="Remove this photo">✕</button>
            @endif
            <img src="{{ $img['image_url'] }}" alt="{{ $title ?? 'Program' }} in action">
        </div>
    @endforeach
    @if ($editable ?? false)
        <button type="button" class="gallery-photo gallery-add" data-gallery-add="{{ $program }}">
            <span class="gallery-add-icon">+</span>
            <span>Add photo</span>
        </button>
    @endif
</div>
