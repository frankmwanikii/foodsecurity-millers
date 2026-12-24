@extends('layouts.site')

@section('title', 'Media Centre | Food Security Millers')
@section('description', 'Photos from the Manna Gold Premium roadshow and Food Security Millers media.')

@section('content')
<section class="about-hero media-hero">
    <div class="about-hero-copy">
        <h1>Media Centre</h1>
        <p>Manna Gold Premium Roadshow</p>
    </div>
    <img src="{{ asset('images/media-1.jpg') }}" alt="People holding Manna maize meal bags beside the roadshow truck" width="1440" height="808" fetchpriority="high">
</section>

<section class="section media-gallery-section">
    <div class="wrap">
        @if ($galleryMissing)
            <h2>Gallery not found</h2>
            <p class="gallery-empty">That gallery is not in the media centre.</p>
            <p><a class="gallery-back" href="{{ route('media') }}">View the photos</a></p>
        @else
            @if ($photos->isEmpty())
                <p class="gallery-empty">
                    @if ($search !== '')
                        No photos match that search.
                    @else
                        There are no photos in this gallery yet.
                    @endif
                </p>
            @else
                <div class="media-gallery gallery-board gallery-mosaic">
                    @foreach ($galleryItems as $photo)
                        @php
                            $onDesktopPage = $loop->index >= $photos->firstItem() - 1 && $loop->index < $photos->lastItem();
                            $desktopPageCount = $photos->lastItem() - $photos->firstItem() + 1;
                            $spansDesktop = $onDesktopPage && ($loop->index === $photos->firstItem() - 1 || ($desktopPageCount === 7 && $loop->index === $photos->firstItem() + 5));
                        @endphp
                        <a class="media-gallery-item gallery-tile{{ $spansDesktop ? ' gallery-tile-span' : '' }}" href="{{ asset($photo['src']) }}" data-gallery-open data-gallery-index="{{ $loop->index }}" aria-label="{{ $photo['alt'] }}" @if (! $onDesktopPage) hidden @endif>
                            <img src="{{ asset($photo['src']) }}" alt="{{ $photo['alt'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" loading="lazy">
                        </a>
                    @endforeach
                </div>

                @if ($photos->hasPages())
                    <nav class="gallery-pages" aria-label="Gallery pages">
                        @if ($photos->onFirstPage())
                            <span class="gallery-page-arrow" aria-disabled="true" aria-label="Previous page">
                                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                    <path d="M15 5 8 12l7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        @else
                            <a class="gallery-page-arrow" href="{{ $photos->previousPageUrl() }}" aria-label="Previous page">
                                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                    <path d="M15 5 8 12l7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @endif
                        <ol class="gallery-page-list">
                            @for ($pageNumber = 1; $pageNumber <= $photos->lastPage(); $pageNumber++)
                                <li>
                                    @if ($pageNumber === $photos->currentPage())
                                        <span aria-current="page">{{ $pageNumber }}</span>
                                    @else
                                        <a href="{{ $photos->url($pageNumber) }}">{{ $pageNumber }}</a>
                                    @endif
                                </li>
                            @endfor
                        </ol>
                        @if ($photos->hasMorePages())
                            <a class="gallery-page-arrow" href="{{ $photos->nextPageUrl() }}" aria-label="Next page">
                                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                    <path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @else
                            <span class="gallery-page-arrow" aria-disabled="true" aria-label="Next page">
                                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                    <path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        @endif
                    </nav>
                @endif
            @endif

            <dialog class="lightbox" data-lightbox aria-label="Roadshow photo">
                <div class="lightbox-bar">
                    <button class="lightbox-close" type="button" data-lightbox-close>Close</button>
                </div>
                <div class="lightbox-stage">
                    <button class="lightbox-nav lightbox-prev" type="button" data-lightbox-prev aria-label="Previous photo">
                        <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                            <path d="M15 5 8 12l7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <img data-lightbox-image alt="" width="1440" height="808">
                    <button class="lightbox-nav lightbox-next" type="button" data-lightbox-next aria-label="Next photo">
                        <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                            <path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                <div class="lightbox-controls">
                    <p data-lightbox-count></p>
                </div>
            </dialog>

            <script type="application/json" id="gallery-photos">@json($galleryPhotos)</script>
        @endif
    </div>
</section>
@endsection
