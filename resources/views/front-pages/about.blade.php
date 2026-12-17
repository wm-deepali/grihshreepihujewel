@extends('layouts.app')

@section('title', 'About Us | Grih Shree & Pihu Jewel')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/about/about.css') }}" />
@endpush

@section('content')
  {{-- $about = AboutSection::keyed() (active sections by key) from FrontController@about --}}

  {{-- ================= BANNER ================= --}}
  @php $s = $about->get('banner'); @endphp
  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">About Us</li>
      </ul>

      @if($s)
        <div class="banner-grid">
          <div class="banner-content">
            @if($s->eyebrow)<span class="eyebrow">{{ $s->eyebrow }}</span>@endif
            <h1 class="banner-title">{{ $s->title }}</h1>
            @if($s->description)<p class="banner-desc">{{ $s->description }}</p>@endif

            @if($s->button_1_text && $s->button_1_url)
              <div class="banner-btns">
                <a href="{{ url($s->button_1_url) }}" class="btn btn-primary">
                  {{ $s->button_1_text }}
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 12h16M14 6l6 6-6 6" />
                  </svg>
                </a>
              </div>
            @endif
          </div>

          <div class="banner-visual">
            @if($s->image_url)
              <figure class="vis-main">
                <img src="{{ $s->image_url }}" alt="Grih Shree" />
                <span class="vis-tag"><i></i>Grih Shree</span>
              </figure>
            @endif
            @if($s->image2_url)
              <figure class="vis-sub">
                <img src="{{ $s->image2_url }}" alt="Pihu Jewel" />
                <span class="vis-tag"><i></i>Pihu Jewel</span>
              </figure>
            @endif
          </div>
        </div>
      @endif
    </div>
  </section>

  {{-- ================= OUR STORY ================= --}}
  @php $s = $about->get('story'); @endphp
  @if($s)
    <section class="about-secA">
      <div class="container">
        <div class="story-wrap">
          <div class="story-media">
            @if($s->image_url)
              <figure class="media-a">
                <img src="{{ $s->image_url }}" alt="{{ $s->title }}" loading="lazy" />
              </figure>
            @endif
            @if($s->image2_url)
              <figure class="media-b">
                <img src="{{ $s->image2_url }}" alt="{{ $s->title }}" loading="lazy" />
              </figure>
            @endif
          </div>

          <div class="story-right">
            <div class="heading">
              @if($s->eyebrow)<span>{{ $s->eyebrow }}</span>@endif
              <h3>{{ $s->title }} @if($s->highlight)<br /><span>{{ $s->highlight }}</span>@endif</h3>
            </div>

            @if($s->paragraphs)
              <div class="story-text">
                @foreach($s->paragraphs as $para)
                  <p>{{ $para }}</p>
                @endforeach
              </div>
            @endif

            @if($s->rows->isNotEmpty())
              <ul class="story-stats">
                @foreach($s->rows as $r)
                  <li class="stat_item">
                    <strong><span class="countNum" data-num="{{ (int) ($r['number'] ?? 0) }}" data-num-icon="+">0</span></strong>
                    <small>{{ $r['label'] ?? '' }}</small>
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ================= GET TO KNOW US ================= --}}
  @php $s = $about->get('who'); @endphp
  @if($s && $s->rows->isNotEmpty())
    <section class="about-secB">
      <div class="container">
        <div class="heading">
          @if($s->eyebrow)<span>{{ $s->eyebrow }}</span>@endif
          <h3>{{ $s->title }} @if($s->highlight)<span>{{ $s->highlight }}</span>@endif</h3>
          @if($s->description)<p>{{ $s->description }}</p>@endif
        </div>

        <div class="who-grid">
          @foreach($s->rows as $r)
            @php $href = !empty($r['url']) ? url($r['url']) : null; @endphp
            <article class="who_card">
              <a href="{{ $href ?? '#' }}" class="who-img">
                @if($r['image_url'])
                  <figure>
                    <img src="{{ $r['image_url'] }}" alt="{{ $r['brand'] ?? $r['title'] }}" loading="lazy" />
                  </figure>
                @endif
              </a>
              <div class="who-info">
                @if(!empty($r['brand']))<span class="who-brand">{{ $r['brand'] }}</span>@endif
                <h4>{{ $r['title'] }}</h4>
                @if(!empty($r['text']))<p>{{ $r['text'] }}</p>@endif
                @if($href && !empty($r['cta']))
                  <a href="{{ $href }}" class="who-cta">{{ $r['cta'] }} <i class="fa-solid fa-arrow-right"></i></a>
                @endif
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ================= WHAT WE BELIEVE ================= --}}
  @php $s = $about->get('believe'); @endphp
  @if($s && $s->rows->isNotEmpty())
    <section class="about-secC">
      <div class="container">
        <div class="heading">
          @if($s->eyebrow)<span>{{ $s->eyebrow }}</span>@endif
          <h3>{{ $s->title }} @if($s->highlight)<span>{{ $s->highlight }}</span>@endif</h3>
          @if($s->description)<p>{{ $s->description }}</p>@endif
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="1.2" data-sm="2" data-lg="3" data-xl="3">
            <div class="swiper-wrapper">
              @foreach($s->rows as $r)
                <div class="swiper-slide">
                  <div class="philo_item">
                    @if(!empty($r['icon']))<i class="fa-solid {{ $r['icon'] }} philo-icon"></i>@endif
                    <h4>{{ $r['title'] }}</h4>
                    <p>{{ $r['text'] ?? '' }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ================= YOUR JOURNEY ================= --}}
  @php $s = $about->get('journey'); @endphp
  @if($s && $s->rows->isNotEmpty())
    <section class="about-secD">
      <div class="container">
        <div class="journey-wrap">
          <div class="journey-media">
            @if($s->image_url)
              <figure>
                <img src="{{ $s->image_url }}" alt="{{ $s->title }}" loading="lazy" />
              </figure>
            @endif
            <div class="journey-note">
              <small>Two worlds</small>
              <strong>Grih Shree &amp; Pihu Jewel</strong>
            </div>
          </div>

          <div class="journey-right">
            <div class="heading">
              @if($s->eyebrow)<span>{{ $s->eyebrow }}</span>@endif
              <h3>{{ $s->title }} @if($s->highlight)<br /><span>{{ $s->highlight }}</span>@endif</h3>
              @if($s->description)<p>{{ $s->description }}</p>@endif
            </div>

            <ul class="journey-list">
              @foreach($s->rows as $r)
                <li class="journey_step">
                  <span class="step-icon">@if(!empty($r['icon']))<i class="fa-solid {{ $r['icon'] }}"></i>@endif</span>
                  <div class="step-txt">
                    @if(!empty($r['label']))<small>{{ $r['label'] }}</small>@endif
                    <h4>{{ $r['title'] }}</h4>
                    <p>{{ $r['text'] ?? '' }}</p>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ================= SHOPPING EXPERIENCE ================= --}}
  @php $s = $about->get('experience'); @endphp
  @if($s && $s->rows->isNotEmpty())
    <section class="about-secE">
      <div class="container">
        <div class="heading">
          @if($s->eyebrow)<span>{{ $s->eyebrow }}</span>@endif
          <h3>{{ $s->title }} @if($s->highlight)<span>{{ $s->highlight }}</span>@endif</h3>
          @if($s->description)<p>{{ $s->description }}</p>@endif
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="1.2" data-sm="2" data-lg="4" data-xl="4">
            <div class="swiper-wrapper">
              @foreach($s->rows as $r)
                <div class="swiper-slide">
                  <div class="why_card">
                    <span class="why-icon">@if(!empty($r['icon']))<i class="fa-solid {{ $r['icon'] }}"></i>@endif</span>
                    <h4>{{ $r['title'] }}</h4>
                    <p>{{ $r['text'] ?? '' }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ================= LIFESTYLE TILES ================= --}}
  @php $s = $about->get('lifestyle'); @endphp
  @if($s && $s->rows->isNotEmpty())
    <section class="about-secF">
      <div class="container">
        <div class="heading">
          @if($s->eyebrow)<span>{{ $s->eyebrow }}</span>@endif
          <h3>{{ $s->title }} @if($s->highlight)<span>{{ $s->highlight }}</span>@endif</h3>
          @if($s->description)<p>{{ $s->description }}</p>@endif
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="1.2" data-sm="2" data-lg="3" data-xl="3">
            <div class="swiper-wrapper">
              @foreach($s->rows as $r)
                <div class="swiper-slide">
                  <a href="{{ !empty($r['url']) ? url($r['url']) : '#' }}" class="life_tile">
                    @if($r['image_url'])
                      <figure class="life-img">
                        <img src="{{ $r['image_url'] }}" alt="{{ $r['title'] }}" loading="lazy" />
                      </figure>
                    @endif
                    @if(!empty($r['brand']))<span class="life-brand">{{ $r['brand'] }}</span>@endif
                    <div class="life-panel">
                      @if(!empty($r['label']))<span class="life-label">{{ $r['label'] }}</span>@endif
                      <h4>{{ $r['title'] }}</h4>
                      <p>{{ $r['text'] ?? '' }}</p>
                      <span class="life-cta">Explore <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                  </a>
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ================= CTA ================= --}}
  @php $s = $about->get('cta'); @endphp
  @if($s)
    <section class="about-secG">
      <div class="container">
        <div class="cta-box">
          @if($s->image_url)
            <div class="cta-bg">
              <img src="{{ $s->image_url }}" alt="{{ $s->title }}" loading="lazy" />
            </div>
          @endif

          <div class="cta-content">
            @if($s->eyebrow)<span class="cta-eyebrow">{{ $s->eyebrow }}</span>@endif
            <h2 class="cta-title">{{ $s->title }} @if($s->highlight)<br />{{ $s->highlight }}@endif</h2>
            @if($s->description)<p class="cta-desc">{{ $s->description }}</p>@endif

            <div class="cta-btns">
              @if($s->button_1_text && $s->button_1_url)
                <a href="{{ url($s->button_1_url) }}" class="btn btn-white">{{ $s->button_1_text }} <i class="fa-solid fa-arrow-right"></i></a>
              @endif
              @if($s->button_2_text && $s->button_2_url)
                <a href="{{ url($s->button_2_url) }}" class="btn btn-white">{{ $s->button_2_text }} <i class="fa-solid fa-arrow-right"></i></a>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif
@endsection