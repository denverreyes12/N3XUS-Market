<?php
/**
 * GET admin/api/stats.php?days=7|30|90  (admins only)
 * Revenue + order counts per day for the dashboard chart, plus totals for the period.
 * Revenue counts only paid and completed orders.
 */
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_admin();
require dirname(__DIR__) . '/includes/admin.php';
api_methods('GET');

$days = in_array((int)($_GET['days'] ?? 30), [7, 30, 90], true) ? (int)$_GET['days'] : 30;
json_response(true, 'OK', admin_sales_stats($days));
