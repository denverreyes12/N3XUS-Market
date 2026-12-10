#!/usr/bin/env bash
# Usage: bash test_import.sh [path/to/n3xus_db.sql]
# Imports the SQL into a throwaway database, checks the numbers, then drops it.
# Needs the mysql client; edit USER/PASS below (XAMPP default: root, no password).
SQL="${1:-database/n3xus_db.sql}"; DB=n3xus_import_test; USER=root; PASS=""
M="mysql -u$USER ${PASS:+-p$PASS}"
$M -e "DROP DATABASE IF EXISTS $DB; CREATE DATABASE $DB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" || exit 1
if $M --abort-source-on-error $DB < "$SQL" 2>/tmp/import_err.txt || $M $DB < "$SQL" 2>/tmp/import_err.txt; then
  echo "IMPORT OK"; else echo "IMPORT FAILED:"; cat /tmp/import_err.txt; fi
$M $DB -e "SELECT COUNT(*) AS tables_count FROM information_schema.tables WHERE table_schema='$DB';
SELECT (SELECT COUNT(*) FROM products) products, (SELECT COUNT(*) FROM categories) categories,
       (SELECT COUNT(*) FROM users) users, (SELECT COUNT(*) FROM orders) orders;
SELECT c.name, COUNT(p.id) products FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id;"
$M -e "DROP DATABASE $DB;"
