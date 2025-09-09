-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 06:59 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `homedecorshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tables`
--

CREATE TABLE `admin_tables` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(250) NOT NULL,
  `admin_email` varchar(250) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  `admin_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) DEFAULT NULL,
  `user_mobile` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_tables`
--

INSERT INTO `admin_tables` (`admin_id`, `admin_name`, `admin_email`, `admin_password`, `admin_image`, `created_at`, `address`, `user_mobile`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$eW5Z8lXwBh2OQj5fRbWcIu9UOxYChyCNOsC8D3bIy93z7KbnIVD7a', NULL, '2025-09-06 11:35:26', '123 Admin Street, City', '9876543210'),
(2, 'sakshi', 'sakshidavra5@gmail.com', '$2y$10$FiHZZX0XDZDtyjqC/NkuheWQAbkAkVq6wcg737cBSwAeIWMTOiKsa', '1757158690_IMG_20221223_220402.jpg', '2025-09-06 11:38:10', 'Gadhpur Township', '7016445317');

-- --------------------------------------------------------

--
-- Table structure for table `cart_details`
--

CREATE TABLE `cart_details` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_details`
--

INSERT INTO `cart_details` (`cart_id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(59, 23, 30, 1, '2025-09-05 09:04:02');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `categories_id` int(11) NOT NULL,
  `categories_title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categories_id`, `categories_title`) VALUES
(1, 'clock'),
(2, 'fountain'),
(3, 'mirror'),
(4, 'photoframe'),
(5, 'showpiece'),
(6, 'wall art'),
(7, 'wall sheleves'),
(8, 'light'),
(9, 'OfferProduct'),
(12, 'LivingRoom'),
(13, 'BadRoom');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us_details`
--

CREATE TABLE `contact_us_details` (
  `Name` varchar(255) NOT NULL,
  `Mobile_no` varchar(10) NOT NULL,
  `Place` varchar(100) NOT NULL,
  `Message` varchar(350) NOT NULL,
  `Id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us_details`
--

INSERT INTO `contact_us_details` (`Name`, `Mobile_no`, `Place`, `Message`, `Id`) VALUES
('Radha', '1252415263', 'surat', 'good thinking', 1),
('Ram', '1252415263', 'surat', 'your website is very helpfull', 2),
('Radha', '1252415263', 'surat', 'dddkkkkkkkkkk', 3),
('ram', '1252415263', 'surat', 'my order is not received.', 4);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `Id` int(11) NOT NULL,
  `Name` varchar(250) NOT NULL,
  `Message` varchar(350) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`Id`, `Name`, `Message`) VALUES
(1, 'Radha', 'yout wall art is very beautifull'),
(2, 'sarju', 'your website is very helpfull for buy product');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `cardnumber` varchar(20) DEFAULT NULL,
  `expiry` varchar(10) DEFAULT NULL,
  `cvv` varchar(5) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_mode` varchar(50) NOT NULL,
  `payment_id` varchar(100) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `invoice_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `invoice_no`, `cardnumber`, `expiry`, `cvv`, `name`, `email`, `phone`, `address`, `pincode`, `total_price`, `payment_mode`, `payment_id`, `tracking_no`, `status`, `created_at`, `invoice_file`) VALUES
(1, 16, 'INV-20250905072349', NULL, NULL, NULL, 'tejash', 'chandan.bhalala1@gmail.com', '12345678900', 'dfghj', '123445', 900.00, 'COD', 'COD7523', 'TRK63020', 'Pending', '2025-09-05 05:23:49', NULL),
(2, 16, 'INV-20250905074231', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'asdfghj', '395004', 399.00, 'COD', 'COD3060', 'TRK38366', 'Pending', '2025-09-05 05:42:31', NULL),
(3, 16, 'INV-20250905074345', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'asdfghj', '395004', 399.00, 'COD', 'COD4059', 'TRK11156', 'Pending', '2025-09-05 05:43:45', NULL),
(4, 16, 'INV-20250905074631', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'asdfghj', '395004', 0.00, 'COD', 'COD4096', 'TRK90249', 'Pending', '2025-09-05 05:46:31', NULL),
(5, 16, 'INV-20250905075534', '123412341234', '06/26', '123', 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'cvbn', '395004', 0.00, 'Online', 'ONL3022', 'TRK33874', 'Paid', '2025-09-05 05:55:34', NULL),
(6, 16, 'INV-20250905075621', '123412341234', '06/26', '123', 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'asdfghj', '395004', 399.00, 'Online', 'ONL5295', 'TRK53008', 'Paid', '2025-09-05 05:56:21', NULL),
(7, 16, 'INV-20250905080437', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '12345678900', 'gfxhgs', '123445', 1867.00, 'COD', 'COD9925', 'TRK89717', 'Pending', '2025-09-05 06:04:37', NULL),
(8, 16, 'INV20250905080854', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'gfxhgs', '395004', 550.00, 'Online', NULL, 'TRK71968', 'Paid', '2025-09-05 06:08:54', NULL),
(9, 16, 'INV20250905081020', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'gfxhgs', '395004', 0.00, 'Online', NULL, 'TRK50078', 'Paid', '2025-09-05 06:10:20', NULL),
(10, 16, 'INV20250905081119', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '12345678900', 'asdfghj', '395004', 560.00, 'Online', NULL, 'TRK27944', 'Paid', '2025-09-05 06:11:19', NULL),
(11, 16, 'INV20250905081541', NULL, NULL, NULL, 'tejash', 'kanopatel1528@gmail.com', '1234567890', 'asdfghj', '123445', 560.00, 'Online Payment', NULL, 'TRK72636', 'Paid', '2025-09-05 06:15:41', NULL),
(12, 26, 'INV20250905112500', NULL, NULL, NULL, 'paras1', 'bagadiyaparas05@gmail.com', '1234567890', 'vbn', '123456', 798.00, 'Online Payment', NULL, 'TRK47432', 'Paid', '2025-09-05 09:25:00', NULL),
(13, 26, 'INV-20250905185150', NULL, NULL, NULL, 'paras1', 'sakshidavra5@gmail.com', '7984349046', 'S-220, abc2 ', '123456', 2760.00, 'COD', 'COD3749', 'TRK91032', 'Pending', '2025-09-05 16:51:50', NULL),
(14, 24, 'INV-20250905192544', NULL, NULL, NULL, 'tejabhai', 'kanopatel1528@gmail.com', '7984349046', 'S-220, abc2 ', '123456', 2549.00, 'COD', 'COD6666', 'TRK36783', 'Pending', '2025-09-05 17:25:44', NULL),
(15, 27, 'INV20250906081153', NULL, NULL, NULL, 'Tej', 'kanopatel1528@gmail.com', '7016445317', 'Gadhpur Township', '394326', 2680.00, 'Online Payment', NULL, 'TRK29239', 'Paid', '2025-09-06 06:11:53', NULL),
(16, 27, 'INV20250906131322', NULL, NULL, NULL, 'Tej', 'kanopatel1528@gmail.com', '1234567890', 'Gadhpur Township', '394326', 2898.00, 'Online Payment', NULL, 'TRK27101', 'Paid', '2025-09-06 11:13:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `invoice_no`, `product_id`, `product_name`, `product_image`, `price`, `quantity`) VALUES
(1, 1, NULL, 112, 'Pot', 'img-4.png', 900.00, 1),
(2, 3, 'INV-20250905074345', 29, 'wall art', 'wall art5.webp', 399.00, 1),
(3, 6, 'INV-20250905075621', 29, 'wall art', 'wall art5.webp', 399.00, 1),
(4, 7, 'INV-20250905080437', 31, 'Wall art', 'wall art7.jpg', 677.00, 1),
(5, 7, 'INV-20250905080437', 111, 'Flower Pot', '13.avif', 1190.00, 1),
(6, 8, 'INV20250905080854', 0, 'Mirror', 'mirror5.jpg', 550.00, 1),
(7, 10, 'INV20250905081119', 0, 'Mirror', 'mirror.jpg', 560.00, 1),
(8, 11, 'INV20250905081541', 0, 'Mirror', 'mirror.jpg', 560.00, 1),
(9, 12, 'INV20250905112500', 0, 'wall art', 'wall art5.webp', 399.00, 2),
(10, 13, 'INV-20250905185150', 89, 'Wall art', 't25.jpg', 900.00, 2),
(11, 13, 'INV-20250905185150', 14, 'Mirror', 'mirror3.jpg', 960.00, 1),
(12, 14, 'INV-20250905192544', 17, 'Mirror', 'mirror5.jpg', 550.00, 1),
(13, 14, 'INV-20250905192544', 24, 'Showpieces', 'showpiece2.webp', 1999.00, 1),
(14, 15, 'INV20250906081153', 0, 'wall Lamp', 'light2.webp', 670.00, 4),
(15, 16, 'INV20250906131322', 0, 'Wall Shelves', 'wallshelves7.jpg', 1999.00, 1),
(16, 16, 'INV20250906131322', 0, 'Wall art', 'wall art.jpg', 899.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_title` varchar(250) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `categories_id` int(11) NOT NULL,
  `product_image1` varchar(255) NOT NULL,
  `product_price` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `product_keyword` varchar(255) NOT NULL,
  `stock_status` enum('In Stock','Out of Stock') NOT NULL DEFAULT 'In Stock'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_title`, `product_description`, `categories_id`, `product_image1`, `product_price`, `date`, `status`, `product_keyword`, `stock_status`) VALUES
(4, 'Clock ', 'Clock design for you', 1, 'clock.jpg', 'Rs.1300', '2024-01-14', 'Active', 'Clock, clock, wall clock', 'In Stock'),
(5, 'Fountain', 'ALILA Resin Table Top Water Fall Fountain For Home Decor', 2, 'fountain4.jpg', 'Rs.1500', '2024-01-15', 'Active', 'Fountain ,fountain, water fountain ,home decor item', 'In Stock'),
(6, 'Fountain', 'Table Decor, Bedroom, Office - Water Circulation Metal Fountain', 2, 'indoor fountain.jpg', 'Rs.1599', '2024-01-15', 'Active', 'Fountain ,fountain , water fountain, home decor item', 'In Stock'),
(7, 'Fountain design', 'ABOUT space Water Fountain design for Home Decor ', 2, 'fountain2.webp', 'Rs.995', '2024-01-15', 'Active', 'fountain,Fountain,home decor item', 'In Stock'),
(8, 'Fountain', 'EXPLEASIA Bamboo Buddha Water Fountain for Home and Office Decor ', 2, 'fountain3.jpg', 'Rs.560', '2024-01-15', 'Active', 'Fountain,fountain,home decor item', 'In Stock'),
(9, 'Wall Shelves', 'New Craft Floating Shelves Wall Mounted, Solid Wood Wall Shelves', 7, 'wall shelves3.webp', 'Rs.2300', '2024-01-15', 'Active', 'wall shelves , wall shelves ,home decor item', 'In Stock'),
(10, 'Wall Shelves', 'Online Decor Shoppee Floating Wall Shelves Set of 3 Cube Shelves', 7, 'wallshelves7.jpg', 'Rs.1999', '2024-01-15', 'Active', 'wall shelves , wall shelves ,home decor item', 'In Stock'),
(11, 'Wall shelves ', 'Wall Mount with 3 Shelves for Living Room,Library & Bedroom', 7, 'wallshelves2.jpg', 'Rs.1200', '2024-01-15', 'Active', 'wall shelves ,Wall Shelves , home decor item ', 'In Stock'),
(13, 'Wall shelves', 'New Craft Floating Shelves Wall Mounted, Solid Wood Wall Shelves', 7, 'wallshelves8.jpg', 'Rs.999', '2024-01-15', 'Active', 'Wall shelves,wall shelves , home decor item', 'In Stock'),
(14, 'Mirror', ' Adhesive Mirrors Sticker for Wall on Bedroom Living Home', 3, 'mirror3.jpg', 'Rs.960', '2024-01-15', 'Active', 'Mirror ,mirror, wall mirror , home decor item ', 'In Stock'),
(15, 'Mirror', 'Sculpture Metal Leaf Design Modern Art Mirror Home Decor', 3, 'mirror.jpg', 'Rs.560', '2024-01-15', 'Active', 'Mirror ,mirror , wall mirror, home decor item ', 'In Stock'),
(16, 'Mirror', 'Arsalan Arslan Decorative Mirror Wall Mounted Hanging Mirror', 3, 'mirror7.jpg', 'Rs.1222', '2024-01-15', 'Active', 'Mirror ,mirror , wall mirror, home decor item ', 'In Stock'),
(17, 'Mirror', 'Sculpture Metal Leaf Design Modern Art Mirror Home Decor ', 3, 'mirror5.jpg', 'Rs.550', '2024-01-15', 'Active', 'mirror , Mirror, wall mirror, home decor item', 'In Stock'),
(18, 'PhotoFrame', 'HighOnDesign Square Wooden Photo Frame Wall Gallery Kit set', 4, 'photofram.jpg', 'Rs.679', '2024-01-15', 'Active', 'PhotoFrame , photoframe , home decor item', 'In Stock'),
(19, 'Photoframe', 'Art Street Wall Collage Photo Frame Timeline design', 4, 'photofram4.jpg', 'Rs.999', '2024-01-15', 'Active', 'photoframe, Photoframe , home decor item', 'In Stock'),
(20, 'Photoframe', 'Painting Mantra Boulevard Set of 11 Brown Photo Frames', 4, 'photofram3.jpg', 'Rs.1200', '2024-01-15', 'Active', 'photoframe, Photoframe , home decor item ', 'In Stock'),
(23, 'PhotoFrame design', 'HighOnDesign Square Wooden Photo Frame Wall Gallery Kit set', 4, 'photofram7.jpg', 'Rs.1299', '2024-01-15', 'Active', 'photoframe , PhotoFrame,home decor item', 'In Stock'),
(24, 'Showpieces', ' Home Decor Lucky Deer Statue Family Piano Finish Ceramic Figures ', 5, 'showpiece2.webp', 'Rs.1999', '2024-01-15', 'Active', 'Showpieces, showpieces, home decor item', 'In Stock'),
(25, 'Showpieces design', 'NUKKAD TALES Peace Love Music – Blue, Aesthetic table decor for home', 5, 'showpiece5.jpg', 'Rs.677', '2024-01-15', 'Active', 'Showpieces, showpieces, home decor item', 'In Stock'),
(26, 'Showpiece', ' Home Decor Lucky Deer Statue Family Piano Finish Ceramic Figures ', 5, 'showpiece4.webp', 'Rs.888', '2024-01-15', 'Active', 'Showpieces, showpieces , home decor item', 'In Stock'),
(27, 'Showpieces', ' Home Decor Lucky Deer Statue Family Piano Finish Ceramic Figures ', 5, 'showpiece6.jpg', 'Rs.980', '2024-01-15', 'Active', 'showpieces , Showpieces, home decor item', 'In Stock'),
(28, 'Wall art', 'FUNTEREST Gold Metal Wall Decor Leaf Wall Hanging Decoration', 6, 'wall art.jpg', 'Rs.899', '2024-01-15', 'Active', 'wall art,Wall art,home decor item', 'In Stock'),
(29, 'wall art', 'Urban Hamlet Iron Leaf Wall Hanging & Decorative Mounted Art', 6, 'wall art5.webp', 'Rs.399', '2024-01-15', 'Active', 'wall art,Wall art,home decor item', 'In Stock'),
(30, 'Wall art', 'Urban Hamlet Iron Leaf Wall Hanging & Decorative Mounted Art', 6, 'wall art1.jpg', 'Rs.599', '2024-01-15', 'Active', 'wall art,Wall art,home decor item', 'In Stock'),
(31, 'Wall art', 'CRAFTING YOUR CURIOSITY Metal Handcrafted Wall Hanging Wall Deco', 6, 'wall art7.jpg', 'Rs.677', '2024-01-15', 'Active', 'wall art,Wall art,home decor item', 'In Stock'),
(32, 'Wall Light', 'UFO Style Indoor/Outdoor Luxurious Wall Lamp with Warmwhite Light', 8, 'light1.jpeg', 'Rs.350', '2024-01-15', 'Active', 'wall lamp, wall light , light', 'In Stock'),
(33, 'wall lamp', ' Golden LED Modern Wall Lamp Decorative Garden Lights Wall Light', 8, 'light5.jpg', 'Rs.1300', '2024-01-15', 'Active', 'wall lamp, wall light , light', 'In Stock'),
(34, 'wall lamp', 'Craftter 5W Trapezoid Shape Wall Lamp Fixture for Living Room', 8, 'light8.webp', 'Rs.450', '2024-01-15', 'Active', 'wall lamp, wall light , light', 'In Stock'),
(35, 'wall Lamp', 'Craftter 5W Trapezoid Shape Wall Lamp Fixture for Living Room', 8, 'light2.webp', 'Rs.670', '2024-01-15', 'Active', 'wall lamp, wall light , light', 'In Stock'),
(36, 'Clock', 'more wonderfull design and beautiful color', 1, 'clock3.jpg', 'Rs.780', '2024-01-20', 'Active', 'clock,Clock,home decor item', 'In Stock'),
(42, 'Adiyogi Lord Shiva', ' Black Adiyogi Lord Shiva Statue Murti for Car Dashboard Home, Office Decor', 9, '11.avif', 'Rs.550', '2024-02-17', 'Active', 'Adiyogi Lord Shiva,murti,god,Murti,God', 'In Stock'),
(43, 'Wall decor item', 'Handcrafted Wall Sculpture Wall Art Multicolor for Home Decoration, Living Room', 9, '16.webp', 'Rs.349', '2024-02-17', 'Active', 'Wall art,Home decor item with flower, green pot', 'In Stock'),
(44, 'Pot ', 'Handcrafted Wall Sculpture Wall Art Multicolor for Home Decoration, Living Room', 9, '15.jpg', 'Rs.250', '2024-02-17', 'Active', 'pot,home decor item,offer item,low prices item,pots', 'In Stock'),
(45, 'Pot decor item', 'Handcrafted Wall Sculpture Wall Art Multicolor for Home Decoration, Living Room', 9, '14.jpg', 'Rs.550', '2024-02-17', 'Active', 'pot,Pot , home decor item,offer item,low price item,pots', 'In Stock'),
(46, 'Candle ', 'Pluviophile Handpoured Candles | Coconut and Soy Wax | 40+ Hours | Vegan | Meditation | Aromatherapy', 9, 't14.jpg', 'Rs.220', '2024-02-17', 'Active', 'Candle,candle,home decor item,candles,offer item', 'In Stock'),
(47, 'Pots of home decor', 'Handcrafted Wall Sculpture Wall Art Multicolor for Home Decoration, Living Room', 9, 't19.jpg', 'Rs.350', '2024-02-17', 'Active', 'pot,home decor item,,pots,Pot,offer Product', 'In Stock'),
(48, 'Home decor item', 'Xiran Airtight Dry Fruit Containers with Lid & Serving Tray, Dry Fruit Box for Serving Sweets', 9, 'img-1.png', 'Rs.450', '2024-02-17', 'Active', 'Box,Flower box,home decor item,offer item,mukhvas box', 'In Stock'),
(49, 'Wall art design', ' Metal Wall Decor Leaf Wall Hanging Decoration, Set of 3 Metal Wall Art Home Decor item', 9, 'img8.jpg', 'Rs.780', '2024-02-17', 'Active', 'wall art, , offer item,low price item,home decor item', 'In Stock'),
(50, 'Hand Craft', 'TBF | The Rolha. | Handcraft Painting | For Wall Decor | Wall Painting | Painting For Gift | Tibetian Cultural Art |', 9, 't21.jpg', 'Rs.450', '2024-02-17', 'Active', 'HandCraft,,handcraft,offeritem,offer item,home decor item', 'In Stock'),
(51, 'Uniquely Hand Crafted ', 'Xtore Beautiful Finish Uniquely Hand Crafted Home Dcor African Tribal Women Art Piece', 9, 't18.jpg', 'Rs.220', '2024-02-17', 'Active', 'Uniquely Hand Crafted ,unique hand craft,handcraft,,hand craft,offer item', 'In Stock'),
(52, 'Wall art design', 'International Metal Round Frame With LED Lights Wall Hanging Modern Art Decoration', 9, 'img7.jpg', 'Rs.670', '2024-02-17', 'Active', 'Wall art,,home decor item , less price item,wall art,wallart', 'In Stock'),
(53, 'Show piece', 'unique design | For Show piece Decor | Wall Painting | Painting For Gift | Tibetian Cultural Art |', 9, 't1.jpeg', 'Rs.670', '2024-02-17', 'Inactive', 'showpiece,Showpiece,,offeritem,home decor item', 'In Stock'),
(54, 'Show piece', 'unique design | For Show piece Decor | Wall Painting | Painting For Gift | Tibetian Cultural Art |', 9, 't1.jpeg', 'Rs.670', '2024-02-17', 'Active', 'showpiece,Showpiece,,offeritem,home decor item', 'In Stock'),
(55, 'clock', 'hgjdjkbgkj', 1, 'clock4.webp', '1000', '2024-03-17', 'Active', 'clock', 'In Stock'),
(57, 'Mirror', 'HOSLEY Decorative Modern Designer Round Wall Mirror| Metal Frame Wall Hanging Mirror', 13, 'b3.jpeg', 'Rs.940', '2024-03-21', 'Active', 'Mirror,,mirror,Inddor item,indoor item,home decor item,BadRoom,badroom decor item,badroom', 'In Stock'),
(58, 'Mirror', 'Iron Wall Mounted Mirror Perfect for Living Room, Bathroom, Bedroom, Hall, Wall Decor', 13, 'b4.jpeg', 'Rs.1400', '2024-03-21', 'Active', 'Mirror,mirror,,Badroom item,badroom item,Indoor Item,indoor home decor item,badroomi tem', 'In Stock'),
(59, 'Mirror', 'Metal Frame Wall Hanging Mirror| Iron Wall Mounted Mirror Perfect for Badroom', 13, 'b5.jpeg', 'Rs.1300', '2024-03-21', 'Active', 'Mirror,mirror,,Badroom item,badroom item,Indoor Item,indoor home decor item,badroomi tem', 'In Stock'),
(60, 'Lighiting Mirror', 'Metal Frame Wall Hanging Mirror| Iron Wall Mounted Mirror Perfect for Living Room', 13, 'l2.webp', 'Rs.2000', '2024-03-21', 'Active', 'Mirror,mirror,Home decor item,Indoor home decor item,badroom item', 'In Stock'),
(61, 'Flower Pot', 'Utility Products Fibreglass Garden Big Size Gamla Gardenix Decor Planter', 13, 't16.jpg', 'Rs.670', '2024-03-21', 'Active', 'Flower pot,pot,Pot,,,badroom item,Badroom home decor item,', 'In Stock'),
(62, 'Table Stand Watch', 'TS-9176 Stainless table stand Watch of Metal Analogue and table stand watch ', 13, 'l7.jpeg', 'Rs.890', '2024-03-21', 'Active', 'Watch,,watch,table stand watch,indoor item,Indoor item,home decor item', 'In Stock'),
(63, 'Lighting Chandelier', 'K9 Crystal Chandelier for Living Room Ceiling Light (8 inch Ring, WarmWhite)(AC)', 12, 'l1.webp', 'Rs.3999', '2024-03-21', 'Active', 'Chandelier ,,indoor item,Indoor Item,home decor item', 'In Stock'),
(64, 'Wall Design', ' Wall Shelf intersecting Wooden Wall Rack Stand and wooden design for Living Room ', 12, 'photofram4.jpg', 'Rs.2599', '2024-03-21', 'Active', 'Wall art,Indoor home Item,indoor item,home decor item,living room item,Living Room Item', 'In Stock'),
(65, 'Flower Pot', 'Nurturing Green® Set of 3 Ivory Self Watering Indoor Pots for Plants', 12, '12.jpg', 'Rs.980', '2024-03-21', 'Active', 'Pot,Flower Pot,living room item,Living room item,pot,home decor item', 'In Stock'),
(66, 'Sofa Design', ' Click to open expanded view   VIDEO      Aart Store Two Seater Sofa Cums Bed Furniture(4x6) Feet Sleeps', 12, 'l2.webp', 'Rs.4500', '2024-03-21', 'Active', 'sofa,Sofa,Living Room item,living room item,Home,indoor item,Indoor Item', 'In Stock'),
(67, 'Sofa Design', 'Aart Store Two Seater Sofa Cums Bed Furniture(4x6) Feet Sleeps', 12, 'l14.jpeg', 'Rs.4500', '2024-03-21', 'Active', 'Sofa,sofa,Indoor item,indoor home item,Living Room Item,living room item,,', 'In Stock'),
(68, 'Flower pot', 'Nurturing Green® Set of 3 Ivory Self Watering Indoor Pots for Plants', 12, 't19.jpg', 'Rs.200', '2024-03-21', 'Active', 'pot,Pot,Flower pot,flower pot,, living room item,LLiving Room Item,indoor item', 'In Stock'),
(69, 'Home furniture Wooden', 'Home furniture Wooden Coffee Table for Living Room and Office ', 12, 'l12.jpg', 'Rs.2000', '2024-03-21', 'Active', 'Living room item,living room item,indoor item,,Wooden item,wooden decor item,tipai,Tipai', 'In Stock'),
(70, 'Wooden Item', 'Home furniture Wooden Coffee Table for Living Room and Office | Center Table', 12, 'l9.jpeg', 'Rs.3000', '2024-03-21', 'Active', 'Living room item,living room item,indoor item,,Wooden item,wooden decor item,tipai,Tipai', 'In Stock'),
(71, 'Wooden design', 'KYARI Radiant Multicolour Metal Pot with Stand, Rust-Free Powder Coating, Indoor Outdoor Use', 14, 'o1.jpeg', 'Rs.950', '2024-03-21', 'Active', 'wooden item,Wooden Item,Flower pot,OutDoor Item,Outdoor item,outdoot item,', 'In Stock'),
(72, 'Fountain', 'Wonderland 14 inch H Table -Top Water Fountain Dove Fountain with Flower with Motor', 14, 'o5.jpeg', 'Rs.1000', '2024-03-21', 'Active', 'Fountain,flower fountain,fountain,outdoor item,Outdoor item,Flower design item', 'In Stock'),
(73, 'Flower Pot ', 'Nurturing Green® Set of 3 Ivory Self Watering Indoor Pots for Plants ', 14, 'o4.jpeg', 'Rs.500', '2024-03-21', 'Active', 'pot,Pot,Flower pot,,Outdoor decor item,outdoor item', 'In Stock'),
(74, 'Mirror', 'Urban Hamlet Iron Decorative Mirror Wall Mounted Hanging Mirror for home', 3, 'b3.jpeg', 'Rs.1500', '2024-04-03', 'Active', 'mirror, , Mirror,home decor item,home store,badroom item,Badroom Product,Inddor Item,indoor home decor item', 'In Stock'),
(75, 'White Mirror', 'Sculpture Metal  Leaf Design Modern Art Mirror for Home Décor', 3, 'b5.jpeg', 'Rs.2500', '2024-04-03', 'Active', 'mirror, , Mirror,home decor item,home store,badroom item,Badroom Product,Inddor Item,indoor home decor item', 'In Stock'),
(76, 'Mirro', 'Wall Mirror Decorative Modern Design Mounted Hanging Round Mirror', 3, 'b1.jpeg', 'Rs.2000', '2024-04-03', 'Active', 'Mirror, , mirror,home decor item,indoor product,Indoor Home decor product,wall mirror', 'In Stock'),
(77, 'mirror', 'Urban Hamlet Iron Decorative Mirror Wall Mounted Hanging Mirror ', 3, 'b4.jpeg', 'Rs.450', '2024-04-03', 'Active', 'Wall Mirror Decorative Modern Design Mounted Hanging Round Mirror', 'In Stock'),
(78, 'Fountain', 'ALILA Resin Table Top Water Fall Fountain For Home Decor With Led Lights', 2, 'o3.jpeg', 'Rs.999', '2024-04-03', 'Active', 'fountain,Fountain,,home decor item,outdoor item,Ourdoor Item,outdoor product', 'In Stock'),
(79, 'Fountain', 'Sculpture Metal Golden Leaf Design Modern Art Mirror for Home Décor', 2, 'o6.jpeg', 'Rs.950', '2024-04-03', 'Active', 'fountain,Fountain,,home decor item,outdoor item,Ourdoor Item,outdoor product', 'In Stock'),
(80, 'Fountain', 'Urban Hamlet Iron Decorative Mirror Wall Mounted Hanging Mirror', 2, 'o2.jpeg', 'Rs.1500', '2024-04-03', 'Active', 'fountain,Fountain,,home decor item,outdoor item,Ourdoor Item,outdoor product', 'In Stock'),
(81, 'Fountain', 'Led Lights Decoration Gift Gifting Item Indoor Outdoor for home decor', 2, 'o4.jpeg', 'Rs.1501', '2024-04-03', 'Active', 'Fountain,,fountain,outdoor product,Outdoor Product,home decor item', 'In Stock'),
(82, 'Clock', 'Silent Mute Battery Operated Non-Ticking Quiet Decorative Wall Clock ', 1, 'l4.jpeg', 'Rs.990', '2024-04-03', 'Active', 'Clock,clock,,wall clock,indoor product,Indoor Product,home decor item', 'In Stock'),
(83, 'Clock', 'Thicken Plastics Frame Glass Cover for Living Room, Bathroom, Kitchen', 1, 'l3.jpeg', 'Rs.3500', '2024-04-03', 'Active', 'Clock,clock,,wall clock,indoor product,Indoor Product,home decor item', 'In Stock'),
(84, 'Wall Clock', 'AUROMIN ; THE ART OF INGENUITY Antique Metal Wall Clock For Home', 1, 'clock5.jpg', 'Rs.2300', '2024-04-03', 'Active', 'Clock,clock,,wall clock,indoor product,Indoor Product,home decor item', 'In Stock'),
(85, 'Table Clock', 'NORVILLE® Wooden Table Clock for Home Decor, Office Desk, Study Table', 1, 'l7.jpeg', 'Rs.999', '2024-04-03', 'Active', 'Clock,clock,,wall clock,indoor product,Indoor Product,home decor item', 'In Stock'),
(86, 'Clock', 'NORVILLE® Wooden Table Clock for Home Decor, Office Desk, Study Table', 1, 'l5.jpeg', 'Rs.780', '2024-04-03', 'Active', 'Clock,clock,,wall clock,indoor product,Indoor Product,home decor item,table watch,table clock,Table Clock', 'In Stock'),
(87, 'Wall art', 'Home And Crafts - Black Leaf Wall Hanging Decoration', 6, '16.webp', 'Rs.1200', '2024-04-03', 'Active', 'wall art,Wall art,,indoor product,Indoor Product,home decor item,living room product,Living room product', 'In Stock'),
(88, 'Wall art', 'Metal Wall Art Home Decor for Living Room Office Bedroom Hotel', 6, 't24.jpg', 'Rs.890', '2024-04-03', 'Active', 'wall art,Wall art,,indoor product,Indoor Product,home decor item,living room product,Living room product', 'In Stock'),
(89, 'Wall art', 'CRAFTING YOUR CURIOSITY Metal Handcrafted Wall Hanging Wall Deco', 6, 't25.jpg', 'Rs.900', '2024-04-03', 'Active', 'wall art,Wall art,,indoor product,Indoor Product,home decor item,living room product,Living room product', 'In Stock'),
(90, 'Wall art', 'Home And Crafts - Black Leaf Wall Hanging Decoration, for home decor', 6, 't11.webp', 'Rs.1500', '2024-04-03', 'Active', 'wall art,Wall art,,indoor product,Indoor Product,home decor item,living room product,Living room product', 'In Stock'),
(91, 'Light', 'Homesake Hanging Wood Wall Light, Wall Lamp, Antique Home Deco', 8, 'l18.jpeg', 'Rs.950', '2024-04-03', 'Active', 'Light,wall light,light ,living room product,Living room product,,indoor item,Indoor Product,Wall Light', 'In Stock'),
(92, 'Wall Light', ' Wall Hangings, Balcony Decor, Pendant Light, Home Decor Items for Living Room, Lights', 8, 'l17.jpeg', 'Rs.999', '2024-04-03', 'Active', 'Light,wall light,light ,living room product,Living room product,,indoor item,Indoor Product,Wall Light', 'In Stock'),
(93, 'Wall Light', 'Hanging Tulip Cone Disc Ceiling Light Lamp Home Decor Items, Hanging Ceiling Decorative Chandelier Home', 8, 'l15.jpeg', 'Rs.1000', '2024-04-03', 'Active', 'Light,light,wall light,Wall Light,,living room item,Living Room Product,indoor Product,Indoor Product', 'In Stock'),
(94, 'Wall Light', ' Wall Hangings, Balcony Decor, Pendant Light, Home Decor Items for Living Room, Lights', 8, 'l19.jpeg', 'Rs.1900', '2024-04-03', 'Active', 'Light,light,wall light,Wall Light,,living room item,Living Room Product,indoor Product,Indoor Product', 'In Stock'),
(95, 'Wall Light', 'Homesake Hanging Wood Wall Light, Wall Lamp, Antique Home Decor', 8, 'l16.jpeg', 'Rs.1500', '2024-04-03', 'Active', 'Light,light,wall light,Wall Light,,living room item,Living Room Product,indoor Product,Indoor Product', 'In Stock'),
(96, 'Showpiece', 'Idol Showpiece Murti for Home Decor Decoration Gift Gifting Items', 5, 't3.webp', 'Rs.890', '2024-04-03', 'Active', 'showpiece,Showpiece,,home decor item,living room product,Living room item,Indoor Product,indoor Product', 'In Stock'),
(97, 'Showpiece', 'Home Décor Lucky Deer Family Matte Finish Ceramic Figures', 5, 'h1.jpeg', 'Rs.911', '2024-04-03', 'Active', 'showpiece,Showpiece,,Living room product,living room product,indoor product,home decor item', 'In Stock'),
(98, 'Shoepiece', 'Home Décor Lucky Deer Family Matte Finish Ceramic Figures for home', 5, 'h2.jpeg', 'Rs.1700', '2024-04-03', 'Inactive', 'showpiece,Showpiece,,Living room product,living room product,indoor product,home decor item', 'In Stock'),
(99, 'Showpiece', 'Home Decor Lucky Silver Deer Statue Family Piano Finish Ceramic Figures ', 5, 'h3.jpeg', 'Rs.1890', '2024-04-03', 'Active', 'showpiece,Showpiece,,Living room product,living room product,indoor product,home decor item', 'In Stock'),
(100, 'Photoframe', 'PAPER PLANE DESIGN frames decoration Home Decor painting Sparrows Nature', 4, 'p5.jpeg', 'Rs.1899', '2024-04-03', 'Active', 'Photoframe,Photoframe,,,,Living room product,living room product,indoor product,home decor item,badroom product,Indoor Product,Indoor Item', 'In Stock'),
(101, 'Photoframe', 'Art Street Wall Photo Frame collage for Home Decoration (White, Green, Pink - Set of 15)', 4, 'p2.jpeg', 'Rs.562', '2024-04-03', 'Active', 'Photoframe,Photoframe,,,,Living room product,living room product,indoor product,home decor item,badroom product,Indoor Product,Indoor Item', 'In Stock'),
(102, 'Photoframe', 'PAPER PLANE DESIGN Set of 4 round frames decoration Home Decor painting Sparrows Nature', 4, 'p3.jpeg', 'Rs.1500', '2024-04-03', 'Active', 'Photoframe,Photoframe,,,,Living room product,living room product,indoor product,home decor item,badroom product,Indoor Product,Indoor Item', 'In Stock'),
(103, 'Photo Frame', 'PAPER PLANE DESIGN frames decoration Home Decor painting Sparrows Nature for homdecor shop ', 4, 'p1.jpeg', 'Rs.990', '2024-04-03', 'Active', 'Photoframe,photoframe, photo frame,,indoor item,living room product,Living room product', 'In Stock'),
(104, 'Wall shelves', 'Online Decor Shoppee Floating Wall Shelves Set of 3 Cube Shelves', 7, 'a3.jpeg', 'Rs.1500', '2024-04-03', 'Active', 'Wallshelves,wallshelves,Wall shelves,Living room Item,Living room product,badroom product,Badroom product', 'In Stock'),
(105, 'Wall Shelves', 'New Craft Floating Shelves Wall Mounted, Solid Wood Wall Shelves', 7, 'a2.jpeg', 'Rs.1700', '2024-04-03', 'Active', 'Wallshelves,wallshelves,Wall shelves,Living room Item,Living room product,badroom product,Badroom product', 'In Stock'),
(106, 'Wall Shelves', 'Wallshelves,wallshelves,Wall shelves,Living room Item,Living room product,badroom product,Badroom product', 7, 'a5.jpeg', 'Rs.1900', '2024-04-03', 'Active', 'Wallshelves,wallshelves,Wall shelves,Living room Item,Living room product,badroom product,Badroom product', 'In Stock'),
(107, 'Wall Shelves', 'New Craft Floating Shelves Wall Mounted, Solid Wood Wall Shelves', 7, 'a1.jpeg', 'Rs.1890', '2024-04-03', 'Active', 'Wallshelves,wallshelves,Wall shelves,Living room Item,Living room product,badroom product,Badroom product', 'In Stock'),
(108, 'Home Light', 'Handcrafted Wall Sculpture Wall Art Multicolor for Home Decoration, Living Room', 9, 't22.jpg', 'Rs.910', '2024-04-03', 'Active', 'Light,Offer Product,Discount Product,Showpiece,,', 'In Stock'),
(109, 'Show Piece', 'unique design | For Show piece Decor | Wall Painting | Painting For Gift | Tibetian Cultural Art', 9, 't17.webp', 'Rs.159', '2024-04-03', 'Active', 'Showpiece,showpiece,,indoor item,Living room item,living room prooduct', 'In Stock'),
(110, 'Wall shelves', 'Xtore Beautiful Finish Uniquely Hand Crafted Home Dcor African item', 9, 'a7.jpeg', 'Rs.780', '2024-04-03', 'Active', 'wallshelves,Wall Shelves,wall shelves,indoor product,Living room Product,badroom Product', 'In Stock'),
(111, 'Flower Pot', 'KYARI Radiant Multicolour Metal Pot with Stand, Rust-Free Powder Coating', 14, '13.avif', 'Rs.1190', '2024-04-03', 'Active', 'Flower pot,Pot,pot,Outdoor product,outdoor product,,flower pot', 'In Stock'),
(112, 'Pot', 'KYARI Radiant Multicolour Metal Pot with Stand, Rust-Free Powder Coating', 14, 'img-4.png', 'Rs.900', '2024-04-03', 'Active', 'Flower pot,Pot,pot,Outdoor product,outdoor product,,flower pot', 'In Stock'),
(113, 'Showpiece', 'Nurturing Green® Set of 3 Ivory Self Watering Indoor Pots for Plants', 14, 'img-3.png', 'Rs.190', '2024-04-03', 'Active', 'showpiece,Showpiece,,Outdoor product,outdoor product,,', 'In Stock'),
(114, 'abc', 'sds', 13, 'Screenshot_2023-03-06-18-56-37-169-edit_lockscreen.jpg', '6567', '2025-09-08', 'Active', 'sgdf', 'In Stock');

-- --------------------------------------------------------

--
-- Table structure for table `product_feedback`
--

CREATE TABLE `product_feedback` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `rating` int(1) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_feedback`
--

INSERT INTO `product_feedback` (`id`, `product_id`, `user_name`, `rating`, `comment`, `created_at`) VALUES
(1, 79, 'paras1', 3, 'bhjnm dms', '2025-09-06 02:33:56'),
(2, 79, 'paras1', 5, 'hello surat', '2025-09-06 02:34:15'),
(3, 6, 'paras1', 3, 'hiiii', '2025-09-06 02:41:12');

-- --------------------------------------------------------

--
-- Table structure for table `usertbl`
--

CREATE TABLE `usertbl` (
  `user_id` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `user_email` varchar(200) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `reset_otp` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `user_image` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `user_mobile` varchar(10) NOT NULL,
  `user_status` varchar(10) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usertbl`
--

INSERT INTO `usertbl` (`user_id`, `username`, `user_email`, `user_password`, `reset_otp`, `otp_expiry`, `user_image`, `user_address`, `user_mobile`, `user_status`) VALUES
(1, 'siya', 'kk@gmail.com', '$2y$10$9wXb73NI3R6fySewy6tZg.Wvu/7VBCmK62gCbSZVazYel.gLb..Fm', NULL, NULL, 'clock1.jpg', 'kota', '4567485961', 'active'),
(4, 'rudra', 'rudr@gmail.com', '$2y$10$dZWgmg4NwwWtjcXHsBMGkufjbSBOKyfoWpqaL2ORDN7d6hyKxBAwa', NULL, NULL, 'fountain2.webp', 'kota', '4512524112', 'active'),
(7, 'a', 'a@gmail.com', '$2y$10$wBNPbLsIjUwBZtG4YbZ/j.gKHPa.eXmGRRNbvJzTSPZW67QbANnBy', NULL, NULL, 'light7.webp', 'a', '4541524152', 'active'),
(8, 'ram', 'ram@gmail.com', '$2y$10$m0UzryPrqqHAisPr80RMCuZlnsCHD6640pTw5ka6JvIFd7nLTt73u', NULL, NULL, 'clock6.jpg', 'kota', '4512859623', 'active'),
(9, 'kiran', 'km@gmail.com', '$2y$10$c0JPmB25OGbpNKra9vKOK.f.WjU1nj5lHYhvga2JwGC8qmUKdFpGO', NULL, NULL, '', 'kota', '4512859623', 'active'),
(11, 'heer', 'heer12@gmail.com', '$2y$10$6Qkp4Np9YFmjwzRbYk1S8u61NPwnVVT5/nm6gkwVWF5yxttmLW9jW', NULL, NULL, '', 'surat', '4512859623', 'active'),
(13, 'radhika', 'radhi@gmail.com', '$2y$10$H3PYIpbeoXDnEkoae6TUSucg1i.J34.nzgHP0p4j5vrb2m71DMuwi', NULL, NULL, '', 'bharuch', '4512859623', 'active'),
(14, 'sakshi', 'sakshidavra5@gmail.com', '$2y$10$iNkiDOvAme/5CifrkarSneewqzN6rzz7vNQDSMxeWiEQ8nqi71na2', NULL, NULL, '', 'sdfghjk', '1234567890', 'active'),
(15, 'sakshi', 'sakshidavra5@gmail.com', '$2y$10$YmN0OoHEqWwQHxJQzrtoZ.vHw/qulXm3UimyKf47oxGUsPEzOJMUe', NULL, NULL, 'default.png', 'sdfghjk', '1234567890', 'active'),
(16, 'tejash', 'tejash123@gmail.com', '$2y$10$yuJYActDEteQM2Xk7UCjoet9zyT2kxKMZIGjfS8NtL83hiG1HVM8K', NULL, NULL, '1756659504_Screenshot_2023-03-06-18-56-37-169-edit_lockscreen.jpg', 'asdfghjk', '1234567890', 'active'),
(22, 'tejash', 'kanopatel1528@gmail.com', '$2y$10$hUtJoBTPGrWBEPbrVRe5iuAtCv7MDgUPK.v1zFp6W.0.1/58lSm2y', '288159', '2025-09-05 19:18:50', '1756819603_Screenshot_2023-03-06-18-56-37-169-edit_lockscreen.jpg', 'fgh', '1234567890', 'active'),
(23, 'paras', 'parasbagadiya05@gmail.com', '$2y$10$vTN2Wgvn/cXO4B.mElvAd.3kmvo6Jva0Fa6eYoKxCcXp66qvhSZMG', NULL, NULL, '1756880066_l1.png', 'sdfghj', '1234567890', 'active'),
(24, 'tejabhai', 'kanopatel1528@gmail.com', '$2y$10$hUtJoBTPGrWBEPbrVRe5iuAtCv7MDgUPK.v1zFp6W.0.1/58lSm2y', '288159', '2025-09-05 19:18:50', '1756902706_drone-spraying-fertilizer-vegetable-green-plants-agriculture-technology-farm-automation.jpg', 'gffvhjw', '1234567890', 'active'),
(25, 'vish', 'kanopatel1528@gmail.com', '$2y$10$hUtJoBTPGrWBEPbrVRe5iuAtCv7MDgUPK.v1zFp6W.0.1/58lSm2y', '288159', '2025-09-05 19:18:50', '1757062729_Screenshot_2023-03-06-18-56-37-169-edit_lockscreen.jpg', 'fgj', '1234567890', 'active'),
(26, 'paras1', 'bagadiyaparas05@gmail.com', '$2y$10$kCAtgnaJ/uqRpTdd83R8.OqGv2VqbISKaER3BgsUHx6n9ciHrYRjC', NULL, NULL, '1757084767_Screenshot_2023-03-06-18-56-37-169-edit_lockscreen.jpg', 'gandhinagar', '1234567890', 'active'),
(27, 'Tej', 'kanopatel1528@gmail.com', '$2y$10$OVSo3XTomPs1TEXKpeyJ7ei2JoFM8h9ujeSyw3RUWsEGp0kCOz6.m', NULL, NULL, '1757134131_IMG_20221223_220402.jpg', 'hnfg', '123457890', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tables`
--
ALTER TABLE `admin_tables`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_email` (`admin_email`);

--
-- Indexes for table `cart_details`
--
ALTER TABLE `cart_details`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categories_id`);

--
-- Indexes for table `contact_us_details`
--
ALTER TABLE `contact_us_details`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_feedback`
--
ALTER TABLE `product_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usertbl`
--
ALTER TABLE `usertbl`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tables`
--
ALTER TABLE `admin_tables`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_details`
--
ALTER TABLE `cart_details`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categories_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `contact_us_details`
--
ALTER TABLE `contact_us_details`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `product_feedback`
--
ALTER TABLE `product_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `usertbl`
--
ALTER TABLE `usertbl`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_details`
--
ALTER TABLE `cart_details`
  ADD CONSTRAINT `cart_details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usertbl` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
