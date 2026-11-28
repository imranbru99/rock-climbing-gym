@extends('layouts.app')

@section('title', 'Holdridge Climbing Gym')
@section('meta_description', 'Top-rope and lead walls with belay clinics, youth teams, and route-set calendars — Boulder climbers get clear lane times and gear that is logged, not lost.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Holdridge<br>Climbing Gym</h1>
        <p>Top-rope and lead walls with belay clinics, youth teams, and route-set calendars — Boulder climbers get clear lane times and gear that is logged, not lost.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a day pass</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Holdridge offers day passes, top-rope lanes, lead climbing, belay clinics, youth teams, and gear rentals across Boulder and the Front Range foothills.</p>
        <div class="grid-3">
            @foreach([
                ['day-pass','Day Pass','Full walls with rental options.','https://images.unsplash.com/photo-1522163182402-834f871fd8bf?auto=format&fit=crop&w=1600&q=80'],
                ['belay-clinic','Belay Clinic','Skills check with staff.','https://images.unsplash.com/photo-1564769662533-4f00a87b4056?auto=format&fit=crop&w=1600&q=80'],
                ['youth-team','Youth Team','Seasonal coaching blocks.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Boulder trusts Holdridge</h2>
        <p class="lede">Setters and desk staff who publish route resets, belay quals, and rental harness counts before peak hours.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Route-set calendar</h3>
                <p>Resets are scheduled so climbers know when grades change.</p>
            </div>
            <div class="panel">
                <h3>Belay quals tracked</h3>
                <p>Clinic completions live on member records.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Day passes, gear rentals, and invoices sit in one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Holdridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Active members</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Routes live</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
