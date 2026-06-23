@if(session('success'))
  <div class="alert alert-success text-center">{{ session('success') }}</div>
@endif

@extends('layout.master')
@section('title', 'PharmaHouse — Your Trusted Healthcare Store')

@section('content')
<main class="main">

  {{-- ═══════════════════════════════════════
       HERO SLIDER — full width
       ═══════════════════════════════════════ --}}
  <div class="pharma-hero pharma-hero--fullwidth">
    <section class="home-slider position-relative">
      <div class="hero-slider-1 dot-style-1 dot-style-1-position-1">

        @forelse($sliders as $slide)
        <div class="single-hero-slider single-animation-wrap">
          <div class="slider-stage">
            <img class="slider-img"
                 src="{{ $slide->image_path ? asset($slide->image_path) : asset('assets/uploads/Main Slider Design/Main Slider Design-1-Apon Plastic.png') }}"
                 alt="{{ $slide->slide_title ?? 'PharmaHouse' }}">

            <div class="slider-overlay">
              @if($slide->slide_top)
                <span class="rank-pill">{{ $slide->slide_top }}</span>
              @else
                <span class="rank-pill">Rank #1 Pharmacy in the City</span>
              @endif

              @if($slide->slide_title)
                <h2>{{ $slide->slide_title }}</h2>
              @else
                <h2>Professional Pharmacy Services You Can Trust</h2>
              @endif

              @if($slide->slide_desc)
                <p>{{ $slide->slide_desc }}</p>
              @else
                <p>Quality medicines &amp; healthcare products delivered to your door.</p>
              @endif

              <a href="{{ route('Top_Selling') }}" class="explore-btn">
                Explore Products <i class="fa fa-arrow-right ms-1"></i>
              </a>

              <div class="rating-chip">
                <i class="fa fa-star"></i>
                4.9/5 — Happy Customers
              </div>
            </div>
          </div>
        </div>
        @empty
        <div class="single-hero-slider single-animation-wrap">
          <div class="slider-stage">
            <img class="slider-img"
                 src="{{ asset('assets/uploads/Main Slider Design/Main Slider Design-1-Apon Plastic.png') }}"
                 alt="PharmaHouse">
            <div class="slider-overlay">
              <span class="rank-pill">Rank #1 Pharmacy in the City</span>
              <h2>Professional Pharmacy Services You Can Trust</h2>
              <p>Quality medicines &amp; healthcare products at your fingertips.</p>
              <a href="{{ route('Top_Selling') }}" class="explore-btn">
                Explore Products <i class="fa fa-arrow-right ms-1"></i>
              </a>
              <div class="rating-chip">
                <i class="fa fa-star"></i> 4.9/5 — Happy Customers
              </div>
            </div>
          </div>
        </div>
        @endforelse

      </div>
    </section>
  </div>


  {{-- ═══════════════════════════════════════
       TRUST / STATS BAR
       ═══════════════════════════════════════ --}}
  <div class="pharma-trust-bar">
    <div class="container">
      <p class="pharma-trust-heading">Your <span>Trusted Healthcare Service</span> Since 2009</p>
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="pharma-stat-tile">
            <div class="pharma-stat-icon"><i class="fa fa-calendar-check-o"></i></div>
            <div>
              <div class="pharma-stat-num">26+</div>
              <div class="pharma-stat-label">Years of excellence</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pharma-stat-tile">
            <div class="pharma-stat-icon"><i class="fa fa-medkit"></i></div>
            <div>
              <div class="pharma-stat-num">5k+</div>
              <div class="pharma-stat-label">Types of medicine</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pharma-stat-tile">
            <div class="pharma-stat-icon"><i class="fa fa-globe"></i></div>
            <div>
              <div class="pharma-stat-num">600+</div>
              <div class="pharma-stat-label">Global brands</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pharma-stat-tile">
            <div class="pharma-stat-icon"><i class="fa fa-users"></i></div>
            <div>
              <div class="pharma-stat-num">1M+</div>
              <div class="pharma-stat-label">Happy customers</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  {{-- ═══════════════════════════════════════
       CATEGORY CIRCLES
       ═══════════════════════════════════════ --}}
  <div class="pharma-cat-circles">
    <div class="container">
      <div class="pharma-section-header mb-3">
        <h2 class="pharma-section-title">Shop by <span>Category</span></h2>
      </div>
      <div class="pharma-circles-scroll">
        {{-- All Products --}}
        <a href="{{ route('home.index') }}" class="pharma-circle-item">
          <div class="pharma-circle-icon"><i class="fa fa-th-large"></i></div>
          <span class="pharma-circle-name">All Products</span>
        </a>

        @foreach($menuItems as $item)
        @php
          $icons = ['fa-pills','fa-leaf','fa-heartbeat','fa-flask','fa-stethoscope','fa-child','fa-mobile','fa-dumbbell','fa-eye','fa-tint'];
          $icon  = $icons[$loop->index % count($icons)];
        @endphp
        <a href="{{ route('Product_By_Category', [
            'category_name'   => $item->name,
            'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
            'category_id'     => $item->id,
          ]) }}"
           class="pharma-circle-item">
          <div class="pharma-circle-icon"><i class="fa {{ $icon }}"></i></div>
          <span class="pharma-circle-name">{{ $item->name }}</span>
        </a>
        @endforeach
      </div>
    </div>
  </div>


  {{-- ═══════════════════════════════════════
       TRENDING PRODUCTS (Featured)
       ═══════════════════════════════════════ --}}
  <section class="section-padding position-relative" style="background:var(--pharma-bg);">
    <div class="container">
      <div class="pharma-section-header">
        <h2 class="pharma-section-title">Trending <span>Products</span> for You!</h2>
        <a href="{{ route('Hot_Sale_Item') }}" class="pharma-see-all">
          See all <i class="fa fa-arrow-right ms-1"></i>
        </a>
      </div>
      <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 g-3">
        @foreach($featuredProducts->take(8) as $prods)
        <div class="col">
          @include('partials.pharma-product-card', ['prods' => $prods])
        </div>
        @endforeach
      </div>
    </div>
  </section>


  {{-- ═══════════════════════════════════════
       PRODUCT TABS (Featured / Popular / New)
       ═══════════════════════════════════════ --}}
  <section class="product-tabs section-padding position-relative wow fadeIn animated"
           style="background:#fff;">
    <div class="bg-square"></div>
    <div class="container">
      <div class="tab-header">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab"
                    data-bs-target="#tab-one" type="button" role="tab"
                    aria-controls="tab-one" aria-selected="true">Featured</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="nav-tab-two" data-bs-toggle="tab"
                    data-bs-target="#tab-two" type="button" role="tab"
                    aria-controls="tab-two" aria-selected="false">Popular</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="nav-tab-three" data-bs-toggle="tab"
                    data-bs-target="#tab-three" type="button" role="tab"
                    aria-controls="tab-three" aria-selected="false">New Added</button>
          </li>
        </ul>
      </div>

      <div class="tab-content wow fadeIn animated" id="myTabContent">

        {{-- Tab 1: Featured --}}
        <div class="tab-pane fade show active" id="tab-one" role="tabpanel">
          <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 g-3 mt-2">
            @foreach($featuredProducts as $prods)
            <div class="col">
              @include('partials.pharma-product-card', ['prods' => $prods])
            </div>
            @endforeach
          </div>
        </div>

        {{-- Tab 2: Popular --}}
        <div class="tab-pane fade" id="tab-two" role="tabpanel">
          <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 g-3 mt-2">
            @foreach($popularProducts as $prods)
            <div class="col">
              @include('partials.pharma-product-card', ['prods' => $prods])
            </div>
            @endforeach
          </div>
        </div>

        {{-- Tab 3: New Added --}}
        <div class="tab-pane fade" id="tab-three" role="tabpanel">
          <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 g-3 mt-2">
            @foreach($newAddedProducts as $prods)
            <div class="col">
              @include('partials.pharma-product-card', ['prods' => $prods])
            </div>
            @endforeach
          </div>
        </div>

      </div>
    </div>
  </section>


  {{-- ═══════════════════════════════════════
       PASTEL PROMO FEATURE CARDS
       ═══════════════════════════════════════ --}}
  <div class="pharma-promo-section">
    <div class="container">
      <div class="pharma-section-header mb-4">
        <h2 class="pharma-section-title">Special <span>Offers</span> for You</h2>
      </div>
      <div class="row g-3">

        {{-- Big banner --}}
        <div class="col-md-6">
          <div class="pharma-promo-card pharma-promo-card--mint" style="min-height:220px;">
            <div>
              <div class="pharma-promo-card__tag">Flash Sale</div>
              <div class="pharma-promo-card__title">Healthcare Essentials<br>at Best Prices</div>
              <div class="pharma-promo-card__price">Up to 40% Off</div>
              <a href="{{ route('Hot_Sale_Item') }}" class="pharma-promo-card__cta">Shop Now</a>
            </div>
            @if(optional($banners->get('banner_3'))->image_path)
              <img class="pharma-promo-card__img" src="{{ asset($banners->get('banner_3')->image_path) }}" alt="Promo">
            @endif
          </div>
        </div>

        <div class="col-md-3 col-6">
          <div class="pharma-promo-card pharma-promo-card--lavender">
            <div>
              <div class="pharma-promo-card__tag">Herbal Care</div>
              <div class="pharma-promo-card__title">Natural &amp;<br>Organic</div>
              <div class="pharma-promo-card__price">From ৳199</div>
              <a href="{{ route('home.index') }}" class="pharma-promo-card__cta">View</a>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-6">
          <div class="pharma-promo-card pharma-promo-card--peach">
            <div>
              <div class="pharma-promo-card__tag">New Arrivals</div>
              <div class="pharma-promo-card__title">Latest Medicine<br>Stock</div>
              <div class="pharma-promo-card__price">Shop Now</div>
              <a href="{{ route('Top_New_Items') }}" class="pharma-promo-card__cta">Explore</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>


  {{-- ═══════════════════════════════════════
       NEW ARRIVALS + PROMOTION BANNER
       ═══════════════════════════════════════ --}}
  <section class="mt-20" style="background:var(--pharma-bg);padding:30px 0;">
    <div class="container">
      <div class="row">
        <div class="col-12 col-md-3">
          <h3 class="section-title style-1 mb-20"><span>See</span> Promotion</h3>
          <div class="side-banner" style="height:auto;min-height:350px;">
            <img src="{{ optional($banners->get('banner_4'))->image_path
                ? asset($banners->get('banner_4')->image_path)
                : asset('assets/uploads/Left Side Adv Banner/Apon Plastic Left Side Adv Banner_Apon Plastic.png') }}"
                 alt="Promotion" style="height:100%;min-height:350px;object-fit:cover;">
          </div>
        </div>
        <div class="col-12 col-md-9">
          <h3 class="section-title style-1 mb-20"><span>New</span> Arrivals</h3>
          <div class="carausel-6-columns-cover position-relative">
            <div class="carausel-6-columns carausel-arrow-center" id="carausel-6-1-columns-2">
              @foreach($newArrivals1stRow as $prod)
              <div class="product-cart-wrap small hover-up">
                <div class="product-img-action-wrap">
                  <div class="product-img product-img-zoom">
                    <a href="{{ route('Product_Details', [
                        'product_name'    => $prod['name'],
                        'category_name'   => $prod['category']['name'],
                        'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                        'category_id'     => $prod['category']['id'],
                        'product_id'      => $prod['id'],
                      ]) }}">
                      @foreach($prod['media'] as $media)
                        @if($media['position'] == 1)
                          <img class="default-img" src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                        @else
                          <img class="hover-img"   src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                        @endif
                      @endforeach
                    </a>
                  </div>
                  <div class="product-badges product-badges-position product-badges-mrg">
                    <span class="hot">New</span>
                  </div>
                </div>
                <div class="product-content-wrap">
                  <h2><a href="{{ route('Product_Details', [
                      'product_name'    => $prod['name'],
                      'category_name'   => $prod['category']['name'],
                      'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                      'category_id'     => $prod['category']['id'],
                      'product_id'      => $prod['id'],
                    ]) }}">{{ $prod['name'] }}</a></h2>
                  <div class="product-price">
                    <span>৳ {{ $prod['sale_price'] }}</span>
                    <span class="old-price">৳ {{ $prod['regular_price'] }}</span>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>

          <div class="carausel-6-columns-cover position-relative mt-3">
            <div class="carausel-6-columns carausel-arrow-center" id="carausel-6-2-columns-2">
              @foreach($newArrivals2ndRow as $prod)
              <div class="product-cart-wrap small hover-up">
                <div class="product-img-action-wrap">
                  <div class="product-img product-img-zoom">
                    <a href="{{ route('Product_Details', [
                        'product_name'    => $prod['name'],
                        'category_name'   => $prod['category']['name'],
                        'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                        'category_id'     => $prod['category']['id'],
                        'product_id'      => $prod['id'],
                      ]) }}">
                      @foreach($prod['media'] as $media)
                        @if($media['position'] == 1)
                          <img class="default-img" src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                        @else
                          <img class="hover-img"   src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                        @endif
                      @endforeach
                    </a>
                  </div>
                  <div class="product-badges product-badges-position product-badges-mrg">
                    <span class="hot">New</span>
                  </div>
                </div>
                <div class="product-content-wrap">
                  <h2><a href="{{ route('Product_Details', [
                      'product_name'    => $prod['name'],
                      'category_name'   => $prod['category']['name'],
                      'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                      'category_id'     => $prod['category']['id'],
                      'product_id'      => $prod['id'],
                    ]) }}">{{ $prod['name'] }}</a></h2>
                  <div class="product-price">
                    <span>৳ {{ $prod['sale_price'] }}</span>
                    <span class="old-price">৳ {{ $prod['regular_price'] }}</span>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  {{-- ═══════════════════════════════════════
       MOST SELLING PRODUCTS
       ═══════════════════════════════════════ --}}
  <section class="popular-categories section-padding mt-15 mb-25">
    <div class="container wow fadeIn animated">
      <h3 class="section-title style-1 mb-20"><span>Most</span> Selling Product</h3>
      <div class="carausel-6-columns-cover position-relative">
        <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-arrows"></div>
        <div class="carausel-6-columns" id="carausel-6-columns">
          @foreach($mostSellingProducts as $prod)
          <div class="card-1">
            <figure class="img-hover-scale overflow-hidden">
              <a href="{{ route('Product_Details', [
                  'product_name'    => $prod['name'],
                  'category_name'   => $prod['category']['name'],
                  'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                  'category_id'     => $prod['category']['id'],
                  'product_id'      => $prod['id'],
                ]) }}">
                @foreach($prod['media'] as $media)
                  @if($media['position'] == 1)
                    <img class="default-img" src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                  @endif
                @endforeach
              </a>
            </figure>
            <h5><a href="{{ route('Product_Details', [
                'product_name'    => $prod['name'],
                'category_name'   => $prod['category']['name'],
                'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                'category_id'     => $prod['category']['id'],
                'product_id'      => $prod['id'],
              ]) }}">{{ $prod['name'] }}</a></h5>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>


  {{-- ═══════════════════════════════════════
       MOST POPULAR PRODUCTS
       ═══════════════════════════════════════ --}}
  <section class="section-padding" style="background:#fff;">
    <div class="container wow fadeIn animated">
      <h3 class="section-title style-1 mb-20"><span>Most</span> Popular Product</h3>
      <div class="carausel-6-columns-cover position-relative">
        <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-2-arrows"></div>
        <div class="carausel-6-columns carausel-arrow-center" id="carausel-6-columns-2">
          @foreach($mostPopularProducts as $prod)
          @php $rating = $prod['reviews_avg_rating'] ?? 0; @endphp
          <div class="product-cart-wrap small hover-up">
            <div class="product-img-action-wrap">
              <div class="product-img product-img-zoom">
                <a href="{{ route('Product_Details', [
                    'product_name'    => $prod['name'],
                    'category_name'   => $prod['category']['name'],
                    'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                    'category_id'     => $prod['category']['id'],
                    'product_id'      => $prod['id'],
                  ]) }}">
                  @foreach($prod['media'] as $media)
                    @if($media['position'] == 1)
                      <img class="default-img" src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                    @else
                      <img class="hover-img"   src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                    @endif
                  @endforeach
                </a>
              </div>
              <div class="product-badges product-badges-position product-badges-mrg">
                <span class="hot">Popular</span>
              </div>
            </div>
            <div class="product-content-wrap">
              <h2><a href="{{ route('Product_Details', [
                  'product_name'    => $prod['name'],
                  'category_name'   => $prod['category']['name'],
                  'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                  'category_id'     => $prod['category']['id'],
                  'product_id'      => $prod['id'],
                ]) }}">{{ $prod['name'] }}</a></h2>
              <div style="display:flex;gap:6px;align-items:center;margin-bottom:4px;">
                @for($i=1;$i<=5;$i++)
                  @if($i<=$rating)<i class="fa fa-star" style="color:var(--pharma-star);font-size:12px;"></i>
                  @elseif(($i-.5)<=$rating)<i class="fa fa-star-half-empty" style="color:var(--pharma-star);font-size:12px;"></i>
                  @else<i class="fa fa-star-o" style="color:var(--pharma-star);font-size:12px;"></i>
                  @endif
                @endfor
                @if($rating>0)
                  <span style="font-size:11px;color:var(--pharma-muted);">({{ number_format($rating,1) }})</span>
                @endif
              </div>
              <div class="product-price">
                <span>৳ {{ $prod['sale_price'] }}</span>
                <span class="old-price">৳ {{ $prod['regular_price'] }}</span>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>


  {{-- ═══════════════════════════════════════
       COLLABORATED WITH HOSPITALS
       ═══════════════════════════════════════ --}}
  <div class="pharma-hospital-strip">
    <div class="container">
      <div class="pharma-section-header mb-4">
        <h2 class="pharma-section-title">Collaborated With <span>20+ Hospitals</span></h2>
      </div>
      <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">
        @foreach(['brand-1','brand-2','brand-3','brand-4','brand-5','brand-6'] as $brand)
        <img class="strip-logo" src="{{ asset('assets/imgs/banner/'.$brand.'.png') }}" alt="{{ $brand }}">
        @endforeach
      </div>
    </div>
  </div>

</main>
@endsection
