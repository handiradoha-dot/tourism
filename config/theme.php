<?php
function destinationTheme(string $name, $savedColor = null): array
{
    $themes = [
        'casablanca' => ['color' => '#287a78', 'deep' => '#174b4b'],
        'rabat' => ['color' => '#bd7045', 'deep' => '#70402f'],
        'tanger' => ['color' => '#397fbd', 'deep' => '#1c426d'],
        'tangier' => ['color' => '#397fbd', 'deep' => '#1c426d'],
        'tetouan' => ['color' => '#80609a', 'deep' => '#493758'],
    ];

    $key = strtolower(trim($name));
    if (isset($themes[$key])) {
        return $themes[$key];
    }

    // Use a saved destination color only when it is a valid six-digit hex value.
    if (is_string($savedColor) && preg_match('/^#[0-9a-fA-F]{6}$/', $savedColor)) {
        return ['color' => $savedColor, 'deep' => '#183b35'];
    }

    return ['color' => '#1e5144', 'deep' => '#123b32'];
}
