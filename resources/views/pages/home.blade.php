@extends('layouts.app')

@section('title', 'Kinstead Granny Flats')
@section('meta_description', 'Accessible backyard dwellings for parents and caregivers across Portland — zero-step entries, quiet HVAC, and layouts that respect both households.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Kinstead<br>Granny Flats</h1>
        <p>Accessible backyard dwellings for parents and caregivers across Portland — zero-step entries, quiet HVAC, and layouts that respect both households.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a family flat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See granny flat services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kinstead specializes in granny flats for multigenerational Portland families — accessibility planning, soft permits, builds, and caregiver-ready interiors.</p>
        <div class="grid-3">
            @foreach([
                ['accessibility-planning','Accessibility Planning','Entries and baths that work for real aging-in-place.','https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=1600&q=80'],
                ['granny-flat-build','Granny Flat Builds','PNW-ready shells next to the main house.','https://images.unsplash.com/photo-1600607687644-c7171b42498b?auto=format&fit=crop&w=1600&q=80'],
                ['accessible-bath','Accessible Baths','Curbless, grab-ready wet rooms.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Kinstead</h2>
        <p class="lede">Pacific Northwest specialists who design for aging-in-place first — thresholds, bathrooms, and sound separation before pretty elevations.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Access by default</h3>
                <p>Zero-step paths, wider doors, and bath layouts planned for mobility — not retrofitted later.</p>
            </div>
            <div class="panel">
                <h3>Quiet between homes</h3>
                <p>Insulation and HVAC choices that keep two households comfortable on one lot.</p>
            </div>
            <div class="panel">
                <h3>ERP-run builds</h3>
                <p>Family meetings, permits, materials, and invoices stay in one stack so siblings stay aligned.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Kinstead ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>7</strong> Active flats</div>
                    <div class="metric"><strong>$620k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Access packages</div>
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
