<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Brand, Coupon, HomeItem, HomeSection};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeContentController extends Controller
{
    /*
    | Every editable home section: its single-record fields ('fields') and,
    | where it has repeated cards, the fields of one card ('items').
    */
    public static function sections(): array
    {
        $heading = [
            'eyebrow' => 'Small heading',
            'title' => 'Title',
            'highlight' => 'Highlighted part (shown after the title)',
            'description' => 'Description',
        ];

        return [
            'brands' => [
                'label' => 'Brand Panels', 'icon' => 'fa-th-large',
                'fields' => $heading,
                'items' => [
                    'label' => 'Brand name', 'title' => 'Title', 'text' => 'Description',
                    'button_text' => 'Button text', 'url' => 'Button link', 'image' => 'Image',
                ],
            ],
            'offers' => [
                'label' => 'Offers & Coupons', 'icon' => 'fa-ticket',
                'fields' => $heading + ['tag' => 'Footer note (terms)'],
                'items' => [
                    'label' => 'Brand tag', 'title' => 'Title', 'button_text' => 'Button text',
                    'url' => 'Button link', 'image' => 'Image', 'value' => 'Save up to (%)',
                    'coupon_id' => 'Coupon',
                ],
            ],
            'price' => [
                'label' => 'Shop by Price', 'icon' => 'fa-inr',
                'fields' => $heading,
                'items' => [
                    'title' => 'Title', 'text' => 'Description', 'image' => 'Image',
                    'value' => 'Under price (₹), leave empty for the Premium tile',
                ],
            ],
            'occasions' => [
                'label' => 'Occasions Heading', 'icon' => 'fa-calendar',
                'fields' => $heading + ['image' => 'Side image'],
                'items' => null,
            ],
            'video' => [
                'label' => 'Video Banner', 'icon' => 'fa-video-camera',
                'fields' => [
                    'eyebrow' => 'Small heading', 'title' => 'Title', 'description' => 'Description',
                    'video' => 'Background video (MP4 / WebM)',
                    'button_text' => 'Button 1 text', 'button_url' => 'Button 1 link',
                    'button_2_text' => 'Button 2 text (outline)', 'button_2_url' => 'Button 2 link',
                ],
                'items' => null,
            ],
            'handcrafted' => [
                'label' => 'Handcrafted', 'icon' => 'fa-paint-brush',
                'fields' => $heading + [
                    'image' => 'Main image', 'image_2' => 'Small image', 'tag' => 'Tag on the image',
                    'button_text' => 'Button text', 'button_url' => 'Button link',
                ],
                'items' => ['icon' => 'Icon (Font Awesome class, e.g. fa-gem)', 'title' => 'Title', 'text' => 'Description'],
            ],
            'why' => [
                'label' => 'Why Us', 'icon' => 'fa-heart',
                'fields' => $heading,
                'items' => ['icon' => 'Icon (Font Awesome class, e.g. fa-truck-fast)', 'title' => 'Title', 'text' => 'Description'],
            ],
            'instagram' => [
                'label' => 'Instagram', 'icon' => 'fa-instagram',
                'fields' => $heading,
                'items' => ['brand_id' => 'Brand', 'image' => 'Image', 'title' => 'Image description (alt text)'],
            ],
        ];
    }

    /* ------------------------------------------------------------------
     | single-record part of a section (heading, video, images, buttons)
     ------------------------------------------------------------------ */
    public function editSection(string $key)
    {
        $cfg = $this->cfg($key);
        $model = HomeSection::firstOrNew(['key' => $key]);

        return view('admin.home.content.form', [
            'title' => $cfg['label'],
            'crumb' => $cfg['label'],
            'back' => null,
            'action' => route('admin.home.content.section.update', $key),
            'method' => 'PUT',
            'fields' => $cfg['fields'],
            'model' => $model,
            'withSort' => false,
            'cancel' => route('admin.home-page.index'),
            'statusLabel' => 'Show this section on the website',
        ]);
    }

    public function updateSection(Request $request, string $key)
    {
        $cfg = $this->cfg($key);
        $fields = array_keys($cfg['fields']);
        $model = HomeSection::firstOrNew(['key' => $key]);

        $data = $request->validate($this->rules($fields));
        $data = $this->withFiles($request, $model, $fields, $data);
        $data['status'] = $request->boolean('status');

        $model->fill($data)->save();

        return redirect()->route('admin.home-page.index')->with('success', $cfg['label'] . ' updated.');
    }

    /* ------------------------------------------------------------------
     | repeated cards of a section
     ------------------------------------------------------------------ */
    public function items(string $section)
    {
        $cfg = $this->cfg($section);
        $fields = $this->itemFields($section);
        $items = HomeItem::where('section', $section)->with('brand:id,name')->ordered()->get();

        return view('admin.home.content.items', compact('section', 'cfg', 'fields', 'items'));
    }

    public function create(string $section)
    {
        return $this->itemForm($section, new HomeItem);
    }

    public function edit(string $section, HomeItem $item)
    {
        abort_unless($item->section === $section, 404);

        return $this->itemForm($section, $item);
    }

    public function store(Request $request, string $section)
    {
        $fields = $this->itemFields($section);

        $data = $request->validate($this->itemRules($section, $fields, true));
        $data = $this->withFiles($request, new HomeItem, array_keys($fields), $data);

        $data['section'] = $section;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status');

        HomeItem::create($data);

        return redirect()->route('admin.home.content.items.index', $section)->with('success', 'Item added.');
    }

    public function update(Request $request, string $section, HomeItem $item)
    {
        abort_unless($item->section === $section, 404);
        $fields = $this->itemFields($section);

        $data = $request->validate($this->itemRules($section, $fields, false));
        $data = $this->withFiles($request, $item, array_keys($fields), $data);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status');

        $item->update($data);

        return redirect()->route('admin.home.content.items.index', $section)->with('success', 'Item updated.');
    }

    public function toggle(string $section, HomeItem $item)
    {
        abort_unless($item->section === $section, 404);

        $item->update(['status' => !$item->status]);

        return back()->with('success', 'Item ' . ($item->status ? 'activated.' : 'hidden.'));
    }

    public function destroy(string $section, HomeItem $item)
    {
        abort_unless($item->section === $section, 404);

        if (HomeSection::isUploaded($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return response()->json(['status' => true]);
    }

    /* ------------------------------------------------------------------
     | helpers
     ------------------------------------------------------------------ */
    private function cfg(string $key): array
    {
        $all = self::sections();
        abort_unless(isset($all[$key]), 404);

        return $all[$key];
    }

    private function itemFields(string $section): array
    {
        $fields = $this->cfg($section)['items'];
        abort_unless($fields, 404);

        return $fields;
    }

    private function itemForm(string $section, HomeItem $item)
    {
        $cfg = $this->cfg($section);
        $this->itemFields($section);
        $isEdit = $item->exists;

        return view('admin.home.content.form', [
            'title' => ($isEdit ? 'Edit ' : 'Add ') . $cfg['label'] . ' Item',
            'crumb' => $isEdit ? 'Edit' : 'Add',
            'back' => [$cfg['label'], route('admin.home.content.items.index', $section)],
            'action' => $isEdit
                ? route('admin.home.content.items.update', [$section, $item->id])
                : route('admin.home.content.items.store', $section),
            'method' => $isEdit ? 'PUT' : 'POST',
            'fields' => $cfg['items'],
            'model' => $item,
            'withSort' => true,
            'cancel' => route('admin.home.content.items.index', $section),
            'statusLabel' => 'Active (show on website)',
            'coupons' => Coupon::orderBy('code')->get(['id', 'code']),
            'brands' => Brand::orderBy('name')->get(['id', 'name']),
        ]);
    }

    private function rules(array $fields): array
    {
        $img = 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096';

        $all = [
            'eyebrow' => 'nullable|string|max:150',
            'label' => 'nullable|string|max:150',
            'title' => 'nullable|string|max:200',
            'highlight' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:500',
            'text' => 'nullable|string|max:500',
            'tag' => 'nullable|string|max:200',
            'icon' => 'nullable|string|max:60',
            'button_text' => 'nullable|string|max:60',
            'button_url' => 'nullable|string|max:255',
            'button_2_text' => 'nullable|string|max:60',
            'button_2_url' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'value' => 'nullable|integer|min:0|max:100000',
            'coupon_id' => 'nullable|integer|exists:coupons,id',
            'brand_id' => 'required|integer|exists:brands,id',
            'image' => $img,
            'image_2' => $img,
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm|max:51200',
        ];

        return array_intersect_key($all, array_flip($fields));
    }

    private function itemRules(string $section, array $fields, bool $isNew): array
    {
        $rules = $this->rules(array_keys($fields));
        $rules['sort_order'] = 'nullable|integer|min:0|max:9999';

        if (isset($rules['title']) && $section !== 'instagram') {
            $rules['title'] = 'required|string|max:200';
        }

        if ($isNew && isset($rules['image'])) {
            $rules['image'] = 'required|image|mimes:jpg,jpeg,png,webp|max:4096';
        }

        return $rules;
    }

    // stores uploaded files (replacing old uploads); files are never mass-assigned from the request
    private function withFiles(Request $request, $model, array $fields, array $data): array
    {
        foreach (['image', 'image_2', 'video'] as $f) {
            unset($data[$f]);

            if (!in_array($f, $fields, true) || !$request->hasFile($f)) {
                continue;
            }

            if (HomeSection::isUploaded($model->{$f})) {
                Storage::disk('public')->delete($model->{$f});
            }

            $data[$f] = $request->file($f)->store('home-content', 'public');
        }

        return $data;
    }
}