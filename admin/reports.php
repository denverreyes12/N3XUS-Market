
<?php
/**
 * Admin → Reports: sales by category, monthly sales, and top customers.
 * All sales figures include paid and completed orders only.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$salesStatuses = "('paid', 'completed')";

// Summary cards.
$summary = q("SELECT
    COALESCE(SUM(total), 0) AS revenue,
    COUNT(*) AS orders
  FROM orders
  WHERE status IN $salesStatuses")->fetch();

$itemsSold = (int)q("SELECT COUNT(*)
                     FROM order_items oi
                     JOIN orders o ON o.id = oi.order_id
                     WHERE o.status IN $salesStatuses")->fetchColumn();

// Sales grouped by product category.
$categorySales = q("SELECT
    c.name AS category,
    COUNT(oi.id) AS items_sold,
    COALESCE(SUM(oi.unit_price), 0) AS revenue
  FROM order_items oi
  JOIN orders o ON o.id = oi.order_id
  JOIN products p ON p.id = oi.product_id
  JOIN categories c ON c.id = p.category_id
  WHERE o.status IN $salesStatuses
  GROUP BY c.id, c.name
  ORDER BY revenue DESC, c.name ASC")->fetchAll();

// Monthly sales for the latest 12 months, including months with no sales.
$monthlyRows = q("SELECT
    DATE_FORMAT(created_at, '%Y-%m') AS month_key,
    DATE_FORMAT(created_at, '%b %Y') AS month_label,
    COUNT(*) AS orders,
    COALESCE(SUM(total), 0) AS revenue
  FROM orders
  WHERE status IN $salesStatuses
    AND created_at >= DATE_FORMAT(CURDATE() - INTERVAL 11 MONTH, '%Y-%m-01')
  GROUP BY DATE_FORMAT(created_at, '%Y-%m')
  ORDER BY month_key ASC")->fetchAll();

$monthlyByKey = [];
foreach ($monthlyRows as $row) {
    $monthlyByKey[$row['month_key']] = $row;
}

$monthlySales = [];
for ($i = 11; $i >= 0; $i--) {
    $date = new DateTimeImmutable('first day of this month');
    $date = $date->modify("-$i months");
    $key = $date->format('Y-m');

    $monthlySales[] = $monthlyByKey[$key] ?? [
        'month_key' => $key,
        'month_label' => $date->format('M Y'),
        'orders' => 0,
        'revenue' => 0,
    ];
}

$maxMonthlyRevenue = max(
    array_map(fn($row) => (float)$row['revenue'], $monthlySales) ?: [0]
);

// Top 10 customers by total paid/completed purchases.
$topCustomers = q("SELECT
    u.id,
    CONCAT(u.first_name, ' ', u.last_name) AS customer,
    u.email,
    COUNT(o.id) AS orders,
    COALESCE(SUM(o.total), 0) AS spent
  FROM orders o
  JOIN users u ON u.id = o.user_id
  WHERE o.status IN $salesStatuses
  GROUP BY u.id, u.first_name, u.last_name, u.email
  ORDER BY spent DESC, orders DESC
  LIMIT 10")->fetchAll();

// CSV export: all three report sections in one file.
if (input('export') === 'csv') {
    log_activity('export', 'report', null, 'Admin reports exported to CSV');

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="sales-reports-' . date('Y-m-d') . '.csv"');

    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");

    // Sales by category.
    fputcsv($out, ['SALES BY CATEGORY']);
    fputcsv($out, ['Category', 'Items sold', 'Revenue']);

    foreach ($categorySales as $row) {
        fputcsv($out, array_map(
            fn($value) => preg_match('/^[=+\-@]/', (string)$value) ? "'" . $value : $value,
            [$row['category'], $row['items_sold'], $row['revenue']]
        ));
    }

    fputcsv($out, []);

    // Monthly sales.
    fputcsv($out, ['MONTHLY SALES']);
    fputcsv($out, ['Month', 'Orders', 'Revenue']);

    foreach ($monthlySales as $row) {
        fputcsv($out, [
            $row['month_label'],
            $row['orders'],
            $row['revenue'],
        ]);
    }

    fputcsv($out, []);

    // Top customers.
    fputcsv($out, ['TOP CUSTOMERS']);
    fputcsv($out, ['Customer', 'Email', 'Orders', 'Total spent']);

    foreach ($topCustomers as $row) {
        fputcsv($out, array_map(
            fn($value) => preg_match('/^[=+\-@]/', (string)$value) ? "'" . $value : $value,
            [$row['customer'], $row['email'], $row['orders'], $row['spent']]
        ));
    }

    fclose($out);
    exit;
}

admin_start(
    'Reports',
    'reports.php',
    '<a href="' . e(url('admin/reports.php?export=csv')) . '" class="btn btn-secondary btn-sm">'
    . icon('download', 'w-4 h-4') . ' Export CSV</a>'
);
?>

<p class="text-sm text-ink-dim">
    Sales overview and customer performance. Only paid and completed orders are included.
</p>

<section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Sales summary">
    <div class="stat-card">
        <p class="flex items-center gap-2 text-sm text-ink-dim">
            <?= icon('chart', 'w-4 h-4') ?> Total revenue
        </p>
        <p class="stat-value"><?= e(money($summary['revenue'])) ?></p>
        <p class="mt-1 text-xs text-ink-faint">Paid and completed orders</p>
    </div>

    <div class="stat-card">
        <p class="flex items-center gap-2 text-sm text-ink-dim">
            <?= icon('package', 'w-4 h-4') ?> Recorded items sold
        </p>
        <p class="stat-value"><?= number_format($itemsSold) ?></p>
        <p class="mt-1 text-xs text-ink-faint">Order-item records</p>
    </div>

    <div class="stat-card">
        <p class="flex items-center gap-2 text-sm text-ink-dim">
            <?= icon('shopping-bag', 'w-4 h-4') ?> Sales orders
        </p>
        <p class="stat-value"><?= number_format((int)$summary['orders']) ?></p>
        <p class="mt-1 text-xs text-ink-faint">Paid and completed orders</p>
    </div>
</section>

<section class="panel panel-pad mt-6" aria-labelledby="category-title">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 id="category-title" class="font-semibold text-white">Sales by Category</h2>
            <p class="text-sm text-ink-dim">Revenue generated by each product category.</p>
        </div>
    </div>

    <?php if (!$categorySales): ?>
        <p class="mt-4 text-sm text-ink-dim">No category sales recorded yet.</p>
    <?php else: ?>
        <div class="table-wrap mt-4">
            <table class="table table-cards">
                <thead>
                    <tr>
                        <th scope="col">Category</th>
                        <th scope="col" class="num">Items sold</th>
                        <th scope="col" class="num">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorySales as $row): ?>
                        <tr>
                            <td class="cell-main"><?= e($row['category']) ?></td>
                            <td data-label="Items sold" class="num"><?= number_format((int)$row['items_sold']) ?></td>
                            <td data-label="Revenue" class="num font-medium text-white"><?= e(money($row['revenue'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="panel panel-pad mt-6" aria-labelledby="monthly-title">
    <div>
        <h2 id="monthly-title" class="font-semibold text-white">Monthly Sales</h2>
        <p class="text-sm text-ink-dim">Revenue and order performance over the latest 12 months.</p>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
        <?php foreach ($monthlySales as $row): ?>
            <?php
            $revenue = (float)$row['revenue'];
            $barWidth = $maxMonthlyRevenue > 0
                ? ($revenue / $maxMonthlyRevenue) * 100
                : 0;
            ?>
            <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-lg font-semibold text-white">
                        <?= e($row['month_label']) ?>
                    </h3>
                    <span class="rounded-full bg-white/5 px-3 py-1.5 text-sm text-ink-dim">
                        <?= number_format((int)$row['orders']) ?>
                        order<?= (int)$row['orders'] === 1 ? '' : 's' ?>
                    </span>
                </div>

                <p class="mt-3 text-xs text-ink-faint">Revenue</p>
                <p class="mt-1 text-lg font-semibold text-white">
                    <?= e(money($revenue)) ?>
                </p>

                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/5"
                     role="progressbar"
                     aria-label="<?= e($row['month_label']) ?> revenue comparison"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="<?= round($barWidth) ?>">
                    <div class="h-full rounded-full bg-y2k-blue transition-all duration-300"
                         style="width: <?= $barWidth ?>%"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="panel panel-pad mt-6" aria-labelledby="customers-title">
    <div>
        <h2 id="customers-title" class="font-semibold text-white">Top Customers</h2>
        <p class="text-sm text-ink-dim">The 10 customers with the highest paid and completed purchases.</p>
    </div>

    <?php if (!$topCustomers): ?>
        <p class="mt-4 text-sm text-ink-dim">No customer purchases recorded yet.</p>
    <?php else: ?>
        <div class="table-wrap mt-4">
            <table class="table table-cards">
                <thead>
                    <tr>
                        <th scope="col">Customer</th>
                        <th scope="col" class="num">Orders</th>
                        <th scope="col" class="num">Total spent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topCustomers as $row): ?>
                        <tr>
                            <td class="cell-main">
                                <a class="text-white hover:text-y2k-light"
                                   href="<?= e(url('admin/user.php?id=' . (int)$row['id'])) ?>">
                                    <?= e($row['customer']) ?>
                                </a>
                                <p class="text-xs text-ink-faint"><?= e($row['email']) ?></p>
                            </td>
                            <td data-label="Orders" class="num"><?= number_format((int)$row['orders']) ?></td>
                            <td data-label="Total spent" class="num font-medium text-white"><?= e(money($row['spent'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php admin_end(); ?>
