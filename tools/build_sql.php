<?php
/**
 * Builds database/n3xus_db.sql = schema.sql + demo data. Run from the project root:
 *     php tools/build_assets.php   (first, so ZIP sizes are known)
 *     php tools/build_sql.php
 *
 * Dates are written as "NOW() - INTERVAL x DAY" so the dashboard always shows
 * recent sales, no matter when the file is imported.
 * Developer tool only — not uploaded to the host.
 */

if (PHP_SAPI !== 'cli') {
    exit('Run from the command line.');
}

$root = dirname(__DIR__);
$data = require __DIR__ . '/seed_data.php';
mt_srand(2026); // fixed seed → the same demo data every time

function s($v): string // SQL string literal
{
    if ($v === null) return 'NULL';
    return "'" . str_replace(["\\", "'"], ["\\\\", "''"], (string)$v) . "'";
}
function ago(float $days): string
{
    $minutes = (int)round($days * 24 * 60);
    return "NOW() - INTERVAL $minutes MINUTE";
}
function slug(string $t): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($t)), '-');
}

$out = [];
$out[] = "-- ============================================================================";
$out[] = "-- N3XUS Market — full database export (schema + demo data)";
$out[] = "-- Generated " . date('Y-m-d H:i') . " by tools/build_sql.php";
$out[] = "--";
$out[] = "-- HOW TO IMPORT";
$out[] = "--   phpMyAdmin → select your (empty) database on the left → Import → choose this file → Go.";
$out[] = "--   Local XAMPP: create a database named n3xus_db first (utf8mb4_unicode_ci).";
$out[] = "--   InfinityFree: the host creates the database for you (e.g. if0_12345678_n3xus); just select it.";
$out[] = "--";
$out[] = "-- There is intentionally NO 'CREATE DATABASE' / 'USE' line, because free hosts";
$out[] = "-- don't allow it. If you want one locally, run this first:";
$out[] = "--   CREATE DATABASE n3xus_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;";
$out[] = "--   USE n3xus_db;";
$out[] = "--";
$out[] = "-- DEMO ACCOUNTS (fake data only)";
$out[] = "--   Admin     admin@n3xus.test     / Admin@12345";
$out[] = "--   Customer  customer@n3xus.test  / Customer@12345   (security answer: pixel)";
$out[] = "--   Other demo buyers use the password Demo@12345";
$out[] = "-- ============================================================================";
$out[] = "";
$out[] = trim(file_get_contents($root . '/database/schema.sql'));
$out[] = "";
$out[] = "-- ============================================================================";
$out[] = "-- DEMO DATA";
$out[] = "-- ============================================================================";
$out[] = "SET FOREIGN_KEY_CHECKS = 0;";
$out[] = "";

// ---------------------------------------------------------------- users
$users = [
    // id, first, last, email, password, role, question, answer, days_ago
    [1, 'Admin', 'Account', 'admin@n3xus.test', 'Admin@12345', 'admin', 'What was the name of your first pet?', 'nexus', 200],
    [2, 'Casey', 'Lim', 'customer@n3xus.test', 'Customer@12345', 'customer', 'What was the name of your first pet?', 'pixel', 90],
    [3, 'Alex', 'Santos', 'alex.santos@n3xus.test', 'Demo@12345', 'customer', null, null, 80],
    [4, 'Bea', 'Villanueva', 'bea.villanueva@n3xus.test', 'Demo@12345', 'customer', null, null, 72],
    [5, 'Carlo', 'Mendoza', 'carlo.mendoza@n3xus.test', 'Demo@12345', 'customer', null, null, 64],
    [6, 'Dani', 'Aquino', 'dani.aquino@n3xus.test', 'Demo@12345', 'customer', null, null, 55],
    [7, 'Eli', 'Navarro', 'eli.navarro@n3xus.test', 'Demo@12345', 'customer', null, null, 41],
    [8, 'Faye', 'Bautista', 'faye.bautista@n3xus.test', 'Demo@12345', 'customer', null, null, 25],
];
$rows = [];
foreach ($users as [$id, $f, $l, $email, $pw, $role, $qn, $ans, $days]) {
    $rows[] = sprintf('(%d, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)',
        $id, s($f), s($l), s($email), s(password_hash($pw, PASSWORD_DEFAULT)), s($role), "'active'",
        s($qn), $ans ? s(password_hash(strtolower($ans), PASSWORD_DEFAULT)) : 'NULL', ago($days), $id <= 2 ? ago(1) : ago($days / 3));
}
$out[] = "INSERT INTO users (id, first_name, last_name, email, password_hash, role, status, security_question, security_answer_hash, created_at, last_login_at) VALUES";
$out[] = implode(",\n", $rows) . ";";
$out[] = "";

// ---------------------------------------------------------------- categories
$catIds = [];
$rows = [];
$i = 0;
foreach ($data['categories'] as $slug => [$name, $desc]) {
    $i++;
    $catIds[$slug] = $i;
    $rows[] = sprintf('(%d, %s, %s, %s, %d, %s)', $i, s($name), s($slug), s($desc), $i, ago(210));
}
$out[] = "INSERT INTO categories (id, name, slug, description, sort_order, created_at) VALUES";
$out[] = implode(",\n", $rows) . ";";
$out[] = "";

// ---------------------------------------------------------------- products
$products = []; // id => [name, price]
$rows = [];
foreach ($data['products'] as $idx => $p) {
    [$sku, $cat, $name, $price, $featured, $short, $desc, $incl, $soft, $image, $downloads, $days] = $p;
    $id = $idx + 1;
    $slug = slug($name);
    // Real product photo (assets/products/<slug>.jpg) when there is one, else the SVG placeholder.
    $image = $image ?? (is_file("$root/assets/products/$slug.jpg") ? "assets/products/$slug.jpg" : "assets/products/placeholders/$slug.svg");
    $zip = "$root/storage/downloads/$slug.zip";
    $products[$id] = ['name' => $name, 'price' => $price];
    // Listed size of the full pack (the demo .zip is only a ~300-byte placeholder; see DECISIONS D22).
    $sizeMb = ['graphics' => [40, 260], 'presets' => [2, 30], 'templates' => [60, 420], 'video' => [300, 1800], 'audio' => [80, 650], 'mockups' => [120, 900]][$cat] ?? [10, 100];
    $listedSize = (int)round((($id * 7919) % ($sizeMb[1] - $sizeMb[0]) + $sizeMb[0]) * 1048576 * 1.0);
    $rows[] = sprintf('(%d, %s, %d, %s, %s, %s, %s, %s, %.2F, %s, %s, %d, %s, %d, %s, %d, %s)',
        $id, s($sku), $catIds[$cat], s($name), s($slug), s($short), s($desc), s(implode("\n", $incl)), $price,
        s($image), s("$slug.zip"), is_file($zip) ? $listedSize : 0, s($soft), $featured, "'active'", $downloads, ago($days));
}
$out[] = "INSERT INTO products (id, sku, category_id, name, slug, short_desc, description, whats_included, price, image, file_path, file_size, software_req, is_featured, status, downloads_count, created_at) VALUES";
$out[] = implode(",\n", $rows) . ";";
$out[] = "";

// ---------------------------------------------------------------- orders
// Fixed orders for the demo customer (one paid, one pending) + random history for demo buyers.
$orders = [
    // user, [product ids], status, method, days_ago
    [2, [2, 15], 'paid', 'gcash', 6.2],
    [2, [19], 'pending', 'maya', 0.4],
];
$statuses = ['completed', 'completed', 'completed', 'paid', 'paid', 'pending', 'cancelled'];
$methods = ['gcash', 'gcash', 'maya', 'card', 'bank'];
for ($n = 0; $n < 34; $n++) {
    $user = mt_rand(3, 8);
    $count = mt_rand(1, 3);
    $picked = [];
    while (count($picked) < $count) {
        // favour the popular/featured products a bit
        $pid = mt_rand(1, 100) <= 40 ? [2, 15, 21, 27, 19, 9, 11][mt_rand(0, 6)] : mt_rand(1, 30);
        $picked[$pid] = $pid;
    }
    $orders[] = [$user, array_values($picked), $statuses[mt_rand(0, 6)], $methods[mt_rand(0, 4)], round(mt_rand(5, 2900) / 100, 2)];
}
// Oldest first so ids follow time
usort($orders, fn($a, $b) => $b[4] <=> $a[4]);

$orderRows = [];
$itemRows = [];
$owned = []; // user => [product => true] for paid/completed (used for reviews)
$seenPair = [];
$year = date('Y');
foreach ($orders as $k => [$user, $pids, $status, $method, $days]) {
    $id = $k + 1;
    $total = 0;
    foreach ($pids as $pid) {
        // a user never buys the same product twice in the demo
        if (isset($seenPair[$user][$pid])) continue;
        $seenPair[$user][$pid] = true;
        $total += $products[$pid]['price'];
        $itemRows[] = sprintf('(%d, %d, %s, %.2F)', $id, $pid, s($products[$pid]['name']), $products[$pid]['price']);
        if (in_array($status, ['paid', 'completed'], true)) $owned[$user][$pid] = true;
    }
    if ($total == 0) { // all duplicates → give it one fresh product
        for ($pid = 1; $pid <= 30; $pid++) {
            if (!isset($seenPair[$user][$pid])) break;
        }
        $seenPair[$user][$pid] = true;
        $total = $products[$pid]['price'];
        $itemRows[] = sprintf('(%d, %d, %s, %.2F)', $id, $pid, s($products[$pid]['name']), $products[$pid]['price']);
        if (in_array($status, ['paid', 'completed'], true)) $owned[$user][$pid] = true;
    }
    if ($method === 'card') $method = 'bank'; // card payments are no longer offered
    $ref = match ($method) {
        'gcash' => (string)mt_rand(1000, 9999) . str_pad((string)mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT),
        'maya'  => implode('', array_map(fn() => 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[mt_rand(0, 31)], range(1, 12))),
        default => 'TRX' . str_pad((string)mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT),
    };
    $note = $status === 'cancelled' ? 'We could not match this reference number to a received payment.' : null;
    $verified = in_array($status, ['paid', 'completed'], true) ? ago(max(0, $days - 0.1)) : 'NULL';
    $orderRows[] = sprintf("(%d, %s, %d, %.2F, 0.00, %.2F, %s, %s, %.2F, %s, %s, %s, %s, %s)",
        $id, s(sprintf('%s-%s-%06d', 'N3', $year, $id)), $user, $total, $total, s($method), s($ref), $total, $verified, s($status), s($note), ago($days), ago(max(0, $days - 0.2)));
}
$out[] = "INSERT INTO orders (id, order_no, user_id, subtotal, discount, total, payment_method, payment_ref, amount_paid, verified_at, status, admin_note, created_at, updated_at) VALUES";
$out[] = implode(",\n", $orderRows) . ";";
$out[] = "";
$out[] = "INSERT INTO order_items (order_id, product_id, product_name, unit_price) VALUES";
$out[] = implode(",\n", $itemRows) . ";";
$out[] = "";

// ---------------------------------------------------------------- reviews (only from owners)
$comments = [
    5 => ['Exactly what I needed for my org page. Super easy to edit.', 'Worth every peso — saved me hours of work.', 'Clean files and well organised layers. Highly recommend.', 'Used this for a client project and they loved it.'],
    4 => ['Really good quality, just wish there were a few more variations.', 'Great pack. The install guide helped a lot.', 'Looks great on my photos, a couple of presets are a bit strong.'],
    3 => ['Decent, but I had to tweak a lot to fit my style.', 'Good value for the price, nothing groundbreaking.'],
];
$reviewRows = [];
foreach ($owned as $user => $pids) {
    foreach (array_keys($pids) as $pid) {
        if (mt_rand(1, 100) > 55 || ($user === 2 && $pid === 2)) continue; // (2,2) is added by hand below
        $r = mt_rand(1, 10);
        $rating = $r <= 6 ? 5 : ($r <= 9 ? 4 : 3);
        $c = $comments[$rating][mt_rand(0, count($comments[$rating]) - 1)];
        $reviewRows[] = sprintf("(%d, %d, %d, %s, 'visible', %s)", $pid, $user, $rating, s($c), ago(mt_rand(1, 20)));
    }
}
// the demo customer reviews one product they own
$reviewRows[] = sprintf("(2, 2, 5, %s, 'visible', %s)", s('My night shots finally look the way I imagined. The mobile versions work great too.'), ago(4));
$out[] = "INSERT INTO reviews (product_id, user_id, rating, comment, status, created_at) VALUES";
$out[] = implode(",\n", $reviewRows) . ";";
$out[] = "";

// ---------------------------------------------------------------- wishlists, cart
$out[] = "INSERT INTO wishlists (user_id, product_id, added_at) VALUES";
$out[] = implode(",\n", [sprintf('(2, 21, %s)', ago(3)), sprintf('(2, 27, %s)', ago(2)), sprintf('(3, 13, %s)', ago(9))]) . ";";
$out[] = "";
$out[] = "INSERT INTO cart_items (user_id, product_id, added_at) VALUES";
$out[] = sprintf('(2, 27, %s);', ago(1));
$out[] = "";

// ---------------------------------------------------------------- inquiries
$inq = [
    [2, 'Casey Lim', 'customer@n3xus.test', 'N3-' . $year . '-' . sprintf('%06d', 0), 'Where do I find my downloads?', 'Hi! I paid for my order but I am not sure where the files are. Thanks!', 'resolved', 'Hi Casey! Go to My Account → Orders, open your paid order and click Download next to each item. — N3XUS Support', 5],
    [null, 'Guest Visitor', 'guest.visitor@n3xus.test', null, 'Do you offer student discounts?', 'Hello, I am a student and I would like to buy the Org Pubmat pack for our organization. Is there a discount?', 'new', null, 1],
    [5, 'Carlo Mendoza', 'carlo.mendoza@n3xus.test', null, 'Request: more audio packs', 'The Cinematic SFX Bundle is great. Any plans for a UI sound pack?', 'read', null, 3],
];
// point the customer's inquiry at their real paid order number
$customerPaid = null;
foreach ($orders as $k => $o) {
    if ($o[0] === 2 && $o[2] === 'paid') { $customerPaid = sprintf('N3-%s-%06d', $year, $k + 1); }
}
$inq[0][3] = $customerPaid;
$rows = [];
foreach ($inq as [$uid, $name, $email, $ono, $subj, $msg, $status, $reply, $days]) {
    $rows[] = sprintf('(%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)',
        $uid === null ? 'NULL' : $uid, s($name), s($email), s($ono), s($subj), s($msg), s($status), s($reply), $reply ? ago($days - 0.5) : 'NULL', ago($days));
}
$out[] = "INSERT INTO inquiries (user_id, name, email, order_no, subject, message, status, admin_reply, replied_at, created_at) VALUES";
$out[] = implode(",\n", $rows) . ";";
$out[] = "";

// ---------------------------------------------------------------- team
$rows = [];
foreach ($data['team'] as $k => [$name, $role, $bio, $photo]) {
    $rows[] = sprintf('(%s, %s, %s, %s, %d)', s($name), s($role), s($bio), s($photo), ($k + 1) * 10);
}
$out[] = "INSERT INTO team_members (name, role, bio, photo, sort_order) VALUES";
$out[] = implode(",\n", $rows) . ";";
$out[] = "";

// ---------------------------------------------------------------- settings + activity
$out[] = "INSERT INTO settings (setting_key, setting_value) VALUES";
$out[] = implode(",\n", [
    "('support_email', 'support@n3xus.test')",
    "('announcement', 'Payments are verified by our team within 24 hours. Need help? Message support any time.')",
    "('pay_gcash_name', 'N3XUS Market')",
    "('pay_gcash_number', '0917 123 4567')",
    "('pay_maya_name', 'N3XUS Market')",
    "('pay_maya_number', '0917 123 4567')",
    "('pay_bank_name', 'BDO Unibank')",
    "('pay_bank_account_name', 'N3XUS Market')",
    "('pay_bank_account_number', '0012 3456 7890')",
    "('hero_tagline', 'Presets, templates, overlays, sound and graphics for designers, editors and creators — made affordable for students and freelancers.')",
]) . ";";
$out[] = "";
$out[] = "INSERT INTO activity_logs (admin_id, action, entity, entity_id, details, created_at) VALUES";
$out[] = implode(",\n", [
    sprintf("(1, 'seed', 'system', NULL, 'Database imported', %s)", ago(0.01)),
]) . ";";
$out[] = "";
$out[] = "SET FOREIGN_KEY_CHECKS = 1;";
$out[] = "";

file_put_contents($root . '/database/n3xus_db.sql', implode("\n", $out));
printf("Wrote database/n3xus_db.sql: %d orders, %d order items, %d reviews.\n", count($orderRows), count($itemRows), count($reviewRows));
