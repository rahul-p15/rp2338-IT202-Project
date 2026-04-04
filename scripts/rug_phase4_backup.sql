-- MySQL dump 10.13  Distrib 9.6.0, for macos15.7 (arm64)
--
-- Host: localhost    Database: rug
-- ------------------------------------------------------
-- Server version	8.0.45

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
-- Table structure for table `rug_users`
--

DROP TABLE IF EXISTS `rug_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rug_users` (
  `rug_user_id` int NOT NULL AUTO_INCREMENT,
  `email_address` varchar(255) NOT NULL,
  `password` varchar(64) NOT NULL,
  `pronouns` varchar(60) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `date_time_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_time_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rug_user_id`),
  UNIQUE KEY `email_address` (`email_address`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rug_users`
--

LOCK TABLES `rug_users` WRITE;
/*!40000 ALTER TABLE `rug_users` DISABLE KEYS */;
INSERT INTO `rug_users` VALUES (1,'taylor@rugs.com','008c70392e3abfbd0fa47bbc2ed96aa99bd49e159727fcba0f2e6abeb3a9d601','She/Her','Taylor','Swift','555-1111','2026-02-14 03:51:38','2026-02-14 03:51:38'),(2,'john@rugs.com','008c70392e3abfbd0fa47bbc2ed96aa99bd49e159727fcba0f2e6abeb3a9d601','He/Him','John','Smith','555-2222','2026-02-14 03:51:38','2026-02-14 03:51:38'),(3,'emma@rugs.com','008c70392e3abfbd0fa47bbc2ed96aa99bd49e159727fcba0f2e6abeb3a9d601','She/Her','Emma','Johnson','555-3333','2026-02-14 03:51:38','2026-02-14 03:51:38');
/*!40000 ALTER TABLE `rug_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rugs`
--

DROP TABLE IF EXISTS `rugs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rugs` (
  `rug_id` int NOT NULL AUTO_INCREMENT,
  `rug_code` varchar(10) NOT NULL,
  `rug_name` varchar(255) NOT NULL,
  `rug_description` text NOT NULL,
  `rug_material` varchar(60) NOT NULL,
  `rug_size` varchar(60) NOT NULL,
  `rug_type_id` int DEFAULT NULL,
  `rug_buy_price` decimal(10,2) NOT NULL,
  `rug_sell_price` decimal(10,2) NOT NULL,
  `date_time_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_time_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rug_id`),
  UNIQUE KEY `rug_code` (`rug_code`),
  KEY `rugs_ibfk_1` (`rug_type_id`),
  CONSTRAINT `rugs_ibfk_1` FOREIGN KEY (`rug_type_id`) REFERENCES `rugs_types` (`rug_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rugs`
--

LOCK TABLES `rugs` WRITE;
/*!40000 ALTER TABLE `rugs` DISABLE KEYS */;
INSERT INTO `rugs` VALUES (1,'R001','Classic Area Rug','A classic area rug with a clean simple pattern, designed to make living rooms feel warmer and more comfortable','Wool','7x9',1,60.99,119.99,'2026-02-28 00:43:41','2026-04-04 03:19:22'),(2,'R002','Modern Area Rug','A modern area rug with a bold geometric look, working well in open spaces and adding contrast to neutral furniture','Polyester','8x10',1,85.00,159.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(3,'R003','Vintage Area Rug','A vintage style rug with a faded design, giving a room an older cozy feel without being too busy','Cotton','6x9',1,55.00,109.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(4,'R004','Soft Plush Area Rug','A soft plush area rug that feels smooth under your feet, making it great for bedrooms and relaxing spaces','Microfiber','5x7',1,45.00,89.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(5,'R005','Outdoor Area Rug','An outdoor rug built for patios and decks, made to be easy to clean and handle moisture better than indoor rugs','Polypropylene','7x9',1,50.00,99.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(6,'R006','Hallway Runner Rug','A runner rug made for hallways and narrow spaces, helping protect floors and reduce slipping in high traffic areas','Nylon','2x8',2,25.00,59.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(7,'R007','Kitchen Runner Rug','A runner rug designed for kitchens and long walkways, adding comfort while standing and helping catch small spills','Cotton','2x6',2,18.00,44.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(8,'R008','Patterned Runner Rug','A patterned runner rug with a clean repeated design, adding style to entryways without taking up much room','Wool','2x10',2,35.00,74.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(9,'R009','Low Pile Runner Rug','A low pile runner rug that is easy to vacuum, making it a good pick for busy homes with pets and kids','Polyester','3x8',2,28.00,64.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(10,'R010','Non Slip Runner Rug','A non slip runner rug that stays in place, useful for stairs or slick floors where safety matters','Polypropylene','2x7',2,22.00,54.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(11,'R011','Persian Medallion Round Rug','A Persian inspired round rug featuring a detailed medallion center, bringing warmth and elegance to dining rooms or sitting areas','Wool','4ft',3,45.00,119.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(12,'R012','Moroccan Trellis Round Rug','A Moroccan style round rug with a soft trellis pattern, adding a modern but cozy feel to bedrooms and small living spaces','Polyester','5ft',3,38.00,94.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(13,'R013','Natural Jute Braided Round Rug','A hand braided jute round rug made from natural fibers, its neutral color works well in farmhouse and coastal style homes','Jute','6ft',3,42.00,109.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(14,'R014','Ivory Shag Round Area Rug','A plush ivory shag round rug designed for comfort and softness, it is ideal for creating a relaxed and inviting atmosphere','Microfiber','5ft',3,36.00,89.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(15,'R015','Indoor Outdoor Coastal Round Rug','A durable round rug built for patios balconies and sunrooms, the woven pattern resists moisture and fading from sunlight','Polypropylene','6ft',3,34.00,84.99,'2026-02-28 00:43:41','2026-02-28 00:43:41'),(16,'R016','Round Rug','Circular Rug','Wool','5x5',3,24.99,60.99,'2026-03-14 02:43:54','2026-03-14 02:43:54'),(17,'AREA01','Traditional Large Living Room Rug','This handwoven rug is designed for large living spaces and provides comfort, warmth, and a traditional decorative style that matches many room designs and furniture layouts perfectly.','Wool','8x10',1,99.99,149.99,'2026-04-04 03:13:01','2026-04-04 03:13:01');
/*!40000 ALTER TABLE `rugs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rugs_types`
--

DROP TABLE IF EXISTS `rugs_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rugs_types` (
  `rug_type_id` int NOT NULL AUTO_INCREMENT,
  `rug_type_code` varchar(255) NOT NULL,
  `rug_type_name` varchar(255) NOT NULL,
  `rug_type_aisle_number` int NOT NULL,
  `date_time_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_time_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rug_type_id`),
  UNIQUE KEY `rug_type_code` (`rug_type_code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rugs_types`
--

LOCK TABLES `rugs_types` WRITE;
/*!40000 ALTER TABLE `rugs_types` DISABLE KEYS */;
INSERT INTO `rugs_types` VALUES (1,'AREA','Area',1,'2026-02-28 00:29:10','2026-02-28 00:29:10'),(2,'RUN','Runner',2,'2026-02-28 00:29:10','2026-02-28 00:29:10'),(3,'RND','Round',3,'2026-02-28 00:29:10','2026-02-28 00:29:10'),(4,'1','Round',7,'2026-03-14 03:35:48','2026-03-14 03:35:48'),(6,'Areas','Big Rug Area',1,'2026-04-04 03:03:00','2026-04-04 03:03:00');
/*!40000 ALTER TABLE `rugs_types` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-03 23:23:28
