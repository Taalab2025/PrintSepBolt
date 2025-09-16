<?php
// PrintHub Egypt - Helper Functions

function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function format_price($price, $currency = 'EGP') {
    return number_format($price, 2) . ' ' . $currency;
}

function time_ago($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    return floor($time/86400) . ' days ago';
}
?>
