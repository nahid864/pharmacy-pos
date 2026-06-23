@php
  $authKey = 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg';
  $addKey  = 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eR67Hyabjda0wIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg';
  $detailRoute = route('Product_Details', [
    'product_name'    => $prods['name'],
    'category_name'   => $prods['category']['name'],
    'auth_expired_key'=> $authKey,
    'category_id'     => $prods['category']['id'],
    'product_id'      => $prods['id'],
  ]);
  $cartRoute = route('Product_Cart_Add', [
    'product_name'    => $prods['name'],
    'auth_expired_key'=> $addKey,
    'product_id'      => $prods['id'],
  ]);
  $rating = $prods['reviews_avg_rating'] ?? 0;
  $ptype  = is_array($prods['product_type']) ? implode(',', $prods['product_type']) : ($prods['product_type'] ?? '');
@endphp

<div class="pharma-card mb-20">
  <div class="pharma-card__img-wrap">

    {{-- Badges --}}
    <div class="pharma-card__badges">
      @if($prods['is_discounted'] ?? false)
        <span class="pharma-badge pharma-badge--sale">
          @if(($prods['discount_type'] ?? '') === 'PERCENTAGE')
            {{ number_format($prods['discount_value'], 0) }}% Off
          @else
            ৳{{ number_format($prods['discount_value'], 0) }} Off
          @endif
        </span>
      @endif
      @if(str_contains($ptype, 'HOTSALEITEMS'))
        <span class="pharma-badge pharma-badge--hot">Hot</span>
      @elseif(str_contains($ptype, 'TOPSELLING'))
        <span class="pharma-badge pharma-badge--best">Best</span>
      @elseif(str_contains($ptype, 'NEW'))
        <span class="pharma-badge pharma-badge--new">New</span>
      @endif
    </div>

    {{-- Images --}}
    @php
      $placeholder = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='280' height='280' viewBox='0 0 280 280'%3E%3Crect width='280' height='280' fill='%23E7F3EE'/%3E%3Crect x='115' y='75' width='50' height='130' rx='12' fill='%231F8A70' opacity='.25'/%3E%3Crect x='75' y='115' width='130' height='50' rx='12' fill='%231F8A70' opacity='.25'/%3E%3Ccircle cx='140' cy='140' r='55' stroke='%231F8A70' stroke-width='2' fill='none' opacity='.15'/%3E%3C/svg%3E";
      $mediaList = $prods['media'] ?? [];
    @endphp
    <a href="{{ $detailRoute }}">
      @if(count($mediaList) > 0)
        @foreach ($mediaList as $media)
          @if ($media['position'] == 1)
            <img class="pharma-card__img pharma-card__img--primary"
                 src="{{ asset($media['file_path'] . $media['image_name']) }}"
                 alt="{{ $prods['name'] }}" loading="lazy">
          @else
            <img class="pharma-card__img pharma-card__img--secondary"
                 src="{{ asset($media['file_path'] . $media['image_name']) }}"
                 alt="{{ $prods['name'] }}" loading="lazy">
          @endif
        @endforeach
      @else
        <img class="pharma-card__img pharma-card__img--primary"
             src="{{ $placeholder }}"
             alt="{{ $prods['name'] }}" loading="lazy">
      @endif
    </a>

    {{-- Hover actions --}}
    <div class="pharma-card__actions">
      <a href="{{ $detailRoute }}" class="pharma-card__action-btn" title="View Details">
        <i class="fi-rs-eye"></i>
      </a>
      <button class="pharma-card__action-btn" title="Wishlist">
        <i class="fi-rs-heart"></i>
      </button>
    </div>

  </div>

  <div class="pharma-card__body">
    <div class="pharma-card__meta">
      <span class="pharma-card__cat">{{ $prods['category']['name'] }}</span>
      <span class="pharma-card__rating">
        <i class="fa fa-star"></i>
        {{ $rating > 0 ? number_format($rating, 1) : '4.8' }}
      </span>
    </div>

    <h3 class="pharma-card__name">
      <a href="{{ $detailRoute }}">{{ $prods['name'] }}</a>
    </h3>

    @if(($prods['total_sales'] ?? 0) > 0)
      <p class="pharma-card__sales">{{ number_format($prods['total_sales']) }}+ sold</p>
    @endif

    <div class="pharma-card__price-row">
      <span class="pharma-card__price">৳{{ number_format($prods['sale_price'], 0) }}</span>
      @if(($prods['regular_price'] ?? 0) > ($prods['sale_price'] ?? 0))
        <span class="pharma-card__price--old">৳{{ number_format($prods['regular_price'], 0) }}</span>
      @endif
    </div>

    <a class="pharma-card__add-btn" href="{{ $cartRoute }}">
      <i class="fi-rs-shopping-bag-add"></i> Add to Cart
    </a>
  </div>
</div>
