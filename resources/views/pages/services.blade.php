@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Holdridge offers day passes, top-rope lanes, lead climbing, belay clinics, youth teams, and gear rentals across Boulder and the Front Range foothills.</p>
        <div class="grid-3">
            @foreach([
                ['day-pass','Day Pass','https://images.unsplash.com/photo-1522163182402-834f871fd8bf?auto=format&fit=crop&w=1600&q=80'],
                ['top-rope-session','Top-Rope Session','https://images.unsplash.com/photo-1564769662533-4f00a87b4056?auto=format&fit=crop&w=1600&q=80'],
                ['lead-climbing','Lead Climbing','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['belay-clinic','Belay Clinic','https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=1600&q=80'],
                ['youth-team','Youth Team','https://images.unsplash.com/photo-1483721310020-03333e577078?auto=format&fit=crop&w=1600&q=80'],
                ['gear-rental','Gear Rental','https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1600&q=80'],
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
