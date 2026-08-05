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

/**
 * Load a view
 * 
 * @param string $name
 * @return void
 */
function load_view($name, $data = []) {
    $view_path = base_path("App/views/{$name}.view.php");
    //inspect($view_path);

    if (file_exists($view_path)) {
        extract($data);
        require $view_path;
    } else {
        http_response_code(404);
        echo "View not found: {$name}";
    }
}

/**
 * Load a partial view
 * 
 * @param string $name
 * @return void
 */
function load_partial($name, $data = []) {
    $partial_path = base_path("App/views/partials/{$name}.php");

    if (file_exists($partial_path)) {
        extract($data);
        require $partial_path;
    } else {
        http_response_code(404);
        echo "Partial not found: {$name}";
    }
}

/**
 * Inspect a variable and print it in a readable format
 * 
 * @param mixed $var
 * @return void
 */
function inspect($var) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
}

/**
 * Inspect a variable and print it in a readable format, then terminate * * the script
 * 
 * @param mixed $var
 * @return void
 */
function inspect_and_die($var) {
    inspect($var);
    die();
}

/**
 * Format money
 * 
 * @param float $amount
 * @return string
 */
function format_money($amount) {
    return '$' . number_format($amount, 2);
}

/**
 * Sanitize input data
 * 
 * @param string $dirty
 * @return string
 */
function sanitize($dirty) {
    return filter_var(trim($dirty), FILTER_SANITIZE_SPECIAL_CHARS);
}

/**
 * Location to redirect to
 * 
 * @param string $uri
 * @return void
 */
function redirect($uri){

    header("Location: {$uri}");

}