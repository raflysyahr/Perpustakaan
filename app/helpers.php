<?php

if (! function_exists('msg')) {
    function msg(string $key, array $replace = []): string
    {
        return __($key, $replace);
    }
}
