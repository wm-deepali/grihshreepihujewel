<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Traits\StoresHomeImages;
use Illuminate\Http\Request;

class AboutPageController extends Controller
{
    use StoresHomeImages;

    private const IMAGE_FIELDS = ['image', 'image2'];

    public function index()
    {
        // all sections (active or not), keyed by `key`
        $sections = AboutSection::all()->keyBy('key');

        return view('admin.about.index', compact('sections'));
    }

    public function edit(string $key)
    {
        $cfg = $this->config($key);

        $section = AboutSection::firstOrNew(['key' => $key]);

        return view('admin.about.edit', compact('key', 'cfg', 'section'));
    }

    public function update(Request $request, string $key)
    {
        $cfg = $this->config($key);

        $request->validate($this->rules($cfg));

        $section = AboutSection::firstOrNew(['key' => $key]);

        $data = $request->only(array_diff($cfg['fields'], self::IMAGE_FIELDS));
        $data['status'] = $request->boolean('status');
        $data['sort_order'] = (int) array_search($key, array_keys(AboutSection::SECTIONS));

        foreach (array_intersect(self::IMAGE_FIELDS, $cfg['fields']) as $field) {
            if ($request->hasFile($field)) {
                $this->deleteStored($section->{$field});
                $data[$field] = $this->compressAndStore($request->file($field), 'about', 1400);
            }
        }

        if (!empty($cfg['items'])) {
            $data['items'] = $this->buildItems($request, $cfg['items'], $section);
        }

        $section->fill($data)->save();

        return redirect()->route('admin.about.edit', $key)->with('success', $cfg['label'] . ' saved successfully.');
    }

    // repeated rows -> array for the `items` JSON column (row order = display order)
    private function buildItems(Request $request, array $ic, AboutSection $section): array
    {
        $hasImage = in_array('image', $ic['fields']);
        $oldImages = collect($section->items ?? [])->pluck('image')->filter()->values();

        $items = [];

        foreach ((array) $request->input('items', []) as $i => $row) {
            if (blank($row[$ic['primary']] ?? null)) {
                continue;   // skip empty rows
            }

            $item = [];
            foreach ($ic['fields'] as $f) {
                if ($f !== 'image') {
                    $item[$f] = $row[$f] ?? null;
                }
            }

            if ($hasImage) {
                if ($request->hasFile("items.$i.image")) {
                    $item['image'] = $this->compressAndStore($request->file("items.$i.image"), 'about', 1000);
                } else {
                    // keep the saved image, but only if it really belongs to this section
                    $kept = $row['image_old'] ?? null;
                    $item['image'] = $oldImages->contains($kept) ? $kept : null;
                }
            }

            $items[] = $item;
        }

        // images no longer used (row removed or image replaced)
        if ($hasImage) {
            $used = collect($items)->pluck('image')->filter();

            $oldImages->diff($used)->each(fn($path) => $this->deleteStored($path));
        }

        return $items;
    }

    private function config(string $key): array
    {
        abort_unless(isset(AboutSection::SECTIONS[$key]), 404);

        return AboutSection::SECTIONS[$key];
    }

    private function rules(array $cfg): array
    {
        $link = ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#)/i'];

        $rules = ['status' => 'required|in:0,1'];

        foreach ($cfg['fields'] as $f) {
            $rules[$f] = match ($f) {
                'image', 'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                'button_1_url', 'button_2_url' => $link,
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1500',
                'body' => 'nullable|string|max:3000',
                default => 'nullable|string|max:160',
            };
        }

        if (!empty($cfg['items'])) {
            $ic = $cfg['items'];

            $rules['items'] = 'nullable|array|max:' . ($ic['max'] ?? 12);
            $rules['items.*.image_old'] = 'nullable|string|max:255';

            foreach ($ic['fields'] as $f) {
                $rules["items.*.$f"] = match ($f) {
                    'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                    'url' => $link,
                    'text' => 'nullable|string|max:500',
                    'number' => 'nullable|integer|min:0|max:9999999',
                    'icon' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9\- ]+$/i'],
                    default => 'nullable|string|max:160',
                };
            }
        }

        return $rules;
    }
}