-- MySQL dump 10.13  Distrib 9.5.0, for Win64 (x86_64)
--
-- Host: localhost    Database: anabiya_collections
-- ------------------------------------------------------
-- Server version	9.5.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Unstitched','unstitched','uploads/categories/category_1.jpg',NULL,'Premium unstitched fabric collections',1,1,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(2,'Ready to Wear','ready-to-wear','uploads/categories/category_2.jpg',NULL,'Beautifully stitched and ready to wear outfits',1,2,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(3,'Luxury Formals','luxury-formals','uploads/categories/category_3.jpg',NULL,'Elegant formal wear for special occasions',1,3,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(4,'Bridal Collection','bridal-collection','uploads/categories/category_4.jpg',NULL,'Exquisite bridal wear for your special day',1,4,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(5,'Accessories','accessories','uploads/categories/category_5.jpg',NULL,'Complete your look with our accessories',1,5,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(6,'Lawn Collection','lawn-collection','uploads/categories/category_6.jpg',1,NULL,1,1,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(7,'Chiffon Collection','chiffon-collection','uploads/categories/category_7.jpg',1,NULL,1,2,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(8,'Silk Collection','silk-collection','uploads/categories/category_8.jpg',1,NULL,1,3,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(9,'Kurti','kurti','uploads/categories/category_9.jpg',2,NULL,1,1,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(10,'2 Piece','2-piece','uploads/categories/category_10.jpg',2,NULL,1,2,'2026-03-12 02:46:26','2026-03-12 07:55:32'),(11,'3 Piece','3-piece','uploads/categories/category_11.jpg',2,NULL,1,3,'2026-03-12 02:46:26','2026-03-12 07:55:32');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('fixed','percentage') COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `min_order` decimal(10,2) NOT NULL DEFAULT '0.00',
  `usage_limit` int DEFAULT NULL,
  `used_count` int NOT NULL DEFAULT '0',
  `starts_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'WELCOME10','percentage',10.00,3000.00,100,0,'2026-03-12 07:46:27','2026-06-12 07:46:27',1,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(2,'FLAT500','fixed',500.00,5000.00,50,0,'2026-03-12 07:46:27','2026-04-12 07:46:27',1,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(3,'BRIDAL20','percentage',20.00,50000.00,20,0,'2026-03-12 07:46:27','2026-09-12 07:46:27',1,'2026-03-12 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_reserved_at_available_at_index` (`queue`,`reserved_at`,`available_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_03_12_000001_create_categories_table',1),(5,'2026_03_12_000002_create_products_table',1),(6,'2026_03_12_000003_create_product_images_table',1),(7,'2026_03_12_000004_create_product_variants_table',1),(8,'2026_03_12_000005_create_orders_table',1),(9,'2026_03_12_000006_create_order_items_table',1),(10,'2026_03_12_000007_create_coupons_table',1),(11,'2026_03_12_000008_create_sliders_table',1),(12,'2026_03_12_000009_create_pages_table',1),(13,'2026_03_12_000010_create_settings_table',1),(14,'2026_03_12_000011_create_reviews_table',1),(15,'2026_03_12_000012_create_subscribers_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `variant_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_info` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,11,NULL,'Maroon Bridal Gharara Set',NULL,1,82000.00,82000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(2,1,2,NULL,'Royal Blue Chiffon Formal',NULL,1,15000.00,15000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(3,1,4,NULL,'Crimson Bridal Lehenga',NULL,3,85000.00,255000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(4,2,11,NULL,'Maroon Bridal Gharara Set',NULL,1,82000.00,82000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(5,2,2,NULL,'Royal Blue Chiffon Formal',NULL,2,15000.00,30000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(6,3,2,NULL,'Royal Blue Chiffon Formal',NULL,3,15000.00,45000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(7,3,7,NULL,'Midnight Black Velvet Formal',NULL,3,18500.00,55500.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(8,4,1,NULL,'Emerald Dream Unstitched 3PC',NULL,3,6999.00,20997.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(9,4,6,NULL,'Sage Green Lawn 3PC',NULL,3,6500.00,19500.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(10,5,3,NULL,'Blush Pink Ready to Wear Kurti',NULL,2,3750.00,7500.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(11,5,6,NULL,'Sage Green Lawn 3PC',NULL,2,6500.00,13000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(12,5,2,NULL,'Royal Blue Chiffon Formal',NULL,3,15000.00,45000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(13,6,1,NULL,'Emerald Dream Unstitched 3PC',NULL,2,6999.00,13998.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(14,6,4,NULL,'Crimson Bridal Lehenga',NULL,3,85000.00,255000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(15,6,12,NULL,'Lavender Chiffon Unstitched',NULL,3,9999.00,29997.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(16,7,11,NULL,'Maroon Bridal Gharara Set',NULL,1,82000.00,82000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(17,8,10,NULL,'Gold Embroidered Clutch',NULL,1,4800.00,4800.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(18,8,11,NULL,'Maroon Bridal Gharara Set',NULL,3,82000.00,246000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(19,8,11,NULL,'Maroon Bridal Gharara Set',NULL,3,82000.00,246000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(20,9,2,NULL,'Royal Blue Chiffon Formal',NULL,2,15000.00,30000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(21,9,6,NULL,'Sage Green Lawn 3PC',NULL,3,6500.00,19500.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(22,9,1,NULL,'Emerald Dream Unstitched 3PC',NULL,1,6999.00,6999.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(23,10,1,NULL,'Emerald Dream Unstitched 3PC',NULL,3,6999.00,20997.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(24,11,9,NULL,'Turquoise Cotton Kurti',NULL,2,2500.00,5000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(25,12,1,NULL,'Emerald Dream Unstitched 3PC',NULL,2,6999.00,13998.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(26,13,2,NULL,'Royal Blue Chiffon Formal',NULL,3,15000.00,45000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(27,14,4,NULL,'Crimson Bridal Lehenga',NULL,2,85000.00,170000.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(28,15,10,NULL,'Gold Embroidered Clutch',NULL,1,4800.00,4800.00,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(29,15,9,NULL,'Turquoise Cotton Kurti',NULL,1,2500.00,2500.00,'2026-03-12 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `payment_status` enum('pending','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'AC-20260312-00001','Maria Malik','maria.malik@gmail.com','03045678901','717 Block C, DHA Phase 3','Quetta','Punjab','42762',352000.00,0.00,0.00,352000.00,'shipped','cod','pending',NULL,'2026-02-03 02:46:27','2026-03-12 02:46:27'),(2,'AC-20260312-00002','Hira Siddiqui','hira.siddiqui@gmail.com','03056789012','161 Block C, DHA Phase 8','Rawalpindi','Punjab','94703',112000.00,0.00,0.00,112000.00,'cancelled','cod','pending',NULL,'2026-02-08 02:46:27','2026-03-12 02:46:27'),(3,'AC-20260312-00003','Sara Ahmed','sara.ahmed@gmail.com','03012345678','5 Block C, DHA Phase 3','Rawalpindi','Punjab','58858',100500.00,0.00,0.00,100500.00,'delivered','cod','paid',NULL,'2026-02-05 02:46:27','2026-03-12 02:46:27'),(4,'AC-20260312-00004','Noor Bukhari','noor.bukhari@gmail.com','03067890123','406 Block E, DHA Phase 3','Multan','Punjab','88036',40497.00,0.00,0.00,40497.00,'pending','cod','pending',NULL,'2026-01-14 02:46:27','2026-03-12 02:46:27'),(5,'AC-20260312-00005','Amna Sheikh','amna.sheikh@gmail.com','03078901234','875 Block C, DHA Phase 7','Multan','Punjab','59049',65500.00,0.00,0.00,65500.00,'cancelled','cod','pending',NULL,'2026-03-01 02:46:27','2026-03-12 02:46:27'),(6,'AC-20260312-00006','Sara Ahmed','sara.ahmed@gmail.com','03012345678','591 Block G, DHA Phase 3','Multan','Punjab','83034',298995.00,0.00,0.00,298995.00,'processing','cod','pending',NULL,'2026-02-09 02:46:27','2026-03-12 02:46:27'),(7,'AC-20260312-00007','Maria Malik','maria.malik@gmail.com','03045678901','645 Block A, DHA Phase 7','Lahore','Punjab','72387',82000.00,0.00,0.00,82000.00,'shipped','cod','pending',NULL,'2026-01-30 02:46:27','2026-03-12 02:46:27'),(8,'AC-20260312-00008','Noor Bukhari','noor.bukhari@gmail.com','03067890123','63 Block D, DHA Phase 1','Karachi','Punjab','53368',496800.00,0.00,0.00,496800.00,'pending','cod','pending',NULL,'2025-12-19 02:46:27','2026-03-12 02:46:27'),(9,'AC-20260312-00009','Zainab Hassan','zainab.hassan@gmail.com','03034567890','646 Block A, DHA Phase 8','Peshawar','Punjab','66673',56499.00,0.00,0.00,56499.00,'processing','cod','pending',NULL,'2026-02-13 02:46:27','2026-03-12 02:46:27'),(10,'AC-20260312-00010','Zainab Hassan','zainab.hassan@gmail.com','03034567890','474 Block A, DHA Phase 1','Multan','Punjab','53686',20997.00,0.00,0.00,20997.00,'delivered','cod','paid',NULL,'2026-01-23 02:46:27','2026-03-12 02:46:27'),(11,'AC-20260312-00011','Zainab Hassan','zainab.hassan@gmail.com','03034567890','698 Block C, DHA Phase 1','Karachi','Punjab','48699',5000.00,0.00,0.00,5000.00,'pending','cod','pending',NULL,'2026-01-26 02:46:27','2026-03-12 02:46:27'),(12,'AC-20260312-00012','Fatima Ali','fatima.ali@gmail.com','03023456789','728 Block F, DHA Phase 6','Lahore','Punjab','98054',13998.00,0.00,0.00,13998.00,'processing','cod','pending',NULL,'2026-01-09 02:46:27','2026-03-12 02:46:27'),(13,'AC-20260312-00013','Amna Sheikh','amna.sheikh@gmail.com','03078901234','227 Block C, DHA Phase 2','Rawalpindi','Punjab','74558',45000.00,0.00,0.00,45000.00,'pending','cod','pending',NULL,'2026-03-11 02:46:27','2026-03-12 02:46:27'),(14,'AC-20260312-00014','Fatima Ali','fatima.ali@gmail.com','03023456789','392 Block G, DHA Phase 2','Lahore','Punjab','57991',170000.00,0.00,0.00,170000.00,'shipped','cod','pending',NULL,'2026-03-08 02:46:27','2026-03-12 02:46:27'),(15,'AC-20260312-00015','Amna Sheikh','amna.sheikh@gmail.com','03078901234','427 Block D, DHA Phase 1','Lahore','Punjab','64407',7300.00,0.00,0.00,7300.00,'delivered','cod','paid',NULL,'2025-12-27 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'About Us','about-us','<h2>Welcome to Anabiya Collections</h2>\n<p>Anabiya Collections is a premium Pakistani fashion brand dedicated to bringing you the finest quality clothing and accessories. Founded with a passion for traditional craftsmanship and modern design, we offer a curated collection of unstitched fabrics, ready-to-wear outfits, luxury formals, and bridal wear.</p>\n<h3>Our Mission</h3>\n<p>To make premium Pakistani fashion accessible to everyone, combining traditional artistry with contemporary designs. Every piece in our collection tells a story of craftsmanship, quality, and elegance.</p>\n<h3>Why Choose Us?</h3>\n<ul>\n<li>Premium quality fabrics sourced from the finest mills</li>\n<li>Expert craftsmanship with attention to detail</li>\n<li>Affordable luxury for every occasion</li>\n<li>Fast and reliable delivery across Pakistan</li>\n<li>Easy returns and exchanges</li>\n</ul>',1,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(2,'Privacy Policy','privacy-policy','<h2>Privacy Policy</h2>\n<p>At Anabiya Collections, we respect your privacy and are committed to protecting your personal information. This policy outlines how we collect, use, and safeguard your data.</p>\n<h3>Information We Collect</h3>\n<p>We collect information you provide directly to us, including your name, email address, phone number, shipping address, and payment information when you place an order.</p>\n<h3>How We Use Your Information</h3>\n<p>We use your information to process orders, communicate about your purchases, send promotional offers (with your consent), and improve our services.</p>\n<h3>Data Security</h3>\n<p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, or destruction.</p>',1,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(3,'Terms & Conditions','terms-conditions','<h2>Terms & Conditions</h2>\n<p>By using our website and services, you agree to the following terms and conditions.</p>\n<h3>Orders</h3>\n<p>All orders are subject to availability. We reserve the right to refuse or cancel any order for any reason. Prices are listed in Pakistani Rupees (PKR) and are subject to change without notice.</p>\n<h3>Payment</h3>\n<p>We currently accept Cash on Delivery (COD) as our payment method. Full payment is due upon delivery of your order.</p>\n<h3>Cancellation</h3>\n<p>Orders can be cancelled before they are shipped. Once shipped, orders cannot be cancelled and must follow our return policy.</p>',1,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(4,'Shipping Policy','shipping-policy','<h2>Shipping Policy</h2>\n<h3>Delivery Time</h3>\n<p>Orders are typically delivered within 3-5 business days for major cities and 5-7 business days for other areas across Pakistan.</p>\n<h3>Shipping Charges</h3>\n<p>Standard shipping is Rs. 200 for all orders. Free shipping is available on orders above Rs. 5,000.</p>\n<h3>Tracking</h3>\n<p>Once your order is shipped, you will receive an SMS/email with tracking details. You can also track your order on our website using your order number.</p>',1,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(5,'Return Policy','return-policy','<h2>Return & Exchange Policy</h2>\n<h3>Returns</h3>\n<p>We accept returns within 7 days of delivery. Items must be unused, unwashed, and in their original packaging with tags attached.</p>\n<h3>Exchanges</h3>\n<p>We offer free exchanges for size-related issues within 7 days of delivery. Please contact our customer service team to initiate an exchange.</p>\n<h3>Refunds</h3>\n<p>Refunds will be processed within 7-10 business days after we receive the returned item. The refund will be credited to your original payment method.</p>\n<h3>Non-Returnable Items</h3>\n<p>Customized or altered items, sale items, and intimate wear cannot be returned or exchanged.</p>',1,'2026-03-12 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,1,'uploads/products/product_1.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(2,2,'uploads/products/product_2.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(3,3,'uploads/products/product_3.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(4,4,'uploads/products/product_4.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(5,5,'uploads/products/product_5.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(6,6,'uploads/products/product_6.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(7,7,'uploads/products/product_7.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(8,8,'uploads/products/product_8.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(9,9,'uploads/products/product_9.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(10,10,'uploads/products/product_10.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(11,11,'uploads/products/product_11.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31'),(12,12,'uploads/products/product_12.jpg',0,1,'2026-03-12 07:55:31','2026-03-12 07:55:31');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price_adjustment` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stock_quantity` int NOT NULL DEFAULT '0',
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_variants_product_id_foreign` (`product_id`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'S',NULL,NULL,0.00,6,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(2,1,'M',NULL,NULL,0.00,14,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(3,1,'L',NULL,NULL,0.00,9,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(4,1,'XL',NULL,NULL,500.00,8,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(5,2,'S',NULL,NULL,0.00,10,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(6,2,'M',NULL,NULL,0.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(7,2,'L',NULL,NULL,0.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(8,2,'XL',NULL,NULL,500.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(9,3,'S',NULL,NULL,0.00,5,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(10,3,'M',NULL,NULL,0.00,14,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(11,3,'L',NULL,NULL,0.00,12,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(12,3,'XL',NULL,NULL,500.00,5,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(13,4,'S',NULL,NULL,0.00,9,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(14,4,'M',NULL,NULL,0.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(15,4,'L',NULL,NULL,0.00,15,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(16,4,'XL',NULL,NULL,500.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(17,6,'S',NULL,NULL,0.00,9,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(18,6,'M',NULL,NULL,0.00,8,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(19,6,'L',NULL,NULL,0.00,7,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(20,6,'XL',NULL,NULL,500.00,5,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(21,7,'S',NULL,NULL,0.00,13,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(22,7,'M',NULL,NULL,0.00,3,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(23,7,'L',NULL,NULL,0.00,14,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(24,7,'XL',NULL,NULL,500.00,8,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(25,8,'S',NULL,NULL,0.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(26,8,'M',NULL,NULL,0.00,5,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(27,8,'L',NULL,NULL,0.00,5,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(28,8,'XL',NULL,NULL,500.00,14,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(29,9,'S',NULL,NULL,0.00,14,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(30,9,'M',NULL,NULL,0.00,6,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(31,9,'L',NULL,NULL,0.00,10,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(32,9,'XL',NULL,NULL,500.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(33,11,'S',NULL,NULL,0.00,3,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(34,11,'M',NULL,NULL,0.00,11,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(35,11,'L',NULL,NULL,0.00,7,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(36,11,'XL',NULL,NULL,500.00,5,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(37,12,'S',NULL,NULL,0.00,10,NULL,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(38,12,'M',NULL,NULL,0.00,8,NULL,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(39,12,'L',NULL,NULL,0.00,15,NULL,'2026-03-12 02:46:27','2026-03-12 02:46:27'),(40,12,'XL',NULL,NULL,500.00,4,NULL,'2026-03-12 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `category_id` bigint unsigned DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_bestseller` tinyint(1) NOT NULL DEFAULT '0',
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT '1',
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Emerald Dream Unstitched 3PC','emerald-dream-unstitched-3pc','AC-HEA568','A stunning emerald green unstitched 3-piece suit featuring intricate embroidery on premium lawn fabric. Includes shirt, dupatta, and trouser fabric. Perfect for summer gatherings and casual events.',NULL,1,8500.00,6999.00,25,1,1,0,1,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(2,'Royal Blue Chiffon Formal','royal-blue-chiffon-formal','AC-W2IP4O','Elegant royal blue chiffon formal dress with hand-embellished sequin work. Features a flattering silhouette with delicate lacework on sleeves and hemline. Ideal for weddings and formal events.',NULL,3,15000.00,NULL,15,1,1,0,0,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(3,'Blush Pink Ready to Wear Kurti','blush-pink-ready-to-wear-kurti','AC-7NU4DJ','A beautiful blush pink kurti crafted from soft cotton silk. Features subtle embroidery on the neckline and sleeves. Comfortable and stylish for everyday wear.',NULL,2,4500.00,3750.00,40,1,0,0,1,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(4,'Crimson Bridal Lehenga','crimson-bridal-lehenga','AC-DTUAXQ','Breathtaking crimson red bridal lehenga with heavy zardozi and dabka work. Features a fully embroidered blouse, flared lehenga skirt, and matching dupatta with four-sided border. A masterpiece for your wedding day.',NULL,4,85000.00,NULL,5,1,1,0,0,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(5,'Ivory Silk Dupatta','ivory-silk-dupatta','AC-EN07CM','Luxurious ivory silk dupatta with delicate gold zari border and tassels. Versatile accessory that complements both casual and formal outfits.',NULL,5,3500.00,2800.00,50,1,0,0,1,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(6,'Sage Green Lawn 3PC','sage-green-lawn-3pc','AC-HWRKSF','Refreshing sage green lawn 3-piece suit with digital print design and embroidered patches. Includes printed shirt, dyed trouser fabric, and printed chiffon dupatta.',NULL,1,6500.00,NULL,35,1,0,0,1,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(7,'Midnight Black Velvet Formal','midnight-black-velvet-formal','AC-HNME3L','Sophisticated midnight black velvet formal dress with gold threadwork. Features a modern cut with traditional embellishments. Perfect for winter formal occasions.',NULL,3,22000.00,18500.00,10,1,1,0,0,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(8,'Peach Organza Ready to Wear','peach-organza-ready-to-wear','AC-AZM3BT','Delicate peach organza ready-to-wear outfit with hand-embroidered floral motifs. Comes with matching pants and organza dupatta.',NULL,2,9500.00,NULL,20,1,1,0,1,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(9,'Turquoise Cotton Kurti','turquoise-cotton-kurti','AC-WRL6UH','Vibrant turquoise cotton kurti with block print design. Light and breezy fabric perfect for everyday summer wear.',NULL,2,3200.00,2500.00,60,1,0,0,0,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(10,'Gold Embroidered Clutch','gold-embroidered-clutch','AC-CJXYHY','Handcrafted gold embroidered clutch with intricate beadwork. Features a satin lining and detachable chain strap. Perfect companion for formal outfits.',NULL,5,4800.00,NULL,30,1,0,0,1,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(11,'Maroon Bridal Gharara Set','maroon-bridal-gharara-set','AC-79AYNX','Traditional maroon bridal gharara set with stunning gold kaamdani work. Includes short shirt with heavy front embroidery, flared gharara pants, and net dupatta with gold border.',NULL,4,95000.00,82000.00,3,1,1,0,0,NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26'),(12,'Lavender Chiffon Unstitched','lavender-chiffon-unstitched','AC-K44KNK','Dreamy lavender chiffon unstitched suit with pearl and crystal embellishments. Premium quality fabric with exclusive design. Includes embroidered front, plain back, sleeves, and embroidered dupatta.',NULL,1,12000.00,9999.00,18,1,0,0,1,NULL,NULL,'2026-03-12 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `is_approved` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_product_id_foreign` (`product_id`),
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,'Fatima Ali','fatima.ali@gmail.com',4,'Gorgeous outfit! The dupatta is especially beautiful. Five stars all the way!',1,'2026-02-18 02:46:27','2026-03-12 02:46:27'),(2,2,'Amna Sheikh','amna.sheikh@gmail.com',4,'Gorgeous outfit! The dupatta is especially beautiful. Five stars all the way!',0,'2026-02-07 02:46:27','2026-03-12 02:46:27'),(3,3,'Hira Siddiqui','hira.siddiqui@gmail.com',3,'Good quality for the price. The fabric feels premium and the design is elegant.',1,'2026-02-28 02:46:27','2026-03-12 02:46:27'),(4,3,'Amna Sheikh','amna.sheikh@gmail.com',5,'Perfect fit! I love how comfortable it is. Got so many compliments at the wedding.',1,'2026-01-26 02:46:27','2026-03-12 02:46:27'),(5,3,'Maria Malik','maria.malik@gmail.com',4,'The embroidery work is even better in person. Truly a masterpiece!',1,'2026-02-27 02:46:27','2026-03-12 02:46:27'),(6,4,'Ayesha Khan','ayesha.khan@gmail.com',3,'Loved it! My sister ordered the same one after seeing mine. Fast delivery too.',1,'2026-02-20 02:46:27','2026-03-12 02:46:27'),(7,4,'Noor Bukhari','noor.bukhari@gmail.com',3,'Perfect fit! I love how comfortable it is. Got so many compliments at the wedding.',1,'2026-02-17 02:46:27','2026-03-12 02:46:27'),(8,5,'Amna Sheikh','amna.sheikh@gmail.com',3,'The stitching quality is excellent. Received my order within 3 days. Highly recommended!',1,'2026-01-30 02:46:27','2026-03-12 02:46:27'),(9,5,'Maria Malik','maria.malik@gmail.com',4,'Perfect fit! I love how comfortable it is. Got so many compliments at the wedding.',1,'2026-01-30 02:46:27','2026-03-12 02:46:27'),(10,6,'Noor Bukhari','noor.bukhari@gmail.com',4,'Good quality for the price. The fabric feels premium and the design is elegant.',0,'2026-03-10 02:46:27','2026-03-12 02:46:27'),(11,6,'Fatima Ali','fatima.ali@gmail.com',4,'Beautiful design but the color was slightly different from the picture. Still very happy with my purchase.',0,'2026-02-11 02:46:27','2026-03-12 02:46:27'),(12,7,'Zainab Hassan','zainab.hassan@gmail.com',5,'Gorgeous outfit! The dupatta is especially beautiful. Five stars all the way!',1,'2026-03-08 02:46:27','2026-03-12 02:46:27'),(13,8,'Hira Siddiqui','hira.siddiqui@gmail.com',4,'The embroidery work is even better in person. Truly a masterpiece!',0,'2026-03-03 02:46:27','2026-03-12 02:46:27'),(14,8,'Ayesha Khan','ayesha.khan@gmail.com',5,'Beautiful design but the color was slightly different from the picture. Still very happy with my purchase.',0,'2026-02-07 02:46:27','2026-03-12 02:46:27'),(15,8,'Ayesha Khan','ayesha.khan@gmail.com',4,'Absolutely stunning quality! The fabric is so soft and the embroidery is impeccable. Will definitely order again.',0,'2026-01-27 02:46:27','2026-03-12 02:46:27'),(16,9,'Amna Sheikh','amna.sheikh@gmail.com',4,'Beautiful design but the color was slightly different from the picture. Still very happy with my purchase.',1,'2026-03-04 02:46:27','2026-03-12 02:46:27'),(17,9,'Sara Ahmed','sara.ahmed@gmail.com',4,'Gorgeous outfit! The dupatta is especially beautiful. Five stars all the way!',0,'2026-03-03 02:46:27','2026-03-12 02:46:27'),(18,10,'Fatima Ali','fatima.ali@gmail.com',5,'Perfect fit! I love how comfortable it is. Got so many compliments at the wedding.',1,'2026-01-17 02:46:27','2026-03-12 02:46:27'),(19,10,'Hira Siddiqui','hira.siddiqui@gmail.com',5,'Loved it! My sister ordered the same one after seeing mine. Fast delivery too.',0,'2026-02-22 02:46:27','2026-03-12 02:46:27'),(20,10,'Sara Ahmed','sara.ahmed@gmail.com',5,'The stitching quality is excellent. Received my order within 3 days. Highly recommended!',0,'2026-01-31 02:46:27','2026-03-12 02:46:27'),(21,11,'Maria Malik','maria.malik@gmail.com',5,'The stitching quality is excellent. Received my order within 3 days. Highly recommended!',0,'2026-02-10 02:46:27','2026-03-12 02:46:27'),(22,11,'Ayesha Khan','ayesha.khan@gmail.com',3,'The embroidery work is even better in person. Truly a masterpiece!',1,'2026-02-04 02:46:27','2026-03-12 02:46:27'),(23,11,'Hira Siddiqui','hira.siddiqui@gmail.com',3,'Loved it! My sister ordered the same one after seeing mine. Fast delivery too.',0,'2026-01-24 02:46:27','2026-03-12 02:46:27'),(24,12,'Noor Bukhari','noor.bukhari@gmail.com',3,'The embroidery work is even better in person. Truly a masterpiece!',0,'2026-01-28 02:46:27','2026-03-12 02:46:27'),(25,12,'Amna Sheikh','amna.sheikh@gmail.com',5,'The stitching quality is excellent. Received my order within 3 days. Highly recommended!',0,'2026-02-14 02:46:27','2026-03-12 02:46:27'),(26,12,'Ayesha Khan','ayesha.khan@gmail.com',4,'The stitching quality is excellent. Received my order within 3 days. Highly recommended!',1,'2026-02-18 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','Anabiya Collections','general','2026-03-12 02:46:26','2026-03-12 02:46:26'),(2,'site_logo','','general','2026-03-12 02:46:26','2026-03-12 02:46:26'),(3,'currency','PKR','general','2026-03-12 02:46:26','2026-03-12 02:46:26'),(4,'currency_symbol','Rs.','general','2026-03-12 02:46:26','2026-03-12 02:46:26'),(5,'contact_email','info@anabiyacollections.com','contact','2026-03-12 02:46:26','2026-03-12 02:46:26'),(6,'contact_phone','+92 300 0000000','contact','2026-03-12 02:46:26','2026-03-12 02:46:26'),(7,'contact_address','Pakistan','contact','2026-03-12 02:46:26','2026-03-12 02:46:26'),(8,'facebook_url','https://www.facebook.com/people/Anabiya-collections/100064051421031/','contact','2026-03-12 02:46:26','2026-03-12 02:46:26'),(9,'instagram_url','https://www.instagram.com/anabiya_collecti','contact','2026-03-12 02:46:26','2026-03-12 02:46:26'),(10,'youtube_url','https://www.youtube.com/@anabiyacollection7506','contact','2026-03-12 02:46:26','2026-03-12 02:46:26'),(11,'whatsapp_number','+923000000000','contact','2026-03-12 02:46:26','2026-03-12 02:58:33'),(12,'shipping_cost','200','shipping','2026-03-12 02:46:26','2026-03-12 02:46:26'),(13,'free_shipping_threshold','5000','shipping','2026-03-12 02:46:26','2026-03-12 02:46:26'),(14,'cod_enabled','1','payment','2026-03-12 02:46:26','2026-03-12 02:46:26'),(15,'smtp_host','','email','2026-03-12 02:46:26','2026-03-12 02:46:26'),(16,'smtp_port','587','email','2026-03-12 02:46:26','2026-03-12 02:46:26'),(17,'smtp_username','','email','2026-03-12 02:46:26','2026-03-12 02:46:26'),(18,'smtp_password','','email','2026-03-12 02:46:26','2026-03-12 02:46:26'),(19,'smtp_from_email','','email','2026-03-12 02:46:26','2026-03-12 02:46:26'),(20,'smtp_from_name','Anabiya Collections','email','2026-03-12 02:46:26','2026-03-12 02:46:26');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sliders`
--

DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sliders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sliders`
--

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
INSERT INTO `sliders` VALUES (1,'New Summer Collection 2026','Discover the latest trends in Pakistani fashion','uploads/sliders/slider_1.jpg','http://localhost:8000/shop',1,1,'2026-03-12 02:46:27','2026-03-12 07:55:31'),(2,'Luxury Bridal Wear','Make your special day unforgettable','uploads/sliders/slider_2.jpg','http://localhost:8000/shop',2,1,'2026-03-12 02:46:27','2026-03-12 07:55:32'),(3,'Eid Collection','Celebrate in style with our exclusive Eid range','uploads/sliders/slider_3.jpg','http://localhost:8000/shop',3,1,'2026-03-12 02:46:27','2026-03-12 07:55:32');
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscribers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
INSERT INTO `subscribers` VALUES (1,'aisha.nawaz@gmail.com',1,'2026-02-24 02:46:27','2026-03-12 02:46:27'),(2,'bushra.tariq@gmail.com',1,'2026-02-21 02:46:27','2026-03-12 02:46:27'),(3,'dua.rizwan@gmail.com',1,'2025-12-27 02:46:27','2026-03-12 02:46:27'),(4,'esha.farooq@gmail.com',1,'2026-01-29 02:46:27','2026-03-12 02:46:27'),(5,'fariha.imran@gmail.com',1,'2026-02-22 02:46:27','2026-03-12 02:46:27'),(6,'ghazala.parveen@gmail.com',1,'2025-12-14 02:46:27','2026-03-12 02:46:27'),(7,'huma.arshad@gmail.com',1,'2026-02-13 02:46:27','2026-03-12 02:46:27'),(8,'iqra.jamil@gmail.com',1,'2026-03-07 02:46:27','2026-03-12 02:46:27'),(9,'javeria.nasir@gmail.com',1,'2026-01-16 02:46:27','2026-03-12 02:46:27'),(10,'kiran.mahmood@gmail.com',1,'2026-01-01 02:46:27','2026-03-12 02:46:27');
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','superadmin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
INSERT INTO `users` VALUES (1,'Admin','admin@anabiya.com',NULL,'$2y$12$Q4C8BFyDB0lLgLOOw.PAm.GcCQEwsowNnnwWoly/Fr4YeDDZIhWK.','superadmin',NULL,NULL,'2026-03-12 02:46:26','2026-03-12 02:46:26');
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

-- Dump completed on 2026-03-12 14:40:35
