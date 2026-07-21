-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: tatanaskahhrd
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `attachments`
--

DROP TABLE IF EXISTS `attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attachments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `extension` varchar(255) NOT NULL DEFAULT 'pdf',
  `letter_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `is_generated` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attachments_letter_id_foreign` (`letter_id`),
  KEY `attachments_user_id_foreign` (`user_id`),
  CONSTRAINT `attachments_letter_id_foreign` FOREIGN KEY (`letter_id`) REFERENCES `letters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attachments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attachments`
--

LOCK TABLES `attachments` WRITE;
/*!40000 ALTER TABLE `attachments` DISABLE KEYS */;
/*!40000 ALTER TABLE `attachments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classifications`
--

DROP TABLE IF EXISTS `classifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `classifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `classifications_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classifications`
--

LOCK TABLES `classifications` WRITE;
/*!40000 ALTER TABLE `classifications` DISABLE KEYS */;
INSERT INTO `classifications` VALUES (1,'ADM','Administrasi','Jenis surat yang berkaitan dengan administrasi','2026-07-18 04:10:59','2026-07-18 04:10:59');
/*!40000 ALTER TABLE `classifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configs`
--

DROP TABLE IF EXISTS `configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `configs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `configs_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configs`
--

LOCK TABLES `configs` WRITE;
/*!40000 ALTER TABLE `configs` DISABLE KEYS */;
INSERT INTO `configs` VALUES (1,'default_password','ptgm',NULL,NULL),(2,'page_size','5',NULL,NULL),(3,'app_name','Aplikasi Surat Menyurat',NULL,NULL),(4,'institution_name','PTGM',NULL,NULL),(5,'institution_address','Jl. Dr. Wahidin Sudirohusodo No.708, Kembangan, Kec. Kebomas, Kabupaten Gresik, Jawa Timur 61161',NULL,NULL),(6,'institution_phone','085839797927',NULL,NULL),(7,'institution_email','admin@gmail.com',NULL,NULL),(8,'language','id',NULL,NULL),(9,'pic','Annisa Maya',NULL,NULL);
/*!40000 ALTER TABLE `configs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dispositions`
--

DROP TABLE IF EXISTS `dispositions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dispositions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `to` varchar(255) NOT NULL,
  `due_date` date NOT NULL,
  `content` text NOT NULL,
  `note` text DEFAULT NULL,
  `letter_status` bigint(20) unsigned NOT NULL,
  `letter_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dispositions_letter_status_foreign` (`letter_status`),
  KEY `dispositions_letter_id_foreign` (`letter_id`),
  KEY `dispositions_user_id_foreign` (`user_id`),
  CONSTRAINT `dispositions_letter_id_foreign` FOREIGN KEY (`letter_id`) REFERENCES `letters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dispositions_letter_status_foreign` FOREIGN KEY (`letter_status`) REFERENCES `letter_statuses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dispositions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dispositions`
--

LOCK TABLES `dispositions` WRITE;
/*!40000 ALTER TABLE `dispositions` DISABLE KEYS */;
/*!40000 ALTER TABLE `dispositions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `letter_statuses`
--

DROP TABLE IF EXISTS `letter_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `letter_statuses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `letter_statuses`
--

LOCK TABLES `letter_statuses` WRITE;
/*!40000 ALTER TABLE `letter_statuses` DISABLE KEYS */;
INSERT INTO `letter_statuses` VALUES (1,'Rahasia','2026-07-18 04:10:59','2026-07-18 04:10:59'),(2,'Segera','2026-07-18 04:10:59','2026-07-18 04:10:59'),(3,'Biasa','2026-07-18 04:10:59','2026-07-18 04:10:59');
/*!40000 ALTER TABLE `letter_statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `letters`
--

DROP TABLE IF EXISTS `letters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `letters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference_number` varchar(255) NOT NULL COMMENT 'Nomor Surat',
  `agenda_number` varchar(255) NOT NULL,
  `from` varchar(255) DEFAULT NULL,
  `to` varchar(255) DEFAULT NULL,
  `letter_date` date DEFAULT NULL,
  `received_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'incoming' COMMENT 'Surat Masuk (incoming)/Surat Keluar (outgoing)',
  `classification_code` varchar(255) NOT NULL,
  `validation` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `letters_reference_number_unique` (`reference_number`),
  KEY `letters_classification_code_foreign` (`classification_code`),
  KEY `letters_user_id_foreign` (`user_id`),
  CONSTRAINT `letters_classification_code_foreign` FOREIGN KEY (`classification_code`) REFERENCES `classifications` (`code`),
  CONSTRAINT `letters_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `letters`
--

LOCK TABLES `letters` WRITE;
/*!40000 ALTER TABLE `letters` DISABLE KEYS */;
/*!40000 ALTER TABLE `letters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_12_05_081849_create_configs_table',1),(7,'2022_12_05_083409_create_letter_statuses_table',1),(8,'2022_12_05_083945_create_classifications_table',1),(9,'2022_12_05_084544_create_letters_table',1),(10,'2022_12_05_092303_create_dispositions_table',1),(11,'2022_12_05_093329_create_attachments_table',1),(12,'2025_09_26_092959_create_personal_letters_table',1),(13,'2025_09_27_095017_create_permission_tables',1),(14,'2025_09_29_101408_add_tempat_to_personal_letters_table',1),(15,'2025_09_29_105049_add_pasal_data_to_personal_letters_table',1),(16,'2025_09_29_212201_create_personal_letters_dinas_table',1),(17,'2025_09_30_113850_create_personal_letters_keterangan_table',1),(18,'2025_09_30_161437_create_personal_letters_perintah_table',1),(19,'2025_10_01_121501_create_personal_letter_kuasa_table',1),(20,'2025_10_02_093300_create_personal_letters_undangan_table',1),(21,'2025_10_02_150432_create_personal_letters_panggilan_table',1),(22,'2025_10_04_102810_create_personal_letters_memo_table',1),(23,'2025_10_06_094448_create_personal_letters_pengumuman_table',1),(24,'2025_10_08_101725_create_personal_letters_notulen_table',1),(25,'2025_10_10_100829_create_personal_letters_berita_acara_table',1),(26,'2025_10_23_103035_create_personal_letter_keputusan_table',1),(27,'2025_10_30_123433_create_personal_letter_disposisi_table',1),(28,'2025_11_04_112701_create_personal_letter_spo_table',1),(29,'2025_11_11_150354_add_user_id_to_personal_letters_tables',1),(30,'2026_06_24_155229_create_personal_letter_iks_table',1),(31,'2026_06_29_153803_create_personal_letter_proposal_marketings_table',1),(32,'2026_07_18_110621_create_personal_letter_proposal_mcus_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letter_iks`
--

DROP TABLE IF EXISTS `personal_letter_iks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letter_iks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `logo_kiri` varchar(255) NOT NULL DEFAULT 'klinik',
  `logo_kanan` varchar(255) NOT NULL DEFAULT 'lab',
  `kop_type` varchar(255) NOT NULL DEFAULT 'lab',
  `judul_ik` varchar(255) NOT NULL,
  `no_dokumen` varchar(255) NOT NULL,
  `no_revisi` varchar(255) DEFAULT '00',
  `tanggal_terbit` date NOT NULL,
  `halaman` varchar(255) DEFAULT '1/1',
  `jabatan_menetapkan` varchar(255) DEFAULT NULL,
  `nama_menetapkan` varchar(255) DEFAULT NULL,
  `nip_menetapkan` varchar(255) DEFAULT NULL,
  `label_1` varchar(255) DEFAULT 'Pengertian',
  `label_2` varchar(255) DEFAULT 'Tujuan',
  `label_3` varchar(255) DEFAULT 'Kebijakan',
  `label_4` varchar(255) DEFAULT 'Pelaksana',
  `label_5` varchar(255) DEFAULT 'Prosedur Kerja/Langkah-langkah kerja',
  `label_5_1` varchar(255) DEFAULT 'Prinsip',
  `label_5_2` varchar(255) DEFAULT 'Metode',
  `label_5_3` varchar(255) DEFAULT 'Sampel',
  `label_5_4` varchar(255) DEFAULT 'Reagen',
  `label_5_5` varchar(255) DEFAULT 'Bahan Kontrol',
  `label_5_6` varchar(255) DEFAULT 'Kalibrator',
  `label_5_7` varchar(255) DEFAULT 'Prosedur',
  `label_5_8` varchar(255) DEFAULT 'Spesifikasi',
  `label_5_9` varchar(255) DEFAULT 'Nilai Rujukan',
  `label_5_10` varchar(255) DEFAULT 'Tindakan Keamanan',
  `label_5_11` varchar(255) DEFAULT 'Traceability',
  `label_6` varchar(255) DEFAULT 'Hal-Hal Yang Perlu Diperhatikan',
  `label_7` varchar(255) DEFAULT 'Unit terkait',
  `label_8` varchar(255) DEFAULT 'Dokumen terkait',
  `label_9` varchar(255) DEFAULT 'Referensi',
  `label_10` varchar(255) DEFAULT 'Rekaman Historis Perubahan',
  `content_1` text DEFAULT NULL,
  `content_2` text DEFAULT NULL,
  `content_3` text DEFAULT NULL,
  `content_4` text DEFAULT NULL,
  `content_5_1` text DEFAULT NULL,
  `tabel_5_2_3_4` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tabel_5_2_3_4`)),
  `tabel_5_5_6` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tabel_5_5_6`)),
  `content_5_7` text DEFAULT NULL,
  `content_5_8` text DEFAULT NULL,
  `content_5_9` text DEFAULT NULL,
  `content_5_10` text DEFAULT NULL,
  `content_5_11` text DEFAULT NULL,
  `content_6` text DEFAULT NULL,
  `content_7` text DEFAULT NULL,
  `content_8` text DEFAULT NULL,
  `content_9` text DEFAULT NULL,
  `rekaman_historis` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`rekaman_historis`)),
  `dibuat_jabatan` varchar(255) DEFAULT NULL,
  `dibuat_nama` varchar(255) DEFAULT NULL,
  `dibuat_tanggal` date DEFAULT NULL,
  `direview_jabatan` varchar(255) DEFAULT NULL,
  `direview_nama` varchar(255) DEFAULT NULL,
  `direview_tanggal` date DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `letter_date` date DEFAULT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letter_iks_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letter_iks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letter_iks`
--

LOCK TABLES `personal_letter_iks` WRITE;
/*!40000 ALTER TABLE `personal_letter_iks` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letter_iks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letter_kuasa`
--

DROP TABLE IF EXISTS `personal_letter_kuasa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letter_kuasa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'klinik',
  `nomor` varchar(255) DEFAULT NULL,
  `letter_date` date DEFAULT NULL,
  `tempat` varchar(255) DEFAULT NULL,
  `nama_pemberi` varchar(255) DEFAULT NULL,
  `nip_pemberi` varchar(255) DEFAULT NULL,
  `jabatan_pemberi` varchar(255) DEFAULT NULL,
  `alamat_pemberi` varchar(255) DEFAULT NULL,
  `ttd_pemberi` longtext DEFAULT NULL,
  `nama_penerima` varchar(255) DEFAULT NULL,
  `nip_penerima` varchar(255) DEFAULT NULL,
  `jabatan_penerima` varchar(255) DEFAULT NULL,
  `alamat_penerima` varchar(255) DEFAULT NULL,
  `ttd_penerima` longtext DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letter_kuasa_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letter_kuasa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letter_kuasa`
--

LOCK TABLES `personal_letter_kuasa` WRITE;
/*!40000 ALTER TABLE `personal_letter_kuasa` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letter_kuasa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letter_proposal_marketings`
--

DROP TABLE IF EXISTS `personal_letter_proposal_marketings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letter_proposal_marketings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'lab',
  `tempat_tanggal` varchar(255) DEFAULT 'Surabaya',
  `tanggal` date DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) DEFAULT NULL,
  `nama_tujuan` varchar(255) DEFAULT NULL,
  `alamat_tujuan` varchar(255) DEFAULT NULL,
  `kota_tujuan` varchar(255) DEFAULT NULL,
  `isi_surat` longtext DEFAULT NULL,
  `penutup` longtext DEFAULT NULL,
  `nama_pic` varchar(255) DEFAULT NULL,
  `jabatan_pic` varchar(255) DEFAULT 'Staf Marketing Perusahaan',
  `pic_hp` varchar(255) DEFAULT NULL,
  `pic_email` varchar(255) DEFAULT NULL,
  `ttd_pic` longtext DEFAULT NULL,
  `ttd_spv` longtext DEFAULT NULL,
  `nama_spv` varchar(255) DEFAULT 'AMELIA DIAN ARTANTI',
  `jabatan_spv` varchar(255) DEFAULT 'Supervisor Marketing',
  `judul_lampiran_definisi` varchar(255) DEFAULT 'Lampiran Definisi dan Fungsi Pemeriksaan',
  `lampiran_definisi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran_definisi`)),
  `judul_lampiran_paket` varchar(255) DEFAULT 'Harga Paket CSR',
  `lampiran_paket` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran_paket`)),
  `lampiran_tambahan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran_tambahan`)),
  `letter_date` varchar(255) DEFAULT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letter_proposal_marketings_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letter_proposal_marketings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letter_proposal_marketings`
--

LOCK TABLES `personal_letter_proposal_marketings` WRITE;
/*!40000 ALTER TABLE `personal_letter_proposal_marketings` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letter_proposal_marketings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letter_proposal_mcus`
--

DROP TABLE IF EXISTS `personal_letter_proposal_mcus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letter_proposal_mcus` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'lab',
  `tempat_tanggal` varchar(255) DEFAULT 'Surabaya',
  `tanggal` date DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) DEFAULT 'Penawaran Kerjasama Program Medical Check Up',
  `nama_tujuan` varchar(255) DEFAULT NULL,
  `alamat_tujuan` varchar(255) DEFAULT NULL,
  `kota_tujuan` varchar(255) DEFAULT NULL,
  `isi_surat` longtext DEFAULT NULL,
  `penutup` longtext DEFAULT NULL,
  `nama_pic` varchar(255) DEFAULT NULL,
  `jabatan_pic` varchar(255) DEFAULT 'Staf Marketing Perusahaan',
  `pic_hp` varchar(255) DEFAULT NULL,
  `pic_email` varchar(255) DEFAULT NULL,
  `ttd_pic` longtext DEFAULT NULL,
  `ttd_spv` longtext DEFAULT NULL,
  `nama_spv` varchar(255) DEFAULT 'AMELIA DIAN ARTANTI',
  `jabatan_spv` varchar(255) DEFAULT 'Supervisor Marketing',
  `judul_lampiran_definisi` varchar(255) DEFAULT 'Lampiran Definisi dan Fungsi Pemeriksaan',
  `lampiran_definisi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran_definisi`)),
  `lampiran_tambahan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran_tambahan`)),
  `letter_date` varchar(255) DEFAULT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letter_proposal_mcus_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letter_proposal_mcus_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letter_proposal_mcus`
--

LOCK TABLES `personal_letter_proposal_mcus` WRITE;
/*!40000 ALTER TABLE `personal_letter_proposal_mcus` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letter_proposal_mcus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters`
--

DROP TABLE IF EXISTS `personal_letters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `template_type` varchar(255) NOT NULL DEFAULT 'perjanjian_kerjasama',
  `kop_type` enum('klinik','lab','pt') NOT NULL DEFAULT 'klinik',
  `nomor` varchar(255) NOT NULL,
  `letter_date` date NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `pihak1` varchar(255) NOT NULL,
  `institusi1` varchar(255) NOT NULL,
  `jabatan1` varchar(255) NOT NULL,
  `nama1` varchar(255) NOT NULL,
  `ttd_pihak1` longtext DEFAULT NULL,
  `pihak2` varchar(255) NOT NULL,
  `institusi2` varchar(255) NOT NULL,
  `jabatan2` varchar(255) NOT NULL,
  `nama2` varchar(255) NOT NULL,
  `ttd_pihak2` longtext DEFAULT NULL,
  `tentang` text NOT NULL,
  `pasal_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pasal_data`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters`
--

LOCK TABLES `personal_letters` WRITE;
/*!40000 ALTER TABLE `personal_letters` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_berita_acara`
--

DROP TABLE IF EXISTS `personal_letters_berita_acara`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_berita_acara` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'klinik',
  `nomor` varchar(255) DEFAULT NULL,
  `tanggal_acara` date DEFAULT NULL,
  `nama_pihak_pertama` varchar(255) DEFAULT NULL,
  `nip_pihak_pertama` varchar(255) DEFAULT NULL,
  `jabatan_pihak_pertama` varchar(255) DEFAULT NULL,
  `ttd_pihak_pertama` longtext DEFAULT NULL,
  `pihak_kedua` varchar(255) DEFAULT NULL,
  `nik_pihak_kedua` varchar(255) DEFAULT NULL,
  `ttd_pihak_kedua` longtext DEFAULT NULL,
  `telah_melaksanakan` text DEFAULT NULL,
  `kegiatan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`kegiatan`)),
  `dibuat_berdasarkan` text DEFAULT NULL,
  `tempat_ttd` varchar(255) NOT NULL DEFAULT 'Surabaya',
  `tanggal_ttd` date DEFAULT NULL,
  `nama_mengetahui` varchar(255) DEFAULT NULL,
  `jabatan_mengetahui` varchar(255) DEFAULT NULL,
  `nik_mengetahui` varchar(255) DEFAULT NULL,
  `ttd_mengetahui` longtext DEFAULT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_berita_acara_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_berita_acara_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_berita_acara`
--

LOCK TABLES `personal_letters_berita_acara` WRITE;
/*!40000 ALTER TABLE `personal_letters_berita_acara` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_berita_acara` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_dinas`
--

DROP TABLE IF EXISTS `personal_letters_dinas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_dinas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `template_type` varchar(255) NOT NULL,
  `kop_type` varchar(255) NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `letter_date` date NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `sifat` varchar(255) DEFAULT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) NOT NULL,
  `kepada` varchar(255) NOT NULL,
  `kepada_tempat` varchar(255) NOT NULL,
  `sehubungan_dengan` text DEFAULT NULL,
  `isi_surat` text DEFAULT NULL,
  `nama1` varchar(255) NOT NULL,
  `jabatan1` varchar(255) NOT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `tembusan_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tembusan_data`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_dinas_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_dinas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_dinas`
--

LOCK TABLES `personal_letters_dinas` WRITE;
/*!40000 ALTER TABLE `personal_letters_dinas` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_dinas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_disposisi`
--

DROP TABLE IF EXISTS `personal_letters_disposisi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_disposisi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'klinik',
  `logo_type` varchar(255) NOT NULL DEFAULT 'klinik',
  `nomor` varchar(255) DEFAULT NULL,
  `no_revisi` varchar(255) DEFAULT NULL,
  `halaman_dari` int(11) NOT NULL DEFAULT 1,
  `bagian_pembuat` varchar(255) DEFAULT NULL,
  `nomor_tanggal` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) DEFAULT NULL,
  `kepada` varchar(255) DEFAULT NULL,
  `ringkasan_isi` text DEFAULT NULL,
  `instruksi_1` text DEFAULT NULL,
  `lampiran_kiri` longtext DEFAULT NULL,
  `tanggal_pembuatan` date DEFAULT NULL,
  `no_agenda` varchar(255) DEFAULT NULL,
  `signature` text DEFAULT NULL,
  `diteruskan_kepada` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`diteruskan_kepada`)),
  `tanggal_diserahkan` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `instruksi_2` text DEFAULT NULL,
  `lampiran_kanan` longtext DEFAULT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_disposisi_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_disposisi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_disposisi`
--

LOCK TABLES `personal_letters_disposisi` WRITE;
/*!40000 ALTER TABLE `personal_letters_disposisi` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_disposisi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_keputusan`
--

DROP TABLE IF EXISTS `personal_letters_keputusan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_keputusan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'lab',
  `judul` varchar(255) DEFAULT NULL,
  `judul_2` varchar(255) DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `tentang` text DEFAULT NULL,
  `menimbang` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`menimbang`)),
  `mengingat` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`mengingat`)),
  `menetapkan` text DEFAULT NULL,
  `isi_keputusan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`isi_keputusan`)),
  `tanggal_penetapan` date DEFAULT NULL,
  `tempat_penetapan` varchar(255) NOT NULL DEFAULT 'Surabaya',
  `nama_pejabat` varchar(255) DEFAULT NULL,
  `jabatan_pejabat` varchar(255) DEFAULT NULL,
  `nik_pejabat` varchar(255) DEFAULT NULL,
  `tembusan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tembusan`)),
  `lampiran` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_keputusan_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_keputusan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_keputusan`
--

LOCK TABLES `personal_letters_keputusan` WRITE;
/*!40000 ALTER TABLE `personal_letters_keputusan` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_keputusan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_keterangan`
--

DROP TABLE IF EXISTS `personal_letters_keterangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_keterangan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `template_type` varchar(255) NOT NULL DEFAULT 'surat_keterangan',
  `kop_type` enum('klinik','lab','pt') NOT NULL DEFAULT 'klinik',
  `nomor` varchar(255) NOT NULL,
  `letter_date` date NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `nama_yang_menerangkan` varchar(255) NOT NULL,
  `nik_yang_menerangkan` varchar(255) NOT NULL,
  `jabatan_yang_menerangkan` varchar(255) NOT NULL,
  `nama_yang_diterangkan` varchar(255) NOT NULL,
  `nip_yang_diterangkan` varchar(255) NOT NULL,
  `jabatan_yang_diterangkan` varchar(255) NOT NULL,
  `isi_keterangan` text NOT NULL,
  `jabatan_pembuat` varchar(255) NOT NULL,
  `nama_pembuat` varchar(255) NOT NULL,
  `ttd_pembuat` longtext DEFAULT NULL,
  `nik_pembuat` varchar(255) NOT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_keterangan_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_keterangan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_keterangan`
--

LOCK TABLES `personal_letters_keterangan` WRITE;
/*!40000 ALTER TABLE `personal_letters_keterangan` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_keterangan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_memo`
--

DROP TABLE IF EXISTS `personal_letters_memo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_memo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `template_type` varchar(255) NOT NULL DEFAULT 'internal_memo',
  `kop_type` varchar(255) NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `tempat_ttd` varchar(255) NOT NULL,
  `letter_date` date NOT NULL,
  `yth_nama` varchar(255) NOT NULL,
  `hal` varchar(255) NOT NULL,
  `sehubungan_dengan` text NOT NULL,
  `alinea_isi` text NOT NULL,
  `isi_penutup` text DEFAULT NULL,
  `jabatan_pembuat` varchar(255) NOT NULL,
  `nama_pembuat` varchar(255) NOT NULL,
  `nik_pembuat` varchar(255) DEFAULT NULL,
  `tembusan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tembusan`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_memo_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_memo_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_memo`
--

LOCK TABLES `personal_letters_memo` WRITE;
/*!40000 ALTER TABLE `personal_letters_memo` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_memo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_notulen`
--

DROP TABLE IF EXISTS `personal_letters_notulen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_notulen` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'lab',
  `isi_notulen` varchar(255) DEFAULT NULL,
  `tanggal_rapat` date DEFAULT NULL,
  `tanggal_ttd` date DEFAULT NULL,
  `waktu` time DEFAULT NULL,
  `tempat` varchar(255) DEFAULT NULL,
  `pimpinan_rapat` varchar(255) DEFAULT NULL,
  `peserta_rapat` text DEFAULT NULL,
  `kegiatan_rapat` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`kegiatan_rapat`)),
  `ttd_jabatan_1` varchar(255) DEFAULT NULL,
  `nama_ttd_jabatan_1` varchar(255) DEFAULT NULL,
  `nik_ttd_jabatan_1` varchar(255) DEFAULT NULL,
  `ttd_jabatan_2` varchar(255) DEFAULT NULL,
  `nama_ttd_jabatan_2` varchar(255) DEFAULT NULL,
  `nik_ttd_jabatan_2` varchar(255) DEFAULT NULL,
  `judul_dokumentasi` varchar(255) DEFAULT NULL,
  `dokumentasi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dokumentasi`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_notulen_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_notulen_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_notulen`
--

LOCK TABLES `personal_letters_notulen` WRITE;
/*!40000 ALTER TABLE `personal_letters_notulen` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_notulen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_panggilan`
--

DROP TABLE IF EXISTS `personal_letters_panggilan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_panggilan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `template_type` varchar(255) NOT NULL DEFAULT 'surat_panggilan',
  `kop_type` varchar(255) NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `letter_date` date NOT NULL,
  `sifat` varchar(255) DEFAULT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) NOT NULL,
  `kepada` varchar(255) NOT NULL,
  `isi_pembuka` text NOT NULL,
  `hari_tanggal` date NOT NULL,
  `waktu` varchar(255) NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `menghadap` varchar(255) NOT NULL,
  `alamat_pemanggil` text NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `nama_pejabat` varchar(255) NOT NULL,
  `nik` varchar(255) NOT NULL,
  `tembusan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tembusan`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_panggilan_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_panggilan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_panggilan`
--

LOCK TABLES `personal_letters_panggilan` WRITE;
/*!40000 ALTER TABLE `personal_letters_panggilan` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_panggilan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_pengumuman`
--

DROP TABLE IF EXISTS `personal_letters_pengumuman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_pengumuman` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kop_type` varchar(255) NOT NULL DEFAULT 'klinik',
  `nomor` varchar(100) DEFAULT NULL,
  `tentang` varchar(255) DEFAULT NULL,
  `isi_pembuka` text DEFAULT NULL,
  `isi_penutup` text DEFAULT NULL,
  `tempat_ttd` varchar(255) NOT NULL DEFAULT 'Surabaya',
  `tanggal_ttd` date DEFAULT NULL,
  `nama_pembuat` varchar(255) DEFAULT NULL,
  `nik_pegawai` varchar(50) DEFAULT NULL,
  `jabatan_pembuat` varchar(255) DEFAULT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_pengumuman_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_pengumuman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_pengumuman`
--

LOCK TABLES `personal_letters_pengumuman` WRITE;
/*!40000 ALTER TABLE `personal_letters_pengumuman` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_pengumuman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_perintah`
--

DROP TABLE IF EXISTS `personal_letters_perintah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_perintah` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `template_type` varchar(255) NOT NULL DEFAULT 'surat_perintah',
  `kop_type` varchar(255) NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `letter_date` date NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `menimbang` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`menimbang`)),
  `dasar` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`dasar`)),
  `nama_penerima` varchar(255) DEFAULT NULL,
  `nik_penerima` varchar(255) DEFAULT NULL,
  `jabatan_penerima` varchar(255) DEFAULT NULL,
  `nama_nama_terlampir` text DEFAULT NULL,
  `untuk` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`untuk`)),
  `tembusan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tembusan`)),
  `jabatan_pembuat` varchar(255) NOT NULL,
  `nama_pembuat` varchar(255) NOT NULL,
  `ttd_pembuat` longtext DEFAULT NULL,
  `nik_pembuat` varchar(255) NOT NULL,
  `lampiran` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_perintah_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_perintah_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_perintah`
--

LOCK TABLES `personal_letters_perintah` WRITE;
/*!40000 ALTER TABLE `personal_letters_perintah` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_perintah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_spo`
--

DROP TABLE IF EXISTS `personal_letters_spo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_spo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `logo_kiri` varchar(255) DEFAULT NULL,
  `logo_kanan` varchar(255) DEFAULT NULL,
  `kop_type` varchar(255) DEFAULT NULL,
  `judul_spo` varchar(255) DEFAULT NULL,
  `no_dokumen` varchar(255) DEFAULT NULL,
  `no_revisi` varchar(255) DEFAULT NULL,
  `tanggal_terbit` date DEFAULT NULL,
  `halaman` varchar(255) DEFAULT NULL,
  `jabatan_menetapkan` varchar(255) DEFAULT NULL,
  `nama_menetapkan` varchar(255) DEFAULT NULL,
  `nip_menetapkan` varchar(255) DEFAULT NULL,
  `label_1` varchar(255) NOT NULL DEFAULT 'Pengertian',
  `content_1` text DEFAULT NULL,
  `label_2` varchar(255) NOT NULL DEFAULT 'Tujuan',
  `content_2` text DEFAULT NULL,
  `label_3` varchar(255) NOT NULL DEFAULT 'Kebijakan',
  `content_3` text DEFAULT NULL,
  `label_4` varchar(255) NOT NULL DEFAULT 'Prosedur',
  `content_4` text DEFAULT NULL,
  `label_5` varchar(255) NOT NULL DEFAULT 'Bagan Alir',
  `bagan_alir_image` varchar(255) DEFAULT NULL,
  `label_6` varchar(255) NOT NULL DEFAULT 'Hal-hal Yang Perlu Diperhatikan',
  `content_6` text DEFAULT NULL,
  `label_7` varchar(255) NOT NULL DEFAULT 'Unit terkait',
  `content_7` text DEFAULT NULL,
  `label_8` varchar(255) NOT NULL DEFAULT 'Dokumen terkait',
  `content_8` text DEFAULT NULL,
  `label_9` varchar(255) NOT NULL DEFAULT 'Referensi',
  `content_9` text DEFAULT NULL,
  `label_10` varchar(255) NOT NULL DEFAULT 'Rekaman Historis Perubahan',
  `rekaman_historis` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`rekaman_historis`)),
  `dibuat_jabatan` varchar(255) DEFAULT NULL,
  `dibuat_nama` varchar(255) DEFAULT NULL,
  `dibuat_tanggal` date DEFAULT NULL,
  `direview_jabatan` varchar(255) DEFAULT NULL,
  `direview_nama` varchar(255) DEFAULT NULL,
  `direview_tanggal` date DEFAULT NULL,
  `generated_file` varchar(255) DEFAULT NULL,
  `letter_date` date DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_spo_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_spo_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_spo`
--

LOCK TABLES `personal_letters_spo` WRITE;
/*!40000 ALTER TABLE `personal_letters_spo` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_spo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_letters_undangan`
--

DROP TABLE IF EXISTS `personal_letters_undangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_letters_undangan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `template_type` varchar(255) NOT NULL DEFAULT 'surat_undangan',
  `kop_type` varchar(255) NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `sifat` varchar(255) DEFAULT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) NOT NULL,
  `yth_nama` varchar(255) NOT NULL,
  `yth_alamat` text NOT NULL,
  `isi_pembuka` text NOT NULL,
  `hari_tanggal` date NOT NULL,
  `pukul` varchar(255) NOT NULL,
  `tempat_acara` varchar(255) NOT NULL,
  `acara` varchar(255) NOT NULL,
  `tempat_ttd` varchar(255) NOT NULL,
  `tanggal_ttd` date DEFAULT NULL,
  `jabatan_pembuat` varchar(255) NOT NULL,
  `nama_pembuat` varchar(255) NOT NULL,
  `ttd_pembuat` longtext DEFAULT NULL,
  `tembusan_1` text DEFAULT NULL,
  `tembusan_2` text DEFAULT NULL,
  `daftar_undangan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`daftar_undangan`)),
  `generated_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal_letters_undangan_user_id_foreign` (`user_id`),
  CONSTRAINT `personal_letters_undangan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_letters_undangan`
--

LOCK TABLES `personal_letters_undangan` WRITE;
/*!40000 ALTER TABLE `personal_letters_undangan` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_letters_undangan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `profile_picture` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@gmail.com',NULL,'$2y$10$rAC3yEFZR29Iz1ICrEcXYOAM30FZnDkdCXi5dqbo0l9ylr0Cm2zze',NULL,NULL,'081234567890','admin',1,NULL,NULL,'2026-07-18 04:10:59','2026-07-18 04:10:59');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-21 10:09:42
