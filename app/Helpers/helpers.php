<?php

if (!function_exists('is_active_query')) {
    function is_active_query($route, $params = [], $class = 'active')
    {
        if (!request()->is($route)) return '';

        foreach ($params as $key => $value) {
            if (request()->query($key) != $value) return '';
        }

        return $class;
    }
}
