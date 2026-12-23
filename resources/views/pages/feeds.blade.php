@extends('layouts.site')

@section('title', 'Manna Mifugo Animal Feed | Food Security Millers')
@section('description', 'Manna Mifugo livestock and poultry feed from Food Security Millers in Nanyuki. Afya Bora, Mazao Tele.')

@php
$feeds = [
    [
        'id' => 'maize-germ',
        'name' => 'Maize Germ',
        'image' => 'images/maize-germ.jpeg',
        'intro' => 'Manna Mifugo Maize Germ is an energy-packed livestock feed designed to support weight gain, vitality, and overall productivity across multiple species.',
        'properties' => 'High-energy, palatable, toxin-safe, fiber-rich, easily digestible, and suitable for a wide range of livestock.',
        'benefits' => 'Promotes healthy weight gain, strengthens immunity, supports body maintenance during low-forage periods, and improves overall animal performance.',
        'why' => 'Produced from high-quality maize and fortified under strict quality control to ensure consistent nutrition, reduce wastage, and deliver reliable results for your livestock.',
        'feeding' => 'Feed according to animal size and production stage. Can be mixed with other feeds or given as a supplement to grazing. Adjust quantities for optimal body condition.',
        'suitable' => 'Cattle, goats, sheep, pigs, and poultry.',
        'uses' => 'Daily supplementation, boosting growth, supporting productivity, and improving herd resilience.',
        'pack' => 'Available in 25kg and 70kg moisture-resistant bags for convenient storage and long shelf life.',
    ],
    [
        'id' => 'dairy-meal',
        'name' => 'Dairy Meal',
        'image' => 'images/manna-mifugo-pack.jpeg',
        'intro' => 'Manna Mifugo Dairy Meal is a premium feed formulated to deliver optimal nutrition for dairy cows, promoting higher milk production, strong immunity, and overall herd health. Produced under strict hygiene and quality standards, it guarantees consistent results across all farming conditions.',
        'properties' => 'Energy-rich, protein-balanced, toxin-safe, easily digestible, supports efficient feed intake, enhances body condition, and complements grazing or roughage diets.',
        'benefits' => 'Supports sustained milk yield, strengthens immunity, improves metabolism, enhances reproductive performance, and boosts overall cow health and productivity.',
        'why' => 'Crafted from carefully selected raw materials and fortified under strict quality control. Designed to reduce wastage, improve feed conversion, and provide reliable, consistent nutrition for your dairy cows.',
        'feeding' => 'Feed according to the cow’s age, lactation stage, and production level. Can be used as a daily feed or as a supplement to pasture. Adjust quantities to maintain optimal body condition.',
        'suitable' => 'High-yielding and mid-lactation dairy cows, heifers, and dry cows.',
        'uses' => 'Daily feeding, boosting milk production, supplementing low-quality forage, and maintaining herd health.',
        'pack' => 'Available in strong, moisture-resistant 25kg and 70kg bags for easy handling and storage.',
    ],
    [
        'id' => 'bran-mix',
        'name' => 'Bran Mix',
        'image' => 'images/feed-hero.jpg',
        'intro' => 'Manna Mifugo Bran Mix is a balanced feed blend designed to support healthy growth, digestion, and steady performance in livestock.',
        'properties' => 'Fiber-rich, moderate protein, toxin-safe, mineral-enhanced, easily digestible, and versatile for mixed diets.',
        'benefits' => 'Supports digestion, promotes growth, strengthens immunity, improves feed conversion, and maintains overall livestock health.',
        'why' => 'Crafted from carefully selected ingredients, fortified for balanced nutrition, and milled under strict quality standards to deliver reliable, consistent results for your herd.',
        'feeding' => 'Feed daily as a supplement or mix with roughage. Adjust quantity according to animal size, age, and production stage.',
        'suitable' => 'Cattle, goats, sheep, pigs, and mixed livestock.',
        'uses' => 'Daily feeding, improving digestion, supplementing low-quality forage, and promoting steady growth and performance.',
        'pack' => 'Available in 25kg and 70kg bags that are moisture-resistant and easy to handle.',
    ],
    [
        'id' => 'layers-mash',
        'name' => 'Layers Mash',
        'image' => 'images/manna-mifugo-logo.png',
        'intro' => 'Manna Mifugo Layers Mash is a specially formulated feed designed to support healthy growth, strong immunity, and optimal egg production in laying poultry. Produced under strict hygiene and quality standards, it delivers consistent nutrition for productive flocks.',
        'properties' => 'Protein-rich, energy-balanced, toxin-safe, easily digestible, vitamin and mineral fortified, promotes strong bones, and enhances feed conversion efficiency.',
        'benefits' => 'Supports consistent egg production, strengthens immunity, improves calcium and nutrient absorption, promotes healthy feathering, and enhances overall bird vitality.',
        'why' => 'Made with carefully selected ingredients and fortified under strict quality control to provide dependable nutrition that boosts egg yield, supports flock health, and reduces feed wastage.',
        'feeding' => 'Feed daily according to age and flock size. Can be used as the main feed or supplemented with grains. Adjust quantities to maintain optimal egg production and bird health.',
        'suitable' => 'Laying hens and adult poultry.',
        'uses' => 'Daily feeding to maintain egg production, improve shell quality, enhance overall poultry health, and support reproductive performance.',
        'pack' => 'Available in 25kg and 70kg moisture-resistant bags for easy handling, storage, and freshness.',
    ],
    [
        'id' => 'sow-weaner',
        'name' => 'Sow and Weaner',
        'image' => 'images/sow-weaner-clear.png',
        'intro' => 'Manna Mifugo Sow and Weaner is formulated to meet the nutritional needs of young and reproductive animals, supporting growth, development, and reproductive performance.',
        'properties' => 'High-protein, energy-rich, toxin-safe, easily digestible, and fortified with essential vitamins and minerals.',
        'benefits' => 'Promotes healthy growth in young animals, supports reproductive health in sows, strengthens immunity, and improves overall performance.',
        'why' => 'Made with carefully selected raw materials and fortified under strict quality control to provide reliable nutrition specifically for sows and young animals, reducing wastage and supporting herd productivity.',
        'feeding' => 'Feed according to age, size, and reproductive stage. Can be used as a daily feed or supplement to forage.',
        'suitable' => 'Growing piglets, sows, and weaners; also suitable for young goats and sheep.',
        'uses' => 'Daily feeding, supporting growth, reproductive performance, and overall animal health.',
        'pack' => 'Available in 25kg and 70kg moisture-resistant bags for convenient storage.',
    ],
    [
        'id' => 'kienyeji',
        'name' => 'Kienyeji Mash',
        'image' => 'images/manna-mifugo-pack.jpeg',
        'intro' => 'Manna Mifugo Kienyeji Mash is a nutrient-rich feed tailored for small-scale and free-range livestock farming, supporting growth, vitality, and overall productivity.',
        'properties' => 'Nutrient-balanced, toxin-safe, easy to digest, vitamin-fortified, and adapted for traditional feeding systems.',
        'benefits' => 'Enhances growth, strengthens immunity, improves productivity, and supports energy and vitality in small-scale livestock.',
        'why' => 'Produced using high-quality raw materials and fortified under strict quality standards, ensuring reliable nutrition specifically for kienyeji and free-range livestock.',
        'feeding' => 'Feed according to animal size and stage. Can be given daily or as a supplement to grazing. Adjust for optimal growth and health.',
        'suitable' => 'Kienyeji poultry, goats, sheep, and small-scale mixed livestock.',
        'uses' => 'Daily feeding, supplementing grazing diets, supporting growth, and improving resilience in small-scale farming.',
        'pack' => 'Available in 25kg and 70kg moisture-resistant bags for convenience and freshness.',
    ],
];
@endphp

@section('content')
<section class="inner-hero">
    <img src="{{ asset('images/feed-hero.jpg') }}" alt="Manna Mifugo animal feed" width="1920" height="1072">
    <div class="wrap">
        <p class="kicker" style="color:#fec42d;">Afya Bora, Mazao Tele</p>
        <h1>Manna Mifugo</h1>
        <p>Quality livestock and poultry feed from Nanyuki, packed in 25kg and 70kg bags.</p>
    </div>
</section>

<section class="section">
    <div class="wrap feed-layout">
        <div class="feed-tabs" role="tablist" aria-label="Manna Mifugo products">
            @foreach ($feeds as $index => $feed)
                <button type="button" role="tab" data-feed-tab="{{ $feed['id'] }}" class="{{ $index === 0 ? 'is-active' : '' }}" aria-selected="{{ $index === 0 ? 'true' : 'false' }}">{{ $feed['name'] }}</button>
            @endforeach
        </div>
        <div>
            @foreach ($feeds as $index => $feed)
                <article class="feed-panel" data-feed-panel="{{ $feed['id'] }}" @if($index !== 0) hidden @endif>
                    <img src="{{ asset($feed['image']) }}" alt="{{ $feed['name'] }}" width="902" height="1280">
                    <h2>{{ $feed['name'] }}</h2>
                    <p>{{ $feed['intro'] }}</p>
                    <p class="spec"><strong>Properties</strong>{{ $feed['properties'] }}</p>
                    <p class="spec"><strong>Nutritional benefits</strong>{{ $feed['benefits'] }}</p>
                    <p class="spec"><strong>Why Manna Mifugo {{ $feed['name'] }}</strong>{{ $feed['why'] }}</p>
                    <p class="spec"><strong>Feeding guidelines</strong>{{ $feed['feeding'] }}</p>
                    <p class="spec"><strong>Suitable for</strong>{{ $feed['suitable'] }}</p>
                    <p class="spec"><strong>Uses</strong>{{ $feed['uses'] }}</p>
                    <p class="spec"><strong>Packaging</strong>{{ $feed['pack'] }}</p>
                    <div class="hero-actions">
                        <a class="btn btn-gold" href="tel:{{ $site['phone_tel'] }}">Order now</a>
                        <a class="btn btn-outline" href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer">WhatsApp us</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
