@extends('layouts.app')

@section('title', 'Kokan - Empowering Communities | Home')
@section('meta_description', 'Kokan NGO home page: mission, programs, impact, and community engagement for sustainable development.')

@section('css')
<style>
.hero-banner { background: linear-gradient(135deg, #1f53bb 0%, #20c997 100%); color: #fff; padding: 90px 0 70px; position: relative; overflow: hidden; }
.hero-banner .cta-buttons .btn { border-radius: 50px; font-weight: 600; }
.sdg-grid .sdg-icon { width: 85px; height: 85px; }
.map-container { border-radius: 15px; overflow: hidden; min-height: 340px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
.footprint-stat { min-height: 115px; }
.testimonial-card { transition: opacity .4s ease; }
.testimonial-card.d-none { opacity:0; height:0; overflow:hidden; margin:0; padding:0; }
@media (max-width: 768px) { .hero-banner { padding: 60px 0 40px; } .hero-banner h1 { font-size: 1.9rem; } .hero-banner p { font-size: 1rem; } }
</style>
@endsection

@section('content')
<section class="hero-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1>Join Kokan: Empowering lives through local action</h1>
                <p class="mb-4">Kokan NGO drives sustainable change in rural and urban communities via education, health, women's empowerment, environment.</p>
                <div class="cta-buttons">
                    <a class="btn btn-light btn-lg me-2" href="#programs">Our Programs</a>
                    <a class="btn btn-outline-light btn-lg" href="#donate">Donate Now</a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <img src="https://via.placeholder.com/540x360?text=Kokan+Campaign" alt="Kokan Campaign" class="img-fluid rounded shadow-sm">
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="programs">
    <div class="container">
        <div class="section-divider"></div>
        <h2 class="section-title">Focus Areas</h2>
        <p class="section-subtitle">Strategic programs designed for lasting community impact</p>
        <div class="row g-4">
            @foreach($programCards as $program)
                @include('components.program-card', ['program' => $program])
            @endforeach
        </div>
    </div>
</section>

<section class="py-5 saksham-section" id="saksham">
    <div class="container text-white">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title text-white">Saksham Program Highlight</h2>
                <p class="section-subtitle text-white">Empowering individuals with skills, confidence and livelihood opportunities.</p>
                <ul>
                    <li>Women skill training and entrepreneurship</li>
                    <li>Child education support and digital literacy</li>
                    <li>Community health and wellness camps</li>
                </ul>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://via.placeholder.com/600x310?text=Saksham+Program" class="img-fluid rounded" alt="Saksham program">
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="footprints">
    <div class="container">
        <div class="section-divider"></div>
        <h2 class="section-title">Our Footprints</h2>
        <p class="section-subtitle">See the geographic reach of Kokan impact across the region.</p>
        <div class="row gy-4">
            <div class="col-lg-8">
                <div class="map-container">
                    <img src="https://via.placeholder.com/900x420?text=Impact+Map" alt="Our Footprint Map" class="img-fluid w-100 h-100 object-fit-cover">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="row g-3">
                    @foreach($footprintStats as $stat)
                    <div class="col-6">
                        <div class="card text-center p-3 footprint-stat">
                            <h3 class="mb-1">{{ $stat['number'] }}</h3>
                            <p class="mb-0 text-muted">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <ul class="list-group mt-3">
                    @foreach($mapLocations as $location)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $location['city'] }}
                        <span class="badge bg-success">{{ $location['impact'] }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light" id="sdgs">
    <div class="container">
        <div class="section-divider"></div>
        <h2 class="section-title">Sustainable Development Goals</h2>
        <p class="section-subtitle">Aligned with global standards for inclusive and sustainable development.</p>
        <div class="sdg-grid">
            @foreach($sdgGoals as $goal)
            <div class="text-center p-4 rounded shadow-sm">
                <div class="sdg-icon bg-primary d-inline-flex align-items-center justify-content-center">{{ $goal['number'] }}</div>
                <h5 class="mt-2">{{ $goal['title'] }}</h5>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5" id="impact">
    <div class="container">
        <div class="section-divider"></div>
        <h2 class="section-title">Impact Statistics</h2>
        <p class="section-subtitle">Measured change through numbers and stories.</p>
        <div class="row g-3">
            @foreach($impactStats as $impact)
            <div class="col-sm-6 col-md-3">
                <div class="stat-card text-center">
                    <h3 class="stat-number">{{ $impact['number'] }}</h3>
                    <p class="stat-label">{{ $impact['label'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5" id="testimonials">
    <div class="container">
        <div class="section-divider"></div>
        <h2 class="section-title">Stories of Impact</h2>
        <p class="section-subtitle">Real testimonials from community members and beneficiaries.</p>
        <div class="testimonial-slider">
            @foreach($testimonials as $index => $testimonial)
                @include('components.testimonial-card', ['testimonial' => $testimonial, 'active' => $index === 0])
            @endforeach
        </div>
        <div class="text-center mt-3">
            <button id="prevTestimonial" class="btn btn-sm btn-outline-primary me-2">Previous</button>
            <button id="nextTestimonial" class="btn btn-sm btn-outline-primary">Next</button>
        </div>
    </div>
</section>

<section class="py-5 bg-light" id="events">
    <div class="container">
        <div class="section-divider"></div>
        <h2 class="section-title">Latest Events</h2>
        <p class="section-subtitle">Join our upcoming events and campaigns.</p>
        <div class="row g-4">
            @foreach($upcomingEvents as $event)
                @include('components.event-card', ['event' => $event])
            @endforeach
        </div>
    </div>
</section>

<section class="py-5" id="moments">
    <div class="container">
        <div class="section-divider"></div>
        <h2 class="section-title">Moments We Cherish</h2>
        <p class="section-subtitle">Visual highlights from our latest sustainable projects.</p>
        <div class="row g-3">
            @for($i = 1; $i <= 8; $i++)
            <div class="col-6 col-md-3">
                <div class="gallery-item">
                    <img src="https://via.placeholder.com/300x300?text=Moment+{{ $i }}" alt="Gallery Image {{ $i }}" class="img-fluid">
                    <div class="gallery-overlay"><i class="fas fa-search-plus"></i></div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<section class="py-5" id="donate">
    <div class="container">
        <div class="donation-banner text-center">
            <h2>Support Kokan</h2>
            <p>Your donation creates long-term community resilience and social empowerment.</p>
            <a href="#" class="btn btn-light btn-lg me-2">Donate Now</a>
            <a href="#" class="btn btn-outline-light btn-lg">Become a Volunteer</a>
        </div>
    </div>
</section>
@endsection

@section('js')
<script>
(function () {
    const testimonialCards = document.querySelectorAll('.testimonial-slider .testimonial-card');
    let active = 0;
    const applySlide = () => {
        testimonialCards.forEach((card, i) => {
            card.classList.toggle('d-none', i !== active);
        });
    };
    document.getElementById('nextTestimonial').addEventListener('click', () => {
        active = (active + 1) % testimonialCards.length;
        applySlide();
    });
    document.getElementById('prevTestimonial').addEventListener('click', () => {
        active = (active - 1 + testimonialCards.length) % testimonialCards.length;
        applySlide();
    });
    setInterval(() => {
        active = (active + 1) % testimonialCards.length;
        applySlide();
    }, 5000);
})();

// Counter animation
const counters = document.querySelectorAll('.stat-number');
if (counters.length) {
    counters.forEach(counter => {
        const target = parseInt(counter.innerText.replace(/\D/g, ''), 10) || 0;
        let count = 0;
        const speed = Math.max(20, Math.floor(2000 / (target || 1)));
        const update = () => {
            if (count < target) {
                count += Math.floor(target / 80) || 1;
                if (count > target) count = target;
                counter.innerText = count.toString();
                setTimeout(update, speed);
            } else {
                counter.innerText = target.toString();
            }
        };
        update();
    });
}
</script>
@endsection
