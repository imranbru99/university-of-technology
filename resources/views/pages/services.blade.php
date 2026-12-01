@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Utechlane offers Technology Admissions, Innovation Degree Tracks, Maker Skills Labs, Patent Review Desk, Technology Registrar, and Continuing Tech Education pathways across Austin, Round Rock, Cedar Park, San Marcos & Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['technology-admissions','Technology Admissions','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['innovation-degree-tracks','Innovation Degree Tracks','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['maker-skills-labs','Maker Skills Labs','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['patent-review-desk','Patent Review Desk','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['technology-registrar','Technology Registrar','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-tech-education','Continuing Tech Education','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
