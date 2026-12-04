<?php
// Small helpers that print decorative SVG shapes.
// Call them with echo, for example: echo sparkle('deco-tr deco-orange');

function sparkle($class = '')
{
    return '<svg class="deco ' . $class . '" viewBox="0 0 24 24" aria-hidden="true">'
         . '<path fill="currentColor" d="M12 1C12.8 8 16 11.2 23 12C16 12.8 12.8 16 12 23C11.2 16 8 12.8 1 12C8 11.2 11.2 8 12 1Z"/>'
         . '</svg>';
}

function burst($class = '')
{
    return '<svg class="deco ' . $class . '" viewBox="0 0 100 100" aria-hidden="true">'
         . '<polygon fill="currentColor" stroke="#2A1B1B" stroke-width="4" stroke-linejoin="round" '
         . 'points="50,2 59,28 84,12 74,38 98,46 74,56 88,82 62,72 56,98 44,74 20,92 28,64 2,54 26,44 12,18 38,30"/>'
         . '</svg>';
}

// A wavy border between two bands. $from = color above, $to = color below.
// Use the palette names: cream, pink, green, sky, lime, ink, orange, blue.
function wave($from, $to)
{
    $line = 'M0 20 Q75 0 150 20 T300 20 T450 20 T600 20 T750 20 T900 20 T1050 20 T1200 20';

    return '<div class="wave" style="background:var(--' . $from . ')">'
         . '<svg viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true">'
         . '<path d="' . $line . ' V40 H0 Z" style="fill:var(--' . $to . ')"/>'
         . '<path d="' . $line . '" fill="none" stroke="#2A1B1B" stroke-width="3" vector-effect="non-scaling-stroke"/>'
         . '</svg></div>';
}