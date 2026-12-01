@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ivriwell offers Veterinary Skills Diagnostic, Clinical Methods Coaching, Journal Evidence Review Block, Izatnagar Lab Studio, Graduate Veterinary Cohort, and Dean Progress Review across Bareilly, Izatnagar, Pilibhit, Moradabad & Western UP.</p>
        <div class="grid-3">
            @foreach([
                ['veterinary-skills-diagnostic','Veterinary Skills Diagnostic','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-methods-coaching','Clinical Methods Coaching','https://images.unsplash.com/photo-1552733407-5709f256b660?auto=format&fit=crop&w=1600&q=80'],
                ['journal-evidence-review-block','Journal Evidence Review Block','https://images.unsplash.com/photo-1507149837830-9e24840e49a0?auto=format&fit=crop&w=1600&q=80'],
                ['izatnagar-lab-studio','Izatnagar Lab Studio','https://images.unsplash.com/photo-1444212477525-4b20b68347b1?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-veterinary-cohort','Graduate Veterinary Cohort','https://images.unsplash.com/photo-1516734219346-0b56ec7e0c9c?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
