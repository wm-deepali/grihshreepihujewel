@extends('layouts.app')

@section('title', 'Contact Us | Grih Shree & Pihu Jewel')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/contact/contact.css') }}" />
@endpush

@php
  // $contact, $faqs, $brandForms and $topics come from FrontController@contact
  $hours = $contact['hours'];

  // tab to open: the brand that was just submitted (validation error / success), else the first
  $activeBrand = old('brand', $brandForms->first()['brand'] ?? null);

  $steps = [
    ['01', 'Choose your brand', 'Pick Grih Shree or Pihu Jewel from the tabs.'],
    ['02', 'Share your query', 'Select what you need help with and add a few details.'],
    ['03', 'We get back to you', 'The right team will reply on your phone or email.'],
  ];
@endphp

@section('content')
  {{-- ================= BANNER ================= --}}
  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Contact Us</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">We're Here to Help</span>
          <h1 class="banner-title">We'd Love to Hear From You.</h1>
          <p class="banner-desc">
            Have a question about our collections, need help with an order or simply want to know more? We're here to
            make your experience with Grih Shree &amp; Pihu Jewel smooth and enjoyable.
          </p>
        </div>

        <div class="banner-visual">
          <figure class="vis-main">
            <img src="{{ asset('assets/images/home/banner2.jpg') }}" alt="Grih Shree" />
            <span class="vis-tag"><i></i>Grih Shree</span>
          </figure>
          <figure class="vis-sub">
            <img src="{{ asset('assets/images/home/jewellery.jpg') }}" alt="Pihu Jewel" />
            <span class="vis-tag"><i></i>Pihu Jewel</span>
          </figure>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= A : CONTACT CARDS ================= --}}
  <section class="contact-secA">
    <div class="container">
      <div class="heading">
        <span>Let's Connect</span>
        <h3>We're Just a <span>Message Away</span></h3>
        <p>
          Whether you have a question about home essentials or need assistance with jewellery, choose the easiest way
          to reach our team.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper fourSlider" data-mob="1.2" data-sm="2" data-lg="4" data-xl="4">
          <div class="swiper-wrapper">

            @if($contact['tel'])
              <div class="swiper-slide">
                <div class="contact_card">
                  <span class="contact-icon"><i class="fa-solid fa-phone"></i></span>
                  <h4>Call Us</h4>
                  <a href="tel:{{ $contact['tel'] }}" class="contact-main">{{ $contact['phone'] }}</a>
                  @if($hours->isNotEmpty())
                    <p>{{ $hours->first() }}</p>
                  @endif
                  <a href="tel:{{ $contact['tel'] }}" class="contact-cta">Call Now <i
                      class="fa-solid fa-arrow-right"></i></a>
                </div>
              </div>
            @endif

            @if($contact['whatsapp'])
              <div class="swiper-slide">
                <div class="contact_card">
                  <span class="contact-icon"><i class="fa-brands fa-whatsapp"></i></span>
                  <h4>WhatsApp Us</h4>
                  <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener"
                    class="contact-main">{{ $contact['whatsapp_text'] }}</a>
                  <p>Quick assistance for your queries</p>
                  <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="contact-cta">Chat With Us <i
                      class="fa-solid fa-arrow-right"></i></a>
                </div>
              </div>
            @endif

            @if($contact['email'])
              <div class="swiper-slide">
                <div class="contact_card">
                  <span class="contact-icon"><i class="fa-solid fa-envelope"></i></span>
                  <h4>Email Us</h4>
                  <a href="mailto:{{ $contact['email'] }}" class="contact-main">{{ $contact['email'] }}</a>
                  <p>We aim to reply within one business day.</p>
                  <a href="mailto:{{ $contact['email'] }}" class="contact-cta">Send an Email <i
                      class="fa-solid fa-arrow-right"></i></a>
                </div>
              </div>
            @endif

            @if($hours->isNotEmpty())
              <div class="swiper-slide">
                <div class="contact_card">
                  <span class="contact-icon"><i class="fa-solid fa-clock"></i></span>
                  <h4>Business Hours</h4>
                  <span class="contact-main">{{ $hours[0] }}</span>
                  @if($hours->count() > 1)<span class="contact-time">{{ $hours[1] }}</span>@endif
                  @foreach($hours->slice(2) as $line)
                  <p>{{ $line }}</p>@endforeach
                </div>
              </div>
            @endif

          </div>
        </div>

        <div class="swiper-group">
          <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous"><i
              class="fa-solid fa-chevron-left"></i></button>
          <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next"><i
              class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= B : CONTACT FORM ================= --}}
  <section class="contact-secB" id="contactForm">
    <div class="container">
      <div class="cf-wrap">
        {{-- LEFT --}}
        <div class="cf-left">
          <div class="heading">
            <span>Send Us a Message</span>
            <h3>How Can <span>We Help?</span></h3>
            <p>
              Tell us a little about what you're looking for. Whether it's a product enquiry, an order question or a
              gifting idea, choose the right brand and share the details. Our team will take it from there.
            </p>
          </div>

          <figure class="cf-media">
            <img src="{{ asset('assets/images/home/moments.jpg') }}" alt="Home decor and jewellery" loading="lazy" />
            <span class="cf-tag">Home Decor &middot; Jewellery</span>
          </figure>

          <ul class="cf-steps">
            @foreach($steps as [$no, $title, $text])
              <li>
                <span class="step-no">{{ $no }}</span>
                <div>
                  <h4>{{ $title }}</h4>
                  <p>{{ $text }}</p>
                </div>
              </li>
            @endforeach
          </ul>
        </div>

        {{-- RIGHT --}}
        <div class="cf-right">
          <div class="cf-card">
            <ul class="tab-nav">
              @foreach($brandForms as $f)
                <li data-tab="{{ $f['tab'] }}" class="{{ $f['brand'] === $activeBrand ? 'active' : '' }}">
                  <span class="tab-ico"><i class="fa-solid {{ $f['icon'] }}"></i></span>
                  <span class="tab-txt"><b>{{ $f['brand'] }}</b>@if($f['sub'])<small>{{ $f['sub'] }}</small>@endif</span>
                </li>
              @endforeach
            </ul>

            <div class="tab-nav-content">
              @foreach($brandForms as $f)
                @php
                  $k = $f['key'];
                  $mine = old('brand') === $f['brand'];            // this form was the one submitted
                  $val = fn($n) => $mine ? old($n) : '';
                  $err = fn($n) => $mine ? $errors->first($n) : '';
                @endphp

                <div class="tabs {{ $f['brand'] === $activeBrand ? 'active' : '' }}" data-tab="{{ $f['tab'] }}">
                  <div class="cf-body">
                    <p class="cf-intro">{{ $f['intro'] }}</p>

                    @if(session('success') && $f['brand'] === $activeBrand)
                      <div class="cf-alert cf-alert-success" role="status">{{ session('success') }}</div>
                    @endif

                    <form class="form" action="{{ route('contact.store') }}" method="post" novalidate>
                      @csrf
                      <input type="hidden" name="brand" value="{{ $f['brand'] }}" />

                      <span class="cf-title">I need help with</span>
                      <div class="cf-chips">
                        @foreach($topics as $i => $topic)
                          @php $checked = $mine ? old('topic') === $topic : $i === 0; @endphp
                          <input type="radio" id="{{ $k }}-t{{ $i + 1 }}" name="topic" value="{{ $topic }}" {{ $checked ? 'checked' : '' }} />
                          <label for="{{ $k }}-t{{ $i + 1 }}">{{ $topic }}</label>
                        @endforeach
                      </div>
                      @if($err('topic'))<span class="error" style="display:block">{{ $err('topic') }}</span>@endif

                      <div class="form-grid">
                        <div class="form-group">
                          <input type="text" id="{{ $k }}-name" name="name" value="{{ $val('name') }}" placeholder=" "
                            autocomplete="name" maxlength="100" required />
                          <label for="{{ $k }}-name">Full Name*</label>
                          <span class="error">{{ $err('name') }}</span>
                        </div>
                        <div class="form-group">
                          <input type="tel" id="{{ $k }}-phone" name="phone" value="{{ $val('phone') }}" placeholder=" "
                            autocomplete="tel" maxlength="20" required />
                          <label for="{{ $k }}-phone">Phone Number*</label>
                          <span class="error">{{ $err('phone') }}</span>
                        </div>
                        <div class="form-group">
                          <input type="email" id="{{ $k }}-email" name="email" value="{{ $val('email') }}" placeholder=" "
                            autocomplete="email" maxlength="150" required />
                          <label for="{{ $k }}-email">Email Address*</label>
                          <span class="error">{{ $err('email') }}</span>
                        </div>
                        <div class="form-group">
                          <select id="{{ $k }}-cat" name="category_id" required>
                            <option value="" disabled {{ $val('category_id') ? '' : 'selected' }}>Category*</option>
                            @foreach($f['categories'] as $cat)
                              <option value="{{ $cat->id }}" {{ (string) $val('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                          </select>
                          <label for="{{ $k }}-cat">Category*</label>
                          <span class="error">{{ $err('category_id') }}</span>
                        </div>
                        <div class="form-group full msg-group">
                          <textarea id="{{ $k }}-msg" name="message" placeholder=" " maxlength="2000"
                            required>{{ $val('message') }}</textarea>
                          <label for="{{ $k }}-msg">Your Message*</label>
                          <span class="error">{{ $err('message') }}</span>
                        </div>
                      </div>

                      <div class="submit-grp">
                        <button type="submit" class="btn btn-primary">Send Message <i
                            class="fa-solid fa-arrow-right-long"></i></button>
                        <span class="cf-note"><i class="fa-solid fa-lock"></i>Your details are safe with us.</span>
                      </div>
                    </form>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= C : VISIT US ================= --}}
  @if($contact['address'] || $contact['map_src'])
    <section class="contact-secC">
      <div class="container">
        <div class="visit-wrap">
          <div class="visit-info">
            <div class="heading">
              <span>Come Say Hello</span>
              <h3>Visit <span>Us</span></h3>
              <p>Prefer connecting in person? We'd love to welcome you. Find our location and plan your visit.</p>
            </div>

            <ul class="visit-list">
              @if($contact['address'])
                <li class="visit_item">
                  <span class="visit-icon"><i class="fa-solid fa-location-dot"></i></span>
                  <div class="visit-txt">
                    <small>Our Location</small>
                    <address>{{ $contact['address'] }}</address>
                  </div>
                </li>
              @endif

              @if($hours->isNotEmpty())
                <li class="visit_item">
                  <span class="visit-icon"><i class="fa-solid fa-clock"></i></span>
                  <div class="visit-txt">
                    <small>Business Hours</small>
                    @foreach($hours as $line)
                    <p>{{ $line }}</p>@endforeach
                  </div>
                </li>
              @endif

              @if($contact['tel'])
                <li class="visit_item">
                  <span class="visit-icon"><i class="fa-solid fa-phone"></i></span>
                  <div class="visit-txt">
                    <small>Phone</small>
                    <a href="tel:{{ $contact['tel'] }}">{{ $contact['phone'] }}</a>
                  </div>
                </li>
              @endif
            </ul>

            @if($contact['directions_url'])
              <div class="visit-btn">
                <a href="{{ $contact['directions_url'] }}" target="_blank" rel="noopener" class="btn btn-primary">
                  Get Directions <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            @endif
          </div>

          @if($contact['map_src'])
            <div class="visit-map">
              <iframe title="Our store location on Google Maps" src="{{ $contact['map_src'] }}" width="600" height="450"
                style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          @endif
        </div>
      </div>
    </section>
  @endif

  {{-- ================= E : FAQ ================= --}}
  @if($faqs->isNotEmpty())
    <section class="contact-secE">
      <div class="container">
        <div class="faq-wrap">
          <div class="faq-left">
            <div class="heading">
              <span>Need a Quick Answer?</span>
              <h3>Before You <span>Write to Us</span></h3>
              <p>
                You may find what you're looking for in our frequently asked questions. Explore helpful information about
                orders, delivery, products and more.
              </p>
            </div>

            <div class="faq-help">
              <h4>Did not find your answer?</h4>
              <p>Talk to our team directly.</p>
              @if($contact['tel'])
                <a href="tel:{{ $contact['tel'] }}" class="btn btn-primary"><i class="fa-solid fa-phone"></i> Call Us Now</a>
              @else
                <a href="#contactForm" class="btn btn-primary">Send an Enquiry</a>
              @endif
            </div>
          </div>

          <div class="faq-right">
            <div class="accordion-wrapper">
              @foreach($faqs as $faq)
                <div class="accordion-item">
                  <div class="accordion-header">
                    <h4>{{ $faq->question }}</h4>
                    <span class="accordion-icon">+</span>
                  </div>
                  <div class="accordion-content">{!! strip_tags($faq->answer, '<p><br><ul><ol><li><strong><b><em><i><a>') !!}
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- ================= D : CTA ================= --}}
  <section class="contact-secD">
    <div class="container">
      <div class="cta-card">
        <div class="cta-content">
          <div class="heading">
            <span>We're Always Happy to Help</span>
            <h3>Still Have a Question?</h3>
            <p>
              Couldn't find the answer you were looking for? Send us a message or connect with our team. We're here to
              help you find the right answers.
            </p>
          </div>

          <div class="cta-btns">
            <a href="#contactForm" class="btn btn-white cta-btn">Send an Enquiry <i
                class="fa-solid fa-arrow-right"></i></a>
            @if($contact['whatsapp'])
              <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="btn btn-white cta-btn">Chat on
                WhatsApp <i class="fa-brands fa-whatsapp"></i></a>
            @endif
          </div>
        </div>

        <div class="cta-img">
          <img src="{{ asset('assets/images/home/jewellery.jpg') }}" alt="Get in touch with Grih Shree and Pihu Jewel"
            loading="lazy" />
        </div>
      </div>
    </div>
  </section>
@endsection