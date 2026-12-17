@php
    $names = [
        'number' => 'Number', 'label' => 'Label', 'title' => 'Title', 'text' => 'Text',
        'icon' => 'Icon (Font Awesome class)', 'brand' => 'Brand', 'url' => 'Link',
        'cta' => 'Button Text', 'image' => 'Image',
    ];
    $ilabels = $ic['labels'] ?? [];
@endphp
<div class="item-row" style="border:1px solid var(--border);border-radius:8px;padding:12px 52px 4px 12px;margin-bottom:10px;position:relative">
    <button type="button" class="icon-btn danger" style="position:absolute;top:10px;right:10px"
        onclick="this.closest('.item-row').remove()" title="Remove"><i class="fa fa-trash"></i></button>

    @foreach ($ic['fields'] as $f)
        <div class="field-group" style="margin-bottom:12px">
            <label class="field-label">{{ $ilabels[$f] ?? $names[$f] }}</label>

            @if ($f === 'text')
                <textarea name="items[{{ $i }}][{{ $f }}]" class="field-textarea" maxlength="500">{{ $row[$f] ?? '' }}</textarea>

            @elseif ($f === 'image')
                @php
                    $path = $row['image_old'] ?? ($row['image'] ?? '');
                    $thumb = \App\Models\AboutSection::fileUrl($path);
                @endphp
                @if ($thumb)
                    <img src="{{ $thumb }}" alt="" style="height:60px;border-radius:6px;display:block;margin-bottom:6px">
                @endif
                <input type="hidden" name="items[{{ $i }}][image_old]" value="{{ $path }}">
                <input type="file" name="items[{{ $i }}][image]" class="field-input" accept="image/jpeg,image/png,image/webp">

            @elseif ($f === 'number')
                <input type="number" min="0" name="items[{{ $i }}][{{ $f }}]" class="field-input"
                    value="{{ $row[$f] ?? '' }}">

            @else
                <input type="text" name="items[{{ $i }}][{{ $f }}]" class="field-input" maxlength="160"
                    value="{{ $row[$f] ?? '' }}"
                    @if ($f === 'icon') placeholder="fa-gem" @elseif ($f === 'url') placeholder="/products" @endif>
            @endif
        </div>
    @endforeach
</div>