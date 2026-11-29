<?php
// Shared helper functions

// Remove spaces and HTML tags from a text
function clean($value)
{
    if (!is_string($value)) {
        return '';
    }
    return trim(strip_tags($value));
}