@extends('layouts.site')

@section('title', 'Media Centre | Food Security Millers')
@section('description', 'Photos from the Manna Gold Premium roadshow and Food Security Millers media.')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <h1>Media Centre</h1>
        <p>Manna Gold Premium Roadshow</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Manna Gold Premium Roadshow</h2>
        <div class="gallery">
            <img src="{{ asset('images/media-1.jpg') }}" alt="Manna Gold Premium roadshow" width="1440" height="808" loading="lazy">
            <img src="{{ asset('images/media-2.jpg') }}" alt="Manna Gold Premium roadshow" width="1440" height="808" loading="lazy">
            <img src="{{ asset('images/media-3.jpg') }}" alt="Manna Gold Premium roadshow" width="1440" height="808" loading="lazy">
            <img src="{{ asset('images/media-4.jpg') }}" alt="Manna Gold Premium roadshow" width="1440" height="808" loading="lazy">
            <img src="{{ asset('images/media-5.jpg') }}" alt="Manna Gold Premium roadshow" width="1440" height="808" loading="lazy">
            <img src="{{ asset('images/media-6.jpg') }}" alt="Manna Gold Premium roadshow" width="808" height="1440" loading="lazy">
        </div>
    </div>
</section>
@endsection
