<?php

namespace App\Services;

use App\Models\Product;

class WhatsAppService
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    /**
     * Sanitize and validate a phone number for WhatsApp Click-to-Chat.
     * Strips non-digit characters, leading double zeros, and validates length (7-16 digits).
     */
    public function sanitizePhoneNumber(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Remove all non-numeric characters (spaces, +, -, (), etc.)
        $digits = preg_replace('/\D+/', '', $phone);

        if (empty($digits)) {
            return null;
        }

        // Remove leading double zeros (e.g. 002010... -> 2010...)
        $digits = preg_replace('/^00/', '', $digits);

        // Standard international E.164 phone numbers typically consist of 7 to 15 digits
        if (strlen($digits) < 7 || strlen($digits) > 16) {
            return null;
        }

        return $digits;
    }

    /**
     * Retrieve the sanitized WhatsApp number configured in system settings.
     */
    public function getConfiguredNumber(): ?string
    {
        $rawNumber = $this->settingService->get('whatsapp_number');

        return $this->sanitizePhoneNumber($rawNumber);
    }

    /**
     * Determine if a valid WhatsApp number is currently configured.
     */
    public function hasValidConfiguredNumber(): bool
    {
        return $this->getConfiguredNumber() !== null;
    }

    /**
     * Generate Click-to-Chat URL for a product inquiry.
     * Matches the expected API: $whatsAppService->productInquiry($product, $locale).
     */
    public function productInquiry(Product $product, ?string $locale = null, ?string $customPhone = null): ?string
    {
        return $this->productInquiryUrl($product, $locale, $customPhone);
    }

    /**
     * Generate Click-to-Chat URL for a specific product inquiry.
     */
    public function productInquiryUrl(Product $product, ?string $locale = null, ?string $customPhone = null): ?string
    {
        $phone = $customPhone ? $this->sanitizePhoneNumber($customPhone) : $this->getConfiguredNumber();

        if (!$phone) {
            return null;
        }

        $message = $this->buildProductInquiryMessage($product, $locale);

        return $this->buildUrl($phone, $message);
    }

    /**
     * Generate Click-to-Chat URL for a general brand inquiry.
     */
    public function generalInquiryUrl(?string $locale = null, ?string $customPhone = null): ?string
    {
        $phone = $customPhone ? $this->sanitizePhoneNumber($customPhone) : $this->getConfiguredNumber();

        if (!$phone) {
            return null;
        }

        $message = $this->buildGeneralInquiryMessage($locale);

        return $this->buildUrl($phone, $message);
    }

    /**
     * Generate a direct chat link with an optional custom message.
     */
    public function chatUrl(?string $message = null, ?string $customPhone = null): ?string
    {
        $phone = $customPhone ? $this->sanitizePhoneNumber($customPhone) : $this->getConfiguredNumber();

        if (!$phone) {
            return null;
        }

        return $this->buildUrl($phone, $message);
    }

    /**
     * Generate a reply URL to message a customer on their personal phone number.
     */
    public function replyUrl(?string $customerPhone, ?string $message = null): ?string
    {
        $phone = $this->sanitizePhoneNumber($customerPhone);

        if (!$phone) {
            return null;
        }

        return $this->buildUrl($phone, $message);
    }

    /**
     * Build the inquiry message for a specific product.
     */
    public function buildProductInquiryMessage(Product $product, ?string $locale = null): string
    {
        $targetLocale = $locale ?: app()->getLocale();
        $isArabic = ($targetLocale === 'ar');

        $productName = $isArabic
            ? ($product->name_ar ?: $product->name_en)
            : ($product->name_en ?: $product->name_ar);

        $sku = trim((string) $product->sku);

        if ($isArabic) {
            if (!empty($sku)) {
                return "مرحباً، أود الاستفسار عن المنتج: {$productName} (كود: {$sku}).";
            }
            return "مرحباً، أود الاستفسار عن المنتج: {$productName}.";
        }

        if (!empty($sku)) {
            return "Hello, I would like to inquire about the product: {$productName} (SKU: {$sku}).";
        }
        return "Hello, I would like to inquire about the product: {$productName}.";
    }

    /**
     * Build a general inquiry message for the brand.
     */
    public function buildGeneralInquiryMessage(?string $locale = null): string
    {
        $targetLocale = $locale ?: app()->getLocale();
        $isArabic = ($targetLocale === 'ar');

        if ($isArabic) {
            $siteName = $this->settingService->get('site_name', 'سلطان الأقمشة', 'ar');
            return "مرحباً، أود الاستفسار عن منتجات وخدمات {$siteName}.";
        }

        $siteName = $this->settingService->get('site_name', 'Sultan Fabrics', 'en');
        return "Hello, I would like to inquire about {$siteName} products and services.";
    }

    /**
     * Build the final wa.me Click-to-Chat URL using standard RFC 3986 encoding (rawurlencode).
     */
    protected function buildUrl(string $sanitizedPhone, ?string $message = null): string
    {
        if (empty($message)) {
            return "https://wa.me/{$sanitizedPhone}";
        }

        $encodedText = rawurlencode($message);

        return "https://wa.me/{$sanitizedPhone}?text={$encodedText}";
    }
}
