@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Amityridge offers Sector 125 Skills Diagnostic, Business Research Coaching, Market Survey Review Block, Amity Quad Lab Studio, Graduate NCR Cohort, and Dean Progress Review across Noida, Greater Noida, Ghaziabad, Delhi NCR & Western UP.</p>
        <div class="grid-3">
            @foreach([
                ['sector-125-skills-diagnostic','Sector 125 Skills Diagnostic','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['business-research-coaching','Business Research Coaching','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['market-survey-review-block','Market Survey Review Block','https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['amity-quad-lab-studio','Amity Quad Lab Studio','https://images.unsplash.com/photo-1528164343709-0636f72af76f?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-ncr-cohort','Graduate NCR Cohort','https://images.unsplash.com/photo-1518611012118-a696a353e566?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
