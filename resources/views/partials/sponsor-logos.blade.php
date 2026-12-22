{{--
    Reusable sponsor/partner logo grid.

    Usage:
        @include('partials.sponsor-logos', [
            'sponsors' => $sponsors,
            'editable' => request()->boolean('edit') && session()->has('admin_id'),
        ])

    Each item in $sponsors needs 'id', 'name' and 'image_url' — works with
    either a SponsorLogo model or a plain array thanks to ArrayAccess.
--}}
<div class="sponsors reveal">
    @foreach ($sponsors as $s)
        <div class="sponsor-logo" @if ($editable ?? false) data-sponsor-card="{{ $s['id'] }}" @endif>
            @if ($editable ?? false)
                <button type="button" class="sponsor-remove" data-sponsor-delete="{{ $s['id'] }}" aria-label="Remove this logo">✕</button>
            @endif
            <img src="{{ $s['image_url'] }}" alt="{{ $s['name'] }} logo" loading="lazy">
        </div>
    @endforeach
    @if ($editable ?? false)
        <button type="button" class="sponsor-logo sponsor-add" data-sponsor-add="1">
            <span class="sponsor-add-icon">+</span>
            <span>Add logo</span>
        </button>
    @endif
</div>
