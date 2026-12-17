{{-- $s = HomeSection, $br = optional, line break before the highlighted part --}}
<div class="heading">
  @if($s->eyebrow)<span>{{ $s->eyebrow }}</span>@endif
  <h3>{!! nl2br(e($s->title)) !!}@if($s->highlight){!! !empty($br) ? '<br />' : ' ' !!}<span>{{ $s->highlight }}</span>@endif</h3>
  @if($s->description)<p>{{ $s->description }}</p>@endif
</div>