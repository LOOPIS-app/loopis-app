<?php
/**
 * Mail formatting utilities
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Convert plain text into HTML paragraphs
 * 
 * @param string $text Plain text with linebreaks
 * @return string HTML with each line wrapped in <p> tags
 */
function loopis_mail_paragraphs(string $text): string {
    $safe_text = esc_html($text);
    $lines = explode("\n", $safe_text);
    $paragraphs = array_map(function($line) {
        $trimmed = trim($line);
        return $trimmed ? '<p style="margin: 0 0 10px 0;">' . $trimmed . '</p>' : '';
    }, $lines);
    return implode('', $paragraphs);
}
