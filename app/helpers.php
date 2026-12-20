<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Read a site setting from the database using dot notation.
     *   setting('name')            → "Code Wave"
     *   setting('contact.email')   → "hello@codewave.com"
     *   setting('stats', [])       → array
     */
    function setting(?string $key = null, mixed $default = null): mixed
    {
        $all = Setting::allValues();

        return $key === null ? $all : data_get($all, $key, $default);
    }
}
