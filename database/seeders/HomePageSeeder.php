<?php

namespace Database\Seeders;

use App\Models\{Brand, Coupon, HomeBanner, HomeItem, HomeSection};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        $this->banners();
        $this->sections();
        $this->items();
        $this->linkCoupons();
        $this->instagram();
    }

    /* ------------------------------------------------------------------
     | Hero sliders
     | Copies the existing static banners from public/assets/images/home
     | into storage/app/public/home-banners so asset('storage/...') works.
     | Safe to re-run: skipped when banners already exist.
     ------------------------------------------------------------------ */
    private function banners(): void
    {
        // never duplicate: skip when banners already exist
        if (HomeBanner::count() > 0) {
            return;
        }

        $slides = [
            [
                'file' => 'banner.jpg',
                'eyebrow' => 'Grih Shree & Pihu Jewel',
                'title' => "Beautiful Living.\nTimeless Adornment.",
                'description' => 'Discover thoughtfully curated home essentials and beautiful jewellery for everyday moments and special occasions.',
                'button_1_text' => 'Shop Home & Living',
                'button_1_url' => '/products',
                'button_2_text' => 'Explore Jewellery',
                'button_2_url' => '/products',
            ],
            [
                'file' => 'banner2.jpg',
                'eyebrow' => 'The Art of Beautiful Living',
                'title' => "Make Every Corner\nFeel Like Home.",
                'description' => 'Bring warmth, comfort and character to your spaces with beautiful bedding, handcrafted decor and everyday essentials.',
                'button_1_text' => 'Explore Home & Living',
                'button_1_url' => '/products',
                'button_2_text' => null,
                'button_2_url' => null,
            ],
        ];

        foreach ($slides as $i => $s) {
            $source = public_path('assets/images/home/' . $s['file']);

            // copy the existing static image into storage/app/public/home-banners
            $path = null;
            if (File::exists($source)) {
                $path = 'home-banners/seed-' . $s['file'];
                Storage::disk('public')->put($path, File::get($source));
            }

            if (!$path) {
                continue; // image missing in public/assets, skip this slide
            }

            HomeBanner::create([
                'eyebrow' => $s['eyebrow'],
                'title' => $s['title'],
                'description' => $s['description'],
                'image' => $path,
                'button_1_text' => $s['button_1_text'],
                'button_1_url' => $s['button_1_url'],
                'button_2_text' => $s['button_2_text'],
                'button_2_url' => $s['button_2_url'],
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }
    }

    /* ------------------------------------------------------------------
     | Section headings, video banner, handcrafted, occasions
     | Images / video point at the static files under public/assets
     | (no copy needed: HomeSection::mediaUrl() resolves "assets/..." paths).
     | Safe to re-run: a section is matched by its key and never duplicated.
     ------------------------------------------------------------------ */
    private function sections(): void
    {
        $img = fn($f) => 'assets/images/home/' . $f;

        $sections = [
            'brands' => [
                'eyebrow' => 'Our World, Our Stories',
                'title' => 'Something Beautiful for',
                'highlight' => 'Every Moment',
                'description' => 'Explore thoughtfully curated home essentials and jewellery, all in one place.',
            ],
            'offers' => [
                'eyebrow' => 'Special Picks For You',
                'title' => 'A Little Something',
                'highlight' => 'to Make You Smile',
                'description' => 'Discover special offers on thoughtfully selected pieces for your home, celebrations and personal style.',
                'tag' => '*Terms & conditions apply. Offers valid on selected products.',
            ],
            'price' => [
                'eyebrow' => 'Beautiful Finds, Lovely Prices',
                'title' => 'Find Your Favourite',
                'highlight' => 'at Every Price',
                'description' => 'Explore thoughtful picks and beautiful details that fit your budget.',
            ],
            'occasions' => [
                'eyebrow' => 'Made for every moment',
                'title' => 'Celebrate Every',
                'highlight' => 'Moment Beautifully',
                'description' => "From festive home accents to jewellery for special occasions, find thoughtful pieces for life's most beautiful moments.",
                'image' => $img('moments.jpg'),
            ],
            'video' => [
                'eyebrow' => 'Crafted for Beautiful Moments',
                'title' => "Beautifully Made,\nBeautifully Worn",
                'description' => 'From thoughtful details that make a house feel like home to jewellery that completes a special moment, discover pieces chosen to be part of your everyday and your celebrations.',
                'video' => 'assets/video/video.mp4',
                'button_text' => 'Shop Home & Living',
                'button_url' => '/products',
                'button_2_text' => 'Explore Jewellery',
                'button_2_url' => '/products',
            ],
            'handcrafted' => [
                'eyebrow' => 'A Touch of Artistry',
                'title' => 'Beautifully Made,',
                'highlight' => 'Thoughtfully Chosen',
                'description' => 'Discover the charm of handcrafted details, from crochet creations and handmade décor to unique accessories that add character to your everyday spaces.',
                'image' => $img('banner2.jpg'),
                'image_2' => $img('cat5.png'),
                'tag' => 'Grih Shree · Handcrafted',
                'button_text' => 'Explore Handcrafted Collection',
                'button_url' => '/products',
            ],
            'why' => [
                'eyebrow' => 'The Difference Is in the Details',
                'title' => 'A Shopping Experience',
                'highlight' => 'Made with Care',
                'description' => 'Thoughtful collections, easy discovery and dedicated support come together to make every shopping experience feel special.',
            ],
            'instagram' => [
                'eyebrow' => 'Follow Our Journey',
                'title' => 'A Little Inspiration',
                'highlight' => 'from Our World',
                'description' => 'Explore our latest collections, styling ideas and beautiful moments from both our creative worlds.',
            ],
        ];

        foreach ($sections as $key => $row) {
            HomeSection::firstOrCreate(['key' => $key], $row + ['status' => true]);
        }
    }

    /* ------------------------------------------------------------------
     | Cards: brand panels, offers, shop-by-price, handcrafted, why us
     | Safe to re-run: a section's cards are skipped once any exist.
     ------------------------------------------------------------------ */
    private function items(): void
    {
        $img = fn($f) => 'assets/images/home/' . $f;

        $items = [
            'brands' => [
                ['label' => 'Grih Shree', 'title' => 'The Art of Beautiful Living', 'text' => 'Bedding, home décor and handcrafted details that make every space feel special.', 'button_text' => 'Explore Home & Living', 'url' => '/products', 'image' => $img('banner2.jpg')],
                ['label' => 'Pihu Jewel', 'title' => 'Elegance in Every Detail', 'text' => 'Beautiful jewellery and accessories for everyday expression and special occasions.', 'button_text' => 'Explore Jewellery', 'url' => '/products', 'image' => $img('moments.jpg')],
            ],
            // coupon is linked only when a coupon with that code already exists
            'offers' => [
                ['label' => 'Grih Shree · Home & Living', 'title' => "Make home feel\nnew again.", 'button_text' => 'Shop Home Offers', 'url' => '/products', 'image' => $img('banner2.jpg'), 'value' => 30, 'coupon_id' => Coupon::where('code', 'GRIHHOME')->value('id')],
                ['label' => 'Pihu Jewel · Jewellery', 'title' => "Wear the\nmoment.", 'button_text' => 'Shop Jewellery Offers', 'url' => '/products', 'image' => $img('jewellery.jpg'), 'value' => 25, 'coupon_id' => Coupon::where('code', 'PIHUSPECIAL')->value('id')],
            ],
            // value = "Under ₹value"; empty value = the Premium tile
            'price' => [
                ['title' => 'Tiny Delights', 'text' => 'Small gifts and everyday charms', 'image' => $img('cat2.png'), 'value' => 299],
                ['title' => 'Little Treasures', 'text' => 'Earrings, diyas and accessories', 'image' => $img('pro4.png'), 'value' => 499],
                ['title' => 'Everyday Finds', 'text' => 'Home decor and festive accents', 'image' => $img('cat3.png'), 'value' => 799],
                ['title' => 'Beautiful Finds', 'text' => 'Necklaces, bangles and more', 'image' => $img('cat4.png'), 'value' => 999],
                ['title' => 'Thoughtful Picks', 'text' => 'Cotton bedding and cushion sets', 'image' => $img('pro1.png'), 'value' => 1499],
                ['title' => 'Gifting Favourites', 'text' => 'Hampers and handcrafted sets', 'image' => $img('cat5.png'), 'value' => 1999],
                ['title' => 'Premium Picks', 'text' => 'Quilts, chokers and statement sets', 'image' => $img('cat1.png'), 'value' => 2999],
                ['title' => 'The Finest Selection', 'text' => 'Our most loved luxury pieces', 'image' => $img('pro2.png'), 'value' => null],
            ],
            'handcrafted' => [
                ['icon' => 'fa-hand-holding-heart', 'title' => 'Crochet Creations', 'text' => 'Hand-worked, stitch by stitch.'],
                ['icon' => 'fa-house', 'title' => 'Handmade Décor', 'text' => 'Details with real character.'],
                ['icon' => 'fa-palette', 'title' => 'Resin Art', 'text' => 'One-of-a-kind patterns.'],
                ['icon' => 'fa-gem', 'title' => 'Handcrafted Accessories', 'text' => 'Unique touches for gifting.'],
            ],
            'why' => [
                ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Thoughtfully Curated', 'text' => 'Collections selected with care for your home and personal style.'],
                ['icon' => 'fa-shield-halved', 'title' => 'Secure Shopping', 'text' => 'A secure checkout experience for added peace of mind.'],
                ['icon' => 'fa-truck-fast', 'title' => 'Convenient Delivery', 'text' => 'Order delivery with clear shipping information and tracking.'],
                ['icon' => 'fa-headset', 'title' => 'Dedicated Support', 'text' => "We're here to help with your shopping queries and orders."],
            ],
        ];

        foreach ($items as $section => $rows) {
            if (HomeItem::where('section', $section)->exists()) {
                continue;
            }

            foreach ($rows as $i => $row) {
                HomeItem::create($row + ['section' => $section, 'sort_order' => $i, 'status' => true]);
            }
        }
    }

    /* ------------------------------------------------------------------
     | Offers created before their coupon existed get linked now.
     | GRIHHOME / PIHUSPECIAL are matched by code; only offers with no
     | coupon yet are touched, so it is safe to re-run.
     ------------------------------------------------------------------ */
    private function linkCoupons(): void
    {
        foreach (['Grih' => 'GRIHHOME', 'Pihu' => 'PIHUSPECIAL'] as $needle => $code) {
            $couponId = Coupon::where('code', $code)->value('id');

            if (!$couponId) {
                continue;
            }

            HomeItem::where('section', 'offers')
                ->whereNull('coupon_id')
                ->where('label', 'like', '%' . $needle . '%')
                ->update(['coupon_id' => $couponId]);
        }
    }

    /* ------------------------------------------------------------------
     | Instagram: link + handle are saved on the brand, tiles in home_items.
     | A brand is found when "grih" / "pihu" appears in its name, slug, menu
     | label or menu title. A brand that is not found is reported and skipped.
     | Safe to re-run: tiles are skipped once a brand has any.
     ------------------------------------------------------------------ */
    private function instagram(): void
    {
        $img = fn($f) => 'assets/images/home/' . $f;

        $insta = [
            ['grih', 'grihshreestudio', [
                ['cat1.png', 'Grih Shree Studio handloom and bedding'],
                ['cat3.png', 'Grih Shree Studio home decor'],
                ['cat5.png', 'Grih Shree Studio handcrafted collection'],
                ['banner2.jpg', 'Grih Shree Studio styling ideas'],
            ]],
            ['pihu', 'pihu_jewellery_studio', [
                ['cat4.png', 'Pihu Jewellery Studio necklaces'],
                ['cat2.png', 'Pihu Jewellery Studio earrings'],
                ['pro2.png', 'Pihu Jewellery Studio kundan jewellery'],
                ['jewellery.jpg', 'Pihu Jewellery Studio styling ideas'],
            ]],
        ];

        foreach ($insta as [$needle, $handle, $tiles]) {
            $brand = Brand::where(function ($q) use ($needle) {
                foreach (['name', 'slug', 'menu_label', 'menu_title'] as $col) {
                    $q->orWhere($col, 'like', '%' . $needle . '%');
                }
            })->first();

            if (!$brand) {
                $this->command?->warn(
                    "Instagram: no brand matched \"{$needle}\" (brands: " . Brand::pluck('name')->implode(', ') . '). Set it from Brands and add tiles under Instagram.'
                );
                continue;
            }

            $brand->forceFill([
                'instagram_url' => "https://www.instagram.com/{$handle}/",
                'instagram_handle' => '@' . $handle,
            ])->save();

            if (HomeItem::where('section', 'instagram')->where('brand_id', $brand->id)->exists()) {
                continue;
            }

            foreach ($tiles as $i => [$file, $alt]) {
                HomeItem::create([
                    'section' => 'instagram',
                    'brand_id' => $brand->id,
                    'title' => $alt,
                    'image' => $img($file),
                    'sort_order' => $i,
                    'status' => true,
                ]);
            }
        }
    }
}