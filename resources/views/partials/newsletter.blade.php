{{-- ===================== NEWSLETTER (shared: home, category, products) ===================== --}}
<section class="home-secO">
  <div class="container">
    <div class="news-card">
      <div class="news-content">
        <div class="heading">
          <span>{{ $nlEyebrow ?? 'A Note from Our World' }}</span>
          <h3>{{ $nlTitle ?? 'Beautiful Things Are Worth Sharing' }}</h3>
          <p>
            {{ $nlText ?? 'Sign up to discover new arrivals, special collections, festive inspiration and exclusive updates from Grih Shree & Pihu Jewel.' }}
          </p>
        </div>
        <form class="form news-form" id="newsletterForm" action="{{ route('newsletter.subscribe') }}" method="post"
          novalidate>
          @csrf
          {{-- honeypot --}}
          <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true"
            style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" />

          <div class="news-row">
            <div class="form-group news-field">
              <input type="email" id="newsEmail" name="email" placeholder=" " autocomplete="email" required />
              <label for="newsEmail">Enter your email address</label>
            </div>
            <button type="submit" class="btn btn-white news-btn">
              <span class="news-btn-text">Subscribe</span> <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>
          <p class="news-msg" id="newsMsg" role="status" aria-live="polite" hidden></p>
        </form>
      </div>

      <div class="news-img">
        <img src="{{ asset('assets/images/home/jewellery.jpg') }}" alt="Grih Shree and Pihu Jewel" loading="lazy" />
      </div>
    </div>
  </div>
</section>

@push('scripts')
  <script>
    (function () {
      const form = document.getElementById('newsletterForm');
      if (!form) return;

      const msg = document.getElementById('newsMsg');
      const btn = form.querySelector('.news-btn');
      const btnText = form.querySelector('.news-btn-text');

      function show(text, ok) {
        msg.textContent = text;
        msg.hidden = false;
        msg.style.color = ok ? '#b9f6ca' : '#ffcdd2';
        msg.style.marginTop = '10px';
        msg.style.fontSize = '14px';
      }

      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        msg.hidden = true;

        const email = form.email.value.trim();
        if (!email) { show('Please enter your email address.', false); return; }

        btn.disabled = true;
        btnText.textContent = 'Please wait...';

        try {
          const res = await fetch(form.action, {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value,
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ email: email, website: form.website.value })
          });

          const data = await res.json().catch(() => ({}));

          if (res.ok && data.status) {
            show(data.message, true);
            form.reset();
          } else if (res.status === 422) {
            const first = data.errors ? Object.values(data.errors)[0][0] : data.message;
            show(first || 'Please enter a valid email address.', false);
          } else if (res.status === 429) {
            show('Too many attempts. Please try again in a minute.', false);
          } else {
            show('Something went wrong. Please try again.', false);
          }
        } catch (err) {
          show('Network error. Please try again.', false);
        } finally {
          btn.disabled = false;
          btnText.textContent = 'Subscribe';
        }
      });
    })();
  </script>
@endpush