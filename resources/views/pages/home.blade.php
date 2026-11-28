@extends('layouts.app')

@section('title', 'Ironstride Farrier Co')
@section('meta_description', 'Mobile farrier service for Ocala horse country — trims, shoes, and therapeutic resets scheduled barn-to-barn with inventory that matches what is on the truck.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ironstride<br>Farrier Co</h1>
        <p>Mobile farrier service for Ocala horse country — trims, shoes, and therapeutic resets scheduled barn-to-barn with inventory that matches what is on the truck.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a barn visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View farrier services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ironstride provides hoof trims, performance shoeing, therapeutic resets, glue-on options, barn-day packages, and emergency resets across Marion County.</p>
        <div class="grid-3">
            @foreach([
                ['hoof-trim','Hoof Trim','Balanced trims with cycle dates that stick.','https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1600&q=80'],
                ['performance-shoe','Performance Shoeing','Sport packages with truck-ready sizes.','https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1600&q=80'],
                ['barn-day-package','Barn-Day Package','Multi-horse days with shared travel.','https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why barns call Ironstride</h2>
        <p class="lede">A Marion County farrier team that treats cycle dates, shoe inventory, and reset notes as one system — so horses are not waiting on a mystery text.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Route-aware scheduling</h3>
                <p>Barns are clustered so wait times and overtime chaos drop.</p>
            </div>
            <div class="panel">
                <h3>Cycle tracking</h3>
                <p>Trim and shoe intervals live on each horse record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run truck stock</h3>
                <p>Nails, pads, and shoes counted against open jobs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ironstride ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>52</strong> Horses on cycle</div>
                    <div class="metric"><strong>$76k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Barns on route</div>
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
