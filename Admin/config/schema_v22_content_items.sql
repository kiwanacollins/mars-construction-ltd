-- Repeatable content lists edited in Admin > Sections (e.g. Steel Fabrication services,
-- process steps, buyer's guide and FAQs). Rows are filled by config/cms_upgrade.php.
CREATE TABLE IF NOT EXISTS content_items (
  id INT NOT NULL AUTO_INCREMENT,
  page_key VARCHAR(50) NOT NULL,
  group_key VARCHAR(50) NOT NULL,
  title VARCHAR(255) NOT NULL DEFAULT '',
  body TEXT,
  image VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY page_group (page_key, group_key, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
