-- =====================================================================
-- CHILD'S PLAY GTA - Database schema
-- This file is plain ASCII: accented and curly characters are written as UTF-8 hex
-- (e.g. _utf8mb4 X'E28099' is a curly apostrophe) so phpMyAdmin imports it correctly whatever charset it uses.
-- MySQL 5.7+ / MariaDB 10.2+ / utf8mb4 / InnoDB
--
-- Run this once in phpMyAdmin (Import tab, or paste into the SQL tab)
-- on an EMPTY database. It creates every Phase 1 table and seeds the
-- sample programs, FAQs and settings. All of it can be edited in the admin.
--
-- No admin user is created here: the first admin is created through
-- /admin/setup.php using the SETUP_KEY secret.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Users & roles
-- ---------------------------------------------------------------------
CREATE TABLE roles (
  id            TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug          VARCHAR(30)  NOT NULL,
  name          VARCHAR(60)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id        TINYINT UNSIGNED NOT NULL,
  name           VARCHAR(100) NOT NULL,
  email          VARCHAR(190) NOT NULL,
  password_hash  VARCHAR(255) NOT NULL,
  is_active      TINYINT(1)   NOT NULL DEFAULT 1,
  failed_logins  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until   DATETIME     NULL,
  last_login_at  DATETIME     NULL,
  created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role (role_id),
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Programs
-- ---------------------------------------------------------------------
CREATE TABLE programs (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug               VARCHAR(80)  NOT NULL,
  name               VARCHAR(120) NOT NULL,
  tagline            VARCHAR(200) NULL,
  description        TEXT         NULL,
  objectives         TEXT         NULL COMMENT 'One objective per line',
  min_age            TINYINT UNSIGNED NOT NULL,
  max_age            TINYINT UNSIGNED NOT NULL,
  age_group          VARCHAR(10)  NULL COMMENT 'Matches lead age_group, e.g. 3-5',
  skill_level        VARCHAR(80)  NULL,
  session_minutes    SMALLINT UNSIGNED NULL,
  num_sessions       SMALLINT UNSIGNED NULL,
  frequency          VARCHAR(60)  NULL,
  max_capacity       SMALLINT UNSIGNED NULL,
  price_cents        INT UNSIGNED NULL,
  promo_price_cents  INT UNSIGNED NULL,
  price_published    TINYINT(1)   NOT NULL DEFAULT 0,
  start_date         DATE         NULL,
  end_date           DATE         NULL,
  location_text      VARCHAR(255) NULL COMMENT 'Public: where it runs',
  register_url       VARCHAR(255) NULL COMMENT 'Optional external sign-up link; blank = website form',
  schedule_text      VARCHAR(255) NULL,
  schedule_published TINYINT(1)   NOT NULL DEFAULT 0,
  coaches_text       VARCHAR(255) NULL COMMENT 'Internal until a coaches table exists',
  registration_status VARCHAR(20) NOT NULL DEFAULT 'interest' COMMENT 'interest|coming_soon|open|waitlist|full|closed',
  is_future          TINYINT(1)   NOT NULL DEFAULT 0,
  is_visible         TINYINT(1)   NOT NULL DEFAULT 1,
  sort_order         SMALLINT     NOT NULL DEFAULT 0,
  created_at         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_programs_slug (slug),
  KEY idx_programs_visible (is_visible, is_future, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Leads (priority list)
-- ---------------------------------------------------------------------
CREATE TABLE leads (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  first_name         VARCHAR(80)  NOT NULL,
  last_name          VARCHAR(80)  NOT NULL,
  email              VARCHAR(190) NOT NULL,
  phone              VARCHAR(40)  NULL,
  age_group          VARCHAR(10)  NOT NULL COMMENT 'e.g. 3-5',
  experience_level   VARCHAR(20)  NOT NULL,
  preferred_schedules VARCHAR(255) NULL COMMENT 'Comma list of schedule slugs',
  postal_prefix      VARCHAR(10)  NULL COMMENT 'First 3 characters only (FSA)',
  neighbourhood      VARCHAR(100) NULL,
  program_id         INT UNSIGNED NULL,
  program_interest   VARCHAR(120) NULL COMMENT 'Program name snapshot or future-program label',
  wtp_band           VARCHAR(20)  NULL,
  heard_about        VARCHAR(40)  NULL,
  heard_about_other  VARCHAR(120) NULL,
  marketing_consent  TINYINT(1)   NOT NULL DEFAULT 0,
  consent_at         DATETIME     NULL,
  comments           TEXT         NULL,
  status             VARCHAR(30)  NOT NULL DEFAULT 'new',
  follow_up_date     DATE         NULL,
  duplicate_of       INT UNSIGNED NULL,
  utm_source         VARCHAR(100) NULL,
  utm_medium         VARCHAR(100) NULL,
  utm_campaign       VARCHAR(100) NULL,
  utm_term           VARCHAR(100) NULL,
  utm_content        VARCHAR(100) NULL,
  referral_code      VARCHAR(50)  NULL,
  landing_page       VARCHAR(255) NULL,
  referrer           VARCHAR(255) NULL,
  ip_hash            CHAR(64)     NULL,
  user_agent         VARCHAR(255) NULL,
  child_first_name   VARCHAR(80)  NULL,
  child_birth_year   SMALLINT UNSIGNED NULL,
  emergency_name     VARCHAR(120) NULL,
  emergency_phone    VARCHAR(40)  NULL,
  medical_notes      TEXT         NULL COMMENT 'Allergies / medical needs, shared by the parent',
  waiver_consent     VARCHAR(20)  NULL COMMENT 'all | no_social',
  waiver_at          DATETIME     NULL,
  waiver_text        TEXT         NULL COMMENT 'Exact waiver wording the parent accepted',
  created_at         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_leads_email (email),
  KEY idx_leads_phone (phone),
  KEY idx_leads_status (status),
  KEY idx_leads_created (created_at),
  KEY idx_leads_age (age_group),
  KEY idx_leads_followup (follow_up_date),
  KEY idx_leads_campaign (utm_campaign),
  CONSTRAINT fk_leads_program   FOREIGN KEY (program_id)   REFERENCES programs (id) ON DELETE SET NULL,
  CONSTRAINT fk_leads_duplicate FOREIGN KEY (duplicate_of) REFERENCES leads (id)    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lead_notes (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  lead_id     INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED NULL,
  note        TEXT         NOT NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_notes_lead (lead_id),
  CONSTRAINT fk_notes_lead FOREIGN KEY (lead_id) REFERENCES leads (id) ON DELETE CASCADE,
  CONSTRAINT fk_notes_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lead_activities (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  lead_id     INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED NULL,
  type        VARCHAR(40)  NOT NULL COMMENT 'created|status_changed|follow_up_set|note_added|edited',
  detail      VARCHAR(255) NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_activities_lead (lead_id, created_at),
  CONSTRAINT fk_activities_lead FOREIGN KEY (lead_id) REFERENCES leads (id) ON DELETE CASCADE,
  CONSTRAINT fk_activities_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Site content & settings
-- ---------------------------------------------------------------------
CREATE TABLE settings (
  setting_key   VARCHAR(80)  NOT NULL,
  setting_value TEXT         NULL,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE site_content (
  content_key   VARCHAR(80)  NOT NULL COMMENT 'Key from includes/content.php',
  content_value TEXT         NULL,
  updated_by    INT UNSIGNED NULL,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (content_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE faqs (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  question      VARCHAR(255) NOT NULL,
  answer        TEXT         NOT NULL,
  is_pending    TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = policy not finalized; shown with a Pending label',
  is_published  TINYINT(1)   NOT NULL DEFAULT 1,
  sort_order    SMALLINT     NOT NULL DEFAULT 0,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_faqs_pub (is_published, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(120) NOT NULL,
  email       VARCHAR(190) NOT NULL,
  phone       VARCHAR(40)  NULL,
  subject     VARCHAR(150) NULL,
  message     TEXT         NOT NULL,
  status      VARCHAR(20)  NOT NULL DEFAULT 'new' COMMENT 'new|read|replied|archived',
  ip_hash     CHAR(64)     NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_contact_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Security & auditing
-- ---------------------------------------------------------------------
CREATE TABLE audit_logs (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NULL,
  action      VARCHAR(60)  NOT NULL,
  entity      VARCHAR(40)  NULL,
  entity_id   INT UNSIGNED NULL,
  details     TEXT         NULL,
  ip_hash     CHAR(64)     NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_audit_entity (entity, entity_id),
  KEY idx_audit_created (created_at),
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rate_limits (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  bucket      VARCHAR(120) NOT NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_rate_bucket (bucket, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- Seed data
-- =====================================================================
INSERT INTO roles (slug, name) VALUES
  ('owner', 'Owner'),
  ('admin', 'Administrator'),
  ('staff', 'Staff');

-- Starting programs (from the Instagram bio and the Fall 2026 registration form).
-- Price and schedule are stored hidden until entered and published in Admin > Programs.
INSERT INTO programs
  (slug, name, tagline, description, objectives, min_age, max_age, age_group, skill_level,
   session_minutes, num_sessions, frequency, max_capacity, price_cents, price_published,
   location_text, registration_status, is_future, is_visible, sort_order)
VALUES
  ('intro-basketball-3-5', CONCAT('Intro to Basketball: Ages 3', _utf8mb4 X'E28093', '5'), 'Little hoopers start here.',
   'A playful first step into basketball for our youngest players. Kids build coordination, listening skills and confidence through simple ball skills and fun games.',
   'Dribbling basics\nPassing and catching\nShooting at a kid-sized target\nBalance and coordination\nTaking turns and following instructions\nFun basketball games',
   3, 5, '3-5', 'Beginners, no experience needed', NULL, 8, 'Once per week', NULL, NULL, 0,
   'Milton, ON (near Ontario St. & Steeles Ave.)', 'open', 0, 1, 1),
  ('intro-basketball-6-8', CONCAT('Intro to Basketball: Ages 6', _utf8mb4 X'E28093', '8'), 'Real skills, real fun.',
   'Beginner basketball for kids ready to learn the fundamentals. Players work on dribbling, passing and shooting, then put it all together in small games.',
   'Ball handling with both hands\nChest and bounce passes\nShooting form\nFootwork and movement\nTeamwork and sportsmanship\nSmall-sided games',
   6, 8, '6-8', 'Beginners, no experience needed', NULL, 8, 'Once per week', NULL, NULL, 0,
   'Milton, ON (near Ontario St. & Steeles Ave.)', 'open', 0, 1, 2);

INSERT INTO faqs (question, answer, is_pending, is_published, sort_order) VALUES
  ('What ages do you work with?', CONCAT('Our Intro to Basketball programs have two groups: ages 3', _utf8mb4 X'E28093', '5 and ages 6', _utf8mb4 X'E28093', '8.'), 0, 1, 1),
  ('Does my child need basketball experience?', 'No. The programs are designed for beginners, and Coach Fady adjusts activities so every child can take part.', 0, 1, 2),
  ('Where are programs held?', 'In Milton, Ontario, near Ontario St. and Steeles Ave. Full location details are sent once you register.', 0, 1, 3),
  ('How long is the program?', 'Each program runs for 8 weeks.', 0, 1, 4),
  ('What should my child bring?', 'Comfortable athletic clothes, running shoes and a water bottle.', 0, 1, 5),
  ('What is the refund policy?', 'Refunds are available only before the program starts. No refunds are given once it has begun. Sessions missed for personal reasons are not refunded.', 0, 1, 6),
  ('What happens if a session is cancelled?', 'Sessions cancelled because of emergencies, weather or facility issues will be rescheduled when possible.', 0, 1, 7),
  ('Will my child be photographed?', CONCAT('Photos and videos may be shared on our social media. If you', _utf8mb4 X'E28099', 'd prefer your child not be posted, choose that option in the waiver when you register.'), 0, 1, 8);

INSERT INTO settings (setting_key, setting_value) VALUES
  ('site_mode', 'active'),
  ('site_name', CONCAT('Child', _utf8mb4 X'E28099', 's Play GTA')),
  ('site_tagline', 'Intro to Basketball for little hoopers.'),
  ('age_groups', '3-5, 6-8'),
  ('contact_email', ''),
  ('contact_phone', ''),
  ('social_instagram', 'https://www.instagram.com/childsplaygta/'),
  ('social_facebook', ''),
  ('social_tiktok', ''),
  ('social_youtube', ''),
  ('announcement_enabled', '0'),
  ('announcement_text', ''),
  ('announcement_link', ''),
  ('admin_notify_email', ''),
  ('mail_from_email', ''),
  ('mail_from_name', CONCAT('Child', _utf8mb4 X'E28099', 's Play GTA')),
  ('ga_measurement_id', ''),
  ('meta_pixel_id', ''),
  ('google_site_verification', ''),
  ('bing_site_verification', '');
