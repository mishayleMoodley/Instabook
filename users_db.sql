-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 09:56 AM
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
-- Database: `users_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `posts_body` text NOT NULL,
  `posted_by` varchar(60) NOT NULL,
  `posted_to` varchar(60) NOT NULL,
  `date_added` datetime NOT NULL,
  `removed` varchar(3) NOT NULL,
  `post_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `posts_body`, `posted_by`, `posted_to`, `date_added`, `removed`, `post_id`) VALUES
(1, 'WOAHHH YOU LOOK COOL!!!!!', 'mishayle_moodley', 'spider_man', '2025-10-31 09:56:23', 'no', 7),
(2, 'Thank you so much !!!', 'mishayle_moodley', 'spider_man', '2025-10-31 09:56:31', 'no', 8);

-- --------------------------------------------------------

--
-- Table structure for table `friend_requests`
--

CREATE TABLE `friend_requests` (
  `id` int(11) NOT NULL,
  `user_to` varchar(50) NOT NULL,
  `user_from` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `friend_requests`
--

INSERT INTO `friend_requests` (`id`, `user_to`, `user_from`) VALUES
(2, 'spider_man', 'tony_stark');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `post_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `username`, `post_id`) VALUES
(1, 'mishayle_moodley', 7),
(2, 'mishayle_moodley', 8),
(4, 'mishayle_moodley', 6),
(5, 'spider_man', 9),
(6, 'spider_man', 10);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_to` varchar(50) NOT NULL,
  `user_from` varchar(50) NOT NULL,
  `body` text NOT NULL,
  `date` datetime NOT NULL,
  `opened` varchar(3) NOT NULL,
  `viewed` varchar(3) NOT NULL,
  `deleted` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_to`, `user_from`, `body`, `date`, `opened`, `viewed`, `deleted`) VALUES
(1, 'tony_stark', 'mishayle_moodley', 'Hey Tony', '2025-10-31 10:10:54', 'yes', 'no', 'no'),
(2, 'tony_stark', 'mishayle_moodley', 'Can i join you and become Iron Man junior\r\n', '2025-10-31 10:11:11', 'yes', 'no', 'no'),
(3, 'tony_stark', 'mishayle_moodley', 'i can be iron man 2', '2025-10-31 10:11:21', 'yes', 'no', 'no'),
(4, 'tony_stark', 'mishayle_moodley', 'i can also be your sidekick', '2025-10-31 10:11:41', 'yes', 'no', 'no'),
(5, 'tony_stark', 'mishayle_moodley', 'if you want', '2025-10-31 10:11:45', 'yes', 'no', 'no'),
(6, 'mishayle_moodley', 'tony_stark', 'bruh\r\n', '2025-10-31 10:12:04', 'yes', 'yes', 'no'),
(7, 'mishayle_moodley', 'tony_stark', 'nah', '2025-10-31 10:12:07', 'yes', 'yes', 'no'),
(8, 'mishayle_moodley', 'tony_stark', 'i work alone', '2025-10-31 10:12:11', 'yes', 'yes', 'no'),
(9, 'mishayle_moodley', 'tony_stark', 'i am too smart for you \r\n', '2025-10-31 10:12:20', 'yes', 'yes', 'no'),
(10, 'tony_stark', 'mishayle_moodley', 'WHAAAAAAAT', '2025-10-31 10:12:41', 'yes', 'no', 'no'),
(11, 'mishayle_moodley', 'tony_stark', 'IM KIDDING LMAO', '2025-10-31 10:13:01', 'yes', 'yes', 'no'),
(12, 'mishayle_moodley', 'tony_stark', 'you have to join the tony stark intern and go through that whole process', '2025-10-31 10:13:23', 'yes', 'yes', 'no'),
(13, 'mishayle_moodley', 'tony_stark', 'but you know what', '2025-10-31 10:13:40', 'yes', 'yes', 'no'),
(14, 'mishayle_moodley', 'tony_stark', 'you a smart kid', '2025-10-31 10:13:46', 'yes', 'yes', 'no'),
(15, 'mishayle_moodley', 'tony_stark', 'ill bump up your resume', '2025-10-31 10:13:55', 'yes', 'yes', 'no'),
(16, 'tony_stark', 'mishayle_moodley', 'WOAHH THANK YOU BROOOO', '2025-10-31 10:14:13', 'no', 'no', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_to` varchar(50) NOT NULL,
  `user_from` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(100) NOT NULL,
  `datetime` datetime NOT NULL,
  `opened` varchar(3) NOT NULL,
  `viewed` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_to`, `user_from`, `message`, `link`, `datetime`, `opened`, `viewed`) VALUES
(1, 'spider_man', 'mishayle_moodley', 'Mishayle Moodley liked your post', 'post.php?id=7', '2025-10-31 09:56:15', 'no', 'yes'),
(2, 'spider_man', 'mishayle_moodley', 'Mishayle Moodley commented on your post', 'post.php?id=7', '2025-10-31 09:56:23', 'no', 'yes'),
(3, 'spider_man', 'mishayle_moodley', 'Mishayle Moodley liked your post', 'post.php?id=8', '2025-10-31 09:56:25', 'no', 'yes'),
(4, 'spider_man', 'mishayle_moodley', 'Mishayle Moodley commented on your post', 'post.php?id=8', '2025-10-31 09:56:31', 'no', 'yes'),
(5, 'spider_man', 'mishayle_moodley', 'Mishayle Moodley posted on your profile', 'post.php?id=10', '2025-10-31 10:00:00', 'no', 'yes'),
(6, 'spider_man', 'mishayle_moodley', 'Mishayle Moodley liked your post', 'post.php?id=6', '2025-10-31 10:07:53', 'no', 'yes'),
(7, 'mishayle_moodley', 'spider_man', 'Spider Man liked your post', 'post.php?id=9', '2025-10-31 10:08:15', 'no', 'yes'),
(8, 'mishayle_moodley', 'spider_man', 'Spider Man liked your post', 'post.php?id=10', '2025-10-31 10:08:16', 'no', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `body` text NOT NULL,
  `added_by` varchar(60) NOT NULL,
  `user_to` varchar(60) NOT NULL,
  `date_added` datetime NOT NULL,
  `user_closed` varchar(3) NOT NULL,
  `deleted` varchar(3) NOT NULL,
  `likes` int(11) NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `body`, `added_by`, `user_to`, `date_added`, `user_closed`, `deleted`, `likes`, `image`) VALUES
(1, 'HI!', 'mishayle_moodley', 'none', '2025-10-31 09:37:54', 'no', 'no', 0, ''),
(2, 'This is the first time im using Instabook !!', 'mishayle_moodley', 'none', '2025-10-31 09:38:08', 'no', 'no', 0, ''),
(5, 'I like this pic ALOT ', 'mishayle_moodley', 'none', '2025-10-31 09:48:49', 'no', 'no', 0, 'assets/images/posts/690469e1a70aegalaxy.jpg'),
(6, 'Hey guys\r\n\r\nThis is your Friendly Neighborhood Spiderman!!!!', 'spider_man', 'none', '2025-10-31 09:50:44', 'no', 'no', 1, ''),
(7, 'Heres a pic of me incase you dont know', 'spider_man', 'none', '2025-10-31 09:50:58', 'no', 'no', 1, 'assets/images/posts/69046a6254b0espiderman.jpg'),
(8, 'i love saving the city\r\n', 'spider_man', 'none', '2025-10-31 09:55:01', 'no', 'no', 1, ''),
(9, 'hey guys, how yah doing ???', 'mishayle_moodley', 'none', '2025-10-31 09:56:52', 'no', 'no', 1, ''),
(10, 'Hey Spiderman, you\'re so cool !!', 'mishayle_moodley', 'spider_man', '2025-10-31 10:00:00', 'no', 'no', 1, ''),
(11, 'Sup guys', 'tony_stark', 'none', '2025-10-31 10:02:44', 'no', 'no', 0, ''),
(12, 'Did yall know im also iron man', 'tony_stark', 'none', '2025-10-31 10:02:57', 'no', 'yes', 0, ''),
(13, 'heres a picture for proof', 'tony_stark', 'none', '2025-10-31 10:03:22', 'no', 'yes', 0, 'assets/images/posts/69046d4ac16e5ironman.jpg'),
(14, 'i am the real iron man ', 'tony_stark', 'none', '2025-10-31 10:05:56', 'no', 'no', 0, ''),
(15, 'I love superheros!!', 'mishayle_moodley', 'none', '2025-10-31 10:10:34', 'no', 'no', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(25) NOT NULL,
  `last_name` varchar(25) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `signup_date` date NOT NULL,
  `profile_pic` varchar(255) NOT NULL,
  `num_posts` int(11) NOT NULL,
  `num_likes` int(11) NOT NULL,
  `user_closed` varchar(3) NOT NULL,
  `friend_array` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `email`, `password`, `signup_date`, `profile_pic`, `num_posts`, `num_likes`, `user_closed`, `friend_array`) VALUES
(1, 'Mishayle', 'Moodley', 'mishayle_moodley', 'Mishayle@gmail.com', '$2y$10$ahVEGiNOkwXJ0ezhV4POpOm7X1LRteOyD.IvWJpvf.3/cWqz91XMq', '2025-10-31', 'uploads/1761897567_leviAckerman.jpeg', 8, 2, 'no', ',spider_man,tony_stark,'),
(2, 'Spider', 'Man', 'spider_man', 'Spiderman@gmail.com', '$2y$10$oJ5VL2UcjJif3uNv8K5/VuBonPZXLxr91PrVtRejNDztXmdKh9CSe', '2025-10-31', 'uploads/1761897122_spiderman1.jpg', 3, 3, 'no', ',mishayle_moodley,'),
(3, 'Tony', 'Stark', 'tony_stark', 'Tony@gmail.com', '$2y$10$DEkXec6gKLogZZa6JRGCHu1iCKCjoKHA1XBCcX4AXK/XR2wTvOr0i', '2025-10-31', 'uploads/1761897784_ironmanPFP.jpg', 4, 0, 'no', ',mishayle_moodley,');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `friend_requests`
--
ALTER TABLE `friend_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `friend_requests`
--
ALTER TABLE `friend_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
