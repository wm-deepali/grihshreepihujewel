@php
    $names = [
        'eyebrow' => 'Eyebrow', 'title' => 'Title', 'highlight' => 'Highlighted Part of Title',
        'description' => 'Description', 'body' => 'Text',
        'button_1_text' => 'Button 1 Text', 'button_1_url' => 'Button 1 Link',
        'button_2_text' => 'Button 2 Text', 'button_2_url' => 'Button 2 Link',
        'image' => 'Image', 'image2' => 'Second Image',
    ];
    $labels = $cfg['labels'] ?? [];
    $textareas = ['description', 'body'];
    $current = fn($f) => $section->{$f} ? ($f === 'image' ? $section->image_url : $section->image2_url) : null;

    $ic = $cfg['items'] ?? null;
    $rows = $ic ? (array) old('items', $section->items ?? []) : [];
    $next = $rows ? max(array_keys($rows)) + 1 : 0;
@endphp
@include('admin.top-header')
<div class="main-section">
    @include('admin.header')
    @include('admin.home._styles')

    <div class="app-content content container-fluid">
        <div class="detail-page">

            <div class="detail-page-header">
                <div>
                    <h1>{{ $cfg['label'] }}</h1>
                    <div class="crumb">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                        <a href="{{ route('admin.about.index') }}">About Page</a><span>›</span>
                        {{ $cfg['label'] }}
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="ok-box">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="err-box"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <form method="POST" action="{{ route('admin.about.update', $key) }}" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="create-layout">
                    <div>
                        <div class="section-card">
                            <div class="section-card-header"><h5>Content</h5></div>
                            <div class="section-card-body">
                                @foreach ($cfg['fields'] as $f)
                                    @continue(in_array($f, ['image', 'image2']))
                                    <div class="field-group">
                                        <label class="field-label">{{ $labels[$f] ?? $names[$f] }}</label>
                                        @if (in_array($f, $textareas))
                                            <textarea name="{{ $f }}" class="field-textarea"
                                                maxlength="{{ $f === 'body' ? 3000 : 1500 }}">{{ old($f, $section->{$f}) }}</textarea>
                                            @if ($f === 'body')
                                                <div class="field-hint">Leave a blank line between paragraphs.</div>
                                            @endif
                                        @else
                                            <input type="text" name="{{ $f }}" class="field-input" maxlength="255"
                                                value="{{ old($f, $section->{$f}) }}"
                                                @if (str_ends_with($f, '_url')) placeholder="/products" @endif>
                                            @if ($f === 'highlight' && !isset($labels['highlight']))
                                                <div class="field-hint">Shown after the title, in the accent colour.</div>
                                            @endif
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if (in_array('image', $cfg['fields']) || in_array('image2', $cfg['fields']))
                            <div class="section-card">
                                <div class="section-card-header"><h5>Images</h5></div>
                                <div class="section-card-body">
                                    @foreach (['image', 'image2'] as $f)
                                        @if (in_array($f, $cfg['fields']))
                                            @include('admin.home._image-field', [
                                                'name' => $f,
                                                'label' => $labels[$f] ?? $names[$f],
                                                'current' => $current($f),
                                            ])
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($ic)
                            <div class="section-card">
                                <div class="section-card-header" style="display:flex;justify-content:space-between;align-items:center">
                                    <h5>{{ $ic['label'] }} <span style="font-weight:400;color:var(--text-hint)">(max {{ $ic['max'] }})</span></h5>
                                    <button type="button" class="btn-secondary-dash" style="padding:5px 12px" onclick="addItem()">
                                        <i class="fa fa-plus"></i> Add
                                    </button>
                                </div>
                                <div class="section-card-body" id="grp-items" data-next="{{ $next }}" data-max="{{ $ic['max'] }}">
                                    @foreach ($rows as $i => $row)
                                        @include('admin.about._item-row', ['i' => $i, 'row' => $row, 'ic' => $ic])
                                    @endforeach
                                </div>
                                <template id="tpl-items">
                                    @include('admin.about._item-row', ['i' => '__i__', 'row' => [], 'ic' => $ic])
                                </template>
                            </div>
                        @endif
                    </div>

                    <div>
                        <div class="section-card">
                            <div class="section-card-header"><h5>Settings</h5></div>
                            <div class="section-card-body" style="padding:14px 20px">
                                <div class="toggle-row">
                                    <div>
                                        <div class="toggle-label">Status</div>
                                        <div class="toggle-sub">Show this section</div>
                                    </div>
                                    <select name="status" class="field-select-sm">
                                        <option value="1" {{ old('status', $section->exists ? (int) $section->status : 1) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $section->exists ? (int) $section->status : 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if ($ic)
                            <div class="section-card">
                                <div class="section-card-body" style="font-size:12.5px;color:var(--text-secondary);line-height:1.8">
                                    Items show in the order listed. Rows with an empty {{ strtolower($ic['labels'][$ic['primary']] ?? $ic['primary']) }} are ignored on save.
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="action-bar">
                    <a href="{{ route('admin.about.index') }}" class="btn-secondary-dash">Back</a>
                    <button type="submit" class="btn-primary-dash"><i class="fa fa-save"></i> Save Section</button>
                </div>
            </form>

        </div>
    </div>
</div>
@include('admin.footer')

<script>
    function addItem() {
        const box = document.getElementById('grp-items');
        if (box.children.length >= Number(box.dataset.max)) {
            alert('You can add up to ' + box.dataset.max + ' items here.');
            return;
        }
        const i = Number(box.dataset.next);
        box.dataset.next = i + 1;
        box.insertAdjacentHTML('beforeend', document.getElementById('tpl-items').innerHTML.replaceAll('__i__', i));
    }
</script>