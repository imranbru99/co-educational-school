@extends('layouts.app')

@section('title', 'Twinharbor Co-educational School')
@section('meta_description', 'Twinharbor connects co-ed campus tour, co-ed enrollment, house & cohort block, family house conference, and summer co-ed intensive on one ERP — so placement, conferences, and tuition stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Twinharbor<br>Co-educational</h1>
        <p>Twinharbor connects co-ed campus tour, co-ed enrollment, house & cohort block, family house conference, and summer co-ed intensive on one ERP — so placement, conferences, and tuition stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book co-ed campus tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore co-ed programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Twinharbor offers Co-ed Campus Tour, Co-ed Enrollment, House & Cohort Block, Family House Conference, After-School Co-ed Clubs, and Summer Co-ed Intensive across Portland, Beaverton, Lake Oswego, Hillsboro & Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['co-ed-campus-tour','Co-ed Campus Tour','Clear next steps after the visit.','https://images.unsplash.com/photo-1560081316-cd05fb763d9a?auto=format&fit=crop&w=1600&q=80'],
                ['co-ed-enrollment','Co-ed Enrollment','Placement and tuition on one record.','https://images.unsplash.com/photo-1516629744875-9da4a9110a4b?auto=format&fit=crop&w=1600&q=80'],
                ['house-cohort-block','House & Cohort Block','House & Cohort Block notes families can trust.','https://images.unsplash.com/photo-1544776191772-fa72bf94003b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland families choose Twinharbor</h2>
        <p class="lede">A co-educational school that treats admissions, classroom placement, and parent updates as one enrollment — not scattered email threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions families can follow</h3>
                <p>Tour and intake checklists post to the guardian portal before placement decisions.</p>
            </div>
            <div class="panel">
                <h3>Classrooms tied to one pupil record</h3>
                <p>Faculty notes, conferences, and billing references the same enrollment timeline.</p>
            </div>
            <div class="panel">
                <h3>ERP-run front office</h3>
                <p>Tuition, care add-ons, and supply kits stay synchronized for office and teaching teams.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Twinharbor ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>214</strong> Co-ed scholars</div>
                    <div class="metric"><strong>$312k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>18</strong> Open seats</div>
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
