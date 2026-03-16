<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\SettingService;
use App\Services\CartService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class);
        $this->app->singleton(CartService::class);

        // Set public path for Hostinger shared hosting (public_html is sibling of ecom)
        $publicHtml = dirname(base_path()) . '/public_html';
        if (is_dir($publicHtml)) {
            $this->app->usePublicPath($publicHtml);
        }
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('settings', app(SettingService::class));
            $view->with('cart', app(CartService::class));
        });

        // Dynamically configure mail from database settings
        $this->app->booted(function () {
            $settings = app(SettingService::class);
            $gmailEmail = $settings->get('gmail_email');
            $gmailAppPassword = $settings->get('gmail_app_password');

            if ($gmailEmail && $gmailAppPassword) {
                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.host' => 'smtp.gmail.com',
                    'mail.mailers.smtp.port' => 587,
                    'mail.mailers.smtp.username' => $gmailEmail,
                    'mail.mailers.smtp.password' => $gmailAppPassword,
                    'mail.mailers.smtp.scheme' => 'tls',
                    'mail.from.address' => $gmailEmail,
                    'mail.from.name' => $settings->get('site_name', 'Anabiya Collections'),
                ]);
            }
        });
    }
}
