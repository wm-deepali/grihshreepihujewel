@extends('layouts.app')

@section('title', 'Home | Grih Shree & Pihu Jewel')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/home/home.css') }}" />
@endpush

@section('content')
  @php
    // "/products" -> full url, "https://..." and "#..." stay as is
    $href = fn($u) => \Illuminate\Support\Str::startsWith((string) $u, ['http://', 'https://', '#'])
      ? $u
      : url(ltrim((string) $u, '/'));
  @endphp

  {{-- ===================== HERO BANNER ===================== --}}
  <section class="home-banner">
    <div class="swiper singleSlider">
      <div class="swiper-wrapper">
        @foreach($heroSlides as $s)
          <div class="swiper-slide">
            <div class="slide-img">
              <picture style="display:contents">
                @if($s['mobile_img'])
                  <source media="(max-width: 767px)" srcset="{{ $s['mobile_img'] }}" />
                @endif
                <img src="{{ $s['img'] }}" alt="{{ strip_tags(str_replace("\n", ' ', $s['title'])) }}" @if(!$loop->first)
                loading="lazy" @endif />
              </picture>
            </div>
            <div class="container-fluid">
              <div class="hero-grid">
                <div class="slide-content">
                  @if($s['eyebrow'])<span class="hero-eyebrow">{{ $s['eyebrow'] }}</span>@endif
                  <h1 class="hero-title">{!! nl2br(e($s['title'])) !!}</h1>
                  @if($s['desc'])
                  <p class="hero-desc">{{ $s['desc'] }}</p>@endif
                  @if(filled($s['btn1'][0]) || filled($s['btn2'][0]))
                    <div class="hero-btns">
                      @if(filled($s['btn1'][0]))
                        <a href="{{ $href($s['btn1'][1] ?: '/products') }}" class="btn btn-white">{{ $s['btn1'][0] }}</a>
                      @endif
                      @if(filled($s['btn2'][0]))
                        <a href="{{ $href($s['btn2'][1] ?: '/products') }}"
                          class="btn btn-outline-white">{{ $s['btn2'][0] }}</a>
                      @endif
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      @if($heroSlides->count() > 1)
        <div class="slider-ui">
          <div class="container-fluid">
            <div class="ui-row">
              <div class="swiper-pagination"></div>
              <div class="hero-nav">
                <button type="button" class="hero-arrow singleSlider-prev" aria-label="Previous">
                  <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 4l-8 8 8 8" />
                  </svg>
                </button>
                <button type="button" class="hero-arrow singleSlider-next" aria-label="Next">
                  <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 4l8 8-8 8" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </section>

  {{-- ===================== SHOP BY COLLECTION ===================== --}}
  @if($collTabs->first()['items']->isNotEmpty())
    <section class="home-secB">
      <div class="container">
        <div class="heading">
          <span>Curated just for you</span>
          <h3>Shop by <span>Collection</span></h3>
          <p>Discover thoughtfully selected collections for beautiful spaces, meaningful celebrations and effortless
            personal style.</p>
        </div>

        @if($collTabs->count() > 2)
          <ul class="tab-nav">
            @foreach($collTabs as $tab)
              <li data-tab="{{ $loop->iteration }}" class="{{ $loop->first ? 'active' : '' }}">{{ $tab['label'] }}</li>
            @endforeach
          </ul>
        @endif

        <div class="tab-nav-content">
          @foreach($collTabs as $tab)
            @continue($collTabs->count() <= 2 && !$loop->first)
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $loop->iteration }}">
              <div class="swiper-wrap">
                <div class="swiper fourSlider" data-mob="2" data-sm="3" data-lg="4" data-xl="5">
                  <div class="swiper-wrapper">
                    @foreach($tab['items'] as $c)
                      @include('partials.collection-slide', ['c' => $c])
                    @endforeach
                  </div>
                </div>
                @include('partials.swiper-arrows')
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== BEST SELLERS ===================== --}}
  @if($bestSellerTabs->first()['items']->isNotEmpty())
    <section class="home-secC">
      <div class="container">
        <div class="heading">
          <span>Our Best Sellers</span>
          <h3>Most Loved. <span>Best Selling.</span></h3>
          <p>Discover the customer favourites everyone loves, from timeless designs to must-have picks.</p>
        </div>

        @if($bestSellerTabs->count() > 2)
          <ul class="tab-nav">
            @foreach($bestSellerTabs as $tab)
              <li data-tab="{{ $loop->iteration }}" class="{{ $loop->first ? 'active' : '' }}">{{ $tab['label'] }}</li>
            @endforeach
          </ul>
        @endif

        <div class="tab-nav-content">
          @foreach($bestSellerTabs as $tab)
            @continue($bestSellerTabs->count() <= 2 && !$loop->first)
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $loop->iteration }}">
              <div class="swiper-wrap">
                <div class="swiper fourSlider" data-mob="2" data-sm="3" data-lg="4" data-xl="4">
                  <div class="swiper-wrapper">
                    @foreach($tab['items'] as $p)
                      @include('partials.product-slide', ['p' => $p])
                    @endforeach
                  </div>
                </div>
                @include('partials.swiper-arrows')
              </div>
            </div>
          @endforeach
        </div>

        <div class="sec-btn">
          <a href="{{ route('products') }}" class="btn btn-outline-primary">View All Bestsellers</a>
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== BRAND PANELS ===================== --}}
  @if($sec->has('brands') && $brandPanels->isNotEmpty())
    <section class="home-secD">
      <div class="container">
        @include('partials.home-heading', ['s' => $sec['brands']])
      </div>

      <div class="brand-panels">
        @foreach($brandPanels as $bp)
          <article class="brand_panel">
            <img class="panel-img" src="{{ $bp->image_url }}" alt="{{ $bp->title }}" loading="lazy" />
            <div class="panel-content">
              <span class="panel-brand">{{ $bp->label }}</span>
              <h4 class="panel-title">{{ $bp->title }}</h4>
              <p class="panel-desc">{{ $bp->text }}</p>
              @if($bp->button_text)
                <a href="{{ $href($bp->url ?: '/products') }}" class="btn btn-white panel-cta">
                  {{ $bp->button_text }}
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M4 12h16M14 6l6 6-6 6" />
                  </svg>
                </a>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  {{-- ===================== NEW ARRIVALS ===================== --}}
  @if($newArrivalTabs->first()['items']->isNotEmpty())
    <section class="home-secE">
      <div class="container">
        <div class="heading">
          <span>Just Arrived</span>
          <h3>Fresh Finds, <span>Beautiful Discoveries</span></h3>
          <p>Explore our latest additions, thoughtfully selected to bring fresh charm to your home and a beautiful touch to
            your style.</p>
        </div>

        @if($newArrivalTabs->count() > 2)
          <ul class="tab-nav">
            @foreach($newArrivalTabs as $tab)
              <li data-tab="{{ $loop->iteration }}" class="{{ $loop->first ? 'active' : '' }}">{{ $tab['label'] }}</li>
            @endforeach
          </ul>
        @endif

        <div class="tab-nav-content">
          @foreach($newArrivalTabs as $tab)
            @continue($newArrivalTabs->count() <= 2 && !$loop->first)
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $loop->iteration }}">
              <div class="swiper-wrap">
                <div class="swiper fourSlider" data-mob="2" data-sm="3" data-lg="4" data-xl="4">
                  <div class="swiper-wrapper">
                    @foreach($tab['items'] as $p)
                      @include('partials.product-slide', ['p' => $p])
                    @endforeach
                  </div>
                </div>
                @include('partials.swiper-arrows')
              </div>
            </div>
          @endforeach
        </div>

        <div class="sec-btn">
          <a href="{{ route('products') }}" class="btn btn-outline-primary">View All New Arrivals</a>
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== OFFERS ===================== --}}
  @if($sec->has('offers') && $offers->isNotEmpty())
    <section class="home-secF">
      <div class="container">
        @include('partials.home-heading', ['s' => $sec['offers']])

        <div class="ticket-grid">
          @foreach($offers as $o)
            <div class="offer_ticket">
              <article class="ticket-photo">
                <img src="{{ $o->image_url }}" alt="{{ strip_tags(str_replace("\n", ' ', (string) $o->title)) }}"
                  loading="lazy" />
                <div class="ticket-left">
                  <span class="ticket-brand">{{ $o->label }}</span>
                  <h4 class="ticket-title">{!! nl2br(e($o->title)) !!}</h4>
                  @if($o->button_text)
                    <a href="{{ $href($o->url ?: '/products') }}" class="btn btn-white ticket-cta">
                      {{ $o->button_text }}
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M4 12h16M14 6l6 6-6 6" />
                      </svg>
                    </a>
                  @endif
                </div>
                @if($o->value)
                  <div class="ticket-save">
                    <small>Save up to</small>
                    <strong>{{ $o->value }}<sup>%</sup></strong>
                  </div>
                @endif
              </article>

              @if($o->coupon)
                <div class="coupon_box">
                  <span class="coupon-icon"><i class="fa-solid fa-ticket"></i></span>
                  <div class="coupon-text">
                    <strong>{{ $o->coupon->code }}</strong>
                    <p>{{ $o->coupon->offer_text }}</p>
                  </div>
                  <button type="button" class="code-copy" data-code="{{ $o->coupon->code }}">Copy Code</button>
                </div>
              @endif
            </div>
          @endforeach
        </div>

        @if($sec['offers']->tag)
          <p class="ticket-note">{{ $sec['offers']->tag }}</p>
        @endif
      </div>
    </section>
  @endif

  {{-- ===================== SHOP BY PRICE ===================== --}}
  @if($sec->has('price') && $priceCoins->isNotEmpty())
    <section class="home-secH">
      <div class="container">
        @include('partials.home-heading', ['s' => $sec['price']])

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="2" data-sm="3" data-lg="4" data-xl="5">
            <div class="swiper-wrapper">
              @foreach($priceCoins as $pc)
                @php $premium = !$pc->value; @endphp
                <div class="swiper-slide">
                  <a href="{{ route('products', ['price_quick' => $premium ? 'premium' : $pc->value]) }}"
                    class="price_coin {{ $premium ? 'is-premium' : '' }}">
                    <figure class="pc-img">
                      <img src="{{ $pc->image_url }}" alt="{{ $pc->title }}" loading="lazy" />
                      <span
                        class="pc-chip"><small>{{ $premium ? 'Explore' : 'Under' }}</small><strong>{{ $premium ? 'Premium' : '₹' . number_format($pc->value) }}</strong></span>
                    </figure>
                    <div class="pc-info">
                      <div class="pc-txt">
                        <h4>{{ $pc->title }}</h4>
                        <p>{{ $pc->text }}</p>
                      </div>
                      <span class="pc-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                  </a>
                </div>
              @endforeach
            </div>
          </div>
          @include('partials.swiper-arrows')
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== OCCASIONS ===================== --}}
  @if($sec->has('occasions') && $occasionTiles->isNotEmpty())
    <section class="home-secG">
      <div class="container">
        <div class="occ-wrap">
          <div class="occ-media">
            <img src="{{ $sec['occasions']->image_url ?: asset('assets/images/home/moments.jpg') }}"
              alt="{{ $sec['occasions']->title }}" loading="lazy" />
            <span class="occ-caption">{{ $occasionTiles->take(4)->pluck('title')->implode(' · ') }}</span>
          </div>

          <div class="occ-right">
            @include('partials.home-heading', ['s' => $sec['occasions'], 'br' => true])

            <div class="swiper-wrap">
              <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="3">
                <div class="swiper-wrapper">
                  @foreach($occasionTiles as $o)
                    <div class="swiper-slide">
                      <a href="{{ $o['url'] }}" class="occ_tile">
                        <figure>
                          <img src="{{ $o['img'] }}" alt="{{ $o['title'] }}" loading="lazy" />
                        </figure>
                        <div class="info">
                          <h4>{{ $o['title'] }}</h4>
                          <span class="cta">Explore Collection <i class="fa-solid fa-arrow-right"></i></span>
                        </div>
                      </a>
                    </div>
                  @endforeach
                </div>
              </div>
              @include('partials.swiper-arrows')
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== RECENTLY VIEWED ===================== --}}
  @if($recentlyViewed->isNotEmpty())
    <section class="home-secI">
      <div class="container">
        <div class="heading">
          <span>Recently Viewed</span>
          <h3>A Second Look at <span>Your Favourites.</span></h3>
          <p>Take another look at the styles you loved and find the perfect addition to your collection.</p>
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="2" data-sm="3" data-lg="4" data-xl="4">
            <div class="swiper-wrapper">
              @foreach($recentlyViewed as $p)
                @include('partials.product-slide', ['p' => $p])
              @endforeach
            </div>
          </div>
          @include('partials.swiper-arrows')
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== VIDEO BANNER ===================== --}}
  @if($sec->has('video') && $sec['video']->video_url)
    @php $vid = $sec['video']; @endphp
    <section class="home-secJ">
      <div class="vid-bg">
        <video src="{{ $vid->video_url }}" autoplay muted loop playsinline preload="metadata"></video>
      </div>

      <div class="container">
        <div class="vid-content">
          @if($vid->eyebrow)<span class="vid-eyebrow">{{ $vid->eyebrow }}</span>@endif
          <h2 class="vid-title">{!! nl2br(e($vid->title)) !!}</h2>
          @if($vid->description)
          <p class="vid-desc">{{ $vid->description }}</p>@endif
          @if(filled($vid->button_text) || filled($vid->button_2_text))
            <div class="vid-btns">
              @if(filled($vid->button_text))
                <a href="{{ $href($vid->button_url ?: '/products') }}" class="btn btn-white">{{ $vid->button_text }}</a>
              @endif
              @if(filled($vid->button_2_text))
                <a href="{{ $href($vid->button_2_url ?: '/products') }}"
                  class="btn btn-outline-white">{{ $vid->button_2_text }}</a>
              @endif
            </div>
          @endif
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== HANDCRAFTED ===================== --}}
  @if($sec->has('handcrafted'))
    @php $hc = $sec['handcrafted']; @endphp
    <section class="home-secK">
      <div class="container">
        <div class="craft-wrap">
          <div class="craft-media">
            @if($hc->image_url)
              <figure class="craft-main">
                <img src="{{ $hc->image_url }}" alt="{{ $hc->title }}" loading="lazy" />
              </figure>
            @endif
            @if($hc->image_2_url)
              <figure class="craft-sub">
                <img src="{{ $hc->image_2_url }}" alt="{{ $hc->title }}" loading="lazy" />
              </figure>
            @endif
            @if($hc->tag)<span class="craft-tag">{{ $hc->tag }}</span>@endif
          </div>

          <div class="craft-right">
            @include('partials.home-heading', ['s' => $hc])

            @if($crafts->isNotEmpty())
              <ul class="craft-grid">
                @foreach($crafts as $c)
                  <li class="craft_item">
                    <span class="item-icon"><i class="fa-solid {{ $c->icon }}"></i></span>
                    <div class="item-txt">
                      <h4>{{ $c->title }}</h4>
                      <p>{{ $c->text }}</p>
                    </div>
                  </li>
                @endforeach
              </ul>
            @endif

            @if($hc->button_text)
              <div class="craft-btn">
                <a href="{{ $href($hc->button_url ?: '/products') }}" class="btn btn-primary">{{ $hc->button_text }}</a>
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== WHY US ===================== --}}
  @if($sec->has('why') && $whyCards->isNotEmpty())
    <section class="home-secL">
      <div class="container">
        @include('partials.home-heading', ['s' => $sec['why']])

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="1.2" data-sm="2" data-lg="4" data-xl="4">
            <div class="swiper-wrapper">
              @foreach($whyCards as $w)
                <div class="swiper-slide">
                  <div class="why_card">
                    <span class="why-icon"><i class="fa-solid {{ $w->icon }}"></i></span>
                    <h4>{{ $w->title }}</h4>
                    <p>{{ $w->text }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
          @include('partials.swiper-arrows')
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== REVIEWS ===================== --}}
  @if($homeReviews->isNotEmpty())
    <section class="home-secM">
      <div class="container">
        <div class="heading">
          <span>Kind Words, Happy Customers</span>
          <h3>Your Love <span>Makes It Special</span></h3>
          <p>Every purchase tells a story. We're grateful to be part of your beautiful moments.</p>
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="1.2" data-sm="2" data-lg="3" data-xl="3">
            <div class="swiper-wrapper">
              @foreach($homeReviews as $r)
                <div class="swiper-slide">
                  <article class="review_card">
                    <div class="rev-stars" aria-label="Rated {{ $r['stars'] }} out of 5">
                      @for($i = 1; $i <= 5; $i++)
                        <i class="{{ $i <= $r['stars'] ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                      @endfor
                    </div>
                    @if($r['title'])
                    <h4 class="rev-title">{{ $r['title'] }}</h4>@endif
                    <p class="rev-text">{{ $r['text'] }}</p>
                    <div class="rev-user">
                      <span class="rev-avatar">{{ mb_strtoupper(mb_substr($r['name'], 0, 1)) }}</span>
                      <div class="rev-meta">
                        <h5>{{ $r['name'] }}
                          @if($r['verified'])<i class="fa-solid fa-circle-check" title="Verified purchase"></i>@endif
                        </h5>
                        <small>{{ $r['product'] }}</small>
                      </div>
                    </div>
                  </article>
                </div>
              @endforeach
            </div>
          </div>
          @include('partials.swiper-arrows')
        </div>
      </div>
    </section>
  @endif

  {{-- ===================== INSTAGRAM ===================== --}}
  @if($sec->has('instagram') && $instaBlocks->isNotEmpty())
    <section class="home-secN">
      <div class="container">
        @include('partials.home-heading', ['s' => $sec['instagram']])

        <div class="insta-grid">
          @foreach($instaBlocks as $block)
            @php $brand = $block['brand']; @endphp
            <div class="insta_block">
              <div class="insta-album">
                @foreach($block['tiles'] as $tile)
                  <a href="{{ $brand->instagram_url }}" target="_blank" rel="noopener" class="insta-tile"
                    aria-label="{{ $brand->name }} on Instagram">
                    <img src="{{ $tile->image_url }}" alt="{{ $tile->title ?: $brand->name }}" loading="lazy" />
                    <span class="tile-over"><i class="fa-brands fa-instagram"></i></span>
                  </a>
                @endforeach
              </div>

              <div class="insta-foot">
                <div class="insta-who">
                  <span class="insta-icon"><i class="fa-brands fa-instagram"></i></span>
                  <div class="insta-name">
                    <h4>{{ $brand->name }}</h4>
                    <span>{{ $brand->instagram_handle }}</span>
                  </div>
                </div>
                <a href="{{ $brand->instagram_url }}" target="_blank" rel="noopener"
                  class="btn btn-outline-primary insta-btn">Follow on Instagram</a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @include('partials.newsletter')

@endsection