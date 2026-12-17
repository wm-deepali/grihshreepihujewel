@extends('layouts.app')

@section('title', ($blog->meta_title ?: $blog->title) . ' | Grih Shree & Pihu Jewel')
@section('meta_description', $blog->meta_description ?: \Illuminate\Support\Str::limit(strip_tags((string) ($blog->short_description ?: $blog->content)), 155))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/blog-detail/blog-detail.css') }}" />
@endpush

@php
  $siteName = 'Grih Shree & Pihu Jewel';
  $author   = $blog->author ?: $siteName;
  $pageUrl  = urlencode(route('blog.show', $blog->slug));
  $pageText = urlencode($blog->title);

  $card = fn($b) => [
    'img_url' => $b->image_url,
    'alt'     => $b->title,
    'brand'   => $b->author ?: $siteName,
    'cat'     => $b->category ?: 'Stories',
    'title'   => $b->title,
    'text'    => $b->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $b->content), 110),
    'url'     => route('blog.show', $b->slug),
    'date'    => $b->display_date,
  ];
@endphp

@section('content')
  {{-- ================= BANNER ================= --}}
  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="{{ route('blogs') }}">Blog</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">{{ \Illuminate\Support\Str::limit($blog->title, 40) }}</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          @if($blog->category)<span class="eyebrow">{{ $blog->category }}</span>@endif
          <h1 class="banner-title">{{ $blog->title }}</h1>
          @if($blog->short_description)
            <p class="banner-desc">{{ $blog->short_description }}</p>
          @endif
        </div>

        <div class="banner-visual">
          <figure class="vis-main">
            <img src="{{ asset('assets/images/home/moments.jpg') }}" alt="{{ $blog->title }}" />
            <span class="vis-tag"><i></i>Grih Shree</span>
          </figure>
          <figure class="vis-sub">
            <img src="{{ asset('assets/images/home/jewellery.jpg') }}" alt="Pihu Jewel jewellery" />
            <span class="vis-tag"><i></i>Pihu Jewel</span>
          </figure>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= ARTICLE ================= --}}
  <section class="detail-secA">
    <div class="container">
      <div class="detail-layout">
        <div class="detail-rail">
          <span>Share</span>
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ $pageUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://twitter.com/intent/tweet?url={{ $pageUrl }}&text={{ $pageText }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="https://wa.me/?text={{ $pageText }}%20{{ $pageUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          <button type="button" class="copyLink" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

        <article class="detail-article">
          <ul class="detail-meta">
            @if($blog->category)<li class="dm-cat">{{ $blog->category }}</li>@endif
            <li>
              <i class="fa-regular fa-calendar" aria-hidden="true"></i>
              <time datetime="{{ $blog->display_date->format('Y-m-d') }}">{{ $blog->display_date->format('d M Y') }}</time>
            </li>
            <li><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $blog->read_time }} min read</li>
            <li><i class="fa-solid fa-gem" aria-hidden="true"></i> {{ $author }}</li>
          </ul>

          <figure class="detail-cover">
            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" />
            @if($blog->category)<span class="dc-tag">{{ $blog->category }}</span>@endif
          </figure>

          <div class="blog-content">
            {!! $blog->body_html !!}
          </div>

          @if(count($blog->tags_list))
            <div class="detail-foot">
              <span class="df-label">Tags:</span>
              <ul class="detail-tags" aria-label="Tags">
                @foreach($blog->tags_list as $tag)
                  <li><a href="{{ route('blogs', ['tag' => $tag]) }}">{{ $tag }}</a></li>
                @endforeach
              </ul>
            </div>
          @endif
        </article>
      </div>

      <div class="more-grid">
        <div class="more-card more-author">
          <span class="ma-avatar"><i class="fa-regular fa-user" aria-hidden="true"></i></span>
          <small>Written by</small>
          <h4>{{ $author }}</h4>
          <p>Simple ideas for beautiful living, jewellery styling and meaningful gifting.</p>
        </div>

        @if($recent->isNotEmpty())
          <div class="more-card more-recent">
            <h4>Recent Stories</h4>
            <ul>
              @foreach($recent as $r)
                <li>
                  <a href="{{ route('blog.show', $r->slug) }}" class="mr-img">
                    <img src="{{ $r->image_url }}" alt="{{ $r->title }}" loading="lazy" />
                  </a>
                  <div>
                    <a href="{{ route('blog.show', $r->slug) }}">{{ $r->title }}</a>
                    <small>{{ $r->display_date->format('d M Y') }}</small>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="more-card more-shop">
          <small>Ready to Shop?</small>
          <h4>Bring It Home</h4>
          <p>Explore home essentials and jewellery chosen with care.</p>
          <div class="shop-btns">
            <a href="{{ route('products') }}" class="btn btn-white">Shop Home &amp; Living</a>
            <a href="{{ route('products') }}" class="btn btn-outline-white">Explore Jewellery</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= RELATED STORIES ================= --}}
  @if($related->isNotEmpty())
    <section class="detail-secB">
      <div class="container">
        <div class="heading">
          <span>Keep Reading</span>
          <h3>Related <span>Stories</span></h3>
          <p>More from the journal, picked for you.</p>
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
            <div class="swiper-wrapper">
              @foreach($related as $r)
                <div class="swiper-slide">
                  @include('partials.story-card', ['s' => $card($r)])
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
@endsection