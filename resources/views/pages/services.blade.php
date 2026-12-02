@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mlinstwell offers ML Pipeline Diagnostic, Calculus for ML Coaching, Feature Engineering Block, Second Avenue ML Lab, Machine Learning Cohort, and ML Lead Progress Review across Seattle, Capitol Hill, Belltown, Fremont & Greater Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['ml-pipeline-diagnostic','ML Pipeline Diagnostic','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['calculus-for-ml-coaching','Calculus for ML Coaching','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['feature-engineering-block','Feature Engineering Block','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['second-avenue-ml-lab','Second Avenue ML Lab','https://images.unsplash.com/photo-1579093763862-4a40a7082247?auto=format&fit=crop&w=1600&q=80'],
                ['machine-learning-cohort','Machine Learning Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['ml-lead-progress-review','ML Lead Progress Review','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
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
