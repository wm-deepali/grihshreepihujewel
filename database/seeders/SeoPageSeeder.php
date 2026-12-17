<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use Illuminate\Database\Seeder;

class SeoPageSeeder extends Seeder
{
    public function run(): void
    {
        $site = 'Grih Shree + Pihu Jewel Home';
        $url  = rtrim(config('app.url'), '/');

        $pages = [

            // ───────────── MAIN (indexed, in sitemap) ─────────────
            [
                'page_key' => 'home', 'page_name' => 'Home', 'page_group' => 'Main', 'slug' => '/',
                'meta_title' => "$site | Home Decor, Bedsheets & Jewellery Online",
                'meta_description' => 'Shop thoughtfully curated home essentials, handcrafted treasures and beautiful jewellery. Bedsheets, home decor, earrings, necklaces and more.',
                'meta_keywords' => 'home decor, bedsheets, jewellery, earrings, necklaces, handcrafted gifts',
                'priority' => 1.0, 'freq' => 'daily',
                'schema' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        ['@type' => 'Organization', 'name' => $site, 'url' => $url],
                        [
                            '@type' => 'WebSite', 'name' => $site, 'url' => $url,
                            'potentialAction' => [
                                '@type' => 'SearchAction',
                                'target' => $url . '/products?q={search_term_string}',
                                'query-input' => 'required name=search_term_string',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'page_key' => 'products', 'page_name' => 'All Products', 'page_group' => 'Main', 'slug' => 'products',
                'meta_title' => "Shop All Products | $site",
                'meta_description' => 'Browse our complete collection of home & living products and jewellery. Filter by category, collection and price.',
                'meta_keywords' => 'shop online, home & living, jewellery collection',
                'priority' => 0.9, 'freq' => 'daily',
            ],
            [
                'page_key' => 'about', 'page_name' => 'About Us', 'page_group' => 'Main', 'slug' => 'about',
                'meta_title' => "About Us | $site",
                'meta_description' => "Learn about $site, our story, our values and the craftsmanship behind every product we curate.",
                'priority' => 0.6, 'freq' => 'monthly',
            ],
            [
                'page_key' => 'contact', 'page_name' => 'Contact Us', 'page_group' => 'Main', 'slug' => 'contact',
                'meta_title' => "Contact Us | $site",
                'meta_description' => "Get in touch with $site for order help, product questions or gifting enquiries. We're happy to help.",
                'priority' => 0.6, 'freq' => 'monthly',
            ],
            [
                'page_key' => 'faqs', 'page_name' => 'FAQs', 'page_group' => 'Main', 'slug' => 'faqs',
                'meta_title' => "Frequently Asked Questions | $site",
                'meta_description' => 'Answers to common questions about orders, shipping, returns, payments and products.',
                'priority' => 0.5, 'freq' => 'monthly',
            ],
            [
                'page_key' => 'blogs', 'page_name' => 'Blog', 'page_group' => 'Main', 'slug' => 'blogs',
                'meta_title' => "Blog | Home Styling & Jewellery Guides | $site",
                'meta_description' => 'Read styling tips, gifting ideas and care guides for your home and jewellery.',
                'priority' => 0.6, 'freq' => 'weekly',
            ],

            // ───────────── DYNAMIC TEMPLATES (fallbacks for detail pages) ─────────────
            [
                'page_key' => 'category_default', 'page_name' => 'Category (default)', 'page_group' => 'Templates', 'slug' => 'category/{slug}',
                'meta_title' => "{name} | Shop Online at $site",
                'meta_description' => "Explore our {name} collection at $site. Handpicked designs with secure checkout and convenient delivery.",
                'priority' => 0.8, 'freq' => 'weekly',
            ],
            [
                'page_key' => 'product_default', 'page_name' => 'Product (default)', 'page_group' => 'Templates', 'slug' => 'product/{slug}',
                'meta_title' => "{name} | Buy Online at $site",
                'meta_description' => "Buy {name} online at $site. Secure payments and convenient delivery.",
                'og_type' => 'product',
                'priority' => 0.8, 'freq' => 'weekly',
            ],
            [
                'page_key' => 'blog_default', 'page_name' => 'Blog Post (default)', 'page_group' => 'Templates', 'slug' => 'blog/{slug}',
                'meta_title' => "{name} | $site Blog",
                'meta_description' => "Read {name} on the $site blog.",
                'og_type' => 'article',
                'priority' => 0.5, 'freq' => 'monthly',
            ],
            [
                'page_key' => 'page_default', 'page_name' => 'Policy / Dynamic Page (default)', 'page_group' => 'Templates', 'slug' => '{slug}',
                'meta_title' => "{name} | $site",
                'meta_description' => "{name} - $site.",
                'priority' => 0.3, 'freq' => 'yearly',
            ],

            // ───────────── PRIVATE (noindex, not in sitemap) ─────────────
            [
                'page_key' => 'cart', 'page_name' => 'Cart', 'page_group' => 'Checkout', 'slug' => 'cart',
                'meta_title' => "Your Cart | $site", 'meta_description' => 'Review the items in your shopping cart.',
                'noindex' => true,
            ],
            [
                'page_key' => 'checkout', 'page_name' => 'Checkout', 'page_group' => 'Checkout', 'slug' => 'checkout',
                'meta_title' => "Checkout | $site", 'meta_description' => 'Complete your order securely.',
                'noindex' => true,
            ],
            [
                'page_key' => 'payment', 'page_name' => 'Payment', 'page_group' => 'Checkout', 'slug' => 'payment',
                'meta_title' => "Payment | $site", 'meta_description' => 'Pay securely for your order.',
                'noindex' => true,
            ],
            [
                'page_key' => 'order_success', 'page_name' => 'Order Success', 'page_group' => 'Checkout', 'slug' => 'order-success',
                'meta_title' => "Order Confirmed | $site", 'meta_description' => 'Thank you for your order.',
                'noindex' => true,
            ],
            [
                'page_key' => 'user_login', 'page_name' => 'Login', 'page_group' => 'Account', 'slug' => 'user/login',
                'meta_title' => "Login | $site", 'meta_description' => 'Login to your account to track orders and manage your wishlist.',
                'noindex' => true,
            ],
            [
                'page_key' => 'user_register', 'page_name' => 'Register', 'page_group' => 'Account', 'slug' => 'user/register',
                'meta_title' => "Create Account | $site", 'meta_description' => 'Create an account for faster checkout and order tracking.',
                'noindex' => true,
            ],
            [
                'page_key' => 'user_dashboard', 'page_name' => 'My Account', 'page_group' => 'Account', 'slug' => 'user/dashboard',
                'meta_title' => "My Account | $site", 'meta_description' => 'Manage your orders, wishlist, addresses and profile.',
                'noindex' => true,
            ],
        ];

        foreach ($pages as $p) {
            $noindex = $p['noindex'] ?? false;
            $title   = $p['meta_title'];
            $desc    = $p['meta_description'];

            SeoPage::updateOrCreate(
                ['page_key' => $p['page_key']],
                [
                    'page_name'          => $p['page_name'],
                    'page_group'         => $p['page_group'],
                    'slug'               => $p['slug'],
                    'meta_title'         => $title,
                    'meta_description'   => $desc,
                    'meta_keywords'      => $p['meta_keywords'] ?? null,
                    'canonical_url'      => null, // null = layout builds it from the current URL
                    'robots'             => $noindex ? 'noindex, nofollow' : 'index, follow',
                    'og_title'           => $title,
                    'og_description'     => $desc,
                    'og_image'           => null,
                    'og_type'            => $p['og_type'] ?? 'website',
                    'twitter_card'       => 'summary_large_image',
                    'twitter_title'      => $title,
                    'twitter_description'=> $desc,
                    'twitter_image'      => null,
                    'schema_markup'      => isset($p['schema']) ? json_encode($p['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null,
                    'scripts'            => null,
                    'body_scripts'       => null,
                    'in_sitemap'         => ! $noindex,
                    'sitemap_priority'   => $noindex ? 0.0 : ($p['priority'] ?? 0.5),
                    'sitemap_changefreq' => $noindex ? 'never' : ($p['freq'] ?? 'monthly'),
                    'is_active'          => true,
                ]
            );
        }
    }
}