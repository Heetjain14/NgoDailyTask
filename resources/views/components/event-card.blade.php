<div class="col-md-4">
    <div class="event-card">
        <div class="event-image">
            <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}">
        </div>
        <div class="event-content">
            <span class="event-date"><i class="fas fa-calendar-alt me-2"></i>{{ \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}</span>
            <h5 class="card-title mt-3">{{ $event['title'] }}</h5>
            <p class="card-text text-muted mb-3"><i class="fas fa-map-marker-alt me-2"></i> {{ $event['location'] }}</p>
            <a href="#" class="btn btn-sm btn-primary">Register Now</a>
        </div>
    </div>
</div>