@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Twinharbor offers Co-ed Campus Tour, Co-ed Enrollment, House & Cohort Block, Family House Conference, After-School Co-ed Clubs, and Summer Co-ed Intensive across Portland, Beaverton, Lake Oswego, Hillsboro & Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['co-ed-campus-tour','Co-ed Campus Tour','https://images.unsplash.com/photo-1560081316-cd05fb763d9a?auto=format&fit=crop&w=1600&q=80'],
                ['co-ed-enrollment','Co-ed Enrollment','https://images.unsplash.com/photo-1516629744875-9da4a9110a4b?auto=format&fit=crop&w=1600&q=80'],
                ['house-cohort-block','House & Cohort Block','https://images.unsplash.com/photo-1544776191772-fa72bf94003b?auto=format&fit=crop&w=1600&q=80'],
                ['family-house-conference','Family House Conference','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-co-ed-clubs','After-School Co-ed Clubs','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['summer-co-ed-intensive','Summer Co-ed Intensive','https://images.unsplash.com/photo-1523245800774-8f2160e47475?auto=format&fit=crop&w=1600&q=80'],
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
