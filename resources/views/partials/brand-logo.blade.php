@php
    $href = $href ?? null;
    $class = $class ?? '';
@endphp
@if($href)
<a href="{{ $href }}" class="brand-logo-link {{ $class }}" aria-label="St. Paul University Philippines Community Development Center Foundation, Inc.">
    <img src="{{ asset('images/spup-cdc-logo.jpg') }}"
         alt="St. Paul University Philippines Community Development Center Foundation, Inc."
         class="brand-logo">
</a>
@else
<img src="{{ asset('images/spup-cdc-logo.jpg') }}"
     alt="St. Paul University Philippines Community Development Center Foundation, Inc."
     class="brand-logo {{ $class }}">
@endif
