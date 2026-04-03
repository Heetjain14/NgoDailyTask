<div class="testimonial-card{{ isset($active) && !$active ? ' d-none' : '' }}">
    <div>
        <img src="{{ $testimonial['image'] }}" alt="{{ $testimonial['name'] }}" class="testimonial-avatar">
        <p class="testimonial-content">"{{ $testimonial['content'] }}"</p>
    </div>
    <div>
        <p class="testimonial-author mb-0">{{ $testimonial['name'] }}</p>
        <p class="testimonial-role">{{ $testimonial['role'] }}</p>
    </div>
</div>