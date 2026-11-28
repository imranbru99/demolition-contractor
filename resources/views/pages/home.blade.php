@extends('layouts.app')

@section('title', 'Breakline Demolition')
@section('meta_description', 'Phoenix demolition crews who plan dust, haul routes, and soft-strip sequences before the first hammer swings — selective interiors to structural teardown with materials tracked in the ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Breakline<br>Demolition</h1>
        <p>Phoenix demolition crews who plan dust, haul routes, and soft-strip sequences before the first hammer swings — selective interiors to structural teardown with materials tracked in the ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a demo estimate</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View demolition services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Breakline handles selective interior strip-outs, structural demolition, concrete breaking, debris haul-off, site clearing, and salvage coordination across the Phoenix Valley.</p>
        <div class="grid-3">
            @foreach([
                ['interior-strip-out','Interior Strip-Out','Selective soft demo with salvage pulls.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['structural-demolition','Structural Demolition','Sequenced teardown with documented fall zones.','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['concrete-breaking','Concrete Breaking','Slab and footing removal with haul tickets.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Valley GCs call Breakline</h2>
        <p class="lede">Demo teams who treat utilities, dust, and debris tickets as one documented system — not a surprise dumpster day.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sequence-first strip-outs</h3>
                <p>Soft demo and salvage pulls happen before hard break so finishes and fixtures leave clean.</p>
            </div>
            <div class="panel">
                <h3>Dust & haul logged</h3>
                <p>Containment notes and load tickets sit on the job card for owners and inspectors.</p>
            </div>
            <div class="panel">
                <h3>ERP-run mobilizations</h3>
                <p>Equipment, dumpsters, and crew days share one timeline from quote to paid.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Breakline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Active tear-downs</div>
                    <div class="metric"><strong>$412k</strong> Demo pipeline</div>
                    <div class="metric"><strong>6</strong> Crews out</div>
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
