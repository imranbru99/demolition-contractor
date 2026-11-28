@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Breakline handles selective interior strip-outs, structural demolition, concrete breaking, debris haul-off, site clearing, and salvage coordination across the Phoenix Valley.</p>
        <div class="grid-3">
            @foreach([
                ['interior-strip-out','Interior Strip-Out','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['structural-demolition','Structural Demolition','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['concrete-breaking','Concrete Breaking','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
                ['debris-haul-off','Debris Haul-Off','https://images.unsplash.com/photo-1589939705384-b54122f87436?auto=format&fit=crop&w=1600&q=80'],
                ['site-clearing','Site Clearing','https://images.unsplash.com/photo-1590642916589-592b180ae252?auto=format&fit=crop&w=1600&q=80'],
                ['salvage-coordination','Salvage Coordination','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80'],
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
