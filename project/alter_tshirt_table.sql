-- ============================================================
-- Dhruvi Sports – T-Shirt Printing Table: ALTER QUERIES
-- Run these on your existing `dhruvi_sports` database
-- ============================================================

USE dhruvi_sports;

-- 1. Add: Print Side (Front Only / Back Only / Front & Back)
ALTER TABLE T_SHIRT_PRINTING_TABLE
  ADD COLUMN print_side VARCHAR(20) NOT NULL DEFAULT 'Front Only'
  AFTER quantity;

-- 2. Add: Front Image filename (uploaded logo/image for front)
ALTER TABLE T_SHIRT_PRINTING_TABLE
  ADD COLUMN front_image VARCHAR(255) DEFAULT NULL
  AFTER print_side;

-- 3. Add: Back Image filename (uploaded logo/image for back)
ALTER TABLE T_SHIRT_PRINTING_TABLE
  ADD COLUMN back_image VARCHAR(255) DEFAULT NULL
  AFTER front_image;

-- ============================================================
-- Final column order in T_SHIRT_PRINTING_TABLE:
--   tshirt_id | c_id | order_id | color | size | print_text
--   | quantity | print_side | front_image | back_image
--   | price | status | created_at
-- ============================================================

-- Optional: Update existing rows to set default print_side
UPDATE T_SHIRT_PRINTING_TABLE SET print_side = 'Front Only' WHERE print_side = '';
