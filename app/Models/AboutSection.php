<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AboutSection extends Model
{
    public const CACHE_KEY = 'about.sections';

    /*
    | Admin + page config, in display order.
    |
    |  label   : name in the admin
    |  where   : short note shown in the admin list
    |  fields  : columns of this table the section uses
    |  labels  : optional field label overrides
    |  items   : repeated rows saved in the `items` JSON column
    |            label / max / primary (a row with this field empty is skipped) / fields / labels
    */
    public const SECTIONS = [
        'banner' => [
            'label'  => 'Banner',
            'where'  => 'Top of the page: heading, intro, button and the two images',
            'fields' => ['eyebrow', 'title', 'description', 'button_1_text', 'button_1_url', 'image', 'image2'],
            'labels' => [
                'image'         => 'Main Image (Grih Shree)',
                'image2'        => 'Small Image (Pihu Jewel)',
                'button_1_text' => 'Button Text',
                'button_1_url'  => 'Button Link',
            ],
        ],

        'story' => [
            'label'  => 'Our Story',
            'where'  => 'Two images, story text and the counters on the right',
            'fields' => ['eyebrow', 'title', 'highlight', 'body', 'image', 'image2'],
            'labels' => [
                'body'   => 'Story Text',
                'image'  => 'Large Image',
                'image2' => 'Small Image',
            ],
            'items'  => [
                'label'   => 'Counters',
                'max'     => 6,
                'primary' => 'label',
                'fields'  => ['number', 'label'],
                'labels'  => ['number' => 'Number (shown with +)'],
            ],
        ],

        'who' => [
            'label'  => 'Get to Know Us',
            'where'  => 'Heading and one card per brand',
            'fields' => ['eyebrow', 'title', 'highlight', 'description'],
            'items'  => [
                'label'   => 'Brand Cards',
                'max'     => 4,
                'primary' => 'title',
                'fields'  => ['brand', 'title', 'text', 'image', 'url', 'cta'],
                'labels'  => ['brand' => 'Brand Name', 'cta' => 'Button Text'],
            ],
        ],

        'believe' => [
            'label'  => 'What We Believe',
            'where'  => 'Heading and a slider of belief cards',
            'fields' => ['eyebrow', 'title', 'highlight', 'description'],
            'items'  => [
                'label'   => 'Cards',
                'max'     => 6,
                'primary' => 'title',
                'fields'  => ['icon', 'title', 'text'],
            ],
        ],

        'journey' => [
            'label'  => 'Your Journey',
            'where'  => 'Image on the left, numbered steps on the right',
            'fields' => ['eyebrow', 'title', 'highlight', 'description', 'image'],
            'items'  => [
                'label'   => 'Steps',
                'max'     => 6,
                'primary' => 'title',
                'fields'  => ['icon', 'label', 'title', 'text'],
                'labels'  => ['label' => 'Small Label'],
            ],
        ],

        'experience' => [
            'label'  => 'Shopping Experience',
            'where'  => 'Heading and a slider of feature cards',
            'fields' => ['eyebrow', 'title', 'highlight', 'description'],
            'items'  => [
                'label'   => 'Cards',
                'max'     => 8,
                'primary' => 'title',
                'fields'  => ['icon', 'title', 'text'],
            ],
        ],

        'lifestyle' => [
            'label'  => 'Lifestyle Tiles',
            'where'  => 'Heading and a slider of image tiles',
            'fields' => ['eyebrow', 'title', 'highlight', 'description'],
            'items'  => [
                'label'   => 'Tiles',
                'max'     => 6,
                'primary' => 'title',
                'fields'  => ['image', 'brand', 'label', 'title', 'text', 'url'],
                'labels'  => ['brand' => 'Brand Name', 'label' => 'Small Label'],
            ],
        ],

        'cta' => [
            'label'  => 'Call To Action',
            'where'  => 'Bottom banner with two buttons',
            'fields' => ['eyebrow', 'title', 'highlight', 'description', 'button_1_text', 'button_1_url', 'button_2_text', 'button_2_url', 'image'],
            'labels' => [
                'highlight'     => 'Second Line of Title',
                'image'         => 'Background Image',
                'button_1_text' => 'Button 1 Text',
                'button_1_url'  => 'Button 1 Link',
                'button_2_text' => 'Button 2 Text',
                'button_2_url'  => 'Button 2 Link',
            ],
        ],
    ];

    protected $fillable = [
        'key',
        'eyebrow',
        'title',
        'highlight',
        'description',
        'body',
        'image',
        'image2',
        'button_1_text',
        'button_1_url',
        'button_2_text',
        'button_2_url',
        'items',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'items'  => 'array',
        'status' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(fn() => Cache::forget(self::CACHE_KEY));
        static::deleted(fn() => Cache::forget(self::CACHE_KEY));
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /*
    |--------------------------------------------------------------------------
    | active sections keyed by `key`, cached for 1 hour
    | usage: $about = AboutSection::keyed();  $about->get('story')
    |--------------------------------------------------------------------------
    */

    public static function keyed()
    {
        return Cache::remember(self::CACHE_KEY, 3600, function () {
            return static::active()->ordered()->get()->keyBy('key');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS / ACCESSORS
    |--------------------------------------------------------------------------
    */

    // stored path -> public url
    //   uploaded file  "about/x.webp"            -> storage/about/x.webp
    //   bundled image  "assets/images/home/x.jpg" -> public/assets/images/home/x.jpg
    //   full url       "https://..."              -> as is
    public static function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        return Str::startsWith($path, 'assets/') ? asset($path) : asset('storage/' . $path);
    }

    public function getImageUrlAttribute(): ?string
    {
        return self::fileUrl($this->image);
    }

    public function getImage2UrlAttribute(): ?string
    {
        return self::fileUrl($this->image2);
    }

    // `body` split into paragraphs (blank line = new paragraph)
    public function getParagraphsAttribute(): array
    {
        return collect(preg_split('/\R{2,}/', trim((string) $this->body)))
            ->map(fn($p) => trim($p))->filter()->values()->all();
    }

    // `items` as a collection of rows, each with its image resolved to `image_url`
    public function getRowsAttribute()
    {
        return collect($this->items ?? [])->map(function ($row) {
            $row['image_url'] = self::fileUrl($row['image'] ?? null);
            return $row;
        });
    }
}