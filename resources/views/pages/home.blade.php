@extends('layouts.app')

@section('title', 'Courtspan Palace Match')
@section('meta_description', 'Newport palace stays with court boards, wing windows, and butler holds on one chart - not a mansion brochure that loses the next ocean-wing suite.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Courtspan<br>Palace Match</h1>
        <p>Newport palace stays with court boards, wing windows, and butler holds on one chart - not a mansion brochure that loses the next ocean-wing suite.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Match a palace stay</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse court services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Courtspan provides intake briefs, court-match desks, palace itinerary stacks, wing lodging logistics, butler packet routing, and stay-week support across Newport palace stay corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Palaces and courts first.','https://images.unsplash.com/photo-1548686304-89d188a8000c?auto=format&fit=crop&w=1600&q=80'],
                ['court-match-desk','Court Match Desk','Court notes before deposits.','https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=1600&q=80'],
                ['palace-itinerary','Palace Itinerary','Days through last checkout close.','https://images.unsplash.com/photo-1542744171-b091642fac0d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Newport travelers choose Courtspan</h2>
        <p class="lede">A palace stay desk that treats intake briefs, court desks, and wing logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Court boards that stick</h3>
                <p>Wing notes and butler windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Wing windows that do not drift</h3>
                <p>Travel holds sit beside palace maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run palace ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Courtspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>15</strong> Palace stays in pipeline</div>
                    <div class="metric"><strong>$1.1M</strong> Booking pipeline</div>
                    <div class="metric"><strong>9</strong> Open intake slots</div>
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
