@forelse ($products as $product)
    <x-frontend.product-card :product="$product" :card-class="$cardClass ?? ''" />
@empty
    {!! $emptyHtml ?? '' !!}
@endforelse
