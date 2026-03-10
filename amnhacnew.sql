-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th6 06, 2025 lúc 04:25 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `amnhacnew`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `albums`
--

CREATE TABLE `albums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `singer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `composer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `albums`
--

INSERT INTO `albums` (`id`, `title`, `singer_id`, `composer_id`, `created_at`, `updated_at`) VALUES
(2, 'Hot 9x', 1, NULL, '2025-06-03 17:11:18', '2025-06-03 17:11:18'),
(3, 'Hot 2023', NULL, 1, '2025-06-03 17:24:29', '2025-06-03 17:24:29'),
(4, 'Hot 2025', 2, NULL, '2025-06-04 14:13:52', '2025-06-04 14:13:52'),
(5, 'Được yêu thích nhất', 3, NULL, '2025-06-04 14:19:40', '2025-06-04 14:19:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `news_type` varchar(255) DEFAULT NULL COMMENT 'Loại tin: trong-nuoc, quoc-te',
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `articles`
--

INSERT INTO `articles` (`id`, `title`, `thumbnail`, `content`, `image`, `category`, `news_type`, `user_id`, `created_at`, `updated_at`, `views`) VALUES
(2, 'Khởi động cuộc thi Tiếng hát Việt toàn cầu 2025', NULL, '<h2 class=\"sapo\" data-field=\"sapo\" style=\"margin: 20px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; font-weight: bold; line-height: 25px; color: rgb(86, 86, 86);\">VTV.vn - Ban tổ chức cuộc thi \"Tiếng hát Việt toàn cầu 2025\" (Global Vietnamese Singing 2025) đã thông báo khởi động mùa mới cho cuộc thi.</h2><h2 class=\"sapo\" data-field=\"sapo\" style=\"margin: 20px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; font-weight: bold; line-height: 25px; color: rgb(86, 86, 86);\"><a title=\"Cuộc thi Tiếng hát Việt toàn cầu khởi động, không giới hạn thí sinh chuyên nghiệp hay nghiệp dư\" href=\"https://vtv.vn/van-hoa-giai-tri/cuoc-thi-tieng-hat-viet-toan-cau-khoi-dong-khong-gioi-han-thi-sinh-chuyen-nghiep-hay-nghiep-du-20231011151705352.htm\" data-nocheck=\"1\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: Arial; font-size: 14px; font-weight: 600; outline: none; color: rgb(0, 67, 131); background-color: rgb(255, 255, 255);\">Cuộc thi Tiếng hát Việt toàn cầu khởi động, không giới hạn thí sinh chuyên nghiệp hay nghiệp dư</a></h2><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">\"Tiếng hát Việt toàn cầu\" là cuộc thi tìm kiếm những giọng hát hay dành cho người Việt trên toàn thế giới, được tổ chức lần đầu tiên vào năm 2023 với mục tiêu tìm kiếm tài năng ca nhạc, đồng thời tôn vinh những giá trị mang đậm bản sắc văn hóa Việt Nam, giữ gìn và bảo tồn bản sắc người Việt, gắn kết yêu thương, hướng về nguồn cội.</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Cuộc thi dành cho mọi đối tượng là công dân nước Việt Nam từ 16 đến 60 tuổi, không giới hạn chuyên nghiệp hay nghiệp dư, bất cứ ai có tài năng ca hát và đam mê nghề hát là có thể tham gia.</p><p style=\"text-align: center; margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px;\"><img src=\"https://cdn-images.vtv.vn/thumb_w/1200/66349b6076cb4dee98746cf1/2025/05/31/le-cong-bo-hop-tac-62332842032370646136471.jpg\" style=\"width: 598.4px;\"></p><p style=\"text-align: center; margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px;\"><span style=\"color: rgb(102, 102, 102); font-family: Arial; font-size: 12px; background-color: rgb(250, 250, 250);\">Ban tổ chức thông tin về cuộc thi. Ảnh: BTC</span></p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Điểm mới của cuộc thi năm nay là không khai thác thí sinh từ châu Âu như 2 mùa trước mà tập trung hoàn toàn ở Việt Nam. Theo đó, những thí sinh đoạt giải thưởng có cơ hội được cọ xát thực tế thông qua những chuyến lưu diễn châu Âu, biểu diễn cho kiều bào nước ngoài để phát huy được năng lực của mình.</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Chia sẻ về điều này, ông Henry Nguyễn – Trưởng Ban Tổ chức – cho biết: \"Việc tập trung tổ chức tại Việt Nam năm nay là bước đi chiến lược để phát triển cuộc thi theo chiều sâu, tạo sự lan tỏa mạnh mẽ hơn trong nước, đồng thời làm nền tảng để mở rộng quy mô ra toàn cầu trong mùa tiếp theo. Thực tế, dù thí sinh năm nay chủ yếu đến từ Việt Nam, nhưng tinh thần toàn cầu vẫn được giữ nguyên, từ sự tham gia của ban giám khảo, cộng đồng kiều bào theo dõi. \"Toàn cầu\" không chỉ nằm ở địa lý, mà còn ở tư duy kết nối\".</p><p style=\"text-align: center; margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 1;\"><img src=\"https://cdn-images.vtv.vn/thumb_w/1200/66349b6076cb4dee98746cf1/2025/05/31/ky-ket-nhat-giang-va-henry-nguyen-23227160936349581928139.jpg\" style=\"width: 598.4px;\"></p><p style=\"text-align: center; margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 1;\"><span style=\"color: rgb(102, 102, 102); font-family: Arial; font-size: 12px; background-color: rgb(250, 250, 250);\">Ký kết hợp tác giữa Công ty TNHH Truyền thông và Giải trí Unicorn Toàn Cầu và Công ty Công nghệ và Truyền thông đa phương tiện 5G (5G NetWork). Ảnh: BTC</span></p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Ở mùa thứ ba này, cuộc thi \"Tiếng hát Việt toàn cầu\" có sự hợp tác với Công ty Công nghệ và Truyền thông đa phương tiện 5G (5G NetWork). \"Với sự hợp tác này, cuộc thi sẽ áp dụng nhiều nền tảng mới như livestream tương tác, sản xuất video hậu trường, nhật ký thí sinh… để tiếp cận khán giả trẻ trên các nền tảng Facebook Reel, TikTok… Mục tiêu của chúng tôi là tạo ra một sân chơi hiện đại, công bằng và dễ tiếp cận với công chúng\", Trưởng ban tổ chức chia sẻ.</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">\"Tiếng hát Việt toàn cầu 2025\" quy tụ dàn giám khảo nổi tiếng và giàu kinh nghiệm như nhạc sĩ Lưu Thiên Hương, danh ca Ý Lan, ca sĩ Mạnh Đình, \"Nữ hoàng rock\" Ngọc Ánh, ca sĩ Sỹ Luân, ca sĩ Giang Hồng Ngọc, nghệ sĩ tỳ bà Vũ Diệu Thảo…</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Ban huấn luyện cuộc thi gồm các ca sĩ Sỹ Luân, Giang Hồng Ngọc, Ngọc Ánh, Mạnh Đình, Mai Lan; nhạc sĩ Dương Trường Giang và ông Henry Nguyễn.</p><p style=\"text-align: center; margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px;\"><img src=\"https://cdn-images.vtv.vn/thumb_w/1200/66349b6076cb4dee98746cf1/2025/05/31/vu-dieu-thao-66139475006948056538234.jpg\" style=\"width: 598.4px;\"></p><p style=\"text-align: center; margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px;\"><span style=\"color: rgb(102, 102, 102); font-family: Arial; font-size: 12px; background-color: rgb(250, 250, 250);\">Nghệ sĩ tỳ bà Vũ Diệu Thảo, thành viên Ban giám khảo chia sẻ. Ảnh: BTC</span></p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Theo Ban tổ chức, cuộc thi \"Tiếng hát Việt toàn cầu 2025\" gồm 4 vòng: Sơ khảo, bán kết, chung kết và chung kết xếp hạng. Từ 80 thí sinh xuất sắc sau vòng sơ khảo và bán kết, 40 thí sinh sẽ tham gia vòng chung kết tại Hà Nội và thành phố Hồ Chí Minh.</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Đêm chung kết xếp hạng với 20 giọng ca xuất sắc tranh tài dự kiến tổ chức vào ngày 18/10 tại Cung Văn hóa lao động hữu nghị Việt - Xô (Hà Nội).</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\">Cuộc thi sẽ trao 1 giải Quán quân và 2 giải Á quân cho mỗi thể loại: Trữ tình (nhạc xưa, bolero…), dân gian - nhạc đỏ, nhạc nhẹ (pop, rock, R&amp;B…). Ngoài ra, còn có các giải thưởng khác như: Giải thí sinh được yêu thích nhất, Giải thí sinh triển vọng, Giải Ban giám khảo bình chọn, Giải thí sinh biểu diễn ấn tượng, Giải tôn vinh bản sắc dân tộc…</p><div id=\"admzonelfu0vpwi\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; outline: 0px; color: rgb(51, 51, 51); text-align: justify;\"><div id=\"zone-lfu0vpwi\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"share-lfu0vpwy\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"placement-lfwdz1zn\" revenue=\"cpm\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"banner-lfu0vpwi-lfwdz1zz\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px; min-height: 0px; min-width: 0px;\"><div id=\"slot-1-lfu0vpwi-lfwdz1zz\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"ssppagebid_14433\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"sspbid_2030404\" data-ssp=\"sspbid_2030404\" class=\"banner0\" data-admssprqid=\"01168h1or2ps000\" data-location=\"31\" data-width=\"undefined\" data-height=\"undefined\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px; width: 0px; height: 0px;\"><iframe id=\"ads-place-2030404\" scrolling=\"no\" width=\"0\" height=\"0\" style=\"margin: 0px; padding: 0px; list-style: none; max-width: 100%; display: block;\"></iframe></div></div></div></div></div></div></div></div><p style=\"margin: 21px 0px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; color: rgb(86, 86, 86); line-height: 26px; text-align: justify;\"><b style=\"margin: 0px; padding: 0px; list-style: none; border: none; font-weight: bold;\">* Mời quý độc giả theo dõi các chương trình đã phát sóng của Đài Truyền hình Việt Nam trên&nbsp;<a href=\"https://vtv.vn/truyen-hinh-truc-tuyen.htm\" target=\"_blank\" title=\"TV Online!\" rel=\"nofollow\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: &quot;Times New Roman&quot;; font-weight: bold; outline: none; color: rgb(26, 76, 144);\">TV Online</a>&nbsp;và&nbsp;<a class=\"link-inline-content\" data-cke-saved-href=\"http://vtvgo.vn\" href=\"http://vtvgo.vn/\" rel=\"nofollow\" target=\"_blank\" title=\"VTV Go\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: &quot;Times New Roman&quot;; font-weight: bold; outline: none; color: rgb(26, 76, 144);\">VTVGo</a>!</b></p>', 'https://cdn-images.vtv.vn/thumb_w/1200/66349b6076cb4dee98746cf1/2025/05/31/le-cong-bo-hop-tac-62332842032370646136471.jpg', NULL, NULL, 1, '2025-06-01 05:01:39', '2025-06-05 16:17:24', 29),
(3, 'EXID tái ngộ fan Việt', NULL, '<p class=\"description\" style=\"margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-rendering: optimizelegibility; font-size: 18px; line-height: 28.8px; color: rgb(34, 34, 34); font-family: arial; background-color: rgb(252, 250, 246);\"><span class=\"location-stamp\" style=\"margin: 0px 15px 0px 0px; padding: 0px; text-rendering: optimizelegibility; font-size: 16px; text-transform: uppercase; letter-spacing: -0.5px; position: relative; color: rgb(117, 117, 117) !important;\">TP HCM</span>Nhóm nhạc Hàn Quốc EXID đội nón lá hát \"See tình\", diễn loạt hit theo phong cách sôi động cùng 3.000 fan.</p><article class=\"fck_detail \" lg-uid=\"lg0\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; width: 680px; float: left; position: relative; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 18px; line-height: 28.8px; font-family: arial; color: rgb(34, 34, 34); background-color: rgb(252, 250, 246);\"><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">Tối 31/5, nhóm tổ chức&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">EXID Fancon In Vietnam&nbsp;</em>tại Nhà thi đấu Tân Bình, đánh dấu sự trở lại sau ba năm vắng bóng, kể từ album<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">&nbsp;X.&nbsp;</em>Sau lần đến Việt Nam vào năm 2018, nhóm mới tái ngộ khán giả.</p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">Khi năm cô gái xuất hiện trên sân khấu, người xem hò reo, tạo bầu không khí sôi động. \"Chúng tôi đã chờ đợi ngày này từ lâu để gặp lại các bạn. Hôm nay, chúng ta hãy thật vui cùng nhau nhé\", đại diện nhóm nói.</p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">EXID khiến sân khấu bùng nổ khi thể hiện&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">Up and Down, Ah Yeah, L.I.E</em>,&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">DDD.&nbsp;</em>Khi&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">Fire</em>&nbsp;- bài hát chủ đề album<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">&nbsp;X&nbsp;</em>- phát hành hồi kỷ niệm 10 năm ca hát của nhóm vang lên, khán giả hòa nhịp với lightstick trên tay. Đã qua thời đỉnh cao nhưng các thành viên vẫn sung sức, hát kết hợp vũ đạo ăn ý. Solji, Hyerin giữ phong độ về giọng hát nội lực, còn LE, Hani ghi điểm với những màn rap, riêng em út Jeonghwa tạo ấn tượng qua vũ đạo gợi cảm.</p><p class=\"Normal\" style=\"text-align: center; margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\"><iframe frameborder=\"0\" src=\"//www.youtube.com/embed/fGChy0DGt_A\" width=\"640\" height=\"360\" class=\"note-video-clip\"></iframe></p><p class=\"Normal\" style=\"text-align: center; margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\"><span style=\"text-align: start;\"><br></span></p><div class=\"header-content width_common\" style=\"margin: 0px 0px 10px; padding: 0px; text-rendering: optimizelegibility; width: 680px; float: left; font-size: 15px;\"><ul class=\"breadcrumb\" data-campaign=\"Header\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; text-rendering: optimizelegibility; float: left;\"><li style=\"margin: 0px 25px 0px 0px; padding: 0px; text-rendering: optimizelegibility; list-style-type: none; position: relative; display: inline-block; line-height: 16px; font-size: 14px; color: rgb(7, 109, 182);\"><a data-medium=\"Menu-GiaiTri\" href=\"https://vnexpress.net/giai-tri\" title=\"Giải trí\" data-itm-source=\"#vn_source=Detail-GiaiTri_Nhac_LangNhac-4893066&amp;vn_campaign=Header&amp;vn_medium=Menu-GiaiTri&amp;vn_term=Desktop\" data-itm-added=\"1\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; color: inherit; text-decoration: none; display: inline-block;\">Giải trí</a></li><li style=\"margin: 0px 25px 0px 0px; padding: 0px; text-rendering: optimizelegibility; list-style-type: none; position: relative; display: inline-block; line-height: 16px; font-size: 14px; color: rgb(117, 117, 117);\"><a data-medium=\"Menu-Nhac\" href=\"https://vnexpress.net/giai-tri/nhac\" title=\"Nhạc\" data-itm-source=\"#vn_source=Detail-GiaiTri_Nhac_LangNhac-4893066&amp;vn_campaign=Header&amp;vn_medium=Menu-Nhac&amp;vn_term=Desktop\" data-itm-added=\"1\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; color: inherit; text-decoration: none; display: inline-block;\">Nhạc</a></li><li style=\"margin: 0px 25px 0px 0px; padding: 0px; text-rendering: optimizelegibility; list-style-type: none; position: relative; display: inline-block; line-height: 16px; font-size: 14px; color: rgb(117, 117, 117);\"><a data-medium=\"Menu-LangNhac\" href=\"https://vnexpress.net/giai-tri/nhac/lang-nhac\" title=\"Làng nhạc\" data-itm-source=\"#vn_source=Detail-GiaiTri_Nhac_LangNhac-4893066&amp;vn_campaign=Header&amp;vn_medium=Menu-LangNhac&amp;vn_term=Desktop\" data-itm-added=\"1\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; color: inherit; text-decoration: none; display: inline-block;\">Làng nhạc</a></li><span id=\"parentCateDetail\" data-cate=\"1002737\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\"></span><span id=\"site-sub-id\" data-cate=\"1002737\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\"></span></ul><span class=\"date\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; float: right; color: rgb(117, 117, 117); font-size: 14px;\">Chủ nhật, 1/6/2025, 12:21 (GMT+7)</span></div><div class=\"list_diendan\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; font-size: 15px;\"></div><h1 class=\"title-detail\" style=\"letter-spacing: normal; text-align: start; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-rendering: optimizelegibility; line-height: 48px; font-size: 32px; font-feature-settings: &quot;pnum&quot;, &quot;lnum&quot;; font-family: Merriweather, serif; color: rgb(34, 34, 34);\">EXID tái ngộ fan Việt</h1><p class=\"description\" style=\"margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-rendering: optimizelegibility; line-height: 28.8px;\"><span class=\"location-stamp\" style=\"margin: 0px 15px 0px 0px; padding: 0px; text-rendering: optimizelegibility; font-size: 16px; text-transform: uppercase; letter-spacing: -0.5px; position: relative; color: rgb(117, 117, 117) !important;\">TP HCM</span>Nhóm nhạc Hàn Quốc EXID đội nón lá hát \"See tình\", diễn loạt hit theo phong cách sôi động cùng 3.000 fan.</p><article class=\"fck_detail \" lg-uid=\"lg0\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; line-height: 28.8px; margin: 0px; padding: 0px; text-rendering: optimizelegibility; width: 680px; float: left; position: relative;\"><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">Tối 31/5, nhóm tổ chức&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">EXID Fancon In Vietnam&nbsp;</em>tại Nhà thi đấu Tân Bình, đánh dấu sự trở lại sau ba năm vắng bóng, kể từ album<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">&nbsp;X.&nbsp;</em>Sau lần đến Việt Nam vào năm 2018, nhóm mới tái ngộ khán giả.</p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">Khi năm cô gái xuất hiện trên sân khấu, người xem hò reo, tạo bầu không khí sôi động. \"Chúng tôi đã chờ đợi ngày này từ lâu để gặp lại các bạn. Hôm nay, chúng ta hãy thật vui cùng nhau nhé\", đại diện nhóm nói.</p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">EXID khiến sân khấu bùng nổ khi thể hiện&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">Up and Down, Ah Yeah, L.I.E</em>,&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">DDD.&nbsp;</em>Khi&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">Fire</em>&nbsp;- bài hát chủ đề album<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">&nbsp;X&nbsp;</em>- phát hành hồi kỷ niệm 10 năm ca hát của nhóm vang lên, khán giả hòa nhịp với lightstick trên tay. Đã qua thời đỉnh cao nhưng các thành viên vẫn sung sức, hát kết hợp vũ đạo ăn ý. Solji, Hyerin giữ phong độ về giọng hát nội lực, còn LE, Hani ghi điểm với những màn rap, riêng em út Jeonghwa tạo ấn tượng qua vũ đạo gợi cảm.</p><div style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; text-align: center;\"><figure class=\"item_slide_show clearfix\" style=\"margin-right: auto; margin-bottom: 20px; margin-left: auto; padding: 0px; text-rendering: optimizelegibility; max-width: 100%; clear: both; position: relative;\"><div id=\"video_parent_421035\" class=\"box_embed_video_parent embed_video_new start_sticky\" data-vcate=\"1003834\" data-vscate=\"1003007\" data-vscaten=\"Giải trí\" data-vid=\"421035\" data-ratio=\"1\" data-articleoriginal=\"4893066\" data-ads=\"1\" data-license=\"0\" data-duration=\"75\" data-brandsafe=\"0\" data-type=\"0\" data-play=\"1\" data-frame=\"\" data-aot=\"\" data-videoclassify=\"None\" data-initdom=\"1\" data-view=\"inview\" data-auto=\"1\" data-status=\"play\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility; position: relative; overflow: hidden; clear: both;\"><div id=\"embed_video_421035\" class=\"box_embed_video\" style=\"margin: 0px; padding: 0px 0px 382.5px; text-rendering: optimizelegibility; height: 0px; width: 680px; position: relative; background: rgb(225, 225, 225);\"><span style=\"background-color: rgb(252, 250, 246); text-align: start;\">Điểm nhấn của show là khi nhóm đội nón lá cover&nbsp;</span><em style=\"background-color: rgb(252, 250, 246); margin: 0px; padding: 0px; text-rendering: optimizelegibility; text-align: start;\">See tình&nbsp;</em><span style=\"background-color: rgb(252, 250, 246); text-align: start;\">của&nbsp;</span><a href=\"https://vnexpress.net/chu-de/hoang-thuy-linh-1030\" rel=\"dofollow\" data-itm-source=\"#vn_source=Detail-GiaiTri_Nhac_LangNhac-4893066&amp;vn_campaign=Box-InternalLink&amp;vn_medium=Link-HoangThuyLinh&amp;vn_term=Desktop&amp;vn_thumb=0\" data-itm-added=\"1\" style=\"font-family: arial; font-weight: 400; margin: 0px; padding: 0px 0px 1px; text-rendering: optimizelegibility; color: rgb(7, 109, 182); text-decoration: none; position: relative; text-underline-position: under; border-bottom-width: 1px; border-bottom-style: solid; text-align: start; background-color: rgb(252, 250, 246);\">Hoàng Thùy Linh</a><span style=\"background-color: rgb(252, 250, 246); text-align: start;\">. Phát âm tiếng Việt chưa tròn vành rõ chữ nhưng vẻ nhí nhảnh của các cô gái vẫn khiến fan đứng ngồi không yên. Ca khúc từng&nbsp;</span><a href=\"https://vnexpress.net/see-tinh-cua-hoang-thuy-linh-gay-sot-o-han-trung-4565957.html\" rel=\"dofollow\" data-itm-source=\"#vn_source=Detail-GiaiTri_Nhac_LangNhac-4893066&amp;vn_campaign=Box-InternalLink&amp;vn_medium=Link-GaySot&amp;vn_term=Desktop&amp;vn_thumb=0\" data-itm-added=\"1\" style=\"font-family: arial; font-weight: 400; margin: 0px; padding: 0px 0px 1px; text-rendering: optimizelegibility; color: rgb(7, 109, 182); text-decoration: none; position: relative; text-underline-position: under; border-bottom-width: 1px; border-bottom-style: solid; text-align: start; background-color: rgb(252, 250, 246);\">gây sốt</a><span style=\"background-color: rgb(252, 250, 246); text-align: start;\">&nbsp;ở Hàn Quốc, được nhiều sao như&nbsp;</span><a href=\"https://vnexpress.net/blackpink-noi-tieng-viet-doi-non-la-nhay-see-tinh-4632632.html\" rel=\"dofollow\" data-itm-source=\"#vn_source=Detail-GiaiTri_Nhac_LangNhac-4893066&amp;vn_campaign=Box-InternalLink&amp;vn_medium=Link-Blackpink&amp;vn_term=Desktop&amp;vn_thumb=0\" data-itm-added=\"1\" style=\"font-family: arial; font-weight: 400; margin: 0px; padding: 0px 0px 1px; text-rendering: optimizelegibility; color: rgb(7, 109, 182); text-decoration: none; position: relative; text-underline-position: under; border-bottom-width: 1px; border-bottom-style: solid; text-align: start; background-color: rgb(252, 250, 246);\">Blackpink</a><span style=\"background-color: rgb(252, 250, 246); text-align: start;\">,&nbsp;</span><a href=\"https://vnexpress.net/thanh-vien-exo-hat-see-tinh-4798195.html\" rel=\"dofollow\" data-itm-source=\"#vn_source=Detail-GiaiTri_Nhac_LangNhac-4893066&amp;vn_campaign=Box-InternalLink&amp;vn_medium=Link-Chanyeol&amp;vn_term=Desktop&amp;vn_thumb=0\" data-itm-added=\"1\" style=\"font-family: arial; font-weight: 400; margin: 0px; padding: 0px 0px 1px; text-rendering: optimizelegibility; color: rgb(7, 109, 182); text-decoration: none; position: relative; text-underline-position: under; border-bottom-width: 1px; border-bottom-style: solid; text-align: start; background-color: rgb(252, 250, 246);\">Chanyeol</a><span style=\"background-color: rgb(252, 250, 246); text-align: start;\">&nbsp;(thành viên nhóm EXO) chọn trình diễn khi lưu diễn.</span><div class=\"bg_overlay_small_unpin\" style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\"></div></div></div></figure></div></article><p class=\"Normal\" style=\"text-align: center; margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\"><iframe frameborder=\"0\" src=\"//www.youtube.com/embed/sfWRS0Vhdwo\" width=\"640\" height=\"360\" class=\"note-video-clip\"></iframe><span style=\"text-align: start;\"><br></span></p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">EXID nói từng đi qua nhiều quốc gia nhưng khi đến Việt Nam, họ luôn cảm nhận không khí rất riêng: gần gũi và nồng nhiệt. \"Mỗi lần chúng tôi hát, các Leggo hát theo không sót chữ nào. Các dịp sinh nhật nhóm, fan Việt cũng luôn tạo bất ngờ\", một thành viên nói. Legi là tên fandom của EXID.</p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">Xen kẽ giữa tiết mục trình diễn là phần trò chơi kết nối fan. Qua phần dẫn dắt của MC Nicky, các ca sĩ lần lượt giới thiệu biệt danh tiếng Việt. EXID còn khiến khán giả bật cười khi nói các câu nói trên mạng, hot với giới trẻ Việt như: \"Cơm nước gì chưa người đẹp?\", \"Ê nha\".</p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">Bên cạnh phút giây sôi động, EXID dành khoảng lặng để trò chuyện, nhìn lại chặng đường xây dựng, phát triển sự nghiệp. Xem video ghi lại khoảnh khắc đáng nhớ của nhóm do fan chuẩn bị, đi kèm là lời nhắn, EXID xúc động. Kế tiếp, fan đồng loạt hòa ca&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">Summer, Fall, Winter, Spring</em>, đồng thời chuẩn bị chiếc bánh kem để tặng thần tượng. Trước tình huống, EXID rơi nước mắt, cúi đầu nói lời cảm ơn.</p><p class=\"Normal\" style=\"margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">\"Nhờ các bạn, EXID mới được đứng tại đây và tiếp tục sự nghiệp. Các bạn từng nói rằng chúng tôi giúp các bạn sống vui vẻ và ý nghĩa. Và nhóm cũng vậy, mãi yêu các bạn\", Hani nói.</p><p class=\"Normal\" style=\"text-align: center; margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\"><img src=\"https://i1-giaitri.vnecdn.net/2025/06/01/EXID-1-1748750941-7879-1748754088.jpg?w=1020&amp;h=0&amp;q=100&amp;dpr=1&amp;fit=crop&amp;s=41rjmv2W6Ddcbak2agSUwg\" style=\"width: 598.4px;\"></p><p class=\"Normal\" style=\"text-align: left; margin-right: 0px; margin-bottom: 1em; margin-left: 0px; padding: 0px; text-rendering: optimizespeed; line-height: 28.8px;\">EXID thành lập năm 2012, trải qua quãng thời gian chật vật với nghề trước khi nổi tiếng. Họ được khán giả chú ý sau phát hành đĩa đơn&nbsp;<em style=\"margin: 0px; padding: 0px; text-rendering: optimizelegibility;\">Up &amp; Down</em>&nbsp;năm 2014. Nhóm theo đuổi phong cách quyến rũ khi kết hợp nhạc pop, dance và hip hop. Sau quá trình thay đổi thành viên, hiện nhóm duy trì đội hình năm người gồm Solji, LE, Hani, Hyerin và Jeonghwa.</p></article>', 'https://i1-giaitri.vnecdn.net/2025/06/01/EXID-1-1748750941-7879-1748754088.jpg?w=1020&h=0&q=100&dpr=1&fit=crop&s=41rjmv2W6Ddcbak2agSUwg', 'tin-tuc', 'trong-nuoc', 1, '2025-06-02 03:11:40', '2025-06-05 17:02:57', 22),
(4, 'Người hâm mộ háo hức với đêm concert đầu tiên của Soobin', NULL, '<h2 class=\"sapo\" data-field=\"sapo\" style=\"margin: 20px 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; font-weight: bold; line-height: 25px; color: rgb(86, 86, 86);\">VTV.vn - Soobin Live Concert: All Rounder là dự án tâm huyết được ca sĩ Soobin đầu tư lớn về cả quy mô và chất lượng.</h2><div class=\"tinlienquan clearfix\" style=\"margin: 0px 0px 30px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; outline: 0px; zoom: 1; clear: both; color: rgb(51, 51, 51);\"><ul style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; list-style: none; border: none;\"><li style=\"margin: 0px; padding: 0px; list-style: none; border: none; display: block; line-height: 14px;\"><i class=\"icon_li\" style=\"margin: 5px 10px 0px 0px; padding: 0px; list-style: none; border: none; background: rgb(181, 181, 181); width: 5px; height: 5px; float: left; border-radius: 10px;\"></i><a title=\"Nhiều chương trình biểu diễn tạm hoãn trong thời gian Quốc tang nguyên Chủ tịch nước Trần Đức Lương\" href=\"https://vtv.vn/van-hoa-giai-tri/nhieu-chuong-trinh-bieu-dien-tam-hoan-trong-thoi-gian-quoc-tang-nguyen-chu-tich-nuoc-tran-duc-luong-20250522193427495.htm\" data-nocheck=\"1\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: Arial; font-size: 14px; font-weight: 600; outline: none; color: rgb(0, 67, 131);\">Nhiều chương trình biểu diễn tạm hoãn trong thời gian Quốc tang nguyên Chủ tịch nước Trần Đức Lương</a></li><li style=\"margin: 10px 0px 0px; padding: 0px; list-style: none; border: none; display: block; line-height: 14px;\"><i class=\"icon_li\" style=\"margin: 5px 10px 0px 0px; padding: 0px; list-style: none; border: none; background: rgb(181, 181, 181); width: 5px; height: 5px; float: left; border-radius: 10px;\"></i><a title=\"Tùng Dương, Soobin Hoàng Sơn cùng dàn nghệ sĩ đình đám góp mặt trong &quot;Hải Phòng - 70 năm niềm tin và khát vọng vươn mình&quot;\" href=\"https://vtv.vn/van-hoa-giai-tri/tung-duong-soobin-hoang-son-cung-dan-nghe-si-dinh-dam-gop-mat-trong-hai-phong-70-nam-niem-tin-va-khat-vong-vuon-minh-20250509103351227.htm\" data-nocheck=\"1\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: Arial; font-size: 14px; font-weight: 600; outline: none; color: rgb(0, 67, 131);\">Tùng Dương, Soobin Hoàng Sơn cùng dàn nghệ sĩ đình đám góp mặt trong \"Hải Phòng - 70 năm niềm tin và khát vọng vươn mình\"</a></li><li style=\"margin: 10px 0px 0px; padding: 0px; list-style: none; border: none; display: block; line-height: 14px;\"><i class=\"icon_li\" style=\"margin: 5px 10px 0px 0px; padding: 0px; list-style: none; border: none; background: rgb(181, 181, 181); width: 5px; height: 5px; float: left; border-radius: 10px;\"></i><a title=\"NSND Tự Long, Hồng Sơn, Soobin, Hà Lê mang “Niềm tin chiến thắng” đến Mùa xuân thống nhất\" href=\"https://vtv.vn/van-hoa-giai-tri/nsnd-tu-long-hong-son-soobin-ha-le-mang-niem-tin-chien-thang-den-mua-xuan-thong-nhat-20250429231223278.htm\" data-nocheck=\"1\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: Arial; font-size: 14px; font-weight: 600; outline: none; color: rgb(0, 67, 131);\">NSND Tự Long, Hồng Sơn, Soobin, Hà Lê mang “Niềm tin chiến thắng” đến Mùa xuân thống nhất</a></li></ul></div><div data-field=\"body\" class=\"ta-justify\" id=\"entry-body\" data-role=\"content\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; font-family: &quot;Times New Roman&quot;; font-size: 19px; outline: 0px; text-align: justify; color: rgb(51, 51, 51);\"><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; color: rgb(86, 86, 86); line-height: 26px;\">Háo hức, mong chờ, đó là cảm xúc chung của những người hâm mộ&nbsp;<a href=\"https://vtv.vn/soobin.html\" title=\"Soobin\" target=\"_blank\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: &quot;Times New Roman&quot;; outline: none; color: rgb(26, 76, 144);\">Soobin</a>. Ai cũng chuẩn bị sẵn các phụ kiện để hòa chung theo đêm nhạc: lighstick, nón, mũ, băng rôn, đèn nháy.</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; color: rgb(86, 86, 86); line-height: 26px;\">Em Vũ Hà Anh (Hà Nội) cho biết rất mong chờ sự kết hợp giữa Soobin và bố - NSND Nguyễn Huỳnh Tú trong tiết mục kết hợp nhiều yếu tố văn hóa dân gian Việt Nam. Bà Bùi Thúy Hà (Hà Nội) thì hào hứng: \"Chúng tôi luôn nghĩ, Soobin ở đâu Kingdom ở đấy.</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; color: rgb(86, 86, 86); line-height: 26px;\">Trước thềm đêm diễn, Soobin đã có buổi soundcheck vào ngày 23/5 tại sân khấu chính thức, giao lưu cùng người hâm mộ và hé lộ loạt tiết mục đặc sắc. Nam ca sĩ chia sẻ: \"Soobin cũng như mọi người trong ekip đều cố gắng làm sao tạo ra một chương trình có mạch cảm xúc, có lên, có xuống, có vui và cũng có giọt nước mắt\".</p><div id=\"admzonelvv8n063\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"zone-lvv8n063\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"share-lvv8n06f\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"placement-lvw44l96\" revenue=\"cpm\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"banner-lvv8n063-lvw44l9j\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px; min-height: 0px; min-width: 0px;\"><div id=\"slot-1-lvv8n063-lvw44l9j\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"ssppagebid_16190\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"sspbid_2030173\" data-ssp=\"sspbid_2030173\" class=\"banner0\" data-admssprqid=\"011696qif2tpg00\" data-location=\"31\" data-width=\"undefined\" data-height=\"undefined\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px; width: 0px; height: 0px;\"><iframe id=\"ads-place-2030173\" scrolling=\"no\" width=\"0\" height=\"0\" style=\"margin: 0px; padding: 0px; list-style: none; max-width: 100%; display: block;\"></iframe></div></div></div></div></div></div></div></div><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; color: rgb(86, 86, 86); line-height: 26px;\">Đạo diễn sân khấu Đinh Hà Uyên Thư nói sẽ chia chương trình ra các phần khác biệt. Mỗi phần đều thể hiện được kỹ năng và bản lĩnh sân khấu của Soobin. Còn Anh tài Kiên Ứng hi vọng concert chỉ là sự khởi đầu và trong thời gian ngắn tới đây sẽ có thêm các concert khác. Kiên Ứng cũng khẳng định anh em nghệ sĩ sẽ ở bên cạnh và ủng hộ cho con đường mà Soobin đã chọn.</p><p style=\"margin: 21px 0px; padding: 0px; list-style: none; border: none; color: rgb(86, 86, 86); line-height: 26px;\">Với sân khấu LED toàn phần, sự kết hợp giữa live band Màu Nước và dàn nhạc giao hưởng, concert hứa hẹn mang đến hai đêm nhạc bùng nổ và khó quên.<br><br></p><div class=\"VCSortableInPreviewMode active\" data-back=\"#FFFEC7\" data-border=\"#FF7D00\" id=\"ObjectBoxContent_1748264004822\" type=\"content\" style=\"margin: 0px auto 15px; list-style: none; border: 1px dashed rgb(153, 153, 153); outline: 0px; position: relative; transition: 0.3s ease-in-out; width: 638px; z-index: 90; visibility: visible; overflow-wrap: break-word; cursor: default; background-color: rgb(255, 251, 241); padding: 10px !important;\"><div placeholder=\"[nhập nội dung]\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\">Soobin Live Concert: All Rounder diễn ra trong 2 ngày 26 và 27/5 tại Cung thể thao điền kinh Mỹ Đình, Hà Nội.<p style=\"margin: 12.75px 0px 0px; padding: 0px; list-style: none; border: none; color: rgb(86, 86, 86); line-height: 26px;\"></p></div></div><div type=\"RelatedOneNews\" class=\"VCSortableInPreviewMode\" style=\"margin: 10px 0px; padding: 0px; list-style: none; border: 1px solid rgb(221, 221, 221); outline: 0px; display: inline-block; position: relative; transition: 0.3s ease-in-out; width: 638px; z-index: 90; visibility: visible; overflow-wrap: break-word; cursor: default; background: rgb(249, 249, 249); overflow: hidden;\"><a href=\"https://vtv.vn/van-hoa-giai-tri/thong-tin-dac-biet-o-fanmeeting-chay-ve-trong-1-phut-cua-soobin-20250407063343746.htm\" data-cke-saved-href=\"https://vtv.vn/van-hoa-giai-tri/thong-tin-dac-biet-o-fanmeeting-chay-ve-trong-1-phut-cua-soobin-20250407063343746.htm\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: &quot;Times New Roman&quot;; outline: none; color: rgb(26, 76, 144);\"><img src=\"https://cdn-images.vtv.vn/zoom/150_120/66349b6076cb4dee98746cf1/2025/04/06/soobin-2-04101174060808504611726-52022691117452625538756.jpg\" alt=\"Thông tin đặc biệt ở fanmeeting cháy vé trong 1 phút của SOOBIN\" data-cke-saved-src=\"https://cdn-images.vtv.vn/zoom/150_120/66349b6076cb4dee98746cf1/2025/04/06/soobin-2-04101174060808504611726-52022691117452625538756.jpg\" style=\"margin: 0px 10px 0px 0px; padding: 0px; list-style: none; border: none; image-rendering: -webkit-optimize-contrast; vertical-align: top; max-width: 100%; outline: none; float: left; width: 150px; height: 120px;\"></a><a href=\"https://vtv.vn/van-hoa-giai-tri/thong-tin-dac-biet-o-fanmeeting-chay-ve-trong-1-phut-cua-soobin-20250407063343746.htm\" class=\"OneNewsTitle\" data-cke-saved-href=\"https://vtv.vn/van-hoa-giai-tri/thong-tin-dac-biet-o-fanmeeting-chay-ve-trong-1-phut-cua-soobin-20250407063343746.htm\" style=\"margin: 8px 0px 7px; padding: 0px 10px 0px 0px; list-style: none; text-decoration: none; border: none; font-family: Arial; font-size: 20px; font-weight: bold; outline: none; color: rgb(0, 66, 118); line-height: 27px; display: block; text-align: left;\">Thông tin đặc biệt ở fanmeeting cháy vé trong 1 phút của SOOBIN</a><p class=\"VCObjectBoxRelatedNewsItemSapo\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px 10px 10px; list-style: none; border: none; font-size: 13px; color: rgb(98, 98, 98); line-height: 20px; font-family: arial !important;\">VTV.vn - 19h ngày 20/3, SOOBIN mở cổng bán vé cho fanmeeting PROMise to my KINGDOM tại Hà Nội. Chỉ 1 phút, toàn bộ vé bán hết khiến rất nhiều người ngỡ ngàng, hụt hẫng.</p></div><div id=\"admzonelfu0vpwi\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"zone-lfu0vpwi\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"share-lfu0vpwy\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"placement-lfwdz1zn\" revenue=\"cpm\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"banner-lfu0vpwi-lfwdz1zz\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px; min-height: 0px; min-width: 0px;\"><div id=\"slot-1-lfu0vpwi-lfwdz1zz\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"ssppagebid_14433\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px;\"><div id=\"sspbid_2030404\" data-ssp=\"sspbid_2030404\" class=\"banner0\" data-admssprqid=\"011696qieclsg00\" data-location=\"31\" data-width=\"undefined\" data-height=\"undefined\" style=\"margin: 0px; padding: 0px; list-style: none; border: none; outline: 0px; width: 0px; height: 0px;\"><iframe id=\"ads-place-2030404\" scrolling=\"no\" width=\"0\" height=\"0\" style=\"margin: 0px; padding: 0px; list-style: none; max-width: 100%; display: block;\"></iframe></div></div></div></div></div></div></div></div><p style=\"margin: 21px 0px 0px; padding: 0px; list-style: none; border: none; color: rgb(86, 86, 86); line-height: 26px;\"><b style=\"margin: 0px; padding: 0px; list-style: none; border: none; font-weight: bold;\">* Mời quý độc giả theo dõi các chương trình đã phát sóng của Đài Truyền hình Việt Nam trên&nbsp;<a href=\"https://vtv.vn/truyen-hinh-truc-tuyen.htm\" target=\"_blank\" title=\"TV Online!\" rel=\"nofollow\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: &quot;Times New Roman&quot;; font-weight: bold; outline: none; color: rgb(26, 76, 144);\">TV Online</a>&nbsp;và&nbsp;<a class=\"link-inline-content\" data-cke-saved-href=\"http://vtvgo.vn\" href=\"http://vtvgo.vn/\" rel=\"nofollow\" target=\"_blank\" title=\"VTV Go\" style=\"margin: 0px; padding: 0px; list-style: none; text-decoration: none; border: none; font-family: &quot;Times New Roman&quot;; font-weight: bold; outline: none; color: rgb(26, 76, 144);\">VTVGo</a>!</b></p></div>', 'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcSfYYksRqSM5WHTzxhzdLjYcTnVM3ulWgUSV_FyCk2a6VmGvOOXR6PJhqfcm1_9StB4Oo_Wjg3Jdwyjnwo-_7cjhA', NULL, 'trong-nuoc', 1, '2025-06-03 07:33:39', '2025-06-05 19:38:23', 11);
INSERT INTO `articles` (`id`, `title`, `thumbnail`, `content`, `image`, `category`, `news_type`, `user_id`, `created_at`, `updated_at`, `views`) VALUES
(5, 'Ban nhạc Mỹ The Hotel Lobby mong muốn đưa âm nhạc Việt ra thế giới', NULL, '<h2 class=\"detail-sapo\" data-role=\"sapo\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin-right: 0px; margin-bottom: 24px; margin-left: 0px; font-weight: 700; font-size: 17px; line-height: 30px; color: rgb(34, 34, 34); font-family: Roboto;\">TTO - Ban nhạc điện tử (EDM) The Hotel Lobby gồm Johnny và Tai về Việt Nam phát triển sự nghiệp với tham vọng đưa âm nhạc Việt ra thế giới, cũng như giúp các tài năng Việt tiếp cận với thị trường âm nhạc quốc tế.</h2><h2 class=\"detail-sapo\" data-role=\"sapo\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin-right: 0px; margin-bottom: 24px; margin-left: 0px; font-weight: 700; font-size: 17px; line-height: 30px; color: rgb(34, 34, 34); font-family: Roboto;\"><div data-check-position=\"body_start\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; color: rgb(51, 51, 51); font-size: 14px; font-weight: 400;\"></div><div class=\"detail-cmain clearfix\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; clear: both; padding-bottom: 24px; border-bottom: 1px solid rgb(242, 242, 242); margin-bottom: 24px; color: rgb(51, 51, 51); font-size: 14px; font-weight: 400;\"><div class=\"detail-content afcbc-body\" data-role=\"content\" itemprop=\"articleBody\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; font-size: 17px; line-height: 30px; color: rgb(34, 34, 34); max-width: 100%;\"><div class=\"VCSortableInPreviewMode\" type=\"Photo\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; display: inline-block; flex-direction: column; margin: 0px auto 15px; position: relative; transition: 0.3s ease-in-out; width: 730px; visibility: visible; overflow-wrap: break-word; cursor: default; max-width: 100%;\"><div style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><a href=\"https://cdn2.tuoitre.vn/2022/12/6/e96e16e1-0582-44a9-ab26-79f9948d576a-167030488914683251516.jpg\" data-fancybox=\"content\" data-caption=\"Hai thành viên Johnny (phải) và Tai của ban nhạc The Hotel Lobby - Ảnh: NVCC\" rel=\"nofollow\" target=\"_blank\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; text-decoration: none; color: rgb(34, 106, 197); outline: 0px !important;\"><img src=\"https://cdn2.tuoitre.vn/thumb_w/730/2022/12/6/e96e16e1-0582-44a9-ab26-79f9948d576a-167030488914683251516.jpg\" sizes=\"(max-width: 767px) 100vw, (max-width: 1023px) 800px, 1024px\" srcset=\"https://cdn2.tuoitre.vn/thumb_w/480/2022/12/6/e96e16e1-0582-44a9-ab26-79f9948d576a-167030488914683251516.jpg  480w,https://cdn2.tuoitre.vn/thumb_w/800/2022/12/6/e96e16e1-0582-44a9-ab26-79f9948d576a-167030488914683251516.jpg 800w,https://cdn2.tuoitre.vn/thumb_w/1200/2022/12/6/e96e16e1-0582-44a9-ab26-79f9948d576a-167030488914683251516.jpg 1200w\" id=\"img_b122b6d0-7527-11ed-8705-3547b92484d7\" w=\"1440\" h=\"1440\" alt=\"Ban nhạc Mỹ The Hotel Lobby mong muốn đưa âm nhạc Việt ra thế giới - Ảnh 1.\" title=\"Ban nhạc Mỹ The Hotel Lobby mong muốn đưa âm nhạc Việt ra thế giới - Ảnh 1.\" rel=\"lightbox\" photoid=\"b122b6d0-7527-11ed-8705-3547b92484d7\" type=\"photo\" data-original=\"https://cdn2.tuoitre.vn/2022/12/6/e96e16e1-0582-44a9-ab26-79f9948d576a-167030488914683251516.jpg\" width=\"1440\" height=\"1440\" fetchpriority=\"high\" class=\"lightbox-content\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; width: 730px; max-width: 100%; display: inline-block; image-rendering: -webkit-optimize-contrast; color: transparent; height: auto; margin: 0px auto; vertical-align: top;\"></a><div id=\"wrapper-inimage-pos-sponsor-0\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"in-images\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"zone-joqxux31\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"share-joqxuxkg\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"placement-jsh940gn\" revenue=\"cpm\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"banner-joqxux31-jsh940zu\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; min-height: 0px; min-width: 0px;\"><div id=\"slot-1-joqxux31-jsh940zu\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"zone-k2efl13g\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"share-k2efl142\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"placement-m0c4jacd\" revenue=\"cpm\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"banner-k2efl13g-m0c4jacx\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; min-height: 0px; min-width: 0px;\"><div id=\"slot-1-k2efl13g-m0c4jacx\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"ssppagebid_16396\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><div id=\"sspbid_2030477\" data-ssp=\"sspbid_2030477\" class=\"banner0\" data-admssprqid=\"01169s7i02ts000\" data-location=\"31\" data-width=\"undefined\" data-height=\"undefined\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; width: 0px; height: 0px;\"><iframe id=\"ads-place-2030477\" scrolling=\"no\" width=\"0\" height=\"0\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 0px; padding: 0px;\"></iframe></div></div></div></div></div></div></div></div></div></div></div></div></div></div></div><div class=\"PhotoCMS_Caption\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; max-width: 100%; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial; border-bottom: 1px solid rgb(242, 242, 242); padding: 8px 0px;\"><p data-placeholder=\"[nhập chú thích]\" class=\"\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin-right: 0px; margin-left: 0px; line-height: 22px; color: rgb(143, 143, 143); margin-bottom: 0px !important; font-size: 16px !important;\">Hai thành viên Johnny (phải) và Tai của ban nhạc The Hotel Lobby - Ảnh: NVCC</p></div></div><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\"><span style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision;\">Johnny - thành viên ban nhạc&nbsp;<a href=\"https://tuoitre.vn/the-hotel-lobby.html\" title=\"The Hotel Lobby\" target=\"_blank\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; text-decoration: none; color: rgb(34, 106, 197); outline: 0px;\">The Hotel Lobby</a>&nbsp;- là người Mỹ gốc Việt, có mẹ là người Việt Nam. Anh chọn Việt Nam làm nơi phát triển sự nghiệp&nbsp;<a href=\"https://tuoitre.vn/Am-nhac.html\" title=\"âm nhạc\" target=\"_blank\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; text-decoration: none; color: rgb(34, 106, 197); outline: 0px;\">âm nhạc</a>&nbsp;vì niềm tự hào dân tộc chảy trong máu. Còn Tai cũng yêu Việt Nam sau vài lần được Johnny rủ về. Johnny cho biết Tai bị mê hoặc&nbsp;</span><span style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision;\">với cảnh đẹp và ẩm thực&nbsp;</span><span style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision;\">của Việt Nam.</span></p><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">\"Chúng tôi có ý định về Việt Nam phát triển sự nghiệp từ ba năm trước. Mọi thứ đã được chuẩn bị và lên kế hoạch. Tuy nhiên do ảnh hưởng của COVID-19, đến nay chúng tôi mới bắt đầu dự án của mình\" - Johnny nói.</p><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">Ban nhạc The Hotel Lobby đã có những buổi gặp gỡ, thảo luận, để cùng hợp tác với những ca sĩ trẻ nổi bật của Việt Nam. Trong số đó có Hoàng Thùy Linh, Noo Phước Thịnh, Soobin Hoàng Sơn, Touliver, BinZ, Suboi, MONO được ban nhạc Mỹ này muốn hợp tác.</p><div class=\"VCSortableInPreviewMode\" type=\"Photo\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; display: inline-block; flex-direction: column; margin: 0px auto 15px; position: relative; transition: 0.3s ease-in-out; width: 730px; visibility: visible; overflow-wrap: break-word; cursor: default; max-width: 100%;\"><div style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><a href=\"https://cdn2.tuoitre.vn/2022/12/6/a97i6232-16703051226521119263553.jpg\" data-fancybox=\"content\" data-caption=\"The Hotel Lobby nhận giải thưởng danh giá MTV VMA - Ảnh: NVCC\" rel=\"nofollow\" target=\"_blank\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; text-decoration: none; color: rgb(34, 106, 197); outline: 0px !important;\"><img src=\"https://cdn2.tuoitre.vn/thumb_w/730/2022/12/6/a97i6232-16703051226521119263553.jpg\" sizes=\"(max-width: 767px) 100vw, (max-width: 1023px) 800px, 1024px\" srcset=\"https://cdn2.tuoitre.vn/thumb_w/480/2022/12/6/a97i6232-16703051226521119263553.jpg  480w,https://cdn2.tuoitre.vn/thumb_w/800/2022/12/6/a97i6232-16703051226521119263553.jpg 800w,https://cdn2.tuoitre.vn/thumb_w/1200/2022/12/6/a97i6232-16703051226521119263553.jpg 1200w\" id=\"img_418b4020-7528-11ed-aa4f-cb3eec60e752\" w=\"3200\" h=\"4000\" alt=\"Ban nhạc Mỹ The Hotel Lobby mong muốn đưa âm nhạc Việt ra thế giới - Ảnh 2.\" title=\"Ban nhạc Mỹ The Hotel Lobby mong muốn đưa âm nhạc Việt ra thế giới - Ảnh 2.\" rel=\"lightbox\" photoid=\"418b4020-7528-11ed-aa4f-cb3eec60e752\" type=\"photo\" data-original=\"https://cdn2.tuoitre.vn/2022/12/6/a97i6232-16703051226521119263553.jpg\" width=\"3200\" height=\"4000\" loading=\"lazy\" class=\"lightbox-content\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; width: 730px; max-width: 100%; display: inline-block; image-rendering: -webkit-optimize-contrast; color: transparent; height: auto; margin: 0px auto; vertical-align: top;\"></a></div><div class=\"PhotoCMS_Caption\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; max-width: 100%; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial; border-bottom: 1px solid rgb(242, 242, 242); padding: 8px 0px;\"><p data-placeholder=\"[nhập chú thích]\" class=\"\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin-right: 0px; margin-left: 0px; line-height: 22px; color: rgb(143, 143, 143); margin-bottom: 0px !important; font-size: 16px !important;\">The Hotel Lobby nhận giải thưởng danh giá MTV VMA - Ảnh: NVCC</p></div></div><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">Tai chia sẻ với&nbsp;<i style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision;\">Tuổi Trẻ Online&nbsp;</i>rằng The Hotel Lobby ở Mỹ đã có chút dấu ấn, như giải thưởng&nbsp;<i style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision;\">MTV VMA&nbsp;</i>dành cho hạng mục<i style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision;\">&nbsp;MV xuất sắc nhất</i>, tên tuổi của The Hotel Lobby cũng được cộng đồng EDM ở Mỹ biết đến, nhưng tại Việt Nam, ban nhạc sẽ bắt đầu từ con số 0.</p><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">Hiểu được điều này nên The Hotel Lobby muốn hợp tác với nghệ sĩ Việt, mang nghệ sĩ Việt ra thị trường quốc tế nhanh thông qua những thị trường hoạt động của ban nhạc. Gần nhất, ban nhạc sẽ tổ chức tour biểu diễn âm nhạc tại các nước trong khu vực Đông Nam Á như: Thái Lan, Singapore, Malaysia, Philippines…</p><div class=\"VCSortableInPreviewMode\" type=\"Photo\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; display: inline-block; flex-direction: column; margin: 0px auto 15px; position: relative; transition: 0.3s ease-in-out; width: 730px; visibility: visible; overflow-wrap: break-word; cursor: default; max-width: 100%;\"><div style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px;\"><a href=\"https://cdn2.tuoitre.vn/2022/12/6/the-hotel-lobbykrewellatime-nightclub-18-16703052652541474604086.jpg\" data-fancybox=\"content\" data-caption=\"Các buổi biểu diễn của The Hotel Lobby luôn nhận được sự quan tâm của khán giả - Ảnh: NVCC\" rel=\"nofollow\" target=\"_blank\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; text-decoration: none; color: rgb(34, 106, 197); outline: 0px !important;\"><img src=\"https://cdn2.tuoitre.vn/thumb_w/730/2022/12/6/the-hotel-lobbykrewellatime-nightclub-18-16703052652541474604086.jpg\" sizes=\"(max-width: 767px) 100vw, (max-width: 1023px) 800px, 1024px\" srcset=\"https://cdn2.tuoitre.vn/thumb_w/480/2022/12/6/the-hotel-lobbykrewellatime-nightclub-18-16703052652541474604086.jpg  480w,https://cdn2.tuoitre.vn/thumb_w/800/2022/12/6/the-hotel-lobbykrewellatime-nightclub-18-16703052652541474604086.jpg 800w,https://cdn2.tuoitre.vn/thumb_w/1200/2022/12/6/the-hotel-lobbykrewellatime-nightclub-18-16703052652541474604086.jpg 1200w\" id=\"img_9605af50-7528-11ed-8ee1-2f45e9809f07\" w=\"2048\" h=\"1365\" alt=\"Ban nhạc Mỹ The Hotel Lobby mong muốn đưa âm nhạc Việt ra thế giới - Ảnh 3.\" title=\"Ban nhạc Mỹ The Hotel Lobby mong muốn đưa âm nhạc Việt ra thế giới - Ảnh 3.\" rel=\"lightbox\" photoid=\"9605af50-7528-11ed-8ee1-2f45e9809f07\" type=\"photo\" data-original=\"https://cdn2.tuoitre.vn/2022/12/6/the-hotel-lobbykrewellatime-nightclub-18-16703052652541474604086.jpg\" width=\"2048\" height=\"1365\" loading=\"lazy\" class=\"lightbox-content\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; width: 730px; max-width: 100%; display: inline-block; image-rendering: -webkit-optimize-contrast; color: transparent; height: auto; margin: 0px auto; vertical-align: top;\"></a></div><div class=\"PhotoCMS_Caption\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; max-width: 100%; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial; border-bottom: 1px solid rgb(242, 242, 242); padding: 8px 0px;\"><p data-placeholder=\"[nhập chú thích]\" class=\"\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin-right: 0px; margin-left: 0px; line-height: 22px; color: rgb(143, 143, 143); margin-bottom: 0px !important; font-size: 16px !important;\">Các buổi biểu diễn của The Hotel Lobby luôn nhận được sự quan tâm của khán giả - Ảnh: NVCC</p></div></div><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">Khi hỏi về việc ban nhạc có niềm tin chinh phục khán giả ở thị trường Việt Nam không, Tai cho rằng không thể nói chắc bất cứ điều gì bởi hành trình mới bắt đầu. Nhưng điều ban nhạc có là thời gian và sự kiên nhẫn.</p><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">\"Chỉ cần tình yêu dành cho quê hương đủ lớn, tình yêu cho âm nhạc đủ chung thủy, tôi tin rằng quả ngọt sẽ đến\" - Johnny cho biết thêm.</p><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">Ngoài việc tham gia các hoạt động âm nhạc tại Việt Nam, The Hotel Lobby cũng đã thực hiện EP (đĩa đơn) đầu tiên tại Việt Nam, dự kiến phát hành đầu năm 2023. Điểm đặc biệt của các sản phẩm âm nhạc là Johnny sẽ hát tiếng Việt, còn Tai rap bằng tiếng Anh.</p><p style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin: 1em 0px;\">Với âm nhạc là không biên giới, ban nhạc The Hotel Lobby hy vọng sẽ kết nối mọi trái tim yêu nhạc lại gần nhau, kết nối được những trái tim đồng điệu, không phân biệt ngôn ngữ.</p><div type=\"RelatedOneNews\" class=\"VCSortableInPreviewMode\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; outline: 0px; display: inline-block; flex-direction: column; margin: 8px 0px; position: relative; transition: 0.3s ease-in-out; width: 730px; visibility: visible; overflow-wrap: break-word; cursor: default; max-width: 100%; background: none 0px 0px repeat scroll rgb(247, 247, 247); border: 1px solid rgb(221, 221, 221);\"><a href=\"https://tuoitre.vn/babyface-trinh-dien-tai-le-hoi-am-nhac-quoc-te-tp-hcm-lan-2-20221111112445419.htm\" data-cke-saved-href=\"https://tuoitre.vn/babyface-trinh-dien-tai-le-hoi-am-nhac-quoc-te-tp-hcm-lan-2-20221111112445419.htm\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; text-decoration: none; color: rgb(34, 106, 197); outline: 0px; padding: 0px;\"><img src=\"https://cdn2.tuoitre.vn/thumb_w/730/2022/11/11/ef56cdc2bc1b7a45230a-1668140737130814149468-crop-1668140904730240033801.jpg\" alt=\"Babyface trình diễn tại Lễ hội âm nhạc quốc tế TP.HCM lần 2\" data-cke-saved-src=\"https://cdn2.tuoitre.vn/zoom/150_120/2022/11/11/ef56cdc2bc1b7a45230a-1668140737130814149468-crop-1668140904730240033801.jpg\" loading=\"lazy\" width=\"150\" height=\"120\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; width: 150px; max-width: 100%; display: block; image-rendering: -webkit-optimize-contrast; color: transparent; height: 120px; outline: none medium; float: left; margin-right: 10px;\"></a><a href=\"https://tuoitre.vn/babyface-trinh-dien-tai-le-hoi-am-nhac-quoc-te-tp-hcm-lan-2-20221111112445419.htm\" class=\"OneNewsTitle\" data-cke-saved-href=\"https://tuoitre.vn/babyface-trinh-dien-tai-le-hoi-am-nhac-quoc-te-tp-hcm-lan-2-20221111112445419.htm\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; text-decoration: none; color: rgb(0, 66, 118); outline: 0px; font-size: 15px; font-weight: bold; margin: 7px 0px; line-height: 1.44; display: block;\">Babyface trình diễn tại Lễ hội âm nhạc quốc tế TP.HCM lần 2</a><p class=\"VCObjectBoxRelatedNewsItemSapo\" style=\"-webkit-font-smoothing: antialiased; text-rendering: geometricprecision; margin-right: 10px; margin-bottom: 0px; margin-left: 10px; color: rgb(119, 119, 119); font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 12px; line-height: 1.44; font-family: Helvetica, Arial, sans-serif;\">TTO - Babyface - ca sĩ, nhạc sĩ kiêm nhà sản xuất âm nhạc nổi tiếng Hoa Kỳ, chủ nhân của hơn 10 giải Grammy - sẽ tham gia cùng khoảng 250 nghệ sĩ trong nước và quốc tế, trình diễn tại Lễ hội âm nhạc quốc tế TP.HCM lần 2 năm 2022 ‘Hò dô’.</p></div></div></div></h2>', 'https://cdn2.tuoitre.vn/thumb_w/1200/2022/12/6/e96e16e1-0582-44a9-ab26-79f9948d576a-167030488914683251516.jpg', NULL, 'quoc-te', 1, '2025-06-05 16:26:24', '2025-06-06 02:15:49', 12);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `comments`
--

INSERT INTO `comments` (`id`, `article_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'quá đẳng cấp', '2025-06-03 01:26:41', '2025-06-03 01:26:41'),
(2, 4, 2, 'hay bây', '2025-06-03 15:40:05', '2025-06-03 15:40:05'),
(3, 3, 1, 'chuất chơi', '2025-06-04 19:31:59', '2025-06-04 19:31:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `composers`
--

CREATE TABLE `composers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `composers`
--

INSERT INTO `composers` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Trịnh Đình Quang', 'https://cdn-images.dzcdn.net/images/cover/4dc2483d7ace4088302bab7f78816e2e/500x500-000000-80-0-0.jpg', '2025-06-03 17:24:29', '2025-06-04 13:58:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `images`
--

CREATE TABLE `images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image_path` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `images`
--

INSERT INTO `images` (`id`, `image_path`, `content`, `user_id`, `created_at`, `updated_at`) VALUES
(7, 'images/NI1Hnga79UhQkufHGUuA.png', 'Nét tươi trẻ của dàn \'Em xinh say hi\'', 1, '2025-06-02 08:25:25', '2025-06-02 08:25:25'),
(9, 'images/btxIfjJMB6qJ1h8O1JfG.jpg', 'Soobin trong đêm nhạc All-Rounder. Ảnh: NVCC', 1, '2025-06-04 17:43:10', '2025-06-04 17:43:10'),
(10, 'images/RW5vQ6oc68XRYm0FU8l9.jpeg', 'Hòa Minzy sau cơn sốt ‘Bắc Bling’', 1, '2025-06-05 16:47:36', '2025-06-05 16:47:36');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `luudiens`
--

CREATE TABLE `luudiens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `luudiens`
--

INSERT INTO `luudiens` (`id`, `title`, `description`, `image`, `created_at`, `updated_at`, `user_id`, `views`) VALUES
(1, 'LIVESHOW \"HƠN 1000 NĂM SAU CHƯA QUÊN NGƯỜI NHƯ ANH\"', '🔥 CHÍNH THỨC MỞ BÁN VÉ ĐÊM NHẠC \"HƠN 1000 NĂM SAU CHƯA QUÊN NGƯỜI NHƯ ANH\" 🔥\r\n\r\n💥Toàn bộ vé của đêm nhạc Hà Nhi - Quốc Thiên đã bán hết! Ban Tổ chức quyết định mở thêm đêm nhạc “Hơn 1000 năm sau chưa quên người như anh” với sự góp mặt của khách mời đặc biệt Mai Tiến Dũng.\r\n\r\n💫 “Hơn 1000 năm sau chưa quên người như anh” - đêm nhạc lãng mạn, bùng nổ và chạm đến mọi xúc cảm.\r\n\r\n👉 Bạn đã sẵn sàng đắm chìm trong những giai điệu khiến tim rung động chưa?\r\n\r\n⏰ Thời gian: 20h00, ngày 16/03/2025\r\n\r\n📍 Địa điểm: Nhà hát Hồ Gươm, số 40 Hàng Bài, Hoàn Kiếm, Hà Nội\r\n\r\n🎫 Liên hệ đặt vé qua fanpage Nhà hát Hồ Gươm\r\n\r\n📞 Hotline: 083 566 1999', 'luudiens/683efc25d0c11.jpg', '2025-06-03 05:19:21', '2025-06-04 14:29:21', 1, 1),
(2, 'Tour lưu diễn The Music of ABBA của nhóm nhạc ARRIVAL đến từ Thuỵ Điển tại Đà Nẵng', 'Ngày 09/10/2024, tại Cung Hội nghị Quốc tế Ariyana Đà Nẵng sẽ diễn ra Đêm nhạc hội Quốc tế, thuộc Tour lưu diễn “The Music of ABBA” của Ban nhạc Thụy Điển “Arrival” – Ban nhạc biểu diễn nhạc ABBA thành công nhất thế giới, dự kiến thu hút hơn 2000 khán giả đến với sự kiện. Tour lưu diễn “The Music of ABBA” nằm trong khuôn khổ đánh dấu kỷ niệm 55 năm quan hệ ngoại giao Việt Nam – Thụy Điển.\r\n\r\nTheo ông Nguyễn Long An – Thành viên Hiệp hội Âm nhạc Hoàng gia Anh – ABRSM, Giám đốc Các  chương trình tiếp cận Cộng đồng, dàn nhạc Giao hưởng Sài Gòn – SPO, đại diện ban tổ chức cho biết: “Sự kiện âm nhạc mang tầm vóc quốc tế được trình diễn trên sân khấu hoành tráng, âm nhạc huyền thoại của ABBA sẽ được cất lên qua những màn trình diễn của ARRIVAL from Sweden cùng dàn nhạc giao hưởng SPO (Saigon Philharmonic Orchestra). Khán giả sẽ được gặp lại những bản hit nổi tiếng một thời như “Dancing Queen,” “Mamma Mia,” “SOS,”… và đặc biệt là “Just A Notion” — bài hát được Björn Ulvaeus và Benny Andersson của ABBA đích thân sáng tác và trao tặng cho ARRIVAL FROM SWEDEN, như một sự công nhận dành cho nhóm nhạc trình diễn nhạc ABBA “hay nhất mọi thời đại”.\r\n\r\n“Đà Nẵng được chọn đăng cai đón tiếp các thành viên của ban nhạc đến biểu diễn, lưu trú kết hợp với tham quan du lịch các địa danh nổi tiếng tại thành phố biển xinh đẹp này. Bên cạnh đó, với vị trí địa lý thuận lợi, cơ sở hạ tầng, chất lượng âm thanh, không gian thưởng thức chất lượng quốc tế của Cung hội nghị quốc tế Ariyana Đà Nẵng sẽ góp phần làm nên thành công của Show diễn đặc biệt này.” – Ông An nhận xét.\r\n\r\nÔng Andre Pierre Gentzsch, Tổng Giám đốc điều hành Quần thể du lịch Quốc tế Furama – Ariyana Đà Nẵng, bày tỏ: “Đêm nhạc hội Quốc tế “The Music of ABBA” (Âm nhạc của ABBA) là sự kiện âm nhạc Quốc tế đầu tiên tại Cung hội nghị Quốc tế Ariyana Đà Nẵng, và hứa hẹn sẽ là cú huých hoàn hảo, tạo tiền đề cho chúng tôi thu hút các ngôi sao Quốc tế, thuyết phục các đơn vị tổ chức tin tưởng và năng lực tiếp đón các sự kiện âm nhạc tầm cỡ toàn cầu tại Đà Nẵng. Tôi kêu gọi sự quan tâm, ủng hộ của chính quyền địa phương, đặc biệt là sự hâm mộ của công chúng, bởi lẽ yếu tố khán giả đông đảo và các chính sách hỗ trợ thuận lợi cho sự kiện âm nhạc, đặc biệt là sự kiện âm nhạc sau 10h tối sẽ góp phần rất lớn cho thành phố Đà Nẵng vươn mình trở thành tâm điểm của lễ hội âm nhạc Toàn cầu.”.\r\n\r\nNhững năm 70 của thế kỷ trước, ban nhạc  ABBA nhanh chóng trở thành hiện tượng âm nhạc toàn cầu với những vũ điệu sôi động, ca từ ý nghĩa và phong cách thời trang độc đáo. Tại Việt Nam, ABBA đã tạo nên một cơn sốt chưa từng có. Âm nhạc của ABBA tạo nên những làn sóng trào lưu tuổi trẻ, hội tụ được nhiều điểm ưu việt mà hiếm có ban nhạc nào lập lại được kỳ tích như vậy, bộ tứ này đã làm rạng danh đất nước Thụy Điển.\r\n\r\nTheo năm tháng, các thành viên của ABBA hiện đã không còn đủ sức khỏe đứng trên sân khấu biểu diễn, tuy nhiên, có rất nhiều  ban nhạc, ca sĩ đã hát lại đã hát lại những ca khúc của ABBA, và cho đến tận bây giờ, các tác phẩm âm nhạc của họ hiện vẫn được người yêu nhạc ở mọi lứa tuổi hào hứng đón nhận.\r\n\r\nARRIVAL FROM SWEDEN là ban nhạc duy nhất được Thụy Điển công nhận là ban nhạc kế thừa của ABBA với những tiêu chuẩn lựa chọn giống tuyệt đối phiên bản gốc. Từ ngoại hình, giọng hát, phong cách biểu diễn cho đến sức hút mà họ mang lại cho các buổi biểu diễn nhạc ABBA của mình. Được đánh giá là ” Ban nhạc biểu diễn nhạc ABBA thành công nhất thế giới”, ARRIVAL FROM SWEDEN đã có những kỷ lục ngoạn mục và được hàng trăm triệu khán trên thế giới đón nhận như một phiên bản hoàn hảo nhất của ABBA.', 'luudiens/683f08c45f67f.jpg', '2025-06-03 07:37:56', '2025-06-05 05:02:58', 1, 8),
(5, 'Hồ Chí Minh đẹp nhất tên Người', 'Nhân kỷ niệm 135 năm Ngày sinh Chủ tịch Hồ Chí Minh (19/5/1890 - 19/5/2025), Bộ Công an, Cục Công tác chính trị, chỉ đạo Nhà hát Hồ Gươm phối hợp thực hiện chương trình nghệ thuật mang tên: “Hồ Chí Minh đẹp nhất tên Người”. Qua đó, bày tỏ tấm lòng thành kính và biết ơn vô hạn đối với Chủ tịch Hồ Chí Minh, vị cha già của dân tộc Việt Nam - Danh nhân văn hóa thế giới.\r\n\r\nChương trình do Thiếu tướng. NSND Nguyễn Công Bẩy chỉ đạo nội dung; Chỉ đạo nghệ thuật là NSND Bùi Công Duy, ông Trần Hải Đăng; Chỉ huy đêm diễn là Nhạc trưởng Trần Nhật Minh cùng sự góp mặt của các nghệ sĩ: NSND Quang Thọ, NSND Bùi Công Duy, NSƯT Phạm Khánh Ngọc, Phạm Thu Hà, Trường Linh, Bảo Yến, Dàn nhạc Giao hưởng Hà Nội, Hợp xướng Gió xanh. \r\n\r\n\r\nNhư chúng ta đã biết, Chủ tịch Hồ Chí Minh là hiện thân của lòng yêu nước nồng nàn, trí tuệ lãnh đạo kiệt xuất - Danh nhân văn hoá thế giới. Cuộc đời và sự nghiệp cách mạng của Người gắn liền với lịch sử vẻ vang của dân tộc Việt Nam. Người đã góp tiếng nói quan trọng vào phong trào đấu tranh vì hoà bình và tiến bộ của nhân loại. Tư tưởng, đạo đức, phong cách của Chủ tịch Hồ Chí Minh đã trở thành tấm gương soi sáng, dẫn đường, chỉ lối cho toàn Đảng, toàn dân, toàn quân vượt qua mọi thác ghềnh để đi tới thành công. Cho đến hôm nay, con đường cách mạng mà Người lựa chọn vẫn là kim chỉ nam trong sự nghiệp xây dựng, bảo vệ Tổ quốc Việt Nam và hội nhập quốc tế. Cuộc đời và sự nghiệp của Chủ tịch Hồ Chí Minh đã trở thành nguồn cảm hứng bất tận cho giới văn nghệ sĩ Việt Nam và cả bạn bè quốc tế khi viết về Người với tất cả sự kính trọng, nể phục. \r\n\r\nChương trình nghệ thuật “Hồ Chí Minh đẹp nhất tên Người” là bản hòa ca kính dâng lên Người bằng cả sự tri ân sâu sắc. Ở đó, mỗi tác phẩm là một góc nhìn chân thực và nhân văn của người nhạc sĩ khi viết về Người bằng cả tấm chân tình, nhưng cũng thật hào sảng, mang tính biểu trưng và khái quát cao về hình tượng Chủ tịch Hồ Chí Minh, như: “Ca ngợi Hồ Chủ tịch” của Văn Cao, “Hồ Chí Minh đẹp nhất tên Người” của Trần Kiết Tường , “Như có Bác trong ngày đại thắng” của Phạm Tuyên, “Người là niềm tin tất thắng” của Chu Minh, “Trồng cây lại nhớ đến Người” của Đỗ Nhuận, “Dáng đứng Việt Nam” - thơ, Lê Anh Xuân; Nhạc: Nguyễn Chí Vũ “Tiếng hát giữa rừng Pác Bó” của Nguyễn Tài Tuệ…  Chương trình không chỉ giới thiệu những tác phẩm Việt Nam mà còn phản ánh góc nhìn của các nhạc sĩ, nghệ sĩ Quốc tế khi hát về Chủ tịch Hồ Chí Minh với tất cả lòng kính trọng và biết ơn Người - đó là: “Bài ca Hồ Chí Minh” của nhạc sĩ người Anh - Ewan MacColl. Đây cũng là một minh chứng sống động cho tầm vóc và sức ảnh hưởng của Chủ tịch Hồ Chí Minh, vượt ra khỏi biên giới Việt Nam đến với bạn bè ở khắp năm châu. Chương trình nghệ thuật “Hồ Chí Minh đẹp nhất tên Người” được dàn dựng công phu, với nhiều bản phối mới không chỉ cho thấy sức sống của những bài ca đi cùng năm tháng mà còn phản ánh sự đa dạng trong ngôn ngữ biểu đạt. Sự giao thoa giữa những mảng màu sắc dân gian, dân tộc kết hợp với phong cách hiện đại và ngôn ngữ của âm nhạc thính phòng giao hưởng, tạo nên một không gian nghệ thuật sang trọng, tinh tế, sâu lắng, nhưng cũng thật mới mẻ. Hứa hẹn mang đến những cung bậc cảm xúc thiêng liêng, lắng đọng với lòng tự hào dân tộc, sự ngưỡng vọng khi hát về Người.', 'luudiens/6841cd1a2c36b.png', '2025-06-05 17:00:10', '2025-06-05 17:00:13', 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_05_31_031922_add_role_to_users_table', 2),
(5, '2025_05_31_032818_create_articles_table', 3),
(6, '2025_06_01_000000_add_views_to_articles_table', 4),
(7, '2025_06_01_010000_create_comments_table', 5),
(8, '2025_06_01_112117_add_thumbnail_to_articles_table', 5),
(9, '2025_06_02_000000_add_news_type_to_articles_table', 5),
(10, '2025_06_02_100000_create_images_table', 6),
(11, '2025_06_03_000000_create_videos_table', 7),
(12, '2025_06_03_010000_update_videos_table_add_video_path_and_video_url', 8),
(13, '2025_06_03_115314_create_luudiens_table', 9),
(14, '2025_06_03_120000_add_image_to_luudiens_table', 10),
(15, '2025_06_03_122000_add_user_id_to_luudiens_table', 11),
(16, '2025_06_03_123000_add_image_url_to_luudiens_table', 12),
(17, '2025_06_03_150000_add_views_to_luudiens_table', 13),
(18, '2025_06_04_000000_create_singers_table', 14),
(19, '2025_06_04_000010_create_composers_table', 14),
(20, '2025_06_04_000020_create_albums_table', 14),
(21, '2025_06_04_000030_create_songs_table', 14),
(22, '2025_06_05_000000_add_mp3_fields_to_songs_table', 15),
(23, '2025_06_04_000001_add_image_to_singers_table', 16),
(24, '2025_06_04_000002_add_image_to_composers_table', 17),
(25, '2025_06_06_000000_add_image_to_users_table', 18),
(26, '2025_06_10_000000_create_conversations_table', 19),
(27, '2025_06_10_000001_create_messages_table', 19),
(28, '2025_06_10_000002_create_conversation_user_table', 19),
(29, '2025_06_07_000000_create_personal_access_tokens_table', 20);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('KFzkdkP0sYqyAZgisgWgaLG3T6gC9cRiG0mfQB0k', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiamZlWUhmVnk4ajc0aTJhdkNzdjF5Z2lpa2FHYlZpZjVpVFpCWlpBciI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zYW5jdHVtL2NzcmYtY29va2llIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1749135318),
('ZHivadcmakl5O7XXeuw7pp5OID48tg9fGQajMEJd', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRUhmeWdqM2xRTHdZSWZWRVZJUHZQUWFZYjVNNjcxUlF2UXNyb1ByQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zYW5jdHVtL2NzcmYtY29va2llIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1749133679);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `singers`
--

CREATE TABLE `singers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `singers`
--

INSERT INTO `singers` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Hồ Quang Hiếu', 'https://cdn-images.dzcdn.net/images/artist/41f0539b2f007a266f92790fe690c695/500x500-000000-80-0-0.jpg', '2025-06-03 16:56:32', '2025-06-04 14:01:58'),
(2, 'Quốc Thiên', 'https://cdn-images.dzcdn.net/images/cover/dd4c0a20ac017fd008286c0e56fb36c4/500x500.jpg', '2025-06-04 14:13:52', '2025-06-04 14:13:52'),
(3, 'Sơn Tùng MTP', 'https://image.anninhthudo.vn/w660/Uploaded/2025/reyxqmdffr/2025_03_11/picture1-7803-2079.jpg', '2025-06-04 14:19:40', '2025-06-04 14:19:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `songs`
--

CREATE TABLE `songs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `album_id` bigint(20) UNSIGNED NOT NULL,
  `mp3_path` varchar(255) DEFAULT NULL,
  `mp3_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `songs`
--

INSERT INTO `songs` (`id`, `title`, `album_id`, `mp3_path`, `mp3_url`, `created_at`, `updated_at`) VALUES
(2, 'Ngã Tư Đường', 2, 'music/GBpquVQMpLMlmLrqFDKsO0lWPBLil1qyGNr2t3Bq.mp3', NULL, '2025-06-03 17:11:18', '2025-06-03 17:11:18'),
(3, 'Cho Anh Quay Về', 3, 'music/6l6oiZFMhRgoDsDSTQcR0AmzpYPdyJMCw37RBqrs.mp3', NULL, '2025-06-03 17:24:29', '2025-06-03 17:24:29'),
(4, 'Sắp 30', 3, 'music/4g08bux6iwaP1MxncVr9s7rVPhyVIDNSMPSRCa6B.mp3', NULL, '2025-06-03 17:27:14', '2025-06-03 17:27:14'),
(5, 'Còn Lại Gì Sau Cơn Mưa', 2, 'music/XHV0wmDOw6j9jZOtiTGkXscrzEnjmCrervAHtkfC.mp3', NULL, '2025-06-03 17:35:01', '2025-06-03 17:35:01'),
(6, 'Tìm Em', 2, 'music/2zo7juLPqc8rv2z1ms054hTlMM02T7SR124P3B8M.mp3', NULL, '2025-06-04 11:23:04', '2025-06-04 11:23:04'),
(10, 'Hơn 1000 Năm Sau', 4, 'music/tyhYOQveoZd9gklHe6BThNeHOYjhbt65tgSY8sBO.mp3', NULL, '2025-06-04 14:17:20', '2025-06-04 14:17:20'),
(11, 'Âm Thầm Bên Em', 5, 'music/MmZpiIInpyn92khfGhoQ1QCBtaD0B0Mtot3y7IqF.mp3', NULL, '2025-06-04 14:19:40', '2025-06-04 14:19:40'),
(12, 'Hãy trao cho anh', 5, 'music/J7ygGu3szz6eOmFjD5ZAq0Dlg8IX7ZphkdjFwcYz.mp3', NULL, '2025-06-05 16:57:48', '2025-06-05 16:57:48');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `image`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Võ Văn Thành', 'vanthanhvipvo@gmail.com', 'anhdaidien/DuMPGcvqAUMabhoAgEDXm9sjGx63qQXODZRUSp1h.jpg', NULL, '$2y$12$64YmcFib2A/G7/mj3k76j.IxMFwiV8GTJqLxMxo1.ZoeO20.gEdhC', 'V2dgu2sWOwsHiC7cUwbGUmFZX6M3FzB7cz4Gcorrr56S7RzRFkmdUf3eI9DZ', '2025-05-30 20:26:52', '2025-06-05 05:15:00', 'admin'),
(2, 'Nguyễn Đức Hoàng', 'nguyenduchoang@gmail.com', 'anhdaidien/d7fcf030-0752-47e3-82de-87c3d81af58a.jpg', NULL, '$2y$12$akJFhD1bmXAPCTiAtv8EKOHLUg2qoWFB1m1OFQIvs7Wv8nhE2.may', NULL, '2025-06-01 02:27:16', '2025-06-04 19:27:08', 'user');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `videos`
--

INSERT INTO `videos` (`id`, `title`, `video_path`, `video_url`, `description`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Mashup Cô Gái À Em Đừng Khóc x Mở Lối Cho Em 2 ( HUY PT REMIX ) - Nhạc Remix TikTok Hot Trend 2025', NULL, 'https://www.youtube.com/watch?v=HFiJlbupTxo', 'Mưa Rơi Vào Phòng Remix - Khởi My | Bầu Trời Ấy Nơi Xa Thế Nào Rồi Remix Hot TikTok 2025', 1, '2025-06-03 04:04:59', '2025-06-04 17:41:57'),
(2, 'Mashup 2 in 1 Mở Lối Cho Em 2 ft Mở Lối Cho Em ( HUY PT REMIX ) - Nhạc Remix TikTok Hot Trend 2025', NULL, 'https://www.youtube.com/watch?v=6VioAT9yB2M', 'Mashup 2 in 1 Mở Lối Cho Em 2 ft Mở Lối Cho Em ( HUY PT REMIX ) - Nhạc Remix TikTok Hot Trend 2025\r\n・・・・・・・・・・・・・・・・・・・・\r\n● Follow Facebook: https://fb.com/vmmusic.net\r\n● Subcribes 💟 Like And Share Thank You !\r\n★ Âm nhạc trên kênh thuộc quyền sở hữu VM Media\r\n✉ Contact: Contact@vmmusic.net\r\n・・・・・・・・・・・・・・・・・・・・\r\n© VM MIX\r\n#nhacremix #nonstop #vietmix #nhactreremix #nhactiktok #vmmedia', 1, '2025-06-03 04:10:12', '2025-06-03 04:38:39'),
(4, 'PODCAST  Nhạc sĩ Nguyễn Văn Thương và tác phẩm \"Tổ quốc tôi chưa đẹp thế bao giờ\"', NULL, 'https://www.youtube.com/watch?v=SQUzpqk76Z4&t=5s', '“Tổ quốc tôi chưa đẹp thế bao giờ”, được nhạc sĩ Nguyễn Văn Thương phổ từ bài thơ \"Vui thế hôm nay\" của nhà thơ Tố Hữu và là một trong những tác phẩm âm nhạc tiêu biểu ra đời sau ngày đất nước thống nhất. Sự hòa quyện sâu sắc giữa thơ và nhạc không chỉ tạo nên một khúc tráng ca vừa kiêu hãnh, vừa da diết, mà còn khơi dậy niềm tự hào dân tộc và cảm xúc mãnh liệt trong trái tim bao thế hệ người Việt Nam.', 1, '2025-06-03 07:50:27', '2025-06-03 07:50:27'),
(5, 'Simone Porter: \"Tình yêu âm nhạc bền bỉ và mãnh liệt cần được nuôi dưỡng bởi nó không có đích đến\".', NULL, 'https://www.youtube.com/watch?v=Aa3mgzmUFBc', 'Lần đầu biểu diễn tại Việt Nam cùng Dàn nhạc Giao hưởng Mặt Trời dưới sự dẫn dắt của Nhạc trưởng Olivier Ochanine trong hòa nhạc “Landscapes of Legend” tại Nhà hát Hồ Gươm, nghệ sĩ violin Simone Porter đã có những chia sẻ thú vị về hành trình nghệ thuật của mình. Xin trân trọng giới thiệu cùng quý vị và các bạn cuộc trò chuyện này.', 1, '2025-06-03 15:20:08', '2025-06-03 15:20:08'),
(6, 'Nhạc Trẻ Nonstop Remix TikTok Hay Nhất | Giải Đua Isle Of Man Solo TT Mở Rộng Năm 2025', NULL, 'https://www.youtube.com/watch?v=NpU2fBjowkg', '🔥 Tổng hợp nhạc trẻ Nonstop Remix TikTok cực hay, cực bắt tai 2025 kết hợp với những khoảnh khắc gay cấn, mãn nhãn từ giải đua xe mô tô huyền thoại Isle of Man TT 2025 (Solo TT mở rộng)!\r\n\r\n🏍️ Cuồng nhiệt cùng những cú bẻ cua tốc độ, kỹ năng siêu hạng và âm nhạc remix sôi động – tất cả hòa quyện thành một video bùng nổ cảm xúc!. Nguồn:   / @johnbrutales2472  \r\n\r\n🎧 Nonstop Bass Tiktok Việt Mix 2025\r\n\r\n✅ Đừng quên:\r\n👍 Like video nếu bạn thấy chất\r\n🔔 Đăng ký kênh để không bỏ lỡ những video cực đỉnh tiếp theo\r\n💬 Comment cảm nhận bên dưới nhé!\r\n\r\n🎬 #Nonstop2025 #NhạcTrẻRemix #IsleOfManTT #MotoGP #TiktokRemix #SoloTT2025', 1, '2025-06-04 17:39:51', '2025-06-04 17:39:51'),
(7, 'Opera Carmen bắt đầu hành trình chinh phục khán giả Việt', NULL, 'https://www.youtube.com/watch?v=FBidhfwR_XI', 'Hành trình đưa vở opera Carmen nguyên bản đến với khán giả Việt Nam đang rất gần. Các nghệ sĩ, mỗi người một suy nghĩ và những cảm xúc rất riêng nhưng đều mang tâm thế đầy hứng khởi, say mê trong buổi tập luyện đầu tiên trên sân khấu Nhà hát Hồ Gươm.', 1, '2025-06-05 16:51:08', '2025-06-05 16:51:08');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`id`),
  ADD KEY `albums_singer_id_foreign` (`singer_id`),
  ADD KEY `albums_composer_id_foreign` (`composer_id`);

--
-- Chỉ mục cho bảng `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `articles_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_article_id_foreign` (`article_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `composers`
--
ALTER TABLE `composers`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `images_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Chỉ mục cho bảng `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `luudiens`
--
ALTER TABLE `luudiens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `luudiens_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Chỉ mục cho bảng `singers`
--
ALTER TABLE `singers`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `songs_album_id_foreign` (`album_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Chỉ mục cho bảng `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `videos_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `albums`
--
ALTER TABLE `albums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `composers`
--
ALTER TABLE `composers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `images`
--
ALTER TABLE `images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `luudiens`
--
ALTER TABLE `luudiens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `singers`
--
ALTER TABLE `singers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `songs`
--
ALTER TABLE `songs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `albums`
--
ALTER TABLE `albums`
  ADD CONSTRAINT `albums_composer_id_foreign` FOREIGN KEY (`composer_id`) REFERENCES `composers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `albums_singer_id_foreign` FOREIGN KEY (`singer_id`) REFERENCES `singers` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `images_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `luudiens`
--
ALTER TABLE `luudiens`
  ADD CONSTRAINT `luudiens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `songs`
--
ALTER TABLE `songs`
  ADD CONSTRAINT `songs_album_id_foreign` FOREIGN KEY (`album_id`) REFERENCES `albums` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `videos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
