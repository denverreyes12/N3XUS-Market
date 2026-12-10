<?php
/**
 * Homepage hero artwork: an animated SVG "nexus" (replaces the old hero video).
 *
 * The idea: N3XUS connects creators to assets. A glowing core sits in the middle of
 * tilted orbits; nodes travel the orbits, data dashes flow along the network lines,
 * and six glass chips (one per store category) float around it. A Figma-style
 * selection box draws itself around the core: the brand's signature motif.
 *
 * Colours are CSS variables (--art-*), so the art follows the light / dark theme.
 * All motion is CSS (see .hero-art in app.src.css), so prefers-reduced-motion stops it.
 * Decorative only: aria-hidden, and it never catches the mouse.
 */
$chips = [
    // x, y, category colour, icon path (24px icon), delay
    [205, 215, '#00d4ff', '<rect x="4" y="5" width="16" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="m20 16-4.5-4.5L8 19"/>', 0],
    [985, 190, '#8b9bff', '<path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/>', 1.4],
    [1060, 470, '#ff5ea8', '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 10h16M10 10v10"/>', 2.6],
    [150, 520, '#ff4d6d', '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M7 6v12M17 6v12M3 10h4M17 10h4M3 14h4M17 14h4"/>', 0.8],
    [330, 655, '#2ee6b0', '<path d="M9 18V6l11-2v12"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="16" r="2.5"/>', 2],
    [880, 650, '#ffb347', '<rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/>', 3.2],
];
$stars = [[120, 120], [300, 90], [520, 60], [760, 80], [1090, 110], [1150, 320], [60, 380], [1130, 620], [700, 740], [450, 730], [240, 420], [960, 360]];
?>
<svg class="hero-art" viewBox="0 0 1200 800" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" preserveAspectRatio="xMidYMid meet">
    <defs>
        <radialGradient id="ha-core" cx="50%" cy="50%" r="50%">
            <stop offset="0" stop-color="var(--art-node)" stop-opacity=".95"/>
            <stop offset=".35" stop-color="var(--art-b)" stop-opacity=".55"/>
            <stop offset="1" stop-color="var(--art-a)" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="ha-chrome" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="var(--art-b)"/>
            <stop offset=".5" stop-color="var(--art-a)"/>
            <stop offset="1" stop-color="var(--art-c)"/>
        </linearGradient>
        <linearGradient id="ha-scan" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="var(--art-b)" stop-opacity="0"/>
            <stop offset=".5" stop-color="var(--art-b)" stop-opacity=".35"/>
            <stop offset="1" stop-color="var(--art-b)" stop-opacity="0"/>
        </linearGradient>
        <filter id="ha-glow" x="-50%" y="-50%" width="200%" height="200%">
            <feGaussianBlur stdDeviation="6" result="b"/>
            <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
    </defs>

    <!-- Background stars -->
    <g fill="var(--art-node)">
        <?php foreach ($stars as $i => [$x, $y]): ?>
            <circle class="twinkle" cx="<?= $x ?>" cy="<?= $y ?>" r="<?= $i % 3 === 0 ? 1.8 : 1.1 ?>" opacity=".6" style="animation-delay:<?= ($i * 0.37) ?>s"/>
        <?php endforeach; ?>
    </g>

    <!-- Slow outer rings -->
    <g class="spin-slow">
        <circle cx="600" cy="400" r="380" stroke="var(--art-a)" stroke-opacity=".14"/>
        <circle cx="600" cy="400" r="380" stroke="url(#ha-chrome)" stroke-width="2" stroke-dasharray="60 540 20 380" stroke-linecap="round" opacity=".7"/>
    </g>
    <g class="spin-rev">
        <circle cx="600" cy="400" r="300" stroke="var(--art-b)" stroke-opacity=".16" stroke-dasharray="2 10"/>
    </g>

    <!-- Tilted orbits with travelling nodes (rotate inside a flattened group = elliptical path) -->
    <g transform="translate(600 400) rotate(-14) scale(1 .34)">
        <circle r="470" stroke="var(--art-a)" stroke-opacity=".28" stroke-width="2.5"/>
        <g class="orbit-a"><circle cx="470" cy="0" r="12" fill="var(--art-b)" filter="url(#ha-glow)"/><circle cx="-470" cy="0" r="7" fill="var(--art-node)"/></g>
    </g>
    <g transform="translate(600 400) rotate(22) scale(1 .3)">
        <circle r="400" stroke="var(--art-c)" stroke-opacity=".26" stroke-width="2.5"/>
        <g class="orbit-b"><circle cx="0" cy="400" r="11" fill="var(--art-c)" filter="url(#ha-glow)"/></g>
    </g>
    <g transform="translate(600 400) rotate(-48) scale(1 .42)">
        <circle r="330" stroke="var(--art-b)" stroke-opacity=".22" stroke-width="2"/>
        <g class="orbit-c"><circle cx="330" cy="0" r="9" fill="var(--art-node)" filter="url(#ha-glow)"/></g>
    </g>

    <!-- Network lines from the core to each category chip, with flowing data -->
    <g stroke-linecap="round">
        <?php foreach ($chips as $i => [$x, $y]): ?>
            <path d="M600 400 Q <?= (600 + $x) / 2 ?> <?= $y < 400 ? $y - 40 : $y + 40 ?> <?= $x ?> <?= $y ?>" stroke="var(--art-a)" stroke-opacity=".18" stroke-width="1.5"/>
            <path class="flow<?= $i % 2 ? ' flow-2' : '' ?>" d="M600 400 Q <?= (600 + $x) / 2 ?> <?= $y < 400 ? $y - 40 : $y + 40 ?> <?= $x ?> <?= $y ?>" stroke="url(#ha-chrome)" stroke-width="2" opacity=".75"/>
        <?php endforeach; ?>
    </g>

    <!-- Scan beam -->
    <rect class="scan" x="560" y="120" width="80" height="560" fill="url(#ha-scan)"/>

    <!-- Core: pulses + glowing hexagon -->
    <circle class="pulse" cx="600" cy="400" r="46" stroke="var(--art-b)" stroke-width="2"/>
    <circle class="pulse pulse-2" cx="600" cy="400" r="46" stroke="var(--art-a)" stroke-width="2"/>
    <circle class="pulse pulse-3" cx="600" cy="400" r="46" stroke="var(--art-c)" stroke-width="2"/>
    <circle cx="600" cy="400" r="120" fill="url(#ha-core)" opacity=".55"/>
    <path d="M600 342 650 371v58l-50 29-50-29v-58z" fill="var(--art-glass)" stroke="url(#ha-chrome)" stroke-width="3" filter="url(#ha-glow)"/>
    <text x="600" y="413" text-anchor="middle" font-family="'Planet Kosmos', Poppins, sans-serif" font-size="34" letter-spacing="2" fill="var(--art-text)">N3</text>

    <!-- Figma-style selection box drawing itself around the core -->
    <rect class="bbox-draw" x="520" y="322" width="160" height="156" stroke="var(--art-node)" stroke-opacity=".7" stroke-width="1.5"/>
    <g class="bbox-handle" fill="var(--art-glass)" stroke="var(--art-node)" stroke-width="1.5">
        <rect x="515" y="317" width="10" height="10"/><rect x="675" y="317" width="10" height="10"/>
        <rect x="515" y="473" width="10" height="10"/><rect x="675" y="473" width="10" height="10"/>
    </g>
    <g class="bbox-handle">
        <rect x="520" y="292" width="74" height="22" rx="4" fill="var(--art-a)"/>
        <text x="557" y="307" text-anchor="middle" font-family="Intranet, ui-monospace, monospace" font-size="11" letter-spacing="1.5" fill="#fff">NEXUS</text>
    </g>

    <!-- Floating category chips (glass) -->
    <?php foreach ($chips as [$x, $y, $color, $path, $delay]): ?>
        <g class="chip" style="animation-delay:-<?= $delay ?>s">
            <rect x="<?= $x - 34 ?>" y="<?= $y - 34 ?>" width="68" height="68" rx="18" fill="var(--art-glass)" stroke="var(--art-glass-line)"/>
            <rect x="<?= $x - 34 ?>" y="<?= $y - 34 ?>" width="68" height="30" rx="18" fill="#fff" opacity=".06"/>
            <circle cx="<?= $x + 26 ?>" cy="<?= $y - 26 ?>" r="5" fill="<?= $color ?>" filter="url(#ha-glow)"/>
            <g transform="translate(<?= $x - 16 ?> <?= $y - 16 ?>) scale(1.333)" stroke="<?= $color ?>" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><?= $path ?></g>
        </g>
    <?php endforeach; ?>
</svg>
