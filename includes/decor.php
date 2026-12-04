<?php
// Small helpers that print decorative shapes. Use them with echo.

// Little 4-ray sparkle (the "+" marks around the big number)
function sparkle($class = '')
{
    return '<svg class="plus ' . $class . '" viewBox="0 0 24 24" aria-hidden="true">'
         . '<path fill="currentColor" d="M12 1C12.8 8 16 11.2 23 12C16 12.8 12.8 16 12 23C11.2 16 8 12.8 1 12C8 11.2 11.2 8 12 1Z"/>'
         . '</svg>';
}

// Sharp 8-point star with a thick outline (the starburst stickers)
function star8($class = '')
{
    return '<svg class="star ' . $class . '" viewBox="0 0 100 100" aria-hidden="true">'
         . '<polygon fill="currentColor" stroke="#2A1B1B" stroke-width="4" stroke-linejoin="miter" '
         . 'points="50,2 58,32 84,16 68,42 98,50 68,58 84,84 58,68 50,98 42,68 16,84 32,58 2,50 32,42 16,16 42,32"/>'
         . '</svg>';
}

// Small pixel hourglass built from squares.
// '#' = outline, digits 1-4 = sand at the top, letters a-d = sand at the bottom
function pixel_hourglass()
{
    $rows = [
        '#########',
        '#1111111#',
        '.#22222#.',
        '..#333#..',
        '...#4#...',
        '....#....',
        '...#d#...',
        '..#ccc#..',
        '.#bbbbb#.',
        '#aaaaaaa#',
        '#########',
    ];

    $svg = '<svg class="hourglass" viewBox="0 0 9 11" shape-rendering="crispEdges" aria-hidden="true">';

    foreach ($rows as $y => $row) {
        for ($x = 0; $x < 9; $x++) {
            $ch = $row[$x];

            if ($ch === '.') {
                continue;
            }
            if ($ch === '#') {
                $class = 'px-ink';
            } elseif (ctype_digit($ch)) {
                $class = 'px-sand s-t' . $ch;
            } else {
                $class = 'px-sand s-b' . (ord($ch) - ord('a') + 1);
            }

            $svg .= '<rect class="' . $class . '" x="' . $x . '" y="' . $y . '" width="1.02" height="1.02"/>';
        }
    }

    return $svg . '</svg>';
}

// Pixel button. $color: orange, cream, lime or pink. $small = true for the header.
function btn($href, $label, $color = 'orange', $small = false)
{
    return '<a class="btn btn-' . $color . ($small ? ' btn-sm' : '') . '" href="' . htmlspecialchars($href) . '">'
         . '<span class="btn-edge"><span class="btn-face">'
         . htmlspecialchars($label) . ' <span>&rarr;</span>'
         . '</span></span></a>';
}

// A wavy border between two bands. $from = color above, $to = color below.
function wave($from, $to)
{
    $line = 'M0 20 Q75 0 150 20 T300 20 T450 20 T600 20 T750 20 T900 20 T1050 20 T1200 20';

    return '<div class="wave" style="background:var(--' . $from . ')">'
         . '<svg viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true">'
         . '<path d="' . $line . ' V40 H0 Z" style="fill:var(--' . $to . ')"/>'
         . '<path d="' . $line . '" fill="none" stroke="#2A1B1B" stroke-width="3" vector-effect="non-scaling-stroke"/>'
         . '</svg></div>';
}

// Pixel social icons. Each icon is a small drawing made of squares ('#' = filled)
function social_icon($name)
{
    $icons = [
        'mail' => [
            '###########',
            '##.......##',
            '#.#.....#.#',
            '#..#...#..#',
            '#...#.#...#',
            '#....#....#',
            '#.........#',
            '###########',
        ],
        'linkedin' => [
            '##########',
            '#........#',
            '#.#......#',
            '#........#',
            '#.#.###..#',
            '#.#.#..#.#',
            '#.#.#..#.#',
            '#.#.#..#.#',
            '#........#',
            '##########',
        ],
        'instagram' => [
            '##########',
            '#........#',
            '#..####..#',
            '#.#....#.#',
            '#.#.##.#.#',
            '#.#.##.#.#',
            '#.#....#.#',
            '#..####..#',
            '#........#',
            '##########',
        ],
        'facebook' => [
            '##########',
            '#........#',
            '#...###..#',
            '#..#.....#',
            '#.####...#',
            '#..#.....#',
            '#..#.....#',
            '#..#.....#',
            '#........#',
            '##########',
        ],
        'x' => [
            '##########',
            '#........#',
            '#.#....#.#',
            '#..#..#..#',
            '#...##...#',
            '#...##...#',
            '#..#..#..#',
            '#.#....#.#',
            '#........#',
            '##########',
        ],
    ];

    $rows = $icons[$name] ?? $icons['mail'];
    $h = count($rows);
    $w = strlen($rows[0]);

    $svg = '<svg viewBox="0 0 ' . $w . ' ' . $h . '" shape-rendering="crispEdges" aria-hidden="true">';
    foreach ($rows as $y => $row) {
        for ($x = 0; $x < $w; $x++) {
            if ($row[$x] === '#') {
                $svg .= '<rect x="' . $x . '" y="' . $y . '" width="1.02" height="1.02" fill="currentColor"/>';
            }
        }
    }
    return $svg . '</svg>';
}

function social_link($url, $label, $icon)
{
    return '<a class="social" href="' . htmlspecialchars($url) . '" aria-label="' . htmlspecialchars($label) . '">'
         . social_icon($icon) . '</a>';
}