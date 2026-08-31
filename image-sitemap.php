<?php
set_time_limit(0);
ini_set('memory_limit', '512M');

header("Content-Type: application/xml; charset=UTF-8");

$baseUrl = "https://scrup.art";
$scanDir = __DIR__ . "/sitepad-data/uploads";

$excludePatterns = [
    '/-100x100/i',
    '/-150x150/i',
    '/-300x300/i',
    '/placeholder/i'
];

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
      xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

echo "<url>";
echo "<loc>{$baseUrl}/</loc>";

function scanImages($dir, $baseUrl, $relative = "", $excludePatterns = []) {
    foreach (scandir($dir) as $file) {
        if ($file === "." || $file === "..") continue;

        $full = $dir . "/" . $file;
        $path = $relative . "/" . $file;

        if (is_dir($full)) {
            scanImages($full, $baseUrl, $path, $excludePatterns);
        } else {
            if (!preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) continue;

            foreach ($excludePatterns as $pattern) {
                if (preg_match($pattern, $file)) {
                    continue 2;
                }
            }

            echo "<image:image>";
            echo "<image:loc>{$baseUrl}/sitepad-data/uploads{$path}</image:loc>";
            echo "</image:image>";
        }
    }
}

scanImages($scanDir, $baseUrl);

echo "</url>";
echo "</urlset>";