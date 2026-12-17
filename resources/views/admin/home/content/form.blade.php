@include('admin.top-header')
<div class="main-section">
    @include('admin.header')
    @include('admin.home._styles')

    <style>
        .hb-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding: 20px; }
        .hb-grid .full { grid-column: 1 / -1; }
        .hb-label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px; }
        .hb-hint { font-size: 11.5px; color: var(--text-hint); margin-top: 4px; }
        .hb-err { font-size: 12px; color: #c0392b; margin-top: 4px; }
        .hb-grid .field-input { width: 100%; }
        .hb-preview { max-width: 220px; max-height: 124px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); margin-top: 8px; display: block; }
        .hb-foot { display: flex; gap: 10px; padding: 0 20px 20px; }
        .hb-check { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; }
        @media (max-width: 768px) { .hb-grid { grid-template-columns: 1fr; } }
    </style>

    @php
        $files = ['image', 'image_2', 'video'];
        $wide = ['title', 'text', 'description'];
    @endphp

    <div class="app-content content container-fluid">
        <div class="detail-page">

            <div class="detail-page-header">
                <div>
                    <h1>{{ $title }}</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                        <a href="{{ route('admin.home-page.index') }}">Manage Home Page</a><span>›</span>
                        @if ($back)
                            <a href="{{ $back[1] }}">{{ $back[0] }}</a><span>›</span>
                        @endif
                        {{ $crumb }}
                    </div>
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data" action="{{ $action }}">
                @csrf
                @if ($method === 'PUT') @method('PUT') @endif

                <div class="section-card">
                    <div class="hb-grid">

                        @foreach ($fields as $name => $label)
                            @php
                                $val = old($name, data_get($model, $name, ''));
                                $current = in_array($name, $files, true) ? \App\Models\HomeSection::mediaUrl(data_get($model, $name)) : null;
                            @endphp

                            <div class="{{ in_array($name, $wide, true) ? 'full' : '' }}">
                                <label class="hb-label">{{ $label }}</label>

                                @if (in_array($name, $files, true))
                                    <input type="file" name="{{ $name }}" class="field-input"
                                        accept="{{ $name === 'video' ? 'video/mp4,video/webm' : 'image/*' }}">
                                    <div class="hb-hint">
                                        {{ $name === 'video' ? 'MP4 or WebM, max 50 MB.' : 'JPG, PNG or WebP, max 4 MB.' }}
                                        @if ($current) Leave empty to keep the current file. @endif
                                    </div>
                                    @if ($current && $name === 'video')
                                        <div class="hb-hint"><a href="{{ $current }}" target="_blank">View current video</a></div>
                                    @elseif ($current)
                                        <img class="hb-preview" src="{{ $current }}" alt="">
                                    @endif

                                @elseif (in_array($name, $wide, true))
                                    <textarea name="{{ $name }}" rows="{{ $name === 'title' ? 2 : 3 }}" class="field-input">{{ $val }}</textarea>
                                    @if ($name === 'title')
                                        <div class="hb-hint">Press Enter to start a new line where the design has one.</div>
                                    @endif

                                @elseif ($name === 'coupon_id')
                                    <select name="coupon_id" class="field-input">
                                        <option value="">— None —</option>
                                        @foreach ($coupons as $c)
                                            <option value="{{ $c->id }}" @selected((string) $val === (string) $c->id)>{{ $c->code }}</option>
                                        @endforeach
                                    </select>
                                    <div class="hb-hint">Shows a copy-code box under the offer.</div>

                                @elseif ($name === 'brand_id')
                                    <select name="brand_id" class="field-input" required>
                                        <option value="">— Select brand —</option>
                                        @foreach ($brands as $b)
                                            <option value="{{ $b->id }}" @selected((string) $val === (string) $b->id)>{{ $b->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="hb-hint">The Instagram link and handle come from the brand.</div>

                                @elseif ($name === 'value')
                                    <input type="number" name="value" class="field-input" min="0" value="{{ $val }}">

                                @else
                                    <input type="text" name="{{ $name }}" class="field-input" value="{{ $val }}">
                                @endif

                                @error($name)<div class="hb-err">{{ $message }}</div>@enderror
                            </div>
                        @endforeach

                        @if ($withSort)
                            <div>
                                <label class="hb-label">Display order</label>
                                <input type="number" name="sort_order" class="field-input" min="0" max="9999"
                                    value="{{ old('sort_order', $model->sort_order ?? 0) }}">
                                <div class="hb-hint">Smaller numbers show first.</div>
                            </div>
                        @endif

                        <div style="display:flex;align-items:flex-end">
                            <label class="hb-check">
                                <input type="checkbox" name="status" value="1"
                                    {{ old('status', $model->exists ? $model->status : true) ? 'checked' : '' }}> {{ $statusLabel }}
                            </label>
                        </div>

                    </div>

                    <div class="hb-foot">
                        <button type="submit" class="btn-primary-dash"><i class="fa fa-save"></i> Save</button>
                        <a href="{{ $cancel }}" class="btn-secondary-dash">Cancel</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@include('admin.footer')