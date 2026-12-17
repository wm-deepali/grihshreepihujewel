<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title'    => 'Simple Ways to Refresh Your Bedroom with Beautiful Bedding',
                'category' => 'Home & Living',
                'author'   => 'Grih Shree',
                'tags'     => 'Home Decor, Bedding, Home & Living',
                'image'    => 'cat1.png',
                'short'    => 'Soft textures, calm colours and a few thoughtful layers can make your bedroom feel fresh again.',
                'show_home' => true,
                'body'     => [
                    'Start with the bedding' => 'A fresh bedsheet set changes the whole feel of a room. Choose soft cotton in calm tones, and let one cushion cover or throw add a touch of colour.',
                    'Layer with care'        => 'Two or three layers are enough: a fitted sheet, a light quilt and a throw at the foot of the bed. Mix textures, not too many patterns.',
                    'Keep it simple'         => 'A clutter-free side table, soft lighting and a few quality pieces make a bedroom feel calm every single day.',
                ],
            ],
            [
                'title'    => 'How to Style Traditional Earrings for Different Occasions',
                'category' => 'Jewellery & Styling',
                'author'   => 'Pihu Jewel',
                'tags'     => 'Jewellery, Earrings, Styling',
                'image'    => 'cat2.png',
                'short'    => 'Simple ideas to wear jhumkas and chandbalis from daytime gatherings to festive evenings.',
                'show_home' => true,
                'body'     => [
                    'Daytime gatherings'  => 'Choose lightweight jhumkas in soft metals. They add charm without overpowering a simple outfit.',
                    'Festive evenings'    => 'Chandbalis and statement earrings pair beautifully with rich fabrics. Keep the necklace minimal so the earrings stand out.',
                    'Match the neckline'  => 'Open necklines suit bigger earrings, while high necklines work best with small studs or drops.',
                ],
            ],
            [
                'title'    => 'Home Decor Details That Make Every Space Feel Special',
                'category' => 'Home Decor',
                'author'   => 'Grih Shree',
                'tags'     => 'Home Decor, Cushions, Living Room',
                'image'    => 'cat3.png',
                'short'    => 'From cushions to table accents, small touches that give every room its own character.',
                'show_home' => true,
                'body'     => [
                    'Small touches, big difference' => 'Cushion covers, a brass bowl or a handcrafted tray can give a room personality without a full makeover.',
                    'Choose a theme'                => 'Stick to two or three colours across the room so every piece feels like it belongs.',
                    'Make it yours'                 => 'Add pieces with a story, such as handmade or gifted items, so your space feels personal.',
                ],
            ],
            [
                'title'    => 'Thoughtful Home Essentials for Everyday Living',
                'category' => 'Lifestyle',
                'author'   => 'Grih Shree',
                'tags'     => 'Lifestyle, Home Essentials',
                'image'    => 'pro1.png',
                'short'    => 'Practical pieces chosen with care to make everyday routines feel easier and more beautiful.',
                'show_home' => false,
                'body'     => [
                    'Everyday comfort'  => 'Soft cotton towels, easy-care bedding and well-made kitchen linen make daily routines smoother.',
                    'Quality that lasts' => 'Pick fewer, better pieces. They look good for longer and are more satisfying to use.',
                ],
            ],
            [
                'title'    => 'A Guide to Choosing Jewellery for Special Celebrations',
                'category' => 'Jewellery & Styling',
                'author'   => 'Pihu Jewel',
                'tags'     => 'Jewellery, Celebrations, Festive',
                'image'    => 'cat4.png',
                'short'    => 'A friendly guide to picking jewellery for weddings, festivals and family occasions.',
                'show_home' => false,
                'body'     => [
                    'Start with the outfit'  => 'Look at the colour and fabric first. Heavier fabrics can carry bolder jewellery, while light fabrics suit delicate pieces.',
                    'One statement piece'    => 'Let one piece lead, either the necklace or the earrings, and keep the rest simple.',
                    'Think about comfort'    => 'Celebrations are long. Choose pieces that feel light and comfortable to wear for hours.',
                ],
            ],
            [
                'title'    => 'Handcrafted Decor: The Beauty of Handmade Details',
                'category' => 'Home Decor',
                'author'   => 'Grih Shree',
                'tags'     => 'Handcrafted, Home Decor, Handmade',
                'image'    => 'cat5.png',
                'short'    => 'Why handmade details bring warmth, personality and a story to your living space.',
                'show_home' => false,
                'body'     => [
                    'Every piece has a story' => 'Handmade decor carries the touch of the artisan, with small variations that make each piece one of a kind.',
                    'Where to place them'     => 'Use handcrafted pieces as focal points: a brass diya on a console, or a carved tray on a coffee table.',
                ],
            ],
            [
                'title'    => 'Everyday Jewellery Styling Tips',
                'category' => 'Lifestyle',
                'author'   => 'Pihu Jewel',
                'tags'     => 'Jewellery, Everyday, Styling',
                'image'    => 'pro4.png',
                'short'    => 'Light, easy ways to style jewellery for work, errands and relaxed weekends.',
                'show_home' => false,
                'body'     => [
                    'Keep it light' => 'Pearl studs, thin chains and small hoops go with almost everything and stay comfortable all day.',
                    'Build a small set' => 'Three or four versatile pieces are enough for a full week of outfits.',
                ],
            ],
            [
                'title'    => 'Thoughtful Gift Ideas for the People You Love',
                'category' => 'Gifting Ideas',
                'author'   => 'Grih Shree & Pihu Jewel',
                'tags'     => 'Gifting, Home Decor, Jewellery',
                'image'    => 'moments.jpg',
                'short'    => 'From cosy home touches to jewellery that says it all, discover thoughtful ways to choose gifts that feel personal, useful and truly memorable.',
                'show_home' => true,
                'featured' => true,
                'body'     => [
                    'Start with the person'     => 'Think about how they spend their days. A warm bedding set suits someone who loves a calm home, while a pair of pearl earrings suits someone who loves simple style.',
                    'Gifts that never go wrong' => 'Brass diya sets are festive and lasting. Cushion covers refresh a room quickly. Pearl earrings are light, elegant and easy to wear.',
                    'What to look for'          => 'Look for quality that feels good in the hand, a design that suits their taste and neat packaging that is ready to gift.',
                ],
            ],
            [
                'title'    => 'Little Details That Make Celebrations More Beautiful',
                'category' => 'Festive & Celebrations',
                'author'   => 'Grih Shree & Pihu Jewel',
                'tags'     => 'Festive, Celebrations, Gifting',
                'image'    => 'banner.jpg',
                'short'    => 'Small details in decor, gifting and styling that make every celebration feel special.',
                'show_home' => false,
                'body'     => [
                    'Set the mood'    => 'Warm lighting, fresh flowers and a few handcrafted pieces make a room feel ready to celebrate.',
                    'Gift with care'  => 'Neat wrapping and a handwritten note turn a simple gift into a memory.',
                ],
            ],
            [
                'title'    => 'Jewellery Pieces That Complete Your Festive Look',
                'category' => 'Festive & Celebrations',
                'author'   => 'Pihu Jewel',
                'tags'     => 'Jewellery, Festive, Kundan',
                'image'    => 'pro2.png',
                'short'    => 'Choose pieces that bring your festive outfit together without overpowering it.',
                'show_home' => false,
                'body'     => [
                    'Balance the look'   => 'If your outfit is richly embroidered, choose one or two refined pieces instead of many.',
                    'Kundan and pearls'  => 'Kundan adds festive sparkle, and pearls add softness. Together they suit most festive outfits.',
                ],
            ],
        ];

        foreach ($posts as $i => $p) {
            $slug = Str::slug($p['title']);

            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title'             => $p['title'],
                    'category'          => $p['category'],
                    'author'            => $p['author'],
                    'tags'              => $p['tags'],
                    'published_at'      => now()->subDays(($i + 1) * 3)->toDateString(),
                    'image'             => $this->copyImage($p['image']),
                    'short_description' => $p['short'],
                    'content'           => $this->html($p['short'], $p['body']),
                    'meta_title'        => $p['title'],
                    'meta_description'  => Str::limit($p['short'], 155),
                    'show_home'         => $p['show_home'],
                    'is_featured'       => $p['featured'] ?? false,
                    'status'            => true,
                ]
            );
        }
    }

    /** Builds the article HTML: intro paragraph + one heading and paragraph per section */
    private function html(string $intro, array $sections): string
    {
        $html = '<p>' . e($intro) . '</p>';

        foreach ($sections as $heading => $text) {
            $html .= '<h2>' . e($heading) . '</h2><p>' . e($text) . '</p>';
        }

        return $html;
    }

    /** Copies the static template image into the public disk, so image_url works like an admin upload */
    private function copyImage(string $file): ?string
    {
        $source = public_path('assets/images/home/' . $file);

        if (!File::exists($source)) {
            return null; // model falls back to banner5.jpg
        }

        $path = 'blogs/seed-' . $file;
        Storage::disk('public')->put($path, File::get($source));

        return $path;
    }
}