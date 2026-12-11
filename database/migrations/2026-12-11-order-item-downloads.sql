-- ============================================================================
-- Migration: track when a customer first downloads each purchased pack.
-- Needed by the "rate from My Orders" feature (an order is completed automatically
-- once every item has been downloaded and rated).
--
-- Run this ONCE on a database that was imported before 11 December 2026
-- (for example the live InfinityFree database) in phpMyAdmin → SQL.
-- A fresh import of database/n3xus_db.sql already includes the column.
-- ============================================================================
ALTER TABLE order_items
  ADD COLUMN downloaded_at DATETIME NULL DEFAULT NULL AFTER unit_price;
