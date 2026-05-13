<?php

namespace App\Services;

use App\Models\WebsiteDetail;
use Illuminate\Support\Facades\Cache;

class StripeConfig
{
    /**
     * Get Stripe configuration from database
     *
     * @param string|null $key
     * @return mixed
     */
    public static function get($key = null)
    {
        static $config = null;

        if ($config === null) {
            try {
                $config = Cache::remember('stripe_config', 300, function () {
                    return WebsiteDetail::where('type', 'stripe')
                        ->pluck('data', 'name')
                        ->toArray();
                });
            } catch (\Exception $e) {
                \Log::warning('Failed to load Stripe config from database: ' . $e->getMessage());
                $config = [];
            }
        }

        $fullConfig = [
            'mode' => $config['stripe_mode'] ?? env('STRIPE_MODE', 'test'),
            'key' => $config['stripe_publishable_key'] ?? env('STRIPE_KEY'),
            'secret' => $config['stripe_secret_key'] ?? env('STRIPE_SECRET'),
            'webhook_secret' => $config['stripe_webhook_secret'] ?? env('STRIPE_WEBHOOK_SECRET'),
        ];

        if ($key === null) {
            return $fullConfig;
        }

        return $fullConfig[$key] ?? null;
    }

    /**
     * Get Stripe mode
     *
     * @return string
     */
    public static function getMode()
    {
        return self::get('mode');
    }

    /**
     * Get publishable key
     *
     * @return string|null
     */
    public static function getPublishableKey()
    {
        return self::get('key');
    }

    /**
     * Get secret key
     *
     * @return string|null
     */
    public static function getSecretKey()
    {
        return self::get('secret');
    }

    /**
     * Get webhook secret
     *
     * @return string|null
     */
    public static function getWebhookSecret()
    {
        return self::get('webhook_secret');
    }

    /**
     * Check if in live mode
     *
     * @return bool
     */
    public static function isLiveMode()
    {
        return self::getMode() === 'live';
    }

    /**
     * Check if in test mode
     *
     * @return bool
     */
    public static function isTestMode()
    {
        return self::getMode() === 'test';
    }

    /**
     * Clear cached configuration
     *
     * @return void
     */
    public static function clearCache()
    {
        Cache::forget('stripe_config');
    }

    /**
     * Get Stripe client instance
     *
     * @return \Stripe\StripeClient
     */
    public static function getClient()
    {
        return new \Stripe\StripeClient(self::getSecretKey());
    }
}