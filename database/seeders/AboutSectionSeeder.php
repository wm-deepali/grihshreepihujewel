<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use Illuminate\Database\Seeder;

/*
| Loads the About page content that used to be hard-coded in about.blade.php.
| Uses firstOrCreate, so running it again never overwrites what was edited in the admin.
|
|   php artisan db:seed --class=AboutSectionSeeder
*/
class AboutSectionSeeder extends Seeder
{
    public function run(): void
    {
        $order = array_keys(AboutSection::SECTIONS);

        foreach ($this->sections() as $key => $row) {
            AboutSection::firstOrCreate(
                ['key' => $key],
                $row + ['sort_order' => (int) array_search($key, $order), 'status' => true]
            );
        }
    }

    private function sections(): array
    {
        $img = fn(string $file) => 'assets/images/home/' . $file;

        return [

            'banner' => [
                'eyebrow'       => 'The Story of Grih Shree & Pihu Jewel',
                'title'         => 'Two Beautiful Worlds.',
                'description'   => 'Discover a world where beautiful living meets personal expression.',
                'button_1_text' => 'Explore Our Collections',
                'button_1_url'  => '/products',
                'image'         => $img('banner2.jpg'),
                'image2'        => $img('jewellery.jpg'),
            ],

            'story' => [
                'eyebrow'   => 'Our Story',
                'title'     => 'A Shared Love for',
                'highlight' => 'Beautiful Things',
                'body'      => implode("\n\n", [
                    'Grih Shree & Pihu Jewel brings together two distinctive worlds, united by a shared appreciation for beauty, thoughtful choices and meaningful details.',
                    "From the warmth of a thoughtfully styled home to the finishing touch of a beautiful piece of jewellery, we believe the little things often make life's moments more special.",
                    "That's why we bring together home essentials, décor, handcrafted creations and jewellery in one place, making it easier to discover pieces that reflect your space, your style and your celebrations.",
                ]),
                'image'     => $img('moments.jpg'),
                'image2'    => $img('jewellery.jpg'),
                'items'     => [
                    ['number' => 25,    'label' => 'Years of Experience'],
                    ['number' => 120,   'label' => 'Curated Collections'],
                    ['number' => 10000, 'label' => 'Happy Customers'],
                    ['number' => 5000,  'label' => 'Special Moments Celebrated'],
                ],
            ],

            'who' => [
                'eyebrow'     => 'Get to Know Us',
                'title'       => 'Two Distinctive Worlds,',
                'highlight'   => 'One Beautiful Experience',
                'description' => 'Every collection has its own character. Together, they bring more ways to express what you love.',
                'items'       => [
                    [
                        'brand' => 'Grih Shree',
                        'title' => 'The Art of Beautiful Living',
                        'text'  => 'We bring together thoughtfully selected bedding, home décor, everyday essentials, festive accents and handcrafted creations that add warmth and character to your spaces.',
                        'image' => $img('banner2.jpg'),
                        'url'   => '/products?brand=grih-shree',
                        'cta'   => 'Discover Grih Shree',
                    ],
                    [
                        'brand' => 'Pihu Jewel',
                        'title' => 'Elegance in Every Detail',
                        'text'  => 'We bring together beautiful earrings, necklaces, bangles, rings and traditional accessories to complement your personal style and special occasions.',
                        'image' => $img('jewellery.jpg'),
                        'url'   => '/products?brand=pihu-jewel',
                        'cta'   => 'Discover Pihu Jewel',
                    ],
                ],
            ],

            'believe' => [
                'eyebrow'     => 'What We Believe',
                'title'       => 'Beauty Lives in the',
                'highlight'   => 'Little Details',
                'description' => "Whether it's a detail that makes a room feel welcoming or an accessory that completes your look, we believe thoughtful choices can make everyday moments more meaningful.",
                'items'       => [
                    ['icon' => 'fa-hand-holding-heart', 'title' => 'Thoughtful Selection', 'text' => 'Collections chosen to bring together beauty, usefulness and personal expression.'],
                    ['icon' => 'fa-gem', 'title' => 'A Love for Details', 'text' => 'From home accents to jewellery finishes, we appreciate the little details that make each piece special.'],
                    ['icon' => 'fa-gift', 'title' => 'Something for Every Moment', 'text' => 'Everyday living, celebrations, gifting and personal style: discover pieces for moments that matter.'],
                ],
            ],

            'journey' => [
                'eyebrow'     => 'Your Experience',
                'title'       => 'Your Journey to',
                'highlight'   => 'Something Beautiful',
                'description' => "Finding something you love should feel effortless. Here's how you can make every discovery your own.",
                'image'       => $img('moments.jpg'),
                'items'       => [
                    ['icon' => 'fa-compass', 'label' => 'Collections', 'title' => 'Explore Your World', 'text' => 'Browse two distinctive collections: Grih Shree for your home and Pihu Jewel for your personal style.'],
                    ['icon' => 'fa-magnifying-glass', 'label' => 'Categories', 'title' => 'Discover Your Favourites', 'text' => 'Explore thoughtfully organised categories and find pieces that catch your eye.'],
                    ['icon' => 'fa-bag-shopping', 'label' => 'Checkout', 'title' => 'Choose What You Love', 'text' => 'Select your favourites, review the product details and complete your order through our website.'],
                    ['icon' => 'fa-box-open', 'label' => 'Delivery', 'title' => 'Enjoy the Little Details', 'text' => 'Follow your order and look forward to welcoming something special into your home or your collection.'],
                ],
            ],

            'experience' => [
                'eyebrow'     => 'The Difference Is in the Details',
                'title'       => 'A Shopping Experience',
                'highlight'   => 'Made with Care',
                'description' => 'From discovering the right collection to placing your order, we want every step to feel clear, convenient and considered.',
                'items'       => [
                    ['icon' => 'fa-store', 'title' => 'Two Collections, One Destination', 'text' => 'Explore home and lifestyle essentials alongside jewellery, all in one place.'],
                    ['icon' => 'fa-layer-group', 'title' => 'Easy Collection Discovery', 'text' => "Browse clearly organised categories to find what you're looking for."],
                    ['icon' => 'fa-bag-shopping', 'title' => 'Convenient Online Shopping', 'text' => 'Explore product details and place your order through a straightforward shopping experience.'],
                    ['icon' => 'fa-headset', 'title' => 'Customer Assistance', 'text' => 'Get in touch with our team whenever you need help with your shopping or order.'],
                ],
            ],

            'lifestyle' => [
                'eyebrow'     => 'For Every Space & Every Occasion',
                'title'       => 'From Everyday Moments to',
                'highlight'   => 'Special Celebrations',
                'description' => 'A welcoming home, a thoughtful gift or a finishing touch for a celebration: discover collections that make room for the things you love.',
                'items'       => [
                    ['image' => $img('banner2.jpg'), 'brand' => 'Grih Shree', 'label' => 'For Your Space', 'title' => 'Beautiful Living', 'text' => 'Thoughtful details for the spaces you call home.', 'url' => '/products?brand=grih-shree'],
                    ['image' => $img('jewellery.jpg'), 'brand' => 'Pihu Jewel', 'label' => 'For Your Style', 'title' => 'Personal Expression', 'text' => 'Jewellery that adds character to your style.', 'url' => '/products?brand=pihu-jewel'],
                    ['image' => $img('pro3.png'), 'brand' => 'Grih Shree & Pihu Jewel', 'label' => 'For Your Moments', 'title' => 'Meaningful Gifting', 'text' => 'Thoughtful finds for people and moments that matter.', 'url' => '/products'],
                ],
            ],

            'cta' => [
                'eyebrow'       => 'Your Next Discovery Starts Here',
                'title'         => "There's Something Beautiful",
                'highlight'     => 'Waiting for You',
                'description'   => 'Explore the warmth of Grih Shree and the elegance of Pihu Jewel. Find the pieces that feel just right for your home, your style and your special moments.',
                'button_1_text' => 'Explore Home & Living',
                'button_1_url'  => '/products?brand=grih-shree',
                'button_2_text' => 'Discover Jewellery',
                'button_2_url'  => '/products?brand=pihu-jewel',
                'image'         => $img('banner.jpg'),
            ],

        ];
    }
}