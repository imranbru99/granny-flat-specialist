@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kinstead specializes in granny flats for multigenerational Portland families — accessibility planning, soft permits, builds, and caregiver-ready interiors.</p>
        <div class="grid-3">
            @foreach([
                ['accessibility-planning','Accessibility Planning','https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=1600&q=80'],
                ['family-adu-permit','Family ADU Permit Support','https://images.unsplash.com/photo-1600607687644-c7171b42498b?auto=format&fit=crop&w=1600&q=80'],
                ['granny-flat-build','Granny Flat Build','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['accessible-bath','Accessible Bath Package','https://images.unsplash.com/photo-1600573472550-8090b5e0745e?auto=format&fit=crop&w=1600&q=80'],
                ['quiet-hvac','Quiet HVAC & Sound','https://images.unsplash.com/photo-1600566752229-450f59d4c2b2?auto=format&fit=crop&w=1600&q=80'],
                ['caregiver-handoff','Caregiver Handoff Packet','https://images.unsplash.com/photo-1600210491892-03d54c0aaf43?auto=format&fit=crop&w=1600&q=80'],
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
