-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: simora_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `name`) VALUES (1,'Bracelets'),(5,'Charms'),(2,'Earrings'),(4,'Gift Boxes'),(6,'Hair Accessories'),(3,'Necklaces');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `availability`, `description`, `image`, `tags`, `created_at`) VALUES (1,'Classic Pearl Chain Bracelet','Bracelets',350.00,10,'ready','A delicate pearl and gold-tone chain bracelet.','assets/images/products/classic-pearl.jpeg','pearl,chain,classic','2026-12-29 16:07:10'),(2,'Floral Pearl Bracelet - Gold','Bracelets',400.00,8,'ready','Golden floral pearl links. Price per gold bracelet.','assets/images/products/floral-gold.jpeg','floral,pearl,gold','2026-12-29 16:07:10'),(3,'Floral Pearl Bracelet - Silver','Bracelets',400.00,6,'ready','Silver-tone floral pearl links. Price per silver bracelet.','assets/images/products/floral-silver.jpeg','floral,pearl,silver','2026-12-29 16:07:10'),(4,'Colorful Beaded Bracelet','Bracelets',300.00,15,'ready','Bright handmade bead designs. Select your preferred colour; price per bracelet.','assets/images/products/colorful-beaded.jpeg','beaded,colorful,playful','2026-12-29 16:07:10'),(5,'Lime Beaded Bracelet','Bracelets',300.00,12,'ready','A handmade lime-toned bead bracelet.','assets/images/products/lime-beaded.jpeg','lime,green,beaded','2026-12-29 16:07:10'),(6,'Aurelia Pearl Bracelet','Bracelets',450.00,7,'ready','Round pearl accents in gold-tone settings.','assets/images/products/aurelia-pearl.jpeg','pearl,aurelia,gold','2026-12-29 16:07:10'),(7,'Custom Gift Box','Gift Boxes',0.00,5,'made_to_order','Personalize your gift box with your preferred accessories and packaging. Request a custom quote.','assets/images/products/custom-gift-box.jpeg','gift,packaging,custom','2026-12-29 16:07:10'),(8,'Pendant Necklace','Necklaces',350.00,3,'ready','Choose your pendant design from the available collection. Price per necklace.','assets/images/products/pendant-necklace.jpeg','pendant,heart,sun,necklace','2026-12-29 16:07:10'),(9,'Green Beaded Drop Earrings','Earrings',200.00,0,'ready','A matching pair of handmade drop earrings with green beads.','assets/images/products/green-earrings.jpeg','earrings,green,drop','2026-12-29 18:53:18'),(10,'Star Hairpin','Hair Accessories',120.00,0,'ready','A colourful star-shaped hair accessory. Price per pin.','assets/images/products/star-hairpin.jpeg','hairpin,stars,colorful','2026-12-29 18:53:18');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30  0:45:25
