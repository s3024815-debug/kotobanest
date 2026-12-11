<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;

class LocalizedPrice
{
    /** Approximate display rates from JPY; replace with a live FX provider in production if exact conversion is required. */
    private const RATES = [
        'JPY' => 1.0,
        'USD' => 0.0067,
        'EUR' => 0.0062,
        'GBP' => 0.0053,
        'BDT' => 0.82,
        'INR' => 0.56,
        'KRW' => 9.2,
        'AUD' => 0.0103,
        'CAD' => 0.0092,
    ];

    private const COUNTRY_CURRENCY = [
        'Japan' => 'JPY', 'JP' => 'JPY',
        'Bangladesh' => 'BDT', 'BD' => 'BDT',
        'United States' => 'USD', 'USA' => 'USD', 'US' => 'USD',
        'United Kingdom' => 'GBP', 'UK' => 'GBP', 'GB' => 'GBP',
        'India' => 'INR', 'IN' => 'INR',
        'South Korea' => 'KRW', 'KR' => 'KRW',
        'Australia' => 'AUD', 'AU' => 'AUD',
        'Canada' => 'CAD', 'CA' => 'CAD',
        'Germany' => 'EUR', 'France' => 'EUR', 'Italy' => 'EUR', 'Spain' => 'EUR',
        'Finland' => 'EUR', 'Netherlands' => 'EUR', 'Portugal' => 'EUR',
    ];

    public static function currency(?User $user, ?string $requested = null): string
    {
        $requested = strtoupper((string) $requested);
        if ($requested && isset(self::RATES[$requested])) return $requested;
        if ($user?->preferred_currency && isset(self::RATES[$user->preferred_currency])) return $user->preferred_currency;
        return self::COUNTRY_CURRENCY[$user?->country ?? ''] ?? 'JPY';
    }

    public static function majorAmount(Course $course, string $currency): float
    {
        return round($course->price_jpy * (self::RATES[$currency] ?? 1.0), $currency === 'JPY' || $currency === 'KRW' ? 0 : 2);
    }

    public static function display(Course $course, string $currency): string
    {
        $amount = self::majorAmount($course, $currency);
        return match ($currency) {
            'JPY' => '¥'.number_format($amount, 0),
            'USD' => '$'.number_format($amount, 2),
            'EUR' => '€'.number_format($amount, 2),
            'GBP' => '£'.number_format($amount, 2),
            'BDT' => '৳'.number_format($amount, 0),
            'INR' => '₹'.number_format($amount, 0),
            'KRW' => '₩'.number_format($amount, 0),
            'AUD' => 'A$'.number_format($amount, 2),
            'CAD' => 'C$'.number_format($amount, 2),
            default => $currency.' '.number_format($amount, 2),
        };
    }

    /**
     * Currency used for the actual Stripe charge. Some display currencies are useful
     * for localization but are not guaranteed to be available for every Stripe account.
     * Keep JPY as the reliable fallback because KotobaNest base prices are stored in JPY.
     */
    public static function stripeCurrency(string $displayCurrency): string
    {
        return in_array($displayCurrency, ['JPY','USD','EUR','GBP','INR','KRW','AUD','CAD'], true)
            ? $displayCurrency
            : 'JPY';
    }

    /** Stripe expects minor units for most currencies and major units for zero-decimal currencies. */
    public static function stripeAmount(Course $course, string $currency): int
    {
        $major = self::majorAmount($course, $currency);
        return in_array($currency, ['JPY', 'KRW'], true) ? (int) round($major) : (int) round($major * 100);
    }
}
