<style>
/* Inline badge override so template badge class stays harmless */
.pharma-cat-bar .badge { all: unset; }
</style>

{{-- ── PHARMA TOPBAR ── --}}
<div class="pharma-topbar d-none d-lg-block">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-3">
        <span><i class="fa fa-phone me-1"></i>
          <a href="tel:+8801330473873">(+880) 1330-473873</a>
        </span>
        <span class="ms-3"><i class="fa fa-truck me-1"></i> Free delivery on orders over ৳99</span>
      </div>
      <div>
        @if(session()->has('user_id'))
          <span style="font-size:12px;color:rgba(255,255,255,.85);">
            <i class="fa fa-user-circle me-1"></i> {{ session('user_name') }}
          </span>
          @if(in_array(session('user_role'), ['admin', 'vendor', 'ADMIN', 'VENDOR']))
            <span style="color:rgba(255,255,255,.4);margin:0 6px;">|</span>
            <a href="{{ url('/admin/dashboard') }}" style="color:rgba(255,255,255,.85);font-size:12px;">Dashboard</a>
          @endif
          <span style="color:rgba(255,255,255,.4);margin:0 6px;">|</span>
          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" style="background:none;border:none;padding:0;color:rgba(255,255,255,.85);font-size:12px;cursor:pointer;">Logout</button>
          </form>
        @else
          <a href="{{ route('login') }}" style="color:rgba(255,255,255,.85);font-size:12px;">Login</a>
          <span style="color:rgba(255,255,255,.4);margin:0 6px;">|</span>
          <a href="{{ route('register') }}" style="color:rgba(255,255,255,.85);font-size:12px;">Register</a>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- ── PHARMA MAIN NAV ── --}}
<nav class="pharma-main-nav">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between py-2">

      {{-- Logo --}}
      <a class="navbar-brand me-4" href="{{ route('home.index') }}" style="text-decoration:none;">
        <svg xmlns="http://www.w3.org/2000/svg" width="155" height="44" viewBox="0 0 155 44">
          <rect x="0" y="2" width="40" height="40" rx="8" fill="#1F8A70"/>
          <text x="20" y="29" text-anchor="middle" fill="white" font-family="Poppins,Arial,sans-serif" font-weight="800" font-size="22">V</text>
          <text x="50" y="22" fill="#1E2A32" font-family="Poppins,Arial,sans-serif" font-weight="800" font-size="15" letter-spacing="1">PHARMA</text>
          <text x="50" y="36" fill="#6B7B83" font-family="Poppins,Arial,sans-serif" font-weight="500" font-size="9" letter-spacing="2.5">HEALTHCARE</text>
        </svg>
      </a>

      {{-- Desktop nav links --}}
      <div class="d-none d-lg-flex align-items-center gap-1 flex-grow-1">
        <a href="{{ route('home.index') }}"
           class="nav-link {{ Route::is('home.index') ? 'active-page' : '' }}">Home</a>
        <a href="{{ route('about_us.index') }}"
           class="nav-link {{ Route::is('about_us.index') ? 'active-page' : '' }}">About Us</a>

        {{-- Categories mega-dropdown --}}
        <div class="position-relative" style="z-index:1001;">
          <a href="#" class="nav-link d-flex align-items-center gap-1">
            Products <i class="fa fa-caret-down" style="font-size:11px;"></i>
          </a>
          <div class="categori-dropdown-wrap categori-dropdown-active-large"
               style="min-width:220px;top:100%;left:0;">
            <ul>
              @foreach($menuItems as $item)
              <li class="has-children">
                <a href="{{ route('Product_By_Category', [
                    'category_name'   => $item->name,
                    'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                    'category_id'     => $item->id,
                  ]) }}">{{ $item->name }}</a>
                @if($item->childrenRecursive && $item->childrenRecursive->isNotEmpty())
                <div class="dropdown-menu">
                  <ul class="mega-menu d-lg-flex">
                    <li class="mega-menu-col col-lg-7">
                      <ul class="d-lg-flex">
                        <li class="mega-menu-col col-lg-6">
                          <ul>
                            <li><span class="submenu-title">Types</span></li>
                            @foreach($item->childrenRecursive as $child)
                            <li>
                              <a class="dropdown-item nav-link"
                                 href="{{ route('Product_By_Category', [
                                     'category_name'    => $item->name,
                                     'sub_category_name'=> $child->name,
                                     'auth_expired_key' => 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                                     'sub_category_id'  => $child->id,
                                     'category_id'      => $item->id,
                                   ]) }}">{{ $child->name }}</a>
                            </li>
                            @endforeach
                          </ul>
                        </li>
                      </ul>
                    </li>
                  </ul>
                </div>
                @endif
              </li>
              @endforeach
            </ul>
          </div>
        </div>

        <a href="{{ route('Our_Service.index') }}"
           class="nav-link {{ Route::is('Our_Service.index') ? 'active-page' : '' }}">Services</a>
        <a href="{{ route('FAQ.index') }}"
           class="nav-link {{ Route::is('FAQ.index') ? 'active-page' : '' }}">FAQ</a>
      </div>

      {{-- Right side: Cart + Account + Contact --}}
      <div class="d-flex align-items-center gap-3">

        {{-- Mini Cart --}}
        <div class="position-relative" style="z-index:1000;">
          <a href="{{ route('Product_Cart') }}" class="pharma-cart-pill d-none d-lg-flex">
            <i class="fa fa-shopping-basket"></i>
            <span>Cart</span>
            <span class="badge-count">
              @if(session('cart') && count(session('cart')) > 0)
                {{ count(session('cart')) }}
              @else
                0
              @endif
            </span>
          </a>

          {{-- Cart dropdown --}}
          <div class="cart-dropdown-wrap cart-dropdown-hm2">
            @if(session('cart') && count(session('cart')) > 0)
            <ul>
              @foreach(session('cart') as $cart)
              <li>
                <div class="shopping-cart-img">
                  @foreach($cart['product']['media'] as $media)
                    @if($media['position'] == 1)
                      <img src="{{ asset($media['file_path'].$media['image_name']) }}" alt="{{ $media['image_name'] }}">
                    @endif
                  @endforeach
                </div>
                <div class="shopping-cart-title">
                  <h4>
                    <a href="{{ route('Product_Details', [
                        'product_name'    => $cart['product']['name'],
                        'category_name'   => $cart['product']['category']['name'],
                        'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                        'category_id'     => $cart['product']['category']['id'],
                        'product_id'      => $cart['product']['id'],
                      ]) }}">{{ $cart['product']['name'] }}</a>
                  </h4>
                  <h4>৳{{ number_format($cart['price'], 2) }}</h4>
                </div>
              </li>
              @endforeach
            </ul>
            <div class="shopping-cart-footer">
              <div class="shopping-cart-total">
                <h4>Total <span>৳
                  @php
                    $subtotal = collect(session('cart'))->sum(fn($i) => $i['price'] * $i['quantity']);
                  @endphp
                  {{ number_format($subtotal, 2) }}
                </span></h4>
              </div>
              <div class="shopping-cart-button">
                <a href="{{ route('Product_Cart') }}" class="outline">View cart</a>
                <a href="{{ route('Product_Checkout') }}">Checkout</a>
              </div>
            </div>
            @else
            <div style="padding:20px;text-align:center;color:var(--pharma-muted);">Your cart is empty</div>
            @endif
          </div>
        </div>

        {{-- Contact Us pill (desktop) --}}
        <a href="tel:+8801330473873" class="pharma-contact-btn d-none d-lg-inline-flex align-items-center gap-2">
          <i class="fa fa-phone"></i> Contact Us
        </a>

        {{-- Mobile burger --}}
        <div class="burger-icon burger-icon-white d-block d-lg-none">
          <span class="burger-icon-top"></span>
          <span class="burger-icon-mid"></span>
          <span class="burger-icon-bottom"></span>
        </div>

        {{-- Mobile cart --}}
        <a class="mini-cart-icon d-block d-lg-none" href="{{ route('Product_Cart') }}" style="position:relative;color:var(--pharma-ink);font-size:20px;">
          <i class="fa fa-shopping-basket"></i>
          <span class="pro-count" style="background:var(--pharma-primary);color:#fff;position:absolute;top:-8px;right:-8px;font-size:10px;width:18px;height:18px;border-radius:50%;display:flex;align-items:center;justify-content:center;">
            @if(session('cart') && count(session('cart')) > 0)
              {{ count(session('cart')) }}
            @else
              0
            @endif
          </span>
        </a>
      </div>

    </div>
  </div>
</nav>

{{-- ── PHARMA CATEGORY PILL BAR ── --}}
<nav class="pharma-cat-bar d-none d-lg-flex justify-content-center">
  <a href="{{ route('Weekly_Featured') }}" class="{{ Route::is('Weekly_Featured') ? 'force_active' : '' }}">
    Weekly Featured
  </a>
  <a href="{{ route('Hot_Sale_Item') }}" class="{{ Route::is('Hot_Sale_Item') ? 'force_active' : '' }}">
    Hot Sale Items
  </a>
  <a href="{{ route('Top_New_Items') }}" class="{{ Route::is('Top_New_Items') ? 'force_active' : '' }}">
    Top New Items
  </a>
  <a href="{{ route('Top_Selling') }}" class="{{ Route::is('Top_Selling') ? 'force_active' : '' }}">
    Top Selling
  </a>
  <a href="{{ route('Top_Rated_Item') }}" class="{{ Route::is('Top_Rated_Item') ? 'force_active' : '' }}">
    Top Rated
  </a>
</nav>
