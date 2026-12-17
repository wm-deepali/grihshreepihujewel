<article class="story_card">
  <a href="{{ $s['url'] }}" class="sc-img">
    <img src="{{ $s['img_url'] }}" alt="{{ $s['alt'] }}" loading="lazy" />
    <span class="sc-brand">{{ $s['brand'] }}</span>
  </a>
  <div class="sc-body">
    <span class="sc-cat">{{ $s['cat'] }}</span>
    <h4><a href="{{ $s['url'] }}">{{ $s['title'] }}</a></h4>
    <p>{{ $s['text'] }}</p>
    <div class="sc-foot">
      <span class="sc-date">
        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
        <time datetime="{{ $s['date']->format('Y-m-d') }}">{{ $s['date']->format('d M Y') }}</time>
      </span>
      <a href="{{ $s['url'] }}" class="sc-link">Read More <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
    </div>
  </div>
</article>