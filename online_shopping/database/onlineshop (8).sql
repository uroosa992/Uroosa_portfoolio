-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 09:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlineshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_to_cart`
--

CREATE TABLE `add_to_cart` (
  `cart_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `products_id` int(11) DEFAULT NULL,
  `products_qty` int(11) DEFAULT NULL,
  `products_price` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_to_cart`
--

INSERT INTO `add_to_cart` (`cart_id`, `customer_id`, `products_id`, `products_qty`, `products_price`) VALUES
(9, 2, 12, 1, 1100),
(10, 2, 7, 3, 2000),
(19, 5, 16, 1, 1000),
(20, 5, 27, 1, 1800),
(21, 6, 14, 1, 2900),
(22, 6, 29, 1, 2600),
(23, 6, 22, 1, 2000),
(24, 6, 24, 1, 1700),
(40, 3, 2, 2, 2800);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(225) NOT NULL,
  `cat_image` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`, `cat_image`) VALUES
(1, 'Arts', 'art_main_pic.jpg'),
(2, 'Gift Article', 'gift_articles_main_pic.jpg'),
(3, 'Greeting Cards', 'greeting_cards_main_pic.jpg'),
(4, 'Dolls', 'dolls_main_pic.jpg'),
(5, 'Hand Bags', 'handbag_main_pic.jpg'),
(6, 'Wallets', 'wallets_main_pic.jpg'),
(7, 'Beauty Products', 'beautyproduct_main_pic.webp\r\n'),
(12, 'mubashir', 'barbiedoll4_dolls_subcat2.jpg'),
(13, 'Fasahat', 'barbiedoll2_dolls_subcat2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `message`) VALUES
(1, 'muniba', 'muniba@gmail.com', ''),
(2, 'Uroosa', 'uroosa@gmail.com', 'neufufed');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `satisfaction` text NOT NULL,
  `expectations` text NOT NULL,
  `recommend` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `name`, `phone`, `age`, `email`, `satisfaction`, `expectations`, `recommend`, `created_at`) VALUES
(1, 'muniba', '03224315678', 22, 'muniba@gmail.com', 'yes i am veryy satisfiedd', 'myy expectation is veryy high', 'goodd', '2025-09-17 08:16:15'),
(2, 'Uroosa', '0355463775', 22, 'uroosa@gmail.com', 'i am satisfied', 'veryy highh', 'good', '2025-09-17 18:19:55');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `cust_id` int(11) DEFAULT NULL,
  `prod_id` int(11) DEFAULT NULL,
  `prod_price` int(11) DEFAULT NULL,
  `prod_qty` int(11) DEFAULT NULL,
  `total_amount` int(11) DEFAULT NULL,
  `date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `payment_method` enum('Credit Card','Cheque','VPP') NOT NULL DEFAULT 'VPP',
  `payment_status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  `dispatch_status` enum('Processing','Shipped','Delivered') DEFAULT 'Processing',
  `order_number` varchar(16) NOT NULL,
  `return_status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `cust_id`, `prod_id`, `prod_price`, `prod_qty`, `total_amount`, `date_time`, `payment_method`, `payment_status`, `dispatch_status`, `order_number`, `return_status`) VALUES
(1, 1, 1, 2500, 1, 2500, '2025-09-18 04:24:38', 'VPP', 'Pending', 'Delivered', '', NULL),
(5, 3, 2, 2800, 1, 2800, '2025-09-18 04:28:59', 'VPP', 'Pending', 'Delivered', '', NULL),
(6, 3, 4, 3000, 3, 9000, '2025-09-17 19:17:09', 'VPP', 'Paid', 'Delivered', '', 'Return Requested'),
(7, 2, 1, 2500, 1, 2500, '2025-09-17 08:45:15', 'VPP', 'Pending', 'Processing', '', NULL),
(8, 2, 1, 2500, 1, 2500, '2025-09-17 08:45:26', 'VPP', 'Pending', 'Processing', '', NULL),
(9, 3, 19, 3000, 1, 3000, '2025-09-17 08:45:36', 'VPP', 'Pending', 'Processing', '', NULL),
(10, 3, 20, 2000, 1, 2000, '2025-09-17 08:42:27', 'Credit Card', 'Pending', 'Processing', '', NULL),
(11, 3, 10, 1100, 3, 3300, '2025-09-17 18:30:30', 'Credit Card', 'Pending', 'Processing', '', NULL),
(12, 4, 9, 900, 1, 900, '2025-09-18 04:00:04', 'Credit Card', 'Pending', 'Processing', '', NULL),
(13, 4, 18, 3500, 3, 10500, '2025-09-17 19:38:30', 'Credit Card', 'Pending', 'Processing', '', 'None'),
(14, 5, 26, 1000, 1, 1000, '2025-09-18 05:51:54', 'Cheque', 'Paid', 'Delivered', '', NULL),
(15, 3, 6, 3500, 1, 3500, '2025-09-17 18:09:05', 'VPP', 'Pending', '', '', NULL),
(16, 3, 36, 350, 1, 350, '2025-09-17 18:09:05', 'VPP', 'Pending', '', '', NULL),
(17, 3, 1, 2500, 1, 2500, '2025-09-17 18:09:37', 'VPP', 'Pending', '', '', NULL),
(18, 3, 1, 2500, 1, 2500, '2025-09-17 19:38:52', 'VPP', 'Pending', '', '', 'None'),
(19, 3, 12, 1100, 1, 1100, '2025-09-17 19:39:15', 'VPP', 'Pending', '', '7871200046207579', 'Return Requested'),
(20, 3, 1, 2500, 1, 2500, '2025-09-17 18:57:19', 'VPP', 'Pending', '', '0859656926816474', NULL),
(21, 3, 7, 2000, 1, 2000, '2025-09-17 19:36:09', 'Cheque', 'Pending', '', '7082375768502692', 'Return Requested'),
(22, 3, 15, 2500, 1, 2500, '2025-09-17 19:34:49', 'VPP', 'Pending', '', '5110910298460254', 'Return Requested'),
(23, 3, 2, 2800, 1, 2800, '2025-09-17 19:35:46', 'VPP', 'Pending', '', '0954113502739819', 'Return Requested'),
(24, 3, 5, 2500, 2, 5000, '2025-09-18 04:57:39', 'Credit Card', 'Pending', '', '8976811972583211', 'None'),
(25, 17, 5, 2500, 1, 2500, '2025-09-18 06:57:44', 'Credit Card', 'Pending', '', '4436868955475410', 'None'),
(26, 17, 7, 2000, 1, 2000, '2025-09-18 07:06:06', 'Credit Card', 'Pending', '', '0219591555906122', 'None'),
(27, 3, 4, 3000, 7, 21000, '2025-09-18 08:24:38', 'VPP', 'Pending', '', '8870595297295471', 'None'),
(28, 3, 2, 2800, 3, 8400, '2025-09-18 08:24:38', 'VPP', 'Pending', '', '8870595297295471', 'None'),
(29, 3, 2, 2800, 5, 14000, '2025-09-18 09:04:05', 'Cheque', 'Pending', '', '3970846495505740', 'None'),
(30, 3, 2, 2800, 1, 2800, '2025-09-19 02:59:25', 'Credit Card', 'Pending', '', '9379098820905159', 'None'),
(31, 3, 2, 2800, 2, 5600, '2025-09-19 03:00:23', 'VPP', 'Pending', '', '7563568987880716', 'None');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `p_id` int(11) NOT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `p_name` varchar(100) NOT NULL,
  `p_price` int(11) DEFAULT NULL,
  `p_quality` varchar(225) DEFAULT NULL,
  `p_quantity` int(11) DEFAULT NULL,
  `p_description` text DEFAULT NULL,
  `p_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`p_id`, `subcategory_id`, `p_name`, `p_price`, `p_quality`, `p_quantity`, `p_description`, `p_image`) VALUES
(1, 1, 'Serenity Beyond the Arch', 2500, 'Good', 4, 'A dreamy seaside artwork with vibrant flowers, calm blue waters, and a white cat gazing at a sailing boat. Perfect for bringing peace and elegance to any space.', 'painting1_art_sub_cat1.jpg'),
(2, 1, 'Sunset Balcony Glow', 2800, 'Good', 2, 'A breathtaking sunset view from a cozy balcony, adorned with glowing lanterns and vibrant flowers overlooking the calm sea. A perfect artwork to add warmth, romance, and elegance to your walls.\"', 'painting2_art_sub_cat1.jpg'),
(4, 1, '\"Sunset Street with Cherry Blossoms\"', 3000, 'Good', 5, 'Overall, the painting gives a refreshing, peaceful, and relaxing vibe.', 'painting3_art_sub_cat1.jpg'),
(5, 1, '\"Window View of the Ocean with Flowers”', 2500, 'Bright, vibrant color contrast.', 2, 'A beautiful seascape view seen from a window.', 'painting4_art_sub_cat1.jpg'),
(6, 1, 'Mediterranean Bliss', 3500, 'good', 2, 'This painting depicts a beautiful Mediterranean scene, featuring a path adorned with vibrant bougainvillea flowers and white buildings. A cute dog stands at the edge of the path, with a stunning view of the sea in front, where a sailboat can be seen. The image evokes a sense of peace and beauty, typical of coastal towns.', 'painting5_art_sub_cat1.jpg'),
(7, 1, 'Beautiful and elegant', 2000, 'good', 3, 'Beautiful scenery spring weather', 'painting6_art_sub_cat1.jpg'),
(8, 1, '\"Simple Charm\"', 1000, 'good', 3, 'A minimalist wooden frame that perfectly balances nature and simplicity, ideal for displaying your favorite photos.', 'craft1_art_subcat2.jpg'),
(9, 1, 'Handmade Treasures', 900, 'good', 3, 'Paper jars with intricate details, ideal for storing small items or serving as decorative elements in your home.', 'craft2_art_subcat2.jpg'),
(10, 1, '\"Snapshot Holder\"', 1100, 'good', 4, 'A fun and creative pen holder designed in the shape of a camera, perfect for organizing your stationery with a touch of vintage style.', 'craft3_art_subcat2.jpg'),
(11, 1, 'Lighted Rustic Wall Planters', 1400, 'good', 5, 'This is a decorative wall hanging made from wooden planks with a jar for flowers or plants and fairy lights.', 'craft4_art_subcat2.jpg'),
(12, 1, 'Hanging Paper Butterfly Wreath', 1100, 'good', 5, 'This is a decorative hanging made with a circular hoop adorned with paper butterflies and dried grass.', 'craft5_art_subcat2.jpg'),
(13, 1, ' DIY Fairy Lantern', 2000, 'good', 3, ' This is a magical lantern made by upcycling a plastic bottle, decorated with a cut-out door, windows, and fairy wings, and lit from within.', 'craft6_art_subcat2.jpg'),
(14, 1, 'Aesthetic Photo Collage Wall', 2900, 'The quality of this decor is in its style and atmosphere. It\'s a popular way to personalize a room and create a cozy, layered look. The aesthetic quality comes from the combination of different elements:', 5, 'The soft lighting from the string lights and the rainbow lamp creates a warm and moody atmosphere.', 'decoration1_art_subcat3.jpg'),
(15, 1, 'Hexagon Floating Shelves', 2500, 'good', 3, ' This is a set of modern, honeycomb-shaped wall shelves used for displaying small decorative items like plants and figurines.', 'decoration2_art_subcat3.jpg'),
(16, 1, 'Lighted Metal Tree Wall Decor', 1000, 'good', 6, 'This is a decorative wall-mounted light fixture shaped like a tree, with illuminated leaves that provide a warm, ambient glow.', 'decoration3_art_subcat3.jpg'),
(17, 1, ' Heart and Flower Doorway Decor', 3000, 'good', 6, ' This is a decorative setup for a doorway, featuring a garland of leaves and flowers on the frame, along with strings of soft, hanging hearts.', 'decoration4_art_subcat3.jpg'),
(18, 1, 'Lighted Gold Hexagon Wall Shelves', 3500, 'good', 7, 'This is a set of modern, gold-framed hexagonal wall shelves that are decorated with fairy lights and used for displaying small items.', 'decoration5_art_subcat3.jpg'),
(19, 1, 'Shimmering Birthday Balloon Set', 3000, 'good', 6, 'A festive birthday backdrop featuring a \"Happy Birthday\" balloon banner and a mix of balloons over a shimmering foil curtain.', 'decoration6_art_subcat3.jpg'),
(20, 2, 'Resin Flower Showpiece', 2000, 'good', 4, 'This image shows a floral resin showpiece. It features a variety of dried flowers and plants suspended in a clear, circular resin disk,', 'showpiece1_giftarticle_subcat1.jpg'),
(21, 2, ' Golden Deer with Floral Antlers', 3900, 'good', 3, ' A sophisticated golden deer figurine standing on a sculpted base. Its textured body and decorative, stylized antlers make it a beautiful accent piece for any home or office decor.', 'showpiece2_giftarticle_subcat1.jpg'),
(22, 2, 'Gold Ginkgo Leaf Tea Light Holder', 2000, 'good', 4, 'This is an elegant and modern tea light holder made from golden-toned metal. The design features a stylized ginkgo leaf, which is often a symbol of longevity and hope. It is designed to hold a single small candle, adding a touch of nature-inspired sophistication and a warm glow to any space.', 'showpiece3_giftarticle_subcat1.jpg'),
(23, 2, 'Enchanted Floral Display with LED Lights', 1000, 'good', 0, 'This charming showpiece features a single yellow and purple flower nestled on a bed of green moss inside a clear glass dome. The display is illuminated with small, twinkling LED string lights, creating a magical and cozy atmosphere. It is set on a rustic white base, making it a perfect decorative piece for a desk or bedside table.', 'showpiece4_giftarticle_subcat1.jpg'),
(24, 2, 'Modern Floral Floor Lamp', 1700, 'good', 6, 'This is a tall, elegant floor lamp with a thin, golden-toned stand. The top of the lamp features a unique design with branches adorned with translucent, leaf-like shades and small light bulbs, giving it the appearance of a blossoming tree. This stylish and functional piece provides a soft, ambient light, perfect for adding a touch of nature-inspired modern art to a living room or bedroom.', 'showpiece5_giftarticle_subcat1.jpg'),
(25, 2, 'Geometric Hanging Planter with Propagation Vase', 1500, 'good', 4, 'This modern showpiece features a small plant or cutting in a clear glass vase, suspended by a string within a black metal triangular frame. The minimalist design is perfect for displaying small plants for home propagation or as a simple, elegant decorative accent.', 'showpiece6_giftarticle_subcat1.jpg'),
(26, 5, 'Rustic Photo Display', 1000, 'good', 4, 'This is a creative and rustic way to display photos. It\'s made from two natural branches connected by multiple strands of twine, from which a collection of photos is hung using mini clothespins.', 'photoframe1_giftarticle_subcat2.jpg'),
(27, 2, 'Black Multi-Frame Collage', 1800, 'good', 4, 'This is a modern photo frame designed to display multiple pictures in a unique collage layout. The black frames are interconnected to form a decorative, multi-dimensional design that can be hung on the wall to showcase a series of family photos, travel memories, or a collection of snapshots.', 'photoframe2_giftarticle_subcat2.jpg'),
(28, 2, 'Floral Frame Wall Decor', 1000, 'good', 6, 'This is a decorative wall accent featuring a large, ornate, gold-toned frame. ', 'photoframe3_giftartcle_subcat2.jpg'),
(29, 2, '3D Butterfly Wall Decor', 2600, 'good', 4, 'This is a whimsical and modern wall decoration featuring a collection of white, three-dimensional butterflies. They are arranged as if flying out from a simple white frame, creating a dynamic and artistic accent for a wall.\r\n\r\n', 'photoframe4_giftarticle_subcat2.jpg'),
(30, 2, 'Wooden Gallery Wall Photo Frames', 2500, 'good', 5, 'This collection of photo frames features a variety of sizes and orientations, all with simple, natural wood finishes. The frames are arranged on a wall in a gallery-style layout to create a warm and personalized display.\r\n\r\n', 'photoframe5_giftarticle_subcat2.jpg'),
(31, 2, 'Pressed Flower Resin Keychains', 500, 'good', 6, 'A set of keychains with small, clear resin pendants. Each pendant encloses a tiny, dried flower, creating a personalized and delicate accessory.\r\n\r\n', 'keychain1_giftarticle_subcat3.jpg'),
(32, 2, 'Pressed Flower Resin Keychain', 600, 'good', 6, 'A clear, circular resin pendant with a dried flower and small gold flakes suspended inside.\r\n\r\n', 'keychain2_giftarticle_subcat3.jpg'),
(33, 2, 'crocheted owl keychain', 600, 'Good', 4, 'easy to carry', 'keychain3_giftarticle_subcat3.jpg'),
(34, 2, 'crocheted bunny keychains', 500, 'Good', 5, 'They are a pair of handmade, beige-colored amigurumi bunnies. ', 'keychain4_giftarticle_subcat3.jpg'),
(35, 2, 'keychain', 300, 'Good', 4, 'A pink cherry blossom flower with white and iridescent accents.', 'keychain5_giftarticle_subcat3.jpg'),
(36, 2, 'Beaded heart keychain', 350, 'Good', 6, 'It features a silver-tone keyring and clasp. ', 'keychain6_giftarticle_subcat3.jpg'),
(37, 3, 'Floral Design', 200, 'Good', 4, 'Pink and red blossoms adorn branches extending from the top of the card, creating a festive and artistic feel.', 'eidcard1_greetingcard_subcat1.jpg'),
(38, 3, 'Decorative Elements', 220, 'Good', 5, ' A crescent moon, stars, and hanging lanterns are depicted in a minimalist, line-art style against a light background, creating a festive and celebratory atmosphere.', 'eidcard2_greetingcard_subcat1.jpg'),
(39, 3, 'Eid card', 230, 'Good', 4, 't features a lovely botanical design with green leaves and small yellow flowers framing the text. ', 'eidcard3_greetingcard_subcat1.jpg'),
(40, 3, 'Eid card', 250, 'Good', 5, ' The card prominently displays \"Eid Mubarak\" in both elegant Arabic calligraphy and a stylized English font.', 'eidcard4_greetingcard_subcat1.jpg'),
(41, 3, 'A Heartfelt Message', 270, 'Good', 4, 'The same greeting is written in a simple font below the calligraphy.', 'eidcard5_greetingcard_subcat1.jpg'),
(42, 3, 'Eid card', 200, 'Good', 5, 'It features a simple design with a golden crescent moon and stars at the top.', 'eidcard6_greetingcard_subcat1.jpg'),
(43, 3, 'Birthday card', 200, 'Good', 6, 'A row of beautifully wrapped, watercolor-style gift boxes in shades of pink, blue, and green are along the bottom.', 'birthdaycard1_greetingcard_subcat2.jpg'),
(44, 4, 'Teddy bear soft toy', 1200, 'Good', 5, 'Soft toy beautiful pink bear', 'softtoy1_dolls_subcat1.jpg'),
(45, 4, 'Teddy', 1000, 'Good', 4, 'This is a white plush teddy bear soft toy wearing overalls and a blue shirt, held in front of a flowering bush.', 'softtoy2_dolls_subcat1.jpg'),
(46, 4, 'Panda soft toy', 1100, 'Good', 4, '\r\nThis is a cute, plush Panda soft toy.', 'softtoy3_dolls_subcat1.jpg'),
(47, 4, ' Plush bunny soft toys', 900, 'Good', 5, '\r\nThese are two adorable, small, cream-colored plush bunny soft toys. They are wearing knitted hats and scarves, with one in a light blue set and the other in a pink set.', 'softtoy4_dolls_subcat1.jpg'),
(48, 4, 'Brown teddy bear soft toy', 1200, 'Good', 5, '\r\nThis is a charming brown teddy bear soft toy. It has a fluffy, textured fur, black button eyes, a black nose, and is adorned with a shiny bronze ribbon tied into a bow around its neck.', 'softtoy5_dolls_subcat1.jpg'),
(49, 4, ' Plush chick toy ', 800, 'Good', 6, '\r\nThis is a soft, white plush chick toy with a yellow belly. It has embroidered eyes, rosy cheeks, and orange feet and beak, giving it a cute and cheerful appearance.', 'softtoy6_dolls_subcat1.jpg'),
(50, 4, ' Barbie doll', 500, 'Good', 9, 'A Barbie doll dressed in professional attire, with blonde hair, a white blouse, and black wide-leg pants, standing in an office setting.', 'barbiedoll1_dolls_subcat2.jpg'),
(51, 4, 'Barbie doll ', 800, 'Good', 6, 'A Barbie doll wearing a yellow tiered skirt, a smiley-face print shirt, and oversized sunglasses, holding a coffee cup.', 'barbiedoll2_dolls_subcat2.jpg'),
(52, 4, 'Barbie doll ', 800, 'Good', 4, '\r\nThis is a Barbie doll with blonde, wavy hair, wearing a white short-sleeved shirt and a light blue, high-waisted, A-line skirt with large pockets', 'barbiedoll3_dolls_subcat2.jpg'),
(53, 4, 'Barbie doll ', 700, 'Good', 5, 'She has blonde hair pulled back in a bun, is wearing a white eyelet dress with short sleeves, tan wedge sandals, and a tan handbag. ', 'barbiedoll4_dolls_subcat2.jpg'),
(54, 3, 'Birthday card', 200, 'Good', 4, 'A birthday card with a floral bouquet illustration and a message wishing joy, laughter, success, and blessings.', 'birthdaycard2_greetingcard_subcat2.jpg'),
(55, 3, 'Birthday card', 200, 'Good', 5, 'This is a beautiful birthday card featuring a floral wreath design', 'birthdaycard3_greetingcard_subcat2.jpg'),
(56, 3, 'Birthday card', 150, 'Good', 4, '\r\nThis is a cheerful Happy Birthday greeting card with a colorful, hand-drawn bow pattern', 'birthdaycard4_greetingcard_subcat2.jpg'),
(57, 3, 'Birthday card', 200, 'Good', 5, 'Birthday Card with some wishes', 'birthdaycard5_greetingcard_subcat2.jpg'),
(58, 4, 'Barbie doll ', 600, 'Good', 5, '\r\nThis is a Barbie doll with long brown hair and bright blue eyes, wearing a colorful rainbow-striped sweater and blue jeans. ', 'barbiedoll6_dolls_subcat2.jpg'),
(59, 5, 'Casual Hand bag', 700, 'Good', 4, 'Beautiful pink hand bag', 'casualbag1_handbag_subcat1.jpg'),
(60, 5, 'Hand Bag', 800, 'Good', 4, '\r\nThis is a mauve-pink shoulder bag with a gold chain strap and a textured leather finish.', 'casualbag2_handbag_subcat1.jpg'),
(61, 5, 'Casual Hand bag', 900, 'Good', 4, '\r\nThis is a light pink, structured handbag with a top handle and gold clasp, displayed on a pink pedestal with dappled sunlight.', 'casualbag3_handbag_subcat1.jpg'),
(62, 5, 'Casual Hand bag', 800, 'Good', 4, '\r\nThis is a small white quilted handbag with a gold chain strap. It has a flap closure with a gold-tone rose embellishment.', 'casualbag4_handbag_subcat1.jpg'),
(63, 5, 'Casual Hand bag', 1000, 'Good', 4, '\r\nThis is a stylish tote bag. It has a cream-colored, textured body with smooth brown leather trim and shoulder straps', 'casualbag5_handbag_subcat1.jpg'),
(64, 5, 'Party hand bag', 700, 'Good', 5, '\r\nThis is a small party favor bag or gift bag. ', 'partybag1_handbag_subcat2.jpg'),
(65, 5, 'Party hand bag', 1100, 'Good', 4, '\r\nThis is a glittery party clutch bag. It\'s oval-shaped and covered in a sparkling gold or champagne-colored material. \r\n', 'partybag2_handbag_subcat2.jpg'),
(66, 5, 'clutch', 1100, 'Good', 5, 'This is a champagne-colored, pleated clutch bag with a delicate silver chain strap.', 'partybag3_handbag_subcat2.jpg'),
(67, 5, 'Clutch', 1200, 'Good', 4, 'This is an elegant, white clutch bag covered entirely with small pearls and a jeweled clasp.', 'partybag4_handbag_subcat2.jpg'),
(68, 5, 'Clutch', 800, 'Good', 5, 'This is a sparkling silver clutch bag adorned with rhinestones', 'partybag5_handbag_subcat2.jpg'),
(69, 6, 'Men wallet', 600, 'Good', 5, 'This is a black leather bi-fold wallet for men.', 'menwallet1_wallets_subcat1.jpg'),
(70, 6, 'Men wallet', 700, 'Good', 5, '\r\nThis is a sleek, dark brown men\'s wallet with a silver-toned metal accent on the front corner. ', 'menwallet2_wallets_subcat1.jpg'),
(71, 6, 'Men wallet', 800, 'Good', 5, '\r\nThis is a classic black bi-fold wallet for men, shown both closed and open to display its multiple card slots and clear ID window. It has a debossed logo on the front.', 'menwallet3_wallets_subcat1.jpg'),
(72, 6, 'Men wallet', 1000, 'Good', 5, '\r\nThis is a tan leather bi-fold wallet with a glossy finish. It features a strap closure with a buckle and visible stitching, giving it a classic look.', 'menwallet4_wallets_subcat1.jpg'),
(73, 6, 'Men wallet', 700, 'Good', 5, 'This is a designer bi-fold wallet featuring a signature repeating pattern. The wallet has a brown and beige canvas with a repeating logo pattern. ', 'menwallet6_wallets_subcat1.jpg'),
(74, 6, 'Women wallet', 1000, 'Good', 4, '\r\nThis is a long, light pink women\'s wallet.\r\n\r\n', 'womenwallet1_wallets_subcat2.jpg'),
(75, 6, 'Women wallet', 1000, 'Good', 4, 'This is a white tri-fold wallet with a quilted flap. It has a gold bar closure with two faux pearls and a small wrist strap.', 'womenwallet2_wallets_subcat2.jpg'),
(76, 6, 'Women wallet', 1100, 'Good', 4, 'This is a small, pink tri-fold wallet with a quilted pattern of hearts and diamonds. ', 'womenwallet3_wallets_subcat2.jpg'),
(77, 6, 'Women wallet', 900, 'Good', 4, 'This is a long, taupe-colored wallet with a gold zipper and matching gold \"MICHAEL KORS\" lettering on the front.', 'womenwallet5_wallets_subcat2.jpg'),
(78, 7, 'Makeup', 2500, 'Good', 6, ' The Maybelline Instant Age Rewind Eraser on the left with a sponge applicator and the Maybelline Fit Me Concealer on the right with a doe-foot applicator.', 'concelar_beautyproduct_subcat1.jpg'),
(79, 7, 'Makeup', 4000, 'Good', 5, 'This is a bottle of Huda Beauty FauxFilter Foundation, a popular liquid foundation known for its full coverage and matte finish.', 'foundation_beautyproduct_subcat1.jpg'),
(80, 7, 'Makeup', 2000, 'Good', 5, 'This image shows a Sheglam liquid blush with its applicator. The blush has a unique packaging with a light pink, faceted bottle and a matching faceted cap. The applicator is a soft cushion-like puff.', 'liquidblush_beautyproduct_subcat1.jpg'),
(81, 7, 'Makeup', 1000, 'Good', 5, 'This is a MAC lipstick in a light, neutral shade. The packaging is a limited edition design with a textured pink case and gold accents.', 'lipstick_beautyproduct_subcat1.jpg'),
(82, 7, 'Makeup', 2500, 'Good', 7, 'This is a Rare Beauty mascara and liquid eyeliner. The mascara bottle and eyeliner pen are in a light pink color with black and gold accents.', 'mascara_beautyproduct_subcat1.jpg'),
(83, 7, 'Skin Care', 2500, 'Good', 6, 'This is a bottle of Garnier Micellar Cleansing Water. It is a clear liquid with a pink cap, designed to cleanse and remove makeup from the face, eyes, and lips without needing to be rinsed off. The label indicates it\'s suitable for sensitive skin.\r\n', 'skincare_cleanser_beautyproduct_subcat2.jpg'),
(84, 7, 'Skin Care', 1500, 'Good', 5, 'This is a tube of brightening rice face wash from the brand BNB Body N Body. The label indicates it\'s made from an \"Organic Source\" and is designed to lighten and brighten the skin, prevent skin aging, and improve skin texture. It\'s also noted to be free of parabens and sulfates.', 'skincare_facewash_beautyproduct_subcat2.jpg'),
(85, 7, 'Skin Care', 2500, 'Good', 5, 'moisturoxe', 'skincare_moisturizer_beautyproduct_subcat2.jpg'),
(86, 7, 'Skin Care', 2500, 'Good', 5, 'This is a bottle of CeraVe Daily Moisturizing Lotion. It is a white bottle with a blue pump, designed to moisturize and help restore the skin\'s protective barrier. The label states that it contains essential ceramides and hyaluronic acid and is lightweight.', 'skincare_moisturizer_beautyproduct_subcat2.jpg'),
(87, 7, 'Skin Care', 1000, 'Good', 5, 'This is a tube of Santaverde Sun Protect Lotion. . The orange tube indicates it\'s a mineral sunscreen with SPF 15.\r\n', 'skincare_sunblock_beautyproduct_subcat2.jpg'),
(88, 7, 'Hair Care', 2000, 'Good', 6, 'This is a bottle of L\'Oréal Paris Elvive Dream Lengths Restoring Shampoo. best shampoo\r\n\r\n', 'haircare_shampoo_beautyproduct_subcat3.jpg'),
(89, 7, 'Hair Care', 1000, 'Good', 6, 'This is a bottle of L\'Oréal Paris Elvive Dream Lengths Detangling Conditioner. The orange bottle is labeled for long, damaged hair and notes that it contains vegetal keratin and castor oil to detangle and reduce breakage', 'haircare_conditioner_beautyproduct_subcat3.jpg'),
(90, 7, 'Hair Care', 1500, 'Good', 5, 'This is a jar of L\'Oréal Paris Elvive Dream Lengths Saviour Mask. The container is a reddish-orange color with a hot pink lid. The label indicates that it is a hair mask designed to repair long, damaged hair.', 'haircare_hairmask_beautyproduct_subcat3.jpg'),
(91, 7, 'Hair Care', 1000, 'Good', 5, 'This is a bottle of L\'Oréal Paris Elvive Aceite/Óleo Extraordinario, which is an extraordinary hair oil treatment. The product has a pump dispenser and is labeled for dry hair.', 'haircare_hairoil_beautyproduct_subcat3.jpg'),
(4593158, 7, 'Shirt', 1000, 'good', 2, 'Good quality ', 'barbiedoll1_dolls_subcat2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `user_password` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`user_id`, `user_name`, `user_email`, `user_password`, `role`) VALUES
(1, 'ADMIN', 'admin@gmail.com', '12345', 'admin'),
(2, 'muniba', 'muniba@gmail.com', '123', 'user'),
(3, 'uroosa', 'uroosa@gmail.com', '1234', 'user'),
(4, 'erum', 'erum@gmail.com', '123456', 'user'),
(5, 'minahil', 'minahil@gmail.com', '111', 'user'),
(6, 'memoona', 'memoona@gmail.com', '000', 'user'),
(16, '', '', '', 'user'),
(17, 'Afaan', 'afaan@gmail.com', '1234567', 'user'),
(19, 'Ali', 'ali@gmail.com', '555555', 'user'),
(20, 'alina', 'alina@gmail.com', '999999', 'user'),
(21, 'waqas', 'waqas@gmail.com', '123455t', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `request_type` enum('Return','Replace') NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `request_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`id`, `order_id`, `customer_id`, `reason`, `request_type`, `status`, `request_date`) VALUES
(1, 6, 3, 'jhv', 'Return', 'Pending', '2025-09-17 21:14:35'),
(2, 6, 3, 'jhv', 'Return', 'Pending', '2025-09-17 21:15:27'),
(3, 6, 3, 'jhv', 'Return', 'Pending', '2025-09-17 21:17:01'),
(4, 6, 3, 'jhv', 'Return', 'Pending', '2025-09-17 21:17:09'),
(5, 22, 3, 'product quality', 'Return', 'Pending', '2025-09-17 21:34:49'),
(6, 23, 3, 'product quality', 'Return', 'Pending', '2025-09-17 21:35:46'),
(7, 21, 3, 'i want to cancel order', 'Return', 'Pending', '2025-09-17 21:36:09'),
(8, 19, 3, 'i want to change', 'Return', 'Pending', '2025-09-17 21:39:15');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `image`) VALUES
(1, 1, 'Painting', 'painting1_art_sub_cat1.jpg,painting2_art_sub_cat1.jpg,painting3_art_sub_cat1.jpg,painting4_art_sub_cat1.jpg,painting5_art_sub_cat1.jpg,painting6_art_sub_cat1.jpg'),
(2, 1, 'Craft', 'craft1_art_subcat2.jpg,craft2_art_subcat2.jpg,craft3_art_subcat2.jpg,craft4_art_subcat2.jpg,craft5_art_subcat2.jpg,craft6_art_subcat2.jpg'),
(3, 1, 'Decoration', 'decoration1_art_subcat3.jpg,decoration2_art_subcat3.jpg,decoration3_art_subcat3.jpg,decoration4_art_subcat3.jpg,decoration5_art_subcat3.jpg,decoration6_art_subcat3.jpg'),
(4, 2, 'Showpiece', 'showpiece1_giftarticle_subcat1.jpg,showpiece2_giftarticle_subcat1.jpg,showpiece3_giftarticle_subcat1.jpg,showpiece4_giftarticle_subcat1.jpg,showpiece5_giftarticle_subcat1.jpg,showpiece6_giftarticle_subcat1.jpg'),
(5, 2, 'Photo Frames', 'photoframe1_giftarticle_subcat2.jpg,photoframe2_giftarticle_subcat2.jpg,photoframe3_giftarticle_subcat2.jpg,photoframe4_giftarticle_subcat2.jpg,photoframe5_giftarticle_subcat2.jpg,photoframe6_giftarticle_subcat2.jpg'),
(6, 2, 'Key Chains', 'keychain1_giftarticle_subcat3.jpg,keychain2_giftarticle_subcat3.jpg,keychain3_giftarticle_subcat3.jpg,keychain4_giftarticle_subcat3.jpg,keychain5_giftarticle_subcat3.jpg,keychain6_giftarticle_subcat3.jpg'),
(7, 3, 'Eid Cards', 'eidcard1_greetingcard_subcat1.jpg,eidcard2_greetingcard_subcat1.jpg,eidcard3_greetingcard_subcat1.jpg,eidcard4_greetingcard_subcat1.jpg,eidcard5_greetingcard_subcat1.jpg,eidcard6_greetingcard_subcat1.jpg'),
(8, 3, 'Birthday Cards', 'birthdaycard1_greetingcard_subcat2.jpg,birthdaycard2_greetingcard_subcat2.jpg,birthdaycard3_greetingcard_subcat2.jpg,birthdaycard4_greetingcard_subcat2.jpg,birthdaycard5_greetingcard_subcat2.jpg,birthdaycard_greetingcard_subcat2.jpg'),
(9, 4, 'Soft Toys', 'softtoy1_dolls_subcat1.jpg,softtoy2_dolls_subcat1.jpg,softtoy3_dolls_subcat1.jpg,softtoy4_dolls_subcat1.jpg,softtoy5_dolls_subcat1.jpg,softtoy6_dolls_subcat1.jpg'),
(10, 4, 'Barbie Dolls', 'barbiedoll1_dolls_subcat2.jpg,barbiedoll2_dolls_subcat2.jpg,barbiedoll3_dolls_subcat2.jpg,barbiedoll4_dolls_subcat2.jpg,barbiedoll5_dolls_subcat2.jpg,barbiedoll6_dolls_subcat2.jpg'),
(11, 5, 'Casual Bags', 'casualbag1_handbag_subcat1.jpg,casualbag2_handbag_subcat1.jpg,casualbag3_handbag_subcat1.jpg,casualbag4_handbag_subcat1.jpg,casualbag5_handbag_subcat1.jpg,casualbag6_handbag_subcat1.jpg'),
(12, 5, 'Party Bags', 'partybag1_handbag_subcat2.jpg,partybag2_handbag_subcat2.jpg,partybag3_handbag_subcat2.jpg,partybag4_handbag_subcat2.jpg,partybag5_handbag_subcat2.jpg,partybag6_handbag_subcat2.jpg'),
(13, 5, 'Office Bags', 'officebag1_handbag_subcat3.jpg,officebag2_handbag_subcat3.jpg,officebag3_handbag_subcat3.jpg,officebag4_handbag_subcat3.jpg,officebag5_handbag_subcat3.jpg,officebag6_handbag_subcat3.jpg'),
(14, 6, 'Men Wallets', 'menwallet1_wallets_subcat1.jpg,menwallet2_wallets_subcat1.jpg,menwallet3_wallets_subcat1.jpg,menwallet4_wallets_subcat1.jpg,menwallet5_wallets_subcat1.jpg,menwallet6_wallets_subcat1.jpg'),
(15, 6, 'Women Wallets', 'womenwallet1_wallets_subcat2.jpg,womenwallet2_wallets_subcat2.jpg,womenwallet3_wallets_subcat2.jpg,womenwallet4_wallets_subcat2.jpg,womenwallet5_wallets_subcat2.jpg,womenwallet6_wallets_subcat2.jpg'),
(16, 6, 'Leather Wallets', 'leatherwallet1_wallets_subcat3.jpg,leatherwallet2_wallets_subcat3.jpg,leatherwallet3_wallets_subcat3.jpg,leatherwallet4_wallets_subcat3.jpg,leatherwallet5_wallets_subcat3.jpg,leatherwallet6_wallets_subcat3.jpg'),
(17, 7, 'Makeup', 'lipstick_beautyproduct_subcat1.jpg,liquidblush_beautyproduct_subcat1.jpg,mascara_beautyproduct_subcat1.jpg,foundation_beautyproduct_subcat1.jpg,concelar_beautyproduct_subcat1.jpg,brushes_beautyproduct_subct1.jpg'),
(18, 7, 'Skin Care', 'skincare_cleanser_beautyproduct_subcat2.jpg,skincare_facemask_beautyproduct_subcat2.jpg,skincare_facewash_beautyproduct_subcat2.jpg,skincare_moisturizer_beautyproduct_subcat2.jpg,skincare_sunblock_beautyproduct_subcat2.jpg,skincare_vitaminCserum_beautypro'),
(19, 7, 'Hair Care', 'haircare_conditioner_beautyproduct_subcat3.jpg,haircare_hairmask_beautyproduct_subcat3.jpg,haircare_hairoil_beautyproduct_subcat3.jpg,haircare_rosemarryoil_beautyproduct_subcat3.jpg,haircare_scalpmassage_beautyproduct_subcat3.jpg,haircare_shampoo_beautypr');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `products_id` (`products_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `cust_id` (`cust_id`),
  ADD KEY `prod_id` (`prod_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`p_id`),
  ADD KEY `subcategory_id` (`subcategory_id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4593159;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `returns_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `register` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`cat_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
