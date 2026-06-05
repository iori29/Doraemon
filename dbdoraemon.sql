-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 04, 2026 at 05:18 PM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbdoraemon`
--


-- Ensure database is selected even when importing from the server-level Import tab
CREATE DATABASE IF NOT EXISTS `dbdoraemon` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dbdoraemon`;

-- Clean old tables so re-importing will not cause duplicate table errors
DROP TABLE IF EXISTS `characters`;
DROP TABLE IF EXISTS `gadgets`;
DROP TABLE IF EXISTS `movies`;
DROP TABLE IF EXISTS `shows`;
DROP TABLE IF EXISTS `tbl_users`;

-- --------------------------------------------------------

--
-- Table structure for table `characters`
--

CREATE TABLE `characters` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `characters`
--

INSERT INTO `characters` (`id`, `name`, `image`, `description`, `created_at`) VALUES
(1, 'Doraemon', 'img/doraemon.jpg', 'Doraemon is a kind, futuristic, cat-like robot from the 22nd century, known for his big head, blue color (originally yellow), missing ears (eaten by a mouse), red nose, and a magical 4D pocket on his belly filled with futuristic gadgets like the Take-Copter and Anywhere Door, which he uses to help his clumsy friend Nobita while loving Dorayaki sweets and fearing mice due to his past. He is a beloved, iconic character, often acting as a best friend and life coach, though sometimes getting frustrated with Nobita\'s laziness.', '2026-06-04 14:14:13'),
(2, 'Nobita', 'img/nobita.jpg', 'Nobita Nobi is a lazy, clumsy, and academically poor boy known for his round glasses, yellow shirt and blue shorts, frequent naps, and reliance on Doraemon\'s gadgets, yet he possesses a kind heart, bravery to protect friends like Shizuka, and a talent for finding creative, albeit often disastrous, uses for Doraemon\'s tools. He struggles with bullies Gian and Suneo, desires Shizuka, and often faces negative consequences from his misuse of gadgets, but shows flashes of responsibility and deep care for others.', '2026-06-04 14:14:13'),
(3, 'Gian', 'img/gian.jpg', 'Gian is characterized as a strong, hot-tempered neighborhood bully, physically imposing, and known for borrowing his friends\' belongings, especially Suneo\'s and Nobita\'s. He is fiercely protective of his sister, surprisingly loyal, but deeply arrogant about his terrible singing and cooking, often forcing concerts or meals on others despite the awful results, though he has a good heart underneath his rough exterior.', '2026-06-04 14:14:13'),
(4, 'Shizuka', 'img/shizuka.jpg', 'Shizuka is characterized by her immense kindness, empathy, intelligence, and a love for bathing, serving as the calm, moral compass for her chaotic friends, especially Nobita. She is hardworking, determined to improve, and has a nurturing spirit, often dreaming of careers like nursing, while her patience balances the group\'s antics, though she can become stern when necessary.', '2026-06-04 14:14:13'),
(5, 'Suneo', 'img/suneo.jpg', 'Suneo Honekawa is a spoiled, rich, and arrogant kid known for his fox-like face, bird-shaped hair, and love for showing off material possessions like new toys and gadgets to make Nobita jealous, often teaming up with Gian to bully Nobita but also proving to be a talented artist/designer and knowledgeable in science, though he is self-conscious about his height and can be a bit of a coward in adventures, preferring comfort over trouble.', '2026-06-04 14:14:13'),
(6, 'Dorami', 'img/dorami.jpg', 'Dorami is Doraemon\'s younger sister, a responsible, kind, and intelligent robot cat from the 22nd century. She is generally more advanced and capable than her brother, often serving as a sensible and reliable counterpart to his more panicked nature.', '2026-06-04 14:14:13');

-- --------------------------------------------------------

--
-- Table structure for table `gadgets`
--

CREATE TABLE `gadgets` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `usage_note` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gadgets`
--

INSERT INTO `gadgets` (`id`, `name`, `image`, `description`, `usage_note`, `created_at`) VALUES
(1, 'Anywhere Door', 'img/Anywhere Door.webp', 'The Anywhere Door typically resembles a standard, pink, hinged door frame. To use it, a user simply states or thinks of their desired destination, opens the door, and steps through a resulting warp hole.', 'The Anywhere Door is a staple in the Doraemon series, primarily used for convenience, but also for plot-driving adventures.', '2026-06-04 14:14:14'),
(2, 'Take-Copter', 'img/take-copter.webp', 'The Take-copter is a small, yellow device that consists of horizontally spinning rotors connected by a thin shaft to a small, wide base with a suction cup. Users attach it to their heads (like a propeller beanie) to fly.', 'The Take-Copter is a ubiquitous gadget, appearing in almost every episode and movie for general transport. Its use often drives the plot or action sequences.', '2026-06-04 14:14:14'),
(3, 'Time Machine', 'img/time-machine.jpg', 'The Time Machine is a primary gadget in the Doraemon series, allowing travel through space and time via a space-time tunnel. It is essential to the premise, as it is the very device Doraemon uses to travel from the 22nd century to the present to help Nobita.', 'The Time Machine is fundamental to the entire premise of the series, as Doraemon uses it to travel from the 22nd century to the present to help Nobita.', '2026-06-04 14:14:14'),
(4, 'Four-Dimensional Pocket', 'img/4d-pocket.webp', 'The Four-Dimensional Pocket is Doraemon\'s signature gadget, a portal to an alternate dimension where he stores countless futuristic tools. It allows the user to access items of any size or mass with little concern for space occupation, and stored objects are generally preserved indefinitely.', 'The primary use of the pocket in nearly every episode is for Doraemon to retrieve secret tools (himitsu dogu) to help Nobita Nobi with his problems.', '2026-06-04 14:14:14'),
(5, 'Memory Bread', 'img/memory-bread.png', 'The Memory Bread (known as Anki Pan in the original Japanese) is one of Doraemon\'s most famous and sought-after futuristic gadgets. It allows a user to instantly memorize information by copying it onto a slice of the bread and eating it.', 'The Memory Bread typically appears in episodes where Nobita needs to cram for an exam at the last minute, leading to various comedic scenarios and moral lessons about responsibility and hard work.', '2026-06-04 14:14:14'),
(6, 'Small Light & Big Light', 'img/light.png', 'The Small Light and Big Light are a pair of recurring Doraemon gadgets, functioning as a shrink ray and growth ray respectively. They temporarily alter the mass and physical size of targets hit by their light beams.', 'Used in various episodes to shrink or enlarge objects and people for comedic and adventurous purposes.', '2026-06-04 14:14:14'),
(7, 'Time Cloth', 'img/time-cloth.png', 'The Time Cloth (or Time Furoshiki) is one of Doraemon\'s signature gadgets, capable of manipulating time on anything it covers to either restore it to a previous state or age it into the future.', 'The Time Cloth is a frequently used gadget, often involved in plots where Nobita or his friends misuse its power for personal gain, leading to comedic chaos.', '2026-06-04 14:14:14'),
(8, 'Dictator Switch', 'img/dictator-switch.png', 'The Dictator Switch is one of Doraemon\'s most infamous and powerful gadgets, a simple-looking black and red switch that can permanently erase anything from existence with a single press.', 'The gadget is featured in a well-known, dark episode titled \"The Dictator Switch\" (also translated as \"Nobita is a Dictator?!\"), which has been remade across different anime series.', '2026-06-04 14:14:14');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `portrait_img` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `landscape_img` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `trailer_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `portrait_img`, `landscape_img`, `description`, `trailer_url`, `is_featured`, `created_at`) VALUES
(1, 'Doraemon: Nobita\'s Dinosaur', 'img/movie-portrait.png', 'img/movieone-landscape.png', 'When Suneo does not show Nobita the fossil of a dinosaur claw, he takes up a challenge to find a dinosaur. He digs up a hillside and finds an egg, which later hatches and becomes a dinosaur.', 'https://www.imdb.com/video/vi1436728857/', 1, '2026-06-04 14:14:14'),
(2, 'Stand By Me Doraemon', 'img/movie-portrait2.jpg', 'img/movietwo-landscape.webp', 'A robotic cat named Doraemon from the 22nd century helps Nobita Nobi, a boy in the present, tackle life\'s various troubles.', 'https://www.imdb.com/video/vi3258827545/', 0, '2026-06-04 14:14:14'),
(3, 'Doraemon: Nobita\'s Treasure Island', 'img/movie-portrait3.jpg', 'img/moviethree-landscape.webp', 'Upon hearing about the story of Treasure Island, Nobita and his friends embark on an adventure to search for treasures, leading them to face pirates and a new island that emerges in the Pacific.', 'https://www.imdb.com/video/vi1436728857/', 0, '2026-06-04 14:14:14');

-- --------------------------------------------------------

--
-- Table structure for table `shows`
--

CREATE TABLE `shows` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_run` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `network` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `episode_count` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `episode_guide` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shows`
--

INSERT INTO `shows` (`id`, `title`, `image`, `original_run`, `network`, `episode_count`, `status`, `description`, `episode_guide`, `created_at`) VALUES
(1, 'Doraemon (1973 anime series)', 'img/doraemon-show1.jpg', 'April 1, 1973 – September 30, 1973', 'Nippon Television (NTV)', '26 episodes (produced as 52 segments)', 'Cancelled / Lost Media', 'This was the first anime adaptation of the manga by Fujiko F. Fujio.', 'The series was cancelled abruptly and later removed from syndication to preserve the reputation of the subsequent 1979 series. Episodes are largely considered lost media. Due to the series limited run and subsequent suppression, a widely available, detailed episode guide with plot summaries is not common. A list of episode titles and airdates can be found on resources like the Doraemon Wiki.', '2026-06-04 14:14:14'),
(2, 'Doraemon (1979 anime series)', 'img/doraemon-show2.jpg', 'April 2, 1979 – March 25, 2005', 'TV Asahi', 'Over 1,787 individual episodes and 30 specials (26-year run)', 'Completed', 'This is the most famous and longest-running adaptation, often referred to as the Oyama Edition after the voice actress who played Doraemon.', 'The vast number of episodes makes a full guide very extensive. The episodes covered thousands of stories from the original manga. Detailed episode lists for specific years can be found on resources like IMDb or the Doraemon Wiki.', '2026-06-04 14:14:14'),
(3, 'Doraemon (2005 anime series)', 'img/doraemon-show3.jpg', 'April 15, 2005 – present', 'TV Asahi', 'Over 892 episodes (comprising over 1,707 segments) as of late 2025', 'Ongoing', 'This current series is known as the Mizuta Edition and features a different animation style and voice cast.', 'Like the 1979 series, this adaptation has an extensive and ongoing episode list. Segment lists and airdates can be viewed via the Doraemon Wiki 2005 episode list.', '2026-06-04 14:14:14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(64) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `mname` varchar(50) DEFAULT '',
  `lname` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `characters`
--
ALTER TABLE `characters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gadgets`
--
ALTER TABLE `gadgets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shows`
--
ALTER TABLE `shows`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `characters`
--
ALTER TABLE `characters`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gadgets`
--
ALTER TABLE `gadgets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shows`
--
ALTER TABLE `shows`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
