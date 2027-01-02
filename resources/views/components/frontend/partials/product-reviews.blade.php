@foreach ($reviews as $review)
    <article class="customer-review">
        <div class="customer-review__buyer"><strong>{{ $review->user?->name ?? 'Customer' }}</strong></div>
        <div class="customer-review__content">
            <span class="customer-reviews__stars" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', (int) $review->rating) }}</span>
            <strong class="customer-review__product">{{ $productName }}</strong>
            <p>{{ $review->review }}</p>
        </div>
    </article>
@endforeach
