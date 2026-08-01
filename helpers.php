<<<<<<< HEAD
<?php

/**
 * Get base path
 * 
 * @param string $path
 * @return string
 */
function base_path($path = '') {
    return __DIR__ . '/' . ltrim($path, '/');
}
