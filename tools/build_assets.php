<?php
/**
 * Generates demo assets (run once from the project root):
 *     php tools/build_assets.php
 *
 *  1. assets/products/placeholders/<slug>.svg      on-brand 4:3 placeholder per product without a photo
 *  2. assets/products/placeholders/category-<slug>.svg   fallback image per category
 *  3. storage/downloads/<slug>.zip                 tiny demo download (README.txt) per product
 *
 * This is a developer tool — it is NOT uploaded to the web host.
 */

if (PHP_SAPI !== 'cli') {
    exit('Run from the command line.');
}

$root = dirname(__DIR__);
$data = require __DIR__ . '/seed_data.php';

// 24×24 stroke icons per category (drawn by us, same style as includes/icons.php)
$categoryIcons = [
    'graphics'  => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/>',
    'presets'   => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
    'templates' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>',
    'video'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m10 9 5 3-5 3z"/>',
    'audio'     => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
    'mockups'   => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
];

function svg_escape(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

/** Split a product name into lines of at most $max characters. */
function wrap_words(string $text, int $max): array
{
    $lines = [];
    $line = '';
    foreach (explode(' ', $text) as $word) {
        $try = $line === '' ? $word : "$line $word";
        if (mb_strlen($try) > $max && $line !== '') {
            $lines[] = $line;
            $line = $word;
        } else {
            $line = $try;
        }
    }
    if ($line !== '') {
        $lines[] = $line;
    }
    return $lines;
}

function make_svg(string $title, string $categoryName, string $colorA, string $colorB, string $iconPath, string $id): string
{
    $lines = wrap_words(mb_strtoupper($title), 16);
    $fontSize = count($lines) > 2 ? 50 : 58;
    $lineHeight = $fontSize * 1.08;
    $startY = 400 - (count($lines) - 1) * $lineHeight;
    $text = '';
    foreach ($lines as $i => $l) {
        $y = round($startY + $i * $lineHeight);
        $text .= '<text x="64" y="' . $y . '" font-size="' . $fontSize . '">' . svg_escape($l) . '</text>';
    }
    $cat = svg_escape(mb_strtoupper($categoryName));
    $titleEsc = svg_escape($title);

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="800" height="600" role="img" aria-label="{$titleEsc} — {$cat} placeholder image">
  <defs>
    <radialGradient id="g1-{$id}" cx="78%" cy="22%" r="75%">
      <stop offset="0" stop-color="{$colorA}" stop-opacity="0.85"/>
      <stop offset="0.45" stop-color="{$colorB}" stop-opacity="0.45"/>
      <stop offset="1" stop-color="#0d1220" stop-opacity="0"/>
    </radialGradient>
    <linearGradient id="g2-{$id}" x1="0" y1="1" x2="1" y2="0">
      <stop offset="0" stop-color="#05070c"/>
      <stop offset="1" stop-color="#0d1220"/>
    </linearGradient>
    <pattern id="grid-{$id}" width="40" height="40" patternUnits="userSpaceOnUse">
      <path d="M40 0H0V40" fill="none" stroke="#ffffff" stroke-opacity="0.05"/>
    </pattern>
    <pattern id="scan-{$id}" width="4" height="4" patternUnits="userSpaceOnUse">
      <rect width="4" height="2" fill="#000" fill-opacity="0.18"/>
    </pattern>
  </defs>
  <rect width="800" height="600" fill="url(#g2-{$id})"/>
  <rect width="800" height="600" fill="url(#g1-{$id})"/>
  <rect width="800" height="600" fill="url(#grid-{$id})"/>
  <circle cx="640" cy="150" r="150" fill="none" stroke="{$colorA}" stroke-opacity="0.35"/>
  <circle cx="640" cy="150" r="95" fill="none" stroke="{$colorA}" stroke-opacity="0.2"/>
  <g transform="translate(64 64)">
    <rect width="88" height="88" rx="16" fill="#05070c" fill-opacity="0.55" stroke="{$colorA}" stroke-opacity="0.7"/>
    <g transform="translate(20 20) scale(2)" fill="none" stroke="#f2f4f9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{$iconPath}</g>
  </g>
  <g font-family="'Segoe UI','Helvetica Neue',Arial,sans-serif" font-weight="800" fill="#f2f4f9" letter-spacing="1">{$text}</g>
  <g font-family="'Consolas','Courier New',monospace" font-size="20" letter-spacing="5" fill="{$colorA}">
    <text x="64" y="520">{$cat}</text>
    <text x="736" y="520" text-anchor="end" fill="#aab2c5" font-size="16">N3XUS</text>
  </g>
  <g fill="#05070c" stroke="#f2f4f9" stroke-opacity="0.6">
    <rect x="20" y="20" width="9" height="9"/><rect x="771" y="20" width="9" height="9"/>
    <rect x="20" y="571" width="9" height="9"/><rect x="771" y="571" width="9" height="9"/>
  </g>
  <rect width="800" height="600" fill="url(#scan-{$id})"/>
</svg>
SVG;
}

$outDir = $root . '/assets/products/placeholders';
@mkdir($outDir, 0775, true);
$dlDir = $root . '/storage/downloads';
@mkdir($dlDir, 0775, true);

$svgCount = 0;
foreach ($data['categories'] as $slug => [$name, $desc, $a, $b]) {
    $svg = make_svg($name . ' Asset', $name, $a, $b, $categoryIcons[$slug], 'c' . $slug);
    file_put_contents("$outDir/category-$slug.svg", $svg);
    $svgCount++;
}

$zipCount = 0;
foreach ($data['products'] as $p) {
    [$sku, $cat, $name] = $p;
    $slug = slugify_cli($name);
    [$catName, , $a, $b] = $data['categories'][$cat];

    if ($p[9] === null) {
        $svg = make_svg($name, $catName, $a, $b, $categoryIcons[$cat], preg_replace('/[^a-z0-9]/', '', $slug));
        file_put_contents("$outDir/$slug.svg", $svg);
        $svgCount++;
    }

    $zip = new ZipArchive();
    $zipPath = "$dlDir/$slug.zip";
    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
        $zip->addFromString('README.txt',
            "Demo file for {$name} ({$sku}) — school project, not a real product.\r\n\r\n" .
            "N3XUS Market is a BSIT 3-2 Web Development group project (Group 1).\r\n" .
            "This archive exists only to demonstrate the secure-download feature.\r\n");
        $zip->close();
        $zipCount++;
    }
}

function slugify_cli(string $text): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-');
}

echo "Wrote $svgCount SVG placeholders and $zipCount demo ZIP files.\n";
