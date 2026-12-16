-- Child's Play GTA: one-time repair for "?" characters
-- The first phpMyAdmin import turned curly apostrophes and dashes into "?".
-- This file is plain ASCII (special characters are written as UTF-8 hex codes),
-- so it imports correctly whatever character set phpMyAdmin uses.
-- Each update only touches text that still contains "?", so nothing edited in the admin is overwritten.
-- Run once: phpMyAdmin > select the database > Import (or paste into the SQL tab) > Go.

SET NAMES utf8mb4;

UPDATE settings SET setting_value = CONCAT('Child', _utf8mb4 X'E28099', 's Play GTA')
 WHERE setting_key IN ('site_name', 'mail_from_name') AND setting_value LIKE '%?%';

UPDATE programs SET name = CONCAT('Intro to Basketball: Ages 3', _utf8mb4 X'E28093', '5')
 WHERE slug = 'intro-basketball-3-5' AND name LIKE '%?%';

UPDATE programs SET name = CONCAT('Intro to Basketball: Ages 6', _utf8mb4 X'E28093', '8')
 WHERE slug = 'intro-basketball-6-8' AND name LIKE '%?%';

UPDATE faqs SET answer = CONCAT('Our Intro to Basketball programs have two groups: ages 3', _utf8mb4 X'E28093', '5 and ages 6', _utf8mb4 X'E28093', '8.')
 WHERE question = 'What ages do you work with?' AND answer LIKE '%?%';

UPDATE faqs SET answer = CONCAT('Photos and videos may be shared on our social media. If you', _utf8mb4 X'E28099', 'd prefer your child not be posted, choose that option in the waiver when you register.')
 WHERE question = 'Will my child be photographed?' AND answer LIKE '%you?d%';

-- Check: these should show proper apostrophes and dashes now, with no "?".
SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('site_name', 'mail_from_name');
SELECT slug, name FROM programs;
