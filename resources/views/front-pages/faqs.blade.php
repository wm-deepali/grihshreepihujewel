@extends('layouts.app')

@section('title', 'Faqs | Grih Shree & Pihu Jewel')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/faqs/faqs.css') }}" />
@endpush

@php
  // whatsapp link from Setting (digits only; 10 digit numbers get the India code)
  $waDigits = preg_replace('/\D/', '', (string) ($general->whatsapp ?? ''));
  if (strlen($waDigits) === 10) {
    $waDigits = '91' . $waDigits;
  }
  $waUrl = $waDigits ? 'https://wa.me/' . $waDigits : null;

  // "fa-credit-card" -> "fa-solid fa-credit-card"; full classes ("fa-regular fa-gem") stay as they are
  $iconClass = fn($icon) => blank($icon)
    ? 'fa-solid fa-circle-question'
    : (str_contains(trim($icon), ' ') ? trim($icon) : 'fa-solid ' . trim($icon));

  // answers may contain admin-written html; plain text keeps its line breaks
  $answerHtml = fn($a) => (string) $a === strip_tags((string) $a) ? nl2br(e((string) $a)) : (string) $a;

  // active dynamic pages, used so links never point to a missing page
  $livePages = \App\Models\DynamicPage::active()
    ->whereIn('slug', ['returns-exchange', 'shipping-policy'])
    ->pluck('slug');
  $hasReturns = $livePages->contains('returns-exchange');
  $hasShipping = $livePages->contains('shipping-policy');
@endphp

@section('content')
  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">FAQs</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Help &amp; Information</span>
          <h1 class="banner-title">Answers to Everything You Wonder</h1>
          <p class="banner-desc">
            Quick answers about orders, delivery, returns, home essentials and jewellery, all in one place.
          </p>
        </div>

        <div class="banner-visual">
          <figure class="vis-main">
            <img src="{{ asset('assets/images/home/banner2.jpg') }}" alt="Grih Shree home and living" />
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

  @if($faqCategories->isNotEmpty())
    <section class="faq-secA">
      <div class="container">
        <div class="heading">
          <span>Need Some Help?</span>
          <h3>Find Your Answer <br /><span>in a Minute</span></h3>
          <p>Pick a topic and open a question. Still stuck? Our team is one message away.</p>
        </div>

        <div class="faq-layout">
          <div class="faq-side">
            <ul class="tab-nav">
              @foreach($faqCategories as $cat)
                <li class="{{ $loop->first ? 'active' : '' }}" data-tab="{{ $loop->iteration }}">
                  <span class="tab-ico"><i class="{{ $iconClass($cat->icon) }}"></i></span>
                  <span class="tab-txt">{{ $cat->name }}</span>
                  <span class="tab-arr"><i class="fa-solid fa-arrow-right"></i></span>
                </li>
              @endforeach
            </ul>

            <div class="aside-card aside-help">
              <span class="ah-icon"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
              <small>Still Have a Question?</small>
              <h4>Talk to Our Team</h4>
              <p>We usually reply within one business day.</p>
              @if($waUrl)
                <a href="{{ $waUrl }}" class="btn btn-white" target="_blank" rel="noopener">
                  <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
                </a>
              @else
                <a href="{{ route('contact') }}" class="btn btn-white">
                  <i class="fa-solid fa-envelope" aria-hidden="true"></i> Contact Us
                </a>
              @endif
            </div>
          </div>

          <div class="faq-main">
            <div class="tab-nav-content">
              @foreach($faqCategories as $cat)
                <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $loop->iteration }}">
                  <div class="accordion-wrapper">
                    @foreach($cat->faqs as $faq)
                      <div class="accordion-item">
                        <button type="button" class="accordion-header">
                          <h4>{{ $faq->question }}</h4>
                          <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                          <p>{!! $answerHtml($faq->answer) !!}</p>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>

            <div class="aside-card aside-links">
              <h4>Quick Links</h4>
              <ul>
                <li>
                  <a href="{{ route('user.dashboard.index') }}"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Track Order</a>
                </li>
                @if($hasReturns)
                  <li>
                    <a href="{{ route('page.show', 'returns-exchange') }}"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Returns &amp; Exchange</a>
                  </li>
                @endif
                @if($hasShipping)
                  <li>
                    <a href="{{ route('page.show', 'shipping-policy') }}"><i class="fa-solid fa-box" aria-hidden="true"></i> Shipping Policy</a>
                  </li>
                @endif
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif

  <section class="faq-secB">
    <div class="container">
      <div class="heading">
        <span>Quick Help</span>
        <h3>Things People <span>Ask Most</span></h3>
      </div>

      <div class="help-grid">
        <a href="{{ route('user.dashboard.index') }}" class="help_card">
          <span class="hc-icon"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
          <h4>Track Your Order</h4>
          <p>See where your parcel is right now.</p>
          <span class="hc-link">Track Now <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></span>
        </a>
        @if($hasReturns)
          <a href="{{ route('page.show', 'returns-exchange') }}" class="help_card">
            <span class="hc-icon"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></span>
            <h4>Returns &amp; Exchange</h4>
            <p>Simple steps if something is not right.</p>
            <span class="hc-link">Read Policy <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></span>
          </a>
        @endif
        <a href="{{ route('blogs') }}" class="help_card">
          <span class="hc-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
          <h4>Care &amp; Styling Guides</h4>
          <p>Ideas from our journal for home and jewellery.</p>
          <span class="hc-link">Read Journal <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></span>
        </a>
        <a href="{{ route('contact') }}" class="help_card">
          <span class="hc-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
          <h4>Contact Us</h4>
          <p>Write to us and we will help you out.</p>
          <span class="hc-link">Get in Touch <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></span>
        </a>
      </div>
    </div>
  </section>

  <section class="contact-secD">
    <div class="container">
      <div class="cta-card">
        <div class="cta-content">
          <div class="heading">
            <span>We're Always Happy to Help</span>
            <h3>Still Have a Question?</h3>
            <p>
              Couldn't find the answer you were looking for? Send us a message or connect with our team. We're here
              to help you find the right answers.
            </p>
          </div>

          <div class="cta-btns">
            <a href="{{ route('contact') }}#contactForm" class="btn btn-white cta-btn">
              Send an Enquiry <i class="fa-solid fa-arrow-right"></i>
            </a>
            @if($waUrl)
              <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-white cta-btn">
                Chat on WhatsApp <i class="fa-brands fa-whatsapp"></i>
              </a>
            @endif
          </div>
        </div>

        <div class="cta-img">
          <img src="{{ asset('assets/images/home/jewellery.jpg') }}"
            alt="Get in touch with Grih Shree and Pihu Jewel" loading="lazy" />
        </div>
      </div>
    </div>
  </section>
@endsection