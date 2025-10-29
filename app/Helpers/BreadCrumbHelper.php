<?php

use Illuminate\Support\Facades\Request;

if (!function_exists('generateBreadcrumbs')) {
    function generateBreadcrumbs()
    {
        $segments = Request::segments();
        // array_pop($segments);
        $breadcrumbs = [];
        $url = '';
        $labels = config('breadcrumbs');

        foreach ($segments as $key => $segment) {
            $url .= '/' . $segment;
           $label = $labels[$segment] ?? ucfirst(str_replace('>', ' ', $segment));
            $breadcrumbs[] = [
                'label' => (string)$label,
                'url' => url($url),
                'active' => $key === array_key_last($segments)
            ];
        }
        return $breadcrumbs;
    }
}