-- =============================================================================
--  SARMAD — sarmadfallahzadeh.ir | نسخه DirectAdmin (MySQL / MariaDB)
--
--  ⚠ این دیتابیس با سایت‌های دیگر (کافه/باربر/زیبایی/کلینیک) مشترک است.
--  تمام جداول این پروژه با پیشوند اختصاصی  sarmadpf_  ساخته می‌شوند و
--  این فایل هیچ جدولی خارج از این پیشوند را ایجاد، تغییر یا حذف نمی‌کند.
--
--  نحوه اجرا در DirectAdmin:
--    phpMyAdmin → انتخاب دیتابیس sarmadfa_clinic → تب Import → همین فایل
--  (یا از طریق SQL در بخش MySQL Management)
--
--  نکته: سایت در اولین بازدید هم به‌طور خودکار همین ساختار را می‌سازد؛
--  اجرای دستی این فایل فقط برای اطمینان/بازسازی داده‌ها لازم است.
-- =============================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------- تنظیمات سایت
CREATE TABLE IF NOT EXISTS `sarmadpf_settings` (
  `skey`        VARCHAR(191) NOT NULL,
  `svalue`      TEXT,
  `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------- پروفایل
CREATE TABLE IF NOT EXISTS `sarmadpf_profile` (
  `id`           INT NOT NULL,
  `full_name`    VARCHAR(255) NOT NULL DEFAULT '',
  `brand`        VARCHAR(255) NOT NULL DEFAULT 'SARMAD',
  `role`         VARCHAR(255) NOT NULL DEFAULT '',
  `tagline`      TEXT NOT NULL,
  `bio`          TEXT NOT NULL,
  `location`     VARCHAR(255) NOT NULL DEFAULT '',
  `availability` VARCHAR(255) NOT NULL DEFAULT '',
  `email`        VARCHAR(255) NOT NULL DEFAULT '',
  `phone`        VARCHAR(255) NOT NULL DEFAULT '',
  `resume_url`   VARCHAR(500) NOT NULL DEFAULT '',
  `photo_url`    VARCHAR(500) NOT NULL DEFAULT '',
  `years_active` INT NOT NULL DEFAULT 0,
  `stats`        TEXT NOT NULL,              -- JSON: [{label,value,suffix}]
  `updated_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------- دسته‌بندی مهارت
CREATE TABLE IF NOT EXISTS `sarmadpf_skill_categories` (
  `id`         INT NOT NULL AUTO_INCREMENT,
  `title`      VARCHAR(255) NOT NULL,
  `title_en`   VARCHAR(255) NOT NULL DEFAULT '',
  `icon`       VARCHAR(255) NOT NULL DEFAULT '',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active`  TINYINT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------- مهارت‌ها
CREATE TABLE IF NOT EXISTS `sarmadpf_skills` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `category_id` INT NULL,
  `name`        VARCHAR(255) NOT NULL,
  `name_en`     VARCHAR(255) NOT NULL DEFAULT '',
  `level`       INT NOT NULL DEFAULT 70,
  `icon`        VARCHAR(255) NOT NULL DEFAULT '',
  `is_active`   TINYINT NOT NULL DEFAULT 1,
  `sort_order`  INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_sarmadpf_skills_category` (`category_id`, `sort_order`),
  CONSTRAINT `fk_sarmadpf_skills_category` FOREIGN KEY (`category_id`)
    REFERENCES `sarmadpf_skill_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- تجربه کاری
CREATE TABLE IF NOT EXISTS `sarmadpf_experience` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `role`        VARCHAR(255) NOT NULL,
  `company`     VARCHAR(255) NOT NULL DEFAULT '',
  `company_url` VARCHAR(500) NOT NULL DEFAULT '',
  `location`    VARCHAR(255) NOT NULL DEFAULT '',
  `period`      VARCHAR(255) NOT NULL DEFAULT '',
  `start_date`  VARCHAR(64)  NOT NULL DEFAULT '',
  `end_date`    VARCHAR(64)  NOT NULL DEFAULT '',
  `description` TEXT NOT NULL,
  `highlights`  TEXT NOT NULL,
  `tags`        VARCHAR(500) NOT NULL DEFAULT '',
  `is_current`  TINYINT NOT NULL DEFAULT 0,
  `is_active`   TINYINT NOT NULL DEFAULT 1,
  `sort_order`  INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------ تحصیلات
CREATE TABLE IF NOT EXISTS `sarmadpf_education` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `degree`      VARCHAR(255) NOT NULL,
  `field`       VARCHAR(255) NOT NULL DEFAULT '',
  `school`      VARCHAR(255) NOT NULL DEFAULT '',
  `location`    VARCHAR(255) NOT NULL DEFAULT '',
  `period`      VARCHAR(255) NOT NULL DEFAULT '',
  `start_date`  VARCHAR(64)  NOT NULL DEFAULT '',
  `end_date`    VARCHAR(64)  NOT NULL DEFAULT '',
  `description` TEXT NOT NULL,
  `grade`       VARCHAR(255) NOT NULL DEFAULT '',
  `is_active`   TINYINT NOT NULL DEFAULT 1,
  `sort_order`  INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------- دوره‌ها
CREATE TABLE IF NOT EXISTS `sarmadpf_courses` (
  `id`             INT NOT NULL AUTO_INCREMENT,
  `title`          VARCHAR(255) NOT NULL,
  `provider`       VARCHAR(255) NOT NULL DEFAULT '',
  `year`           VARCHAR(64)  NOT NULL DEFAULT '',
  `credential_url` VARCHAR(500) NOT NULL DEFAULT '',
  `description`    TEXT NOT NULL,
  `is_active`      TINYINT NOT NULL DEFAULT 1,
  `sort_order`     INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------- نمونه‌کارها
CREATE TABLE IF NOT EXISTS `sarmadpf_projects` (
  `id`               INT NOT NULL AUTO_INCREMENT,
  `title`            VARCHAR(255) NOT NULL,
  `slug`             VARCHAR(191) NOT NULL DEFAULT '',
  `subtitle`         VARCHAR(255) NOT NULL DEFAULT '',
  `description`      TEXT NOT NULL,
  `long_description` TEXT NOT NULL,
  `url`              VARCHAR(500) NOT NULL DEFAULT '',
  `repo_url`         VARCHAR(500) NOT NULL DEFAULT '',
  `tech`             VARCHAR(600) NOT NULL DEFAULT '',
  `features`         TEXT NOT NULL,
  `accent`           VARCHAR(24)  NOT NULL DEFAULT 'cyan',
  `mockup`           VARCHAR(24)  NOT NULL DEFAULT 'app',
  `year`             VARCHAR(20)  NOT NULL DEFAULT '',
  `status`           VARCHAR(20)  NOT NULL DEFAULT 'live',
  `is_featured`      TINYINT NOT NULL DEFAULT 1,
  `is_active`        TINYINT NOT NULL DEFAULT 1,
  `sort_order`       INT NOT NULL DEFAULT 0,
  `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sarmadpf_projects_slug` (`slug`),
  KEY `idx_sarmadpf_projects_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------- شبکه‌های اجتماعی
CREATE TABLE IF NOT EXISTS `sarmadpf_social_links` (
  `id`         INT NOT NULL AUTO_INCREMENT,
  `label`      VARCHAR(255) NOT NULL,
  `url`        VARCHAR(500) NOT NULL,
  `icon`       VARCHAR(30)  NOT NULL DEFAULT 'link',
  `is_active`  TINYINT NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------- زبان‌ها
CREATE TABLE IF NOT EXISTS `sarmadpf_languages` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(255) NOT NULL,
  `level_label` VARCHAR(255) NOT NULL DEFAULT '',
  `level`       INT NOT NULL DEFAULT 80,
  `is_active`   TINYINT NOT NULL DEFAULT 1,
  `sort_order`  INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- پیام‌های تماس
CREATE TABLE IF NOT EXISTS `sarmadpf_messages` (
  `id`         INT NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL DEFAULT '',
  `email`      VARCHAR(255) NOT NULL DEFAULT '',
  `subject`    VARCHAR(255) NOT NULL DEFAULT '',
  `body`       TEXT NOT NULL,
  `ip`         VARCHAR(64)  NOT NULL DEFAULT '',
  `user_agent` VARCHAR(400) NOT NULL DEFAULT '',
  `is_read`    TINYINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sarmadpf_messages_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------- محدودسازی تلاش ورود (جایگزین حافظه Worker)
CREATE TABLE IF NOT EXISTS `sarmadpf_login_attempts` (
  `ip`            VARCHAR(64) NOT NULL,
  `attempt_count` INT NOT NULL DEFAULT 0,
  `first_at`      INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------- محدودسازی ارسال پیام تماس (نرخ ۴ در ۱۰ دقیقه)
CREATE TABLE IF NOT EXISTS `sarmadpf_rate_limits` (
  `rkey`      VARCHAR(191) NOT NULL,
  `hit_count` INT NOT NULL DEFAULT 0,
  `start_at`  INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`rkey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
--  داده‌ها — مهاجرت کامل از D1 (همان مقدارها، بایت‌به‌بایت)
--  فقط جداول sarmadpf_* پاک و بازنویسی می‌شوند؛ به سایر جداول دیتابیس دست نمی‌زند.
-- =============================================================================

SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM `sarmadpf_settings`;
DELETE FROM `sarmadpf_profile`;
DELETE FROM `sarmadpf_skill_categories`;
DELETE FROM `sarmadpf_skills`;
DELETE FROM `sarmadpf_experience`;
DELETE FROM `sarmadpf_education`;
DELETE FROM `sarmadpf_courses`;
DELETE FROM `sarmadpf_projects`;
DELETE FROM `sarmadpf_social_links`;
DELETE FROM `sarmadpf_languages`;
DELETE FROM `sarmadpf_messages`;
SET FOREIGN_KEY_CHECKS = 1;

-- sarmadpf_settings
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('site_title', 'SARMAD | طراحی و توسعه سامانه‌های وب اختصاصی', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('site_description', 'پورتفولیوی رسمی صمد فلاح‌زاده (SARMAD) — طراحی و توسعه سامانه‌های وب حرفه‌ای: سیستم رزرو باربرشاپ، سفارش QR کافه، وب‌سایت و مدیریت کلینیک و سالن زیبایی.', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('keywords', 'صمد فلاح‌زاده, SARMAD, طراحی سایت, توسعه وب, نمونه‌کار, سایت اختصاصی, رابط کاربری, sarmadfallahzadeh.ir', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('author', 'Sarmad Fallahzadeh', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('og_image', '', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('locale', 'fa_IR', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('hero_kicker', 'PORTFOLIO', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('hero_subline', 'Web Designer & Developer', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('footer_note', 'طراحی و توسعه اختصاصی — بدون قالب آماده، از صفر.', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('contact_note', 'برای همکاری، مشاوره یا ساخت سامانه اختصاصی در ارتباط باشید.', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('resume_url', '', UTC_TIMESTAMP());
INSERT INTO `sarmadpf_settings` (`skey`, `svalue`, `updated_at`) VALUES ('updated_at', '2026-09-20 01:23:02', UTC_TIMESTAMP());

-- sarmadpf_profile
INSERT INTO `sarmadpf_profile` (`id`, `full_name`, `brand`, `role`, `tagline`, `bio`, `location`, `availability`, `email`, `phone`, `resume_url`, `photo_url`, `years_active`, `stats`, `updated_at`) VALUES (1, 'صمد فلاح‌زاده', 'SARMAD', 'طراح و توسعه‌دهنده وب', 'سامانه‌های وب می‌سازم که هم زیبا باشند، هم سریع، هم قابل نگهداری.', 'من صمد فلاح‌زاده هستم؛ سامانه‌های تحت وب اختصاصی می‌سازم — از طراحی تجربه کاربری و هویت بصری تا پیاده‌سازی کامل و راه‌اندازی. تمرکزم روی سرعت، سادگی استفاده و کیفیت جزئیات است تا محصول نهایی هم برای کاربر راحت باشد و هم برای کسب‌وکار نتیجه بسازد.', 'ایران', 'آماده همکاری در پروژه‌های جدید', 'hello@sarmadfallahzadeh.ir', '', '', '', 5, '[{"label":"پروژه تحویل‌شده","value":24,"suffix":"+"},{"label":"سال تجربه","value":5,"suffix":""},{"label":"مشتری راضی","value":18,"suffix":"+"},{"label":"سطح رضایت","value":99,"suffix":"%"}]', UTC_TIMESTAMP());

-- sarmadpf_projects
INSERT INTO `sarmadpf_projects` (`id`, `title`, `slug`, `subtitle`, `description`, `long_description`, `url`, `repo_url`, `tech`, `features`, `accent`, `mockup`, `year`, `status`, `is_featured`, `is_active`, `sort_order`, `created_at`) VALUES (1, 'Barber Management & Booking System', 'barber', 'سامانه مدیریت و نوبت‌دهی باربرشاپ', 'سایت اختصاصی باربرشاپ با نوبت‌دهی آنلاین، انتخاب آرایشگر و خدمات، و پنل مدیریت برای کنترل وقت‌ها و مشتریان.', 'یک سامانه کامل برای باربرشاپ: مشتری از روی موبایل سرویس و آرایشگر مورد نظر را انتخاب می‌کند، زمان خالی را می‌بیند و نوبت خود را ثبت می‌کند. سمت مدیریت شامل تقویم نوبت‌ها، مدیریت خدمات و قیمت‌ها، گزارش درآمد و مدیریت مشتریان است.', 'https://barber.sarmadfallahzadeh.ir', '', 'طراحی رابط کاربری,توسعه اختصاصی,نوبت‌دهی آنلاین,ریسپانسیو', 'نوبت‌دهی آنلاین با تقویم هوشمند\\nانتخاب آرایشگر و خدمات\\nپنل مدیریت نوبت‌ها و درآمد\\nکاملاً ریسپانسیو و سریع روی موبایل', 'amber', 'booking', '۱۴۰۳', 'live', 1, 1, 1, UTC_TIMESTAMP());
INSERT INTO `sarmadpf_projects` (`id`, `title`, `slug`, `subtitle`, `description`, `long_description`, `url`, `repo_url`, `tech`, `features`, `accent`, `mockup`, `year`, `status`, `is_featured`, `is_active`, `sort_order`, `created_at`) VALUES (2, 'Cafe QR Ordering & Management System', 'cafe', 'منوی QR، سفارش مشتری و مدیریت کافه', 'منوی دیجیتال با QR روی میز، ثبت سفارش توسط مشتری، و داشبورد مدیریت برای منو، سفارش‌ها و میزها.', 'مشتری با اسکن QR روی میز وارد منوی دیجیتال می‌شود، آیتم‌ها را انتخاب و سفارش را ثبت می‌کند. سفارش بلافاصله در پنل کافه دیده می‌شود. بخش مدیریت شامل ویرایش منو و قیمت‌ها، دسته‌بندی‌ها، وضعیت میزها و گزارش فروش است.', 'https://cafe.sarmadfallahzadeh.ir', '', 'منوی دیجیتال,QR Code,داشبورد مدیریت,گزارش فروش', 'منوی دیجیتال با QR Code روی میز\\nثبت و پیگیری سفارش مشتری\\nمدیریت منو، دسته‌بندی و قیمت‌ها\\nگزارش فروش روزانه', 'rose', 'menu', '۱۴۰۳', 'live', 1, 1, 2, UTC_TIMESTAMP());
INSERT INTO `sarmadpf_projects` (`id`, `title`, `slug`, `subtitle`, `description`, `long_description`, `url`, `repo_url`, `tech`, `features`, `accent`, `mockup`, `year`, `status`, `is_featured`, `is_active`, `sort_order`, `created_at`) VALUES (3, 'Clinic Website & Management System', 'clinic', 'وب‌سایت و سامانه مدیریت کلینیک', 'سایت معرفی کلینیک با بخش پزشکان و خدمات، همراه سامانه مدیریت نوبت، پرونده و محتوا.', 'وب‌سایت رسمی کلینیک شامل معرفی پزشکان، خدمات، گالری و راه‌های ارتباطی؛ در کنار آن سامانه‌ای برای مدیریت نوبت‌ها، اطلاعات بیماران و انتشار محتوا توسط تیم کلینیک.', 'https://clinic.sarmadfallahzadeh.ir', '', 'سایت معرفی,مدیریت نوبت,پرونده مراجعین,مدیریت محتوا', 'معرفی پزشکان و خدمات\\nمدیریت نوبت و مراجعین\\nمدیریت محتوای سایت توسط تیم کلینیک\\nطراحی آرام، تمیز و قابل اعتماد', 'cyan', 'clinic', '۱۴۰۳', 'live', 1, 1, 3, UTC_TIMESTAMP());
INSERT INTO `sarmadpf_projects` (`id`, `title`, `slug`, `subtitle`, `description`, `long_description`, `url`, `repo_url`, `tech`, `features`, `accent`, `mockup`, `year`, `status`, `is_featured`, `is_active`, `sort_order`, `created_at`) VALUES (4, 'Beauty Salon Website & Management System', 'zibaei', 'وب‌سایت و سامانه مدیریت سالن زیبایی', 'سایت سالن زیبایی با گالری خدمات، نوبت‌دهی آنلاین و پنل مدیریت خدمات و رزروها.', 'سایتی با هویت بصری لوکس برای سالن زیبایی: معرفی خدمات و متخصصان، گالری نمونه کار، نوبت‌دهی آنلاین و پنل مدیریت برای کنترل رزروها، خدمات و تخفیف‌ها.', 'https://zibaei.sarmadfallahzadeh.ir', '', 'هویت بصری لوکس,گالری خدمات,رزرو آنلاین,پنل مدیریت', 'گالری خدمات و نمونه‌کار\\nنوبت‌دهی آنلاین\\nمدیریت خدمات، قیمت و تخفیف\\nهویت بصری لوکس و کاملاً ریسپانسیو', 'violet', 'salon', '۱۴۰۳', 'live', 1, 1, 4, UTC_TIMESTAMP());

-- sarmadpf_social_links
INSERT INTO `sarmadpf_social_links` (`id`, `label`, `url`, `icon`, `is_active`, `sort_order`) VALUES (1, 'ایمیل', 'mailto:hello@sarmadfallahzadeh.ir', 'email', 1, 1);
INSERT INTO `sarmadpf_social_links` (`id`, `label`, `url`, `icon`, `is_active`, `sort_order`) VALUES (2, 'اینستاگرام', 'https://www.instagram.com/sarmadfallahzadeh', 'instagram', 1, 2);
INSERT INTO `sarmadpf_social_links` (`id`, `label`, `url`, `icon`, `is_active`, `sort_order`) VALUES (3, 'واتساپ', 'https://wa.me/989120000000', 'whatsapp', 1, 3);

-- sarmadpf_languages
INSERT INTO `sarmadpf_languages` (`id`, `name`, `level_label`, `level`, `is_active`, `sort_order`) VALUES (1, 'فارسی', 'زبان مادری', 100, 1, 1);
INSERT INTO `sarmadpf_languages` (`id`, `name`, `level_label`, `level`, `is_active`, `sort_order`) VALUES (2, 'انگلیسی', 'متوسط رو به بالا', 75, 1, 2);

-- =============================================================================
--  پایان فایل — نصب کامل شد. رمز پنل مدیریت را در /admin/setup ثبت کنید.
-- =============================================================================
