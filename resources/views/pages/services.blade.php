@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Festoon Lane offers balloon styling, tableware sets, décor rentals, helium fills, custom pull lists, and same-week pickup for Miami celebrations.</p>
        <div class="grid-3">
            @foreach([
                ['balloon-styling','Balloon Styling','https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80'],
                ['tableware-package','Tableware Package','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
                ['decor-rental','Décor Rental','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
                ['helium-fill-service','Helium Fill Service','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['custom-pull-list','Custom Pull List','https://images.unsplash.com/photo-1527529480382-f95c4cd3c3d1?auto=format&fit=crop&w=1600&q=80'],
                ['event-pickup-window','Event Pickup Window','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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
