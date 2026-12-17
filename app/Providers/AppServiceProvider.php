<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Cart;
use App\Models\GoogleSetting;
use App\Models\OfferModal;
use App\Models\SeoPage;
use App\Models\Setting;
use App\Models\Wishlist;
use App\View\Composers\MenuComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            // Built once per request, then reused for every view / partial
            static $shared = null;

            if ($shared === null) {
                $name = Route::currentRouteName();
                $customerId = auth('customer')->id();

                $cart = $customerId
                    ? Cart::where('customer_id', $customerId)->first()
                    : Cart::where('session_id', session()->getId())->first();

                if ($cart) {
                    $cart->load([
                        'items.product.category',
                        'items.product.subcategory',
                        'items.imageVariant',
                        'items.priceVariant',
                        'items.stockVariant',
                        'items.addons',
                        'items.product.images',
                        'items.imageVariant.images',
                    ]);
                }

                $wishedIds = $customerId
                    ? Wishlist::where('customer_id', $customerId)->pluck('product_id')->all()
                    : [];

                $shared = [
                    'seo' => $name ? SeoPage::forKey($name) : null,
                    'general' => Setting::current(),
                    'miniCart' => $cart ?? new Cart(),
                    'cartCount' => $cart ? (int) $cart->items->sum('quantity') : 0,
                    'wishedIds' => $wishedIds,
                    'wishCount' => count($wishedIds),

                    // top bar messages + welcome popup (admin: Announcements / Offer Modal)
                    'announcements' => Announcement::where('status', 1)->orderBy('id')->get(['id', 'title', 'link']),
                    'offerModal' => OfferModal::current(),
                    'googleSetting' => GoogleSetting::current(),
                ];
            }

            $view->with($shared);
        });

        View::composer('layouts.*', MenuComposer::class);
    }
}