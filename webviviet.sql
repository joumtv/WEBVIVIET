-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 06, 2025 lúc 02:23 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `webviviet`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `banner`
--

CREATE TABLE `banner` (
  `id_banner` int(11) NOT NULL,
  `img_url` varchar(255) NOT NULL,
  `title` text NOT NULL,
  `order_index` int(11) NOT NULL,
  `isActive` bit(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `banner`
--

INSERT INTO `banner` (`id_banner`, `img_url`, `title`, `order_index`, `isActive`) VALUES
(1, 'http://localhost/webviviet/assets/img/banner1.jpeg', 'BẢN SẮC ẨM THỰC VIỆT NAM', 1, b'00000000001'),
(3, 'http://localhost/webviviet/assets/img/banner_m2.jpg', '', 2, b'00000000001'),
(4, 'http://localhost/webviviet/assets/img/banner_m3.jpg', '', 3, b'00000000001'),
(5, 'assets/img/banner_m4.jpg', '', 4, b'00000000001'),
(6, 'assets/img/banner_m5.jpeg', '', 5, b'00000000001'),
(9, 'assets/img/banner_m6.jpg', '', 6, b'00000000001');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `id_cmt` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `comments`
--

INSERT INTO `comments` (`id_cmt`, `recipe_id`, `name`, `comment`, `created_at`) VALUES
(23, 8, 'Thu Trang', 'Tuyệt vời!', '2025-05-06 09:24:00'),
(24, 8, 'Hùng', 'Món ăn hấp dẫn!', '2025-05-06 09:24:18'),
(25, 8, 'Tuấn', 'Món ăn khá ổn', '2025-05-06 09:26:04'),
(26, 8, 'Hồng Nhung', 'Tôi đã làm được!', '2025-05-06 09:26:38'),
(27, 8, 'Dung', 'Hướng dẫn dễ hiểu', '2025-05-06 09:27:47'),
(29, 3, 'Thu Trang', 'Mình đã làm thử món mì Quảng theo hướng dẫn trên trang và thật sự rất hài lòng! Các bước trình bày rõ ràng, dễ hiểu, nguyên liệu cũng dễ tìm nên mình nấu thành công ngay từ lần đầu.', '2025-05-06 15:32:48'),
(30, 3, 'Minh Quân', 'Trang hướng dẫn này thật sự rất hữu ích, giúp mình hiểu rõ hơn về cách nấu món mì Quảng đúng chuẩn Đại Lộc. Mỗi bước đều được mô tả chi tiết, lại có hình minh họa nên mình theo dõi rất dễ. Món ăn sau khi hoàn thành có hương vị đặc trưng, đúng như mình từng ăn ở Quảng Nam.', '2025-05-06 15:33:23'),
(31, 3, 'Đức Tuấn', 'Cảm ơn bài viết đã giúp mình tự tin vào bếp nấu món mì Quảng cho cả nhà cùng thưởng thức. Hương vị thơm ngon, phần nước sốt sánh đậm cùng thịt và tôm thấm vị khiến ai ăn cũng khen. Mình đặc biệt thích cách trình bày món ăn trên trang, nhìn hấp dẫn và gần gũi. Rất mong có thêm nhiều công thức chất lượng như thế này trong tương lai!', '2025-05-06 15:34:13'),
(32, 14, 'Hồng Nhung', 'Hướng dẫn nấu món cơm tấm trên trang rất chi tiết và dễ làm theo, mình đã thử nấu và thành công ngay lần đầu tiên! Từng phần như sườn, bì, chả đều được trình bày rõ ràng, nhất là phần nước mắm chua ngọt rất đúng vị. Cả nhà mình đều khen ngon và không ngờ cơm tấm tự làm lại ngon không thua ngoài tiệm.', '2025-05-06 15:37:50'),
(33, 14, 'Ngọc', 'Mình rất ấn tượng với cách trình bày từng bước trong bài hướng dẫn, từ cách ướp sườn cho đến bí quyết nấu cơm cho tơi và mềm. Đặc biệt, phần nước mắm pha đúng tỉ lệ giúp món ăn đậm đà và hài hòa. Sau khi làm xong, mình thấy như đang ăn một phần cơm tấm đúng chuẩn Sài Gòn tại nhà.', '2025-05-06 15:38:38'),
(34, 14, 'Hằng', 'Trang hướng dẫn món cơm tấm rất công phu, không chỉ giúp mình biết cách nấu mà còn hiểu thêm về tinh túy của món ăn này. Mình thích nhất là phần chia sẻ mẹo nướng sườn để giữ độ mềm và không bị khô. Cơm, sườn, bì, chả và nước mắm kết hợp lại đúng chất cơm tấm truyền thống. Mong trang sẽ tiếp tục chia sẻ thêm nhiều món ngon khác nữa nhé!', '2025-05-06 15:39:42'),
(35, 8, 'Mai Nhi', 'Món phở bò rất ngon, chuẩn vị Bắc, cảm ơn Vị Việt!', '2025-05-06 18:02:41'),
(36, 8, 'Minh Anh', 'Tôi luôn tin tưởng Vị Việt, làm theo hướng dẫn và đã thành công nấu được tô phở chất lượng, đậm đà', '2025-05-06 18:03:36'),
(37, 8, 'Bích Ngọc', 'Món ăn khá ổn, hợp khẩu vị của tôi', '2025-05-06 18:04:27'),
(42, 8, 'Minh Toàn', 'Bình luận mới món ngon', '2025-05-06 18:52:20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comment_ratings`
--

CREATE TABLE `comment_ratings` (
  `id_comment_rating` int(11) NOT NULL,
  `comment_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `comment_ratings`
--

INSERT INTO `comment_ratings` (`id_comment_rating`, `comment_id`, `rating`) VALUES
(43, 45, 5),
(58, 60, 5),
(64, 66, 5),
(69, 61, 5),
(92, 23, 5),
(93, 24, 5),
(94, 25, 4),
(95, 26, 5),
(96, 27, 5),
(98, 29, 5),
(99, 30, 5),
(100, 31, 5),
(101, 32, 5),
(102, 33, 5),
(103, 34, 5),
(104, 35, 5),
(105, 36, 5),
(106, 37, 4),
(111, 42, 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `id_demuc`
--

CREATE TABLE `id_demuc` (
  `id_de_muc` int(11) NOT NULL,
  `ten_de_muc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `id_demuc`
--

INSERT INTO `id_demuc` (`id_de_muc`, `ten_de_muc`) VALUES
(1, 'CÔNG THỨC NỔI BẬT'),
(2, 'BÀI ĐĂNG MỚI NHẤT');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_an`
--

CREATE TABLE `mon_an` (
  `id_monan` int(11) NOT NULL,
  `recipe_id` int(11) DEFAULT NULL,
  `hinh_anh` varchar(255) NOT NULL,
  `tieu_de` text NOT NULL,
  `nguon_dang` text NOT NULL DEFAULT ' by Vị Việt',
  `ngay_dang` date NOT NULL,
  `hide` bit(1) NOT NULL,
  `order` int(11) NOT NULL,
  `xem_them` varchar(255) NOT NULL,
  `mo_ta_ngan` text NOT NULL,
  `id_de_muc` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `mon_an`
--

INSERT INTO `mon_an` (`id_monan`, `recipe_id`, `hinh_anh`, `tieu_de`, `nguon_dang`, `ngay_dang`, `hide`, `order`, `xem_them`, `mo_ta_ngan`, `id_de_muc`) VALUES
(1, 8, 'img/Pho.jpg', 'CÁCH NẤU PHỞ BÒ HÀ NỘI - TINH HOA ẨM THỰC VIỆT!', ' by Vị Việt', '2025-03-02', b'0', 1, '', 'Phở bò Hà Nội với nước dùng trong, đậm đà vị xương hầm, kết hợp với bánh phở dai mềm, thịt bò tái chín, hành lá và rau thơm. Cùng học cách nấu phở bò ngon chuẩn vị Hà Nội nào!', 1),
(2, 14, 'img/Comtam.jpg', 'CÁCH LÀM CƠM TẤM SƯỜN NƯỚNG - CHUẨN VỊ SÀI GÒN!', ' by Vị Việt', '2025-03-18', b'0', 2, '', 'Cơm tấm Sài Gòn với hạt cơm tơi xốp, sườn nướng mềm ngọt, nước mắm chua ngọt hấp dẫn, ăn kèm đồ chua và mỡ hành. Học ngay cách làm để thưởng thức tại nhà nhé!', 1),
(3, 4, 'img/Bunbohue.jpg', 'CÁCH NẤU BÚN BÒ HUẾ- ĐẬM ĐÀ CHUẨN VỊ HUẾ!', ' by Vị Việt', '2025-03-24', b'0', 3, '', 'Bún bò Huế với nước dùng cay nồng, đậm đà vị mắm ruốc, kết hợp với thịt bò mềm thơm, giò heo béo ngậy và sợi bún dai ngon. Hãy cùng khám phá công thức nấu bún bò Huế ngon chuẩn vị!', 1),
(4, 12, 'img/bunriu.jpg', 'CÁCH LÀM BÚN RIÊU CUA CHUẨN VỊ BẮC, THƠM NGON KHÓ CƯỠNG!', ' by Vị Việt', '2025-04-10', b'0', 4, '', 'Cách làm bún riêu cua chuẩn vị Bắc, thơm ngon khó cưỡng! Một bát bún riêu đậm đà với nước dùng chua thanh từ cà chua, gạch cua béo ngậy và đậu phụ giòn tan chắc chắn sẽ làm hài lòng cả nhà. Cùng vào bếp để thực hiện ngay nào!', 2),
(5, 2, 'img/banhxeo.webp', 'CÔNG THỨC LÀM BÁNH XÈO MIỀN TRUNG GIÒN RỤM,VÀNG ƯƠM!', ' by Vị Việt', '2025-04-11', b'0', 5, '', 'Bánh xèo miền Trung với lớp vỏ giòn rụm, nhân tôm thịt đậm đà, ăn kèm rau sống và nước chấm chua ngọt cực kỳ hấp dẫn. Nếu bạn muốn tự tay làm món này tại nhà, đừng bỏ lỡ công thức chi tiết này nhé!', 2),
(6, 5, 'img/canhchua.jpg', 'CANH CHUA CÁ LÓC MIỀN NAM - THANH MÁT, ĐẬM ĐÀ HƯƠNG VỊ!', ' by Vị Việt', '2025-04-10', b'0', 6, '', 'Canh chua cá lóc là món ăn đặc trưng của miền Nam, có vị chua thanh từ me, ngọt dịu từ cá lóc tươi và hương thơm đặc trưng từ rau thơm. Cùng tìm hiểu bí quyết để có món canh chua cá lóc ngon đúng điệu nhé!', 2),
(7, 6, 'img/goiga.webp', 'CÔNG THỨC LÀM GỎI GÀ MĂNG CỤT - MÓN ĐẶC SẢN MỚI GÂY SỐT', ' by Vị Việt', '2025-04-15', b'0', 7, '', 'Gỏi gà măng cụt đang trở thành món ăn hot được nhiều người săn đón. Sự kết hợp giữa thịt gà dai ngọt, măng cụt giòn giòn, nước mắm chua cay đậm đà chắc chắn sẽ làm bữa ăn của bạn thêm hấp dẫn!', 2),
(8, 19, 'img/banhmibokho.jpg', 'CÁCH NẤU BÁNH MÌ BÒ KHO ĐẬM ĐÀ, THƠM NỨC MŨI', ' by Vị Việt', '2025-04-16', b'0', 8, '', 'Bò kho là món ăn thơm ngon với thịt bò mềm, nước dùng đậm đà, dậy mùi sả và quế hồi. Món này ăn kèm bánh mì nóng giòn là chuẩn vị. Hãy cùng tìm hiểu công thức nấu bò kho cực ngon nhé!', 2),
(9, 10, 'img/banhcuon.jpg', 'CÔNG THỨC LÀM BÁNH CUỐN TRANH TRÌ MỀM MỊN, CHUẨN VỊ HÀ NỘI', ' by Vị Việt', '2025-04-17', b'0', 9, '', 'Bánh cuốn Thanh Trì với lớp vỏ mỏng mịn, nhân thịt thơm ngon ăn kèm nước mắm chua ngọt và chả quế tạo nên hương vị khó quên. Cùng khám phá bí quyết làm món bánh cuốn mềm ngon ngay tại nhà!', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_an_bac_trung_nam`
--

CREATE TABLE `mon_an_bac_trung_nam` (
  `id` int(11) NOT NULL,
  `ten_mon` varchar(255) NOT NULL,
  `mo_ta` text NOT NULL,
  `hinh_anh` varchar(255) NOT NULL,
  `khu_vuc` varchar(50) NOT NULL,
  `hide` bit(1) NOT NULL,
  `order_index` int(11) NOT NULL,
  `ngaytao` datetime NOT NULL DEFAULT current_timestamp(),
  `recipe_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `mon_an_bac_trung_nam`
--

INSERT INTO `mon_an_bac_trung_nam` (`id`, `ten_mon`, `mo_ta`, `hinh_anh`, `khu_vuc`, `hide`, `order_index`, `ngaytao`, `recipe_id`) VALUES
(1, 'Phở bò Hà Nội', 'Phở bò Hà Nội là biểu tượng ẩm thực truyền thống, mang hương vị tinh tế và đậm đà. Nước dùng ninh kỹ, hòa quyện với bánh phở mềm dai và thịt bò thơm ngon. Mỗi tô phở như một tác phẩm nghệ thuật kể câu chuyện văn hóa, truyền tải cảm xúc ấm áp qua hương vị. Thực khách say mê khi thưởng thức, như lạc vào không gian ẩm thực trữ tình.', 'assets/Pho.jpeg', 'Bac', b'0', 1, '2025-04-19 00:18:37', 8),
(7, 'Chả cá Hà Thành ', 'Chả cá Hà Thành là biểu tượng ẩm thực của Hà Nội, mang hương vị độc đáo và đậm đà. Miếng cá được ướp gia vị tỉ mỉ, rồi chiên vàng giòn, giữ trọn vị ngọt tự nhiên. Sự hòa quyện giữa cá tươi, bún mềm, rau thơm tươi mát và mắm tôm đặc trưng tạo nên trải nghiệm ẩm thực khó quên. Mỗi miếng chả cá thể hiện sự tinh tế của những nghệ nhân ẩm thực truyền thống.', 'assets/Chaca.jpg', 'Bac', b'0', 2, '2025-04-19 07:27:47', 9),
(8, 'Bánh cuốn Thanh Trì', 'Bánh cuốn Thanh Trì là tuyệt tác ẩm thực với lớp bánh mỏng manh, mềm mại và đượm hương gạo thơm ngát. Mỗi miếng bánh như khắc họa sự tinh tế của nghệ thuật ẩm thực, mang lại cảm giác nhẹ nhàng và thanh tao. Khi chấm với nước mắm pha chua ngọt, bánh cuốn trở nên đậm đà và lôi cuốn vị giác. Kết hợp chả quế giòn tan, rau sống là trải nghiệm ẩm thực độc đáo.\r\n\r\n', 'assets/BanhcuonThanhTri.jpeg', 'Bac', b'0', 3, '2025-04-19 07:29:13', 10),
(9, 'Xôi xéo', 'Xôi xéo là lựa chọn sáng tạo cho bữa sáng, với hạt xôi dẻo thơm kết hợp cùng lớp đỗ xanh bùi bùi. Hành phi vàng ruộm và mỡ hành thơm nức tô điểm món ăn, tạo nên hương vị độc đáo và khó quên. Mỗi miếng xôi thể hiện nét truyền thống cùng sự sáng tạo tinh tế trong phối hợp nguyên liệu. Xôi xéo, biểu tượng ẩm thực Hà Nội, chinh phục thực khách lần đầu thưởng thức.', 'assets/Xoi.jpg', 'Bac', b'0', 6, '2025-04-19 07:31:47', 13),
(10, 'Bún chả Hà Nội', 'Bún chả Hà Nội là bản giao hưởng của hương vị, với thịt nướng cháy cạnh thơm lừng và bún tươi mát. Nước mắm chua ngọt, dưa góp giòn rụm hòa quyện tạo nên sự cân bằng tuyệt vời cho mỗi miếng thịt. Hương vị truyền thống được thể hiện qua chi tiết tinh xảo, khiến món ăn trở thành dấu ấn của Hà Nội. Thực khách được trải nghiệm ẩm thực trọn vẹn, đậm chất dân tộc.', 'assets/BunCha.jpeg', 'Bac', b'0', 4, '2025-04-19 07:33:30', 11),
(11, 'Bún riêu cua', 'Bún riêu cua là sự hòa quyện độc đáo của gạch cua, cà chua tươi chua và mắm tôm đậm đà. Nước dùng chua thanh, béo nhẹ mang lại cảm giác tươi mát và tràn đầy sức sống. Mỗi muỗng nước dùng như kể lên câu chuyện của biển cả và hồn quê, đậm đà mê hoặc thực khách. Món ăn này là trải nghiệm ẩm thực tinh tế, khiến ai thưởng thức cũng phải trầm trồ.', 'assets/BunRieu.jpg', 'Bac', b'0', 5, '2025-04-19 07:35:02', 12),
(12, 'Bánh xèo', 'Bánh xèo trứ danh mang hương vị dân dã với lớp vỏ giòn rụm, vàng óng và mùi bột gạo đặc trưng. Nhân tôm, thịt và giá đỗ hòa quyện tạo vị béo ngậy, hài hòa. Ăn kèm rau sống và nước mắm chua ngọt, món say lòng thực khách.', 'assets/banhxeo.png', 'Trung', b'0', 1, '2025-04-19 07:44:39', 2),
(13, 'Mì Quảng Đại Lộc', 'Mì Quảng Đại Lộc thu hút thực khách bởi sợi mì mềm mịn, nước dùng sánh đậm đà, hòa quyện của tôm, thịt ram thơm béo. Đậu phộng rang bùi cùng bánh tráng giòn tan tạo điểm nhấn. Khi trộn đều, hương vị hài hòa khẳng định ẩm thực Quảng.', 'assets/miquang.jpeg', 'Trung', b'0', 2, '2025-04-19 07:46:25', 3),
(14, 'Bún bò Huế', 'Bún bò Huế quyến rũ thực khách nhờ nước dùng đậm đà, hương sả thơm nồng và chút cay kích thích vị giác. Sợi bún to, thịt bò mềm cùng chả cua béo tạo nên hương vị tròn đầy, cuốn hút. Món ăn là nét đẹp truyền thống Huế.', 'assets/bunbo.jpeg', 'Trung', b'0', 3, '2025-04-19 07:47:18', 4),
(16, 'Canh chua cá bớp', 'Canh chua cá bớp hài hòa vị chua của me, ngọt dịu từ cá tươi và hương thơm rau. Nước canh trong, béo nhẹ từ cá bớp kết hợp cơm nóng tạo cảm giác thanh mát, bổ dưỡng, sảng khoái. Món ăn làm say lòng ai thưởng thức, vô cùng dễ chịu.', 'assets/canhchua.png', 'Trung', b'0', 4, '2025-04-19 07:48:18', 5),
(17, 'Gỏi gà măng cụt', 'Gỏi gà măng cụt kết hợp gà ta xé phay mềm mại với măng cụt giòn ngọt. Nước trộn chua ngọt thấm đẫm, hòa cùng rau thơm tươi và đậu phộng rang giòn tạo nên vị tươi mát, giòn tan và hấp dẫn. Chinh phục mọi thực khách, rất đậm.', 'assets/goiga.jpeg', 'Trung', b'0', 5, '2025-04-19 07:49:04', 6),
(18, 'Bánh bột lọc', 'Bánh bột lọc với lớp vỏ trong suốt, dai mềm bao bọc nhân tôm thịt đậm đà. Khi ăn, chấm cùng nước mắm cay ngọt hòa quyện vị bùi của nhân và độ dai của vỏ, tạo nên hương vị độc đáo, hấp dẫn. Món ăn rất say lòng người.', 'assets/banhbotloc.png', 'Trung', b'0', 6, '2025-04-19 07:49:46', 7),
(19, 'Cơm tấm', 'Cơm tấm sườn là món ăn truyền thống của miền Nam, kết hợp giữa cơm tấm dẻo thơm và sườn nướng giòn rụm, được tẩm ướp gia vị tinh tế. Hương vị đậm đà, ngọt bùi hòa quyện cùng rau sống, nước mắm chua ngọt làm say lòng thực khách.', 'assets/comtam.jpeg', 'Nam', b'0', 1, '2025-04-19 07:55:53', 14),
(20, 'Bánh mì bò kho', 'Bánh mì bò kho là món ăn đường phố hấp dẫn với lớp bánh mì giòn tan bên ngoài và nhân bò kho đậm đà, ngọt bùi bên trong. Hương vị thơm lừng cùng gia vị đặc trưng làm cho mỗi ổ bánh mì trở nên quyến rũ, khó quên.', 'assets/banhmibokho.jpeg', 'Nam', b'0', 2, '2025-04-19 07:56:56', 15),
(21, 'Lẩu mắm miền Tây', 'Lẩu mắm miền Tây là món ăn truyền thống đặc sắc, với nước lẩu đậm đà và vị mắm độc đáo. Thịt cá, tôm, rau muống cùng các loại rau sống tạo nên hương vị phong phú, làm say lòng tín đồ ẩm thực miền Tây và chinh phục khách.', 'assets/laumam.jpeg', 'Nam', b'0', 3, '2025-04-19 07:57:40', 16),
(22, 'Bánh canh cua', 'Bánh canh cua là món ăn miền Trung đậm đà, với sợi bánh canh dai mềm và nước dùng ngọt bùi từ cua tươi. Hương vị hòa quyện giữa vị biển và gia vị truyền thống, tạo nên món ăn đậm chất địa phương, làm say lòng thực khách rất.', 'assets/banhcanhcua.jpeg', 'Nam', b'0', 4, '2025-04-19 07:59:29', 17),
(23, 'Hủ tiếu Nam Vang\r\n', 'Hủ tiếu Nam Vang là món ăn đặc trưng của người Hoa, với nước dùng thanh ngọt, sợi hủ tiếu dai mềm và topping đa dạng gồm tôm, thịt và hành lá. Hương vị hòa quyện, mang đậm bản sắc dân tộc, làm say lòng thực khách phong phú rõ.', 'assets/hutieu.png', 'Nam', b'0', 5, '2025-04-19 08:00:58', 18),
(24, 'Cá kho tộ', 'Cá kho tộ là món ăn truyền thống của Việt Nam, nơi cá tươi được kho trong nồi đất sôi lửa, đậm đà vị mặn, ngọt, cay nhẹ và béo bùi. Món ăn mang hương vị quê hương, tinh tế và đậm chất dân gian, chinh phục mọi thực khách.', 'assets/cakhoto.jpeg', 'Nam', b'0', 6, '2025-04-19 08:01:53', 19);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `recipes`
--

CREATE TABLE `recipes` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `hide` tinyint(4) DEFAULT 0,
  `date_created` datetime DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `recipes`
--

INSERT INTO `recipes` (`id`, `title`, `banner_image`, `description`, `slug`, `hide`, `date_created`, `date_updated`, `views`) VALUES
(2, 'Cách Làm Bánh Xèo Miền Trung Cực Hấp Dẫn, Chuẩn Vị Tại Nhà', 'assets/banhxeo.png', 'Bánh xèo là một trong những đặc sản không thể không nhắc đến của ẩm thực miền Trung. Chỉ đơn giản là vị béo bùi của bột gạo, kết hợp cùng vị ngọt thơm từ thịt, tôm, giá và vị mằn mặn ngọt ngọt của nước chấm nhưng món ăn dân dã này đã lấy lòng biết bao nhiêu thực khách khó tính. Lưu ngay cách làm bánh xèo miền Trung mà Vị Việt chia sẻ trong bài viết dưới đây để vào bếp trổ tài cho gia đình thưởng thức nhé!', '', 0, NULL, NULL, 10),
(3, 'Mì Quảng – Nét Tinh Tế Của Ẩm Thực Miền Trung ', 'assets/miquang.jpeg', 'Mì Quảng là một món ngon trứ danh của vùng đất Quảng Nam bình dị. Từ lâu mì Quảng đã được nhiều thực khách sành ẩm thực yêu thích bởi hương vị thơm ngon, đậm đà.\r\n Sự kết hợp hoàn hảo giữa sợi mì vàng óng với thịt gà thơm mềm, đậu phộng béo bùi và rau thơm quyện trong nước sốt sánh quyện, đậm đà sẵn sàng chinh phục khẩu vị của bất kì thực khách khó tính nào. Đặc trưng của món mì Quảng là phải dùng với bánh đa nướng giòn tan mới trọn vị ngon. Món ăn dân dã nhưng mang đậm nét tinh tế ẩm thực miền Trung và trở thành đặc sản của mảnh đất bình dị này. Cùng khám phá cách nấu mì Quảng chuẩn vị với công thức đơn giản sau đây.', '', 0, NULL, NULL, 18),
(4, 'Cách Nấu Bún Bò Huế Ngon – Làm Đơn Giản, Chuẩn Nguyên Liệu & Vị', 'assets/img/Bunbohue.jpg', 'Cách nấu bún bò Huế thơm ngon từ Vị Việt hướng dẫn dưới đây sẽ giúp bạn có thể tự tay làm những tô bún hấp dẫn đổi vị cho bữa ăn của mình. Bún bò Huế ngon là phải có nước dùng thơm trong, đậm vị để hòa quyện thật chặt với các thành phần ăn kèm.\r\n\r\nNếu như bạn đang tìm một công thức chuẩn để học nấu bún bò Huế ngon thì đây sẽ là lựa chọn tốt nhất cho bạn. Để món bún bò Huế được hoàn hảo thì không thể thiếu những nguyên liệu đặc trưng như mắm ruốc, chả lá, ớt xanh… Không cần quá lo lắng, bạn có thể tìm được tất cả những nguyên liệu tại chợ Phường 11 (còn có tên gọi là chợ bà Hoa, chợ miền Trung) trên đường Trần Mai Ninh, thuộc quận Tân Bình. Tại đây có bán tất cả các nguyên liệu bạn cần để nấu món bún bò Huế và các đặc sản miền Trung khác. Giờ thì bắt tay vào học nấu ăn gia đình thôi nào.', '', 0, NULL, NULL, 2),
(5, 'CÔNG THỨC NẤU CANH CHUA CÁ BỚP NGON TUYỆT CHO BỮA ĂN THÊM HẤP DẪN.', 'assets/img/canhchua.jpg', 'Canh chua cá bớp không chỉ là món ăn ngon lành, thanh mát trong ngày hè nóng nực mà còn rất hợp mỗi khi đông về. Còn gì bằng khi cùng quây quần gia đình và thưởng thức cá bớp nấu canh chua nóng hổi phải không nào? Mời bạn cùng tìm hiểu cách nấu canh chua cá bớp chuẩn vị dưới đây nhé.\r\n\r\nCanh chua cá bớp có vị chua thanh của nước dùng, vị ngọt nhẹ của từng thớ cá chắc mềm. Bạn có thể làm canh ăn với cơm hoặc dùng kèm bún cũng rất hợp. Cá bớp nấu chua khá bổ dưỡng, bổ sung nhiều vitamin, đặc biệt là vitamin C cùng nhiều chất dinh dưỡng khác rất tốt cho sức khỏe. Bạn đang muốn thay đổi thực đơn bữa ăn gia đình mình bằng một món canh chua nhưng chưa biết cá gì nấu canh chua ngon? Vậy thì còn chần chừ gì, cùng chúng tôi xắn tay áo và vào bếp trổ tài ngay thôi.', '', 0, NULL, NULL, 0),
(6, 'CÁCH LÀM GỎI GÀ MĂNG CỤT GIÒN NGON, ĐỘC LẠ', 'assets/img/goiga.webp', 'Trend gỏi gà măng cụt vẫn chưa có dấu hiệu hạ nhiệt, nhiều người tìm kiếm công thức chế biến hoặc quán bán để thưởng thức món ăn độc lạ này. Được làm từ những quả măng cụt xanh nhưng hoàn toàn không bị chát hay đắng, ngược lại khi kết hợp cùng thịt gà và những gia vị cơ bản khác lại giòn, chua mát, ngọt nhẹ rất hấp dẫn. Nếu muốn thử hương vị mới lạ này, bạn có thể thử ngay cách làm được hướng dẫn ngay dưới đây từ Vị Việt', '', 0, NULL, NULL, 0),
(7, 'HÉ LỘ BÍ QUYẾT LÀM BÁNH BỘT LỌC NGON CHUẨN VỊ ĐẤT HUẾ', 'assets/img/banhbotloc.png', 'Bánh bột lọc dân dã từ lâu đã là món ăn ngon được nhiều người yêu thích, đây cũng được xem là biểu tượng ẩm thực dân gian Huế. Tuy mang hương vị đặc biệt, thế nhưng cách làm bánh bột lọc lại không quá khó, bạn có thể tự làm tại nhà để chiêu đãi người thân, bạn bè với hướng dẫn chi tiết dưới đây của Vị Việt nhé.\r\n\r\nBánh bột lọc là món ăn nổi tiếng trong ẩm thực Huế, thế nhưng món bánh này lại cực kỳ “khiêm tốn” từ cách sử dụng nguyên liệu quen thuộc cho đến cách chế biến đơn giản. Nếu đã một lần được thưởng thức món bánh nay, bạn sẽ không thể quên được hương vị đậm đà, chút dai dai hòa quyện của phần nhân và vỏ bánh. Chấm thêm chút nước mắm chua ngọt càng làm món ăn này trở nên hấp dẫn hơn.', '', 0, NULL, NULL, 0),
(8, 'CÁCH NẤU PHỞ BÒ - CÔNG THỨC LÀM CHUẨN GIA VỊ, NGUYÊN LIỆU.', 'assets/img/pho.jpg', 'Từ lâu, phở bò là món ăn truyền thống góp phần đưa Việt Nam tiến xa hơn trên bản đồ ẩm thực thế giới. Phở xuất phát từ dân gian, khởi đầu là những gánh phở rong phục vụ cho dân nghèo sau dần dần mới lên ngôi bán ở quán, cửa tiệm rồi đến nhà hàng. Ra đời tại vùng đồng bằng châu thổ sông Hồng rồi tiến vào Nam theo dòng người di cư. Ngày nay, không chỉ tại Việt Nam mà bạn cũng có thể thưởng thức phở bò tại nhiều quốc gia trên thế giới. Phở trở thành lựa chọn hàng đầu của người Việt cho bữa sáng thậm chí là bữa trưa, bữa tối… Để nấu phở bò ngon, chuẩn vị, bạn chỉ cần một số bí quyết và mẹo nhỏ là đã có thể thành công.', '', 0, NULL, NULL, 176),
(9, 'CÁCH LÀM CHẢ CÁ LÃ VỌNG NGON, ĐẬM ĐÀ, CHUẨN VỊ HÀ NỘI', 'assets/Chaca.jpg', 'Bên cạnh bún chả, xôi xéo, bún đậu mắm tôm… thì món chả cá Lã Vọng cũng là một nét tinh túy trong ẩm thực Hà thành. Chả cá mềm thơm chấm cùng với mắm tôm đậm đà, thơm ngon, rất hấp dẫn.\r\nMiếng chả cá vàng thơm, thơm mùi riềng và nghệ, hòa quyện với vị cay nồng của hành lá và thì là, kết hợp cùng vị đậm đà của mắm tôm, khiến ai ăn một lần cũng đều nhớ mãi. Ngày nay, bạn có thể dễ dàng bắt gặp nhiều nhà hàng, quán ăn bán món đặc sản này trên khắp phố phường Hà Nội hoặc các tỉnh thành khác trên cả nước. Hôm nay mời bạn cùng vào bếp với Vị Việt để khám phá cách chế biến chả cá Lã Vọng chuẩn vị Hà Nội nhé!', '', 0, NULL, NULL, 3),
(10, 'CÁCH LÀM BÁNH CUỐN BẰNG CHẢO CHỐNG DÍNH CHO BỮA SÁNG CỰC DỄ', 'assets/img/banhcuon2.jpg', 'Bánh cuốn có từ thời Hùng Vương thứ 18, nổi tiếng nhất là bánh cuốn Thanh Trì, Hà Nội. Ngày nay, bánh cuốn hiện diện ở khắp các tỉnh thành, là bữa sáng rất được yêu thích. Hương vị bình dị, thân thuộc nhưng không kém phần tinh tế, độc đáo của món bánh này đã làm siêu lòng bao thực khách trong và ngoài nước. Cách làm bánh cuốn cũng không quá phức tạp nên bạn hoàn toàn có thể tự làm tại nhà với hướng dẫn dưới đây.', '', 0, NULL, NULL, 3),
(11, 'HỌC CÁCH LÀM BÚN CHẢ HÀ NỘI THƠM NGON, TRỌN VỊ', 'assets/img/buncha1.jpg', 'Ngày nay, rất nhiều nơi trên thế giới đều đã biết đến món bún chả Hà Nội – món ngon truyền thống trứ danh của người Việt liên tục xuất hiện trên những bảng xếp hạng ẩm thực ngon nhất của các báo, tạp chí, website du lịch uy tín trong và ngoài nước. Đặc biệt, sự kiện cựu tổng thống Obama ăn bún chả tại Hà Nội cùng đầu bếp, người dẫn chương trình truyền hình nổi tiếng của Mỹ – Anthony Bourdain đã góp phần đưa tên tuổi món bún chả Hà Nội được biết đến rộng rãi hơn một cách bất ngờ. Đây là một trong những món ăn mang đậm phong vị ẩm thực Việt mà dù trải qua biết bao thăng trầm lịch sử vẫn vẹn nguyên với những nét đẹp đẹp bình dị cùng hương vị rất riêng và độc đáo.', '', 0, NULL, NULL, 0),
(12, 'CÁCH NẤU BÚN RIÊU CUA ĐỒNG THƠM NGON, ĐẬM ĐÀ, CHUẨN VỊ', 'assets/img/bunriu1.jpg', 'Cách nấu bún riêu cua đồng từ A – Z được hướng dẫn dưới đây sẽ giúp bạn có ngay một món ăn ngon dân dã, thơm ngon. Nước dùng thơm ngọt tự nhiên hòa quyện với riêu cua béo ngậy ăn kèm với nhiều nguyên liệu khác sẽ tạo nên một món bún tuyệt vời.\r\nNấu bún riêu cua không khó nhưng quan trọng là bạn phải có bí quyết để tạo nên nước dùng ngọt, trong, thanh tự nhiên làm bật lên hương vị dân dã vốn có của món ăn. Với các bước hướng dẫn nấu bún riêu cua đồng dưới đây từ Vị Việt, bạn sẽ làm được những tô bún thơm ngon, bắt mắt.', '', 0, NULL, NULL, 3),
(13, 'CUỐI TUẦN VÀO BẾP VỚI CÁCH LÀM MÓN XÔI XÉO CHO GIA ĐÌNH', 'assets/img/xoixeo1.jpg', 'Xôi xéo dần trở thành món ăn quen thuộc của người Việt, đặc biệt rất được người Hà Nội yêu thích. Với cách làm xôi xéo sau đây, bạn có thể tự tay làm xôi xéo cho bữa ăn sáng của gia đình. Sự hòa trộn tinh tế mà quyến rũ giữa sắc vàng tươi của nếp, vàng nhạt của đậu xanh chín mềm cùng hành phi vàng sậm, giòn tan, tạo nên một món xôi vô cùng thơm ngon.', '', 0, NULL, NULL, 0),
(14, 'CÁCH LÀM CƠM TẤM SƯỜN BÌ CHẢ NGON TUYỆT!\r\n', 'assets/img/Comtam.jpg', 'Cơm Tấm là món ăn phổ biến ở miền Nam, đặc biệt là vào mỗi buổi sáng và buổi tối, trên con đường tấp nập đều thoang thoảng hương vị của sườn nướng. Thịt nướng được ướp thơm lừng, nướng vàng óng cùng nước mắm ngon tuyệt đã tạo nên một món ăn cực kì thơm ngon khiến ăn đã thử một lần chắc chắn sẽ không quên được hương vị ấy. Hãy xem ngay công thức dưới đây để có thể tự làm cho gia đình mình một món Cơm Tấm thật ngon nhé!', '', 0, NULL, NULL, 20),
(15, 'CÁCH NẤU BÒ KHO BÁNH MÌ NGON - NGUYÊN LIỆU, GIA VỊ, CÁCH LÀM', 'assets/img/bokho.webp', 'Cách nấu bò kho với phần thịt bò mềm, thơm, thấm đều các loại gia vị, thảo mộc hòa quyện trong nước xốt sóng sánh dưới đây sẽ giúp bạn có ngay món ăn ngon. Bò kho là món ăn có lịch sử lâu đời. Chúng xuất hiện từ những năm 60 tại Sài Gòn và dần trở thành món đặc sắc trong ẩm thực Việt.\r\n', '', 0, NULL, NULL, 21),
(16, 'HƯỚNG DẪN CÁCH LÀM LẨU MẮM NGON, CHUẨN VỊ', 'assets/img/laumam1.webp', 'Lẩu mắm là một món ăn ngon hấp dẫn của vùng sông nước Miền Tây. Với hương vị đậm đà từ sự kết hợp của các nguyên liệu dân dã như mắm, cá, mực, thịt, cà tím, và các loại rau, cùng với cách nấu lẩu mắm mà DTBTAAu chia sẻ dưới đây hứa hẹn thực đơn gia đình sẽ có thêm nhiều sự thú vị.\r\nMắm cá linh, cá sặc, là một phần ẩm thực dân dã không thể thiếu của người của văn hóa ẩm thực người dân miền Tây Nam Bộ. Vì vậy, lẩu mắm đang ngày càng được rất nhiều người ưa thích và phổ biến bởi mùi hương đặc trưng, khó cưỡng hòa quyện cùng nước lèo đậm đà. Lẩu mắm nhìn đầy ắp các nguyên liệu thịt, hải sản, rau củ thể hiện cho sự trù phú, đa dạng của đặc sản sông nước miền Tây. Nghe thôi đã thấy vô cùng hấp dẫn, hãy cùng nhanh tay vào bếp đi thôi.\r\n\r\n', '', 0, NULL, NULL, 19),
(17, 'CÁCH NẤU BÁNH CANH CUA NGON MÊ LY', 'assets/img/banhcanh1.jpg', 'Bánh canh cua là món ăn quen thuộc với nhiều người. Vị dai dai của sợi bánh, ngọt thanh của nước lèo và mùi thơm đặc trưng của thịt cua đã làm nên nhiều điều hấp dẫn cho món ăn này. Nếu muốn trổ tài nội trợ tại sao bạn không vào bếp và thực hiện ngay bánh canh cua cùng Vị Việt bên dưới?\r\nTuy cách làm khá đơn giản, không quá cầu kỳ nhưng hương vị của bánh canh cua luôn chiếm được cảm tình của nhiều người. Xì xụp húp một muỗng bánh canh cua bạn sẽ từ từ cảm nhận vị dai ngon của những cọng bánh, những thớ thịt cua trắng phau ngọt thơm tự nhiên cùng nước dùng thanh nhẹ. Bánh canh cua sẽ thêm ngon nếu như bạn “bỏ tay” một số bí quyết chế biến bên dưới đây để làm trọn vị hơn cho món ăn thuần Việt.', '', 0, NULL, NULL, 12),
(18, 'CÁCH NẤU HỦ TIẾU NAM VANG NGON, CHUẨN VỊ', 'assets/img/hutieu.png', 'Hủ tiếu nam vang là món ăn gắn bó lâu đời của người dân miền Nam. Chỉ với những sợi hủ tiếu dai ngon, nước lèo đậm thơm, hải sản tươi ngọt, thịt heo béo ngậy, món hủ tiếu Nam Vang cứ thế mà trường tồn suốt cả trăm năm nay trong lòng người dân miền Nam Bộ.\r\n\r\nTheo nhiều sử sách ghi chép lại, Hủ tiếu Nam Vang có nguồn gốc từ Campuchia, được du nhập vào Việt Nam từ hơn trăm năm trước. Ban đầu, hủ tiếu Nam Vang được chế biến rất đơn giản không có quá nhiều nguyên liệu như hiện nay nhưng về sau biến hóa cho phù hợp với khẩu vị của người Việt. Cái thú vị khi thưởng thức món ăn này đó chính là hỗn hợp ăn kèm hấp dẫn bao gồm: tôm khô, hành phi, hành lá và thịt bằm. Và sự tài tình của người đầu bếp chế biến món hủ tiếu Nam Vang nằm ở bí quyết nấu nước lèo chuẩn xác đến từng gia vị nêm nếm. Múc một muỗng nước lèo và thưởng thức, bạn sẽ cảm nhận vị ngọt được nấu từ xương ống, mực khô… hòa quyện vào nhau một cách nhịp nhàng, thơm ngon đến khó tả. Hãy cùng vào bếp và thực hiện món ăn theo công thức chuẩn từ đầu bếp chuyên nghiệp sau đây nhé!\r\n\r\n', '', 0, NULL, NULL, 11),
(19, 'CÁCH LÀM CÁ LÓC KHO TỘ MIỀN NAM KHÔNG TANH, ĐẬM VỊ', 'assets/img/cakhoto.jpeg', 'Cách làm cá lóc kho tộ thấm đều gia vị đậm đà, màu sắc bắt mắt ngon chuẩn vị miền Nam không quá khó ai cũng có thể dễ dàng thực hiện tại bếp ăn của mình. Dưới đây sẽ là một số bước hướng dẫn để bạn có thể hoàn chỉnh hương vị hơn cho món ăn đặc sắc này.\r\nCá lóc kho tộ ngon là có phần xốt kho sánh sệt, thấm đều vào từng thớ thịt cá để khi thưởng thức cùng cơm trắng càng trở nên cuốn hút vị giác. Tuy là một món ăn Việt Nam đơn giản, dân dã nhưng vô cùng hấp dẫn bởi sự tài tình trong cách tẩm ướp và kết hợp gia vị của ẩm thực truyền thống. Nếu là một người yêu thích những món kho, bạn đừng bỏ qua công thức làm cá kho tộ được hướng dẫn ngay dưới đây nhé!', '', 0, NULL, NULL, 10);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `recipe_ingredients`
--

CREATE TABLE `recipe_ingredients` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `order_index` int(11) NOT NULL DEFAULT 0,
  `hide` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `recipe_ingredients`
--

INSERT INTO `recipe_ingredients` (`id`, `section_id`, `name`, `order_index`, `hide`) VALUES
(1, 10, 'Bột gạo:', 1, 0),
(2, 10, 'Thịt heo:', 2, 0),
(3, 10, 'Giá đỗ: ', 3, 0),
(4, 10, 'Ớt, tỏi, hành tím, chanh, hành lá', 4, 0),
(5, 10, 'Gia vị: dầu ăn, sa tế, nước mắm, muối, đường, bột ngọt, tiêu xay', 5, 0),
(12, 10, 'Bột nghệ: 1 muỗng', 6, 0),
(13, 10, 'Tôm: 200gr', 7, 0),
(14, 10, '100ml bia', 8, 0),
(15, 10, 'Rau sống ăn kèm: xà lách, rau mùi, rau cải, húng quế, diếp cá, dưa leo…', 9, 0),
(20, 31, '2kg xương ống heo', 1, 0),
(21, 31, '700g bắp giò heo (nên chọn giò trước)', 2, 0),
(22, 31, 'Sả băm, tỏi, ớt xay mỗi loại 100g', 3, 0),
(23, 31, '200g hành tây', 4, 0),
(24, 31, '1 trái thơm chín', 5, 0),
(25, 31, 'Hành tím/ đầu hành lá, ngò rí xay mỗi loại 200g', 6, 0),
(26, 31, 'Cọng bún bò tươi', 7, 0),
(27, 31, '700g bắp bò', 8, 0),
(28, 31, '10 cây sả', 9, 0),
(29, 31, '100g ớt xanh', 10, 0),
(30, 31, '100g gừng', 11, 0),
(31, 31, '20 chả lá Huế', 12, 0),
(32, 31, 'Rau muống cọng, hoa chuối', 13, 0),
(33, 31, 'Gia vị nấu bún bò Huế: mắm ruốc Huế Bà Duệ, dầu màu điều, nước mắm, đường phèn, muối, dầu ăn', 14, 0),
(34, 39, 'Mì Quảng: 500 gram', 1, 0),
(35, 39, 'Củ nén: 50 gram', 2, 0),
(36, 39, 'Gà ta: 1,2 kg', 3, 0),
(37, 39, 'Trứng cút: 30 trái', 4, 0),
(38, 39, 'Bánh đa mè: 5 cái', 5, 0),
(39, 39, 'Cải bẹ xanh: 100 gram', 6, 0),
(40, 39, 'Bắp chuối: 200 gram', 7, 0),
(41, 39, 'Húng lủi và húng quế: 100 gram', 8, 0),
(42, 46, '300g cá bớp\r\n2 trái cà chua\r\n10g đậu bắp\r\n¼ trái thơm\r\n10g me\r\n15g ngò gai, thì là, hành lá\r\n1 muỗng canh hành tím băm\r\nGia vị: bột ngọt, hạt nêm, tiêu, nước mắm', 1, 0),
(43, 53, '1 con gà ta (khoảng 1.5kg)\r\n1kg măng cụt xanh\r\n½ trái chanh\r\n80g nước cốt chanh\r\n20g tỏi băm\r\n2g ớt sừng đỏ băm\r\n150g hành tây trắng hoặc tím\r\n50g tương ớt\r\n10g xí muội\r\n5g rau răm\r\n30g mè trắng rang vàng\r\n100g hạnh nhân rang vàng\r\nGia vị: bột thịt gà, đư', 1, 0),
(44, 62, '500g tôm đất\r\n250g thịt ba chỉ\r\nMuối, đường, bột ngọt, dầu ăn, tỏi, hành tím băm nhuyễn\r\nDầu điều\r\n400ml nước\r\n100ml dầu ăn\r\n500g bột năng\r\nMuối', 1, 0),
(45, 71, '2 kg xương ống bò\r\n1,2 kg bò phi lê\r\n0,7 kg bò bắp\r\n1 kg bánh phở\r\n400g hành tây\r\n200g sả cây\r\nHành tím\r\nThảo mộc nấu nước dùng: quế khô, thảo quả, vỏ quýt, hoa hồi, đinh hương, hạt ngò\r\nRau ăn kèm: hành lá, ngò gai, ngò rí, chanh, ớt, húng quế, rau ', 1, 0),
(46, 79, '500g phi lê cá lăng\r\nRau thì là\r\nHành lá\r\n40g riềng giã nhỏ\r\n500g bún\r\n50g đậu phộng rang\r\n2 trái ớt\r\n4 trái tắc\r\n2 củ hành tím\r\n2 cây sả\r\n1 củ nghệ\r\nDầu ăn\r\nGia vị: Mắm tôm, mẻ, muối, tiêu xay, đường, bột nghệ', 1, 0),
(47, 87, 'Bột gạo: 400 gram\r\nBột năng: 100 gram\r\nNước ấm: 1,2 lít\r\nMuối: 2 thìa café\r\nDầu ăn: 4 thìa canh\r\nThịt nạc dăm băm nhỏ: 500 gram\r\nHành tây băm nhuyễn, vắt ráo nước: 500 gram\r\nNấm mèo: 50 gram\r\nHành tím bằm: 50 gram\r\nDầu ăn: 450ml\r\nHành khô: 200 gram\r\n', 0, 0),
(48, 96, 'Hành tím, chanh, tỏi ớt, su hào hoặc đu đủ xanh, dưa chuột, cà rốt, rau sống ăn kèm\r\nHạt nêm, nước mắm, đường, dầu hào, giấm, mật ong (có thể bỏ qua nếu không có).\r\nThịt ba chỉ: 500g\r\n\r\n\r\nThịt nạc vai: 500g', 0, 0),
(49, 103, '1kg cua đồng\r\n50g tôm khô\r\n500g huyết heo đã hấp\r\n300g đậu hũ chiên (miếng vuông nhỏ)\r\n4 quả trứng vịt\r\n5 trái cà chua\r\n2 muỗng cà phê tỏi xay\r\n2 muỗng cà phê hành tím xay\r\n10g hành lá\r\nRau sống ăn kèm: xà lách, giá đỗ, rau muống bào, rau kinh giới', 0, 0),
(50, 112, '500g gạo nếp\r\n300g đậu xanh cà vỏ\r\n100g hành tím\r\nGia vị: bột nghệ, muối, nước mắm, dầu ăn', 1, 0),
(51, 121, '4 miếng sườn cốt lết heo vừa\r\n300g gạo tấm\r\n60g gạo trắng để làm thính\r\n100g bì heo\r\n3 quả trứng gà\r\n50g thịt nạc heo xay\r\n50g miến\r\nNấm mèo khô\r\n5 cây sả nhỏ\r\nTỏi băm, hành tím băm, ớt băm\r\nHành lá xắt nhuyễn\r\nRau ăn kèm: cà chua, dưa leo, cà rốt, củ cải', 1, 0),
(52, 133, '1kg thịt nạm bò\r\n300g hành tây\r\n300g cà rốt\r\n50ml bột năng pha loãng\r\n60g sả cây\r\n10g tỏi\r\n20g hành tím\r\n30g củ riềng\r\n20ml dầu màu điều\r\nGia vị bò kho: 100g tương cà, 50g tương ớt, 50g dầu hào, 60g tương ớt Quế Lâm, 13g tiêu sọ trắng, 2g bột cà ri, 2g bộ', 1, 0),
(53, 146, '100g mắm cá sặc\r\n100g mắm cá linh\r\n300g cá ba sa\r\n300g tôm\r\n300g mực\r\n300g thị heo quay\r\n300g thịt heo ba chỉ\r\n500g bún tươi\r\n200g khóm\r\nỚt sừng trâu, củ hành tím, củ tỏi, 3 cây sả\r\n500ml nước dừa + 1,5 lít nước lọc\r\n1 muỗng cà phê hạt nêm\r\n2 muỗng cà phê', 1, 0),
(55, 151, '100g mắm cá sặc\r\n100g mắm cá linh\r\n300g cá ba sa\r\n300g tôm\r\n300g mực\r\n300g thị heo quay\r\n300g thịt heo ba chỉ\r\n500g bún tươi\r\n200g khóm\r\nỚt sừng trâu, củ hành tím, củ tỏi, 3 cây sả\r\n500ml nước dừa + 1,5 lít nước lọc\r\n1 muỗng cà phê hạt nêm\r\n2 muỗng cà phê', 1, 0),
(56, 153, '2 con cua biển\r\n200g tôm\r\n500g xương heo\r\n500g huyết\r\n200g chả cá (có thể thay thế bằng chả lụa)\r\n10 trứng cút\r\n150g nấm rơm\r\n200g củ sắn\r\n100g củ cải trắng\r\n1 củ hành tây\r\n10g hành lá\r\n10g ngò rí\r\n1 muỗng canh hành phi\r\n1 muỗng canh tỏi băm\r\n1 nhánh gừng', 1, 0),
(61, 160, '1kg hủ tiếu nam vang\r\n600g tần ô\r\n400g gan heo\r\n400g giá sống\r\n400g tim heo\r\n400g xà lách\r\n400g tôm sú\r\n200g hẹ lá\r\n400 nạc lưng heo\r\n30 cái trứng cút\r\n280 thịt nạc xay\r\n6 quả chanh\r\n280g mực\r\n2 củ hành tây\r\n400 xương ống heo\r\n150g tỏi\r\n280 khô mực và tôm', 1, 0),
(63, 168, '500g cá lóc\r\n10g tỏi băm\r\n40g hành tím băm\r\n2 trái ớt hiểm\r\n5g hành lá\r\nGia vị: nước mắm, đường vàng, tiêu, tương ớt, dầu ăn, bột ngọt', 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `recipe_sections`
--

CREATE TABLE `recipe_sections` (
  `id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `section_type_id` int(11) NOT NULL,
  `title_override` varchar(100) DEFAULT NULL,
  `heading_level` tinyint(4) DEFAULT NULL,
  `order_index` int(11) NOT NULL DEFAULT 0,
  `hide` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `recipe_sections`
--

INSERT INTO `recipe_sections` (`id`, `recipe_id`, `section_type_id`, `title_override`, `heading_level`, `order_index`, `hide`) VALUES
(9, 2, 7, 'Cách làm bánh xèo miền trung thơm ngon', 2, 1, 0),
(10, 2, 8, 'Nguyên liệu cần chuẩn bị\r\n', 3, 2, 0),
(11, 2, 9, 'Các bước thực hiện chi tiết', 3, 3, 0),
(12, 2, 9, 'Bước 1: Pha bột bánh xèo', 4, 4, 0),
(13, 2, 9, 'Bước 2: Sơ chế nguyên liệu', 4, 5, 0),
(14, 2, 9, 'Bước 3: Ướp nhân bánh xèo', 4, 6, 0),
(15, 2, 9, 'Bước 4: Làm nước chấm', 4, 7, 0),
(16, 2, 9, 'Bước 5: Đổ bánh xèo', 4, 8, 0),
(18, 2, 13, 'Phương pháp lựa chọn nguyên liệu tươi ngon', 2, 8, 0),
(19, 2, 13, 'Cách chọn mua tôm', 3, 10, 0),
(20, 2, 13, 'Cách chọn mua thịt heo', 3, 11, 0),
(21, 2, 13, 'Bí quyết để chế biến món bánh xèo chuẩn vị miền trung', 2, 12, 0),
(22, 2, 13, 'Bánh xèo miền trung ăn với rau gì ngon?', 2, 13, 0),
(30, 4, 7, 'Cách Nấu Bún Bò Huế Chuẩn Vị', 2, 1, 0),
(31, 4, 8, 'Nguyên Liệu Nấu Bún Bò Huế', 3, 2, 0),
(32, 4, 9, 'Cách Nấu Bún Bò Huế', 3, 3, 0),
(33, 4, 9, 'Bước 1: Sơ Chế Nguyên Liệu', 4, 4, 0),
(34, 4, 9, 'Bước 2: Nấu Nước Dùng', 4, 5, 0),
(35, 4, 9, 'Bước 3: Làm Ớt Sa Tế', 4, 6, 0),
(36, 4, 9, 'Trình Bày Và Thưởng Thức', 4, 7, 0),
(37, 4, 13, 'Một số lưu ý khi nấu bún bò Huế', 2, 8, 0),
(38, 3, 7, 'Cách nấu mì Quảng đậm đà, thơm ngon, khó cưỡng!', 2, 1, 0),
(39, 3, 8, 'Nguyên liệu nấu mì quảng', 3, 2, 0),
(40, 3, 9, 'Cách nấu mì Quảng', 3, 3, 0),
(41, 3, 9, 'Bước 1: Sơ chế nguyên liệu', 4, 4, 0),
(42, 3, 9, 'Bước 2: Nấu thịt gà', 4, 5, 0),
(43, 3, 9, 'Bước 3: Làm rau sống ăn mì', 4, 6, 0),
(44, 3, 9, 'Trình bày và thưởng thức', 4, 7, 0),
(45, 5, 7, 'Cách nấu canh chua cá bớp thơm ngon, khó cưỡng!', 2, 1, 0),
(46, 5, 8, 'Nguyên liệu nấu canh chua cá bớp', 3, 2, 0),
(47, 5, 9, 'Cách nấu canh chua cá bớp biển', 3, 3, 0),
(48, 5, 9, 'Bước 1: Sơ chế và ướp cá', 4, 4, 0),
(49, 5, 9, 'Bước 2: Sơ chế các nguyên liệu khác', 4, 5, 0),
(50, 5, 9, 'Bước 3: Nấu canh chua cá bớp', 4, 6, 0),
(51, 5, 13, 'Yêu cầu món canh chua cá bớp', 2, 7, 0),
(52, 6, 7, 'Cách làm gỏi gà măng cụt ăn cực cuốn!', 2, 1, 0),
(53, 6, 8, 'Nguyên liệu làm gỏi gà măng cụt', 3, 2, 0),
(54, 6, 9, 'Các bước làm gỏi gà măng cụt xanh', 3, 3, 0),
(55, 6, 9, 'Bước 1: Luộc gà', 4, 4, 0),
(56, 6, 9, 'Bước 2: Gọt măng cụt sống', 4, 5, 0),
(57, 6, 9, 'Bước 3: Làm xốt trộn gỏi', 4, 6, 0),
(58, 6, 9, 'Bước 4: Trộn gỏi', 4, 7, 0),
(59, 6, 9, 'Trình bày và thưởng thức', 4, 8, 0),
(60, 6, 13, 'Một số lưu ý khi làm gỏi gà măng cụt', 2, 9, 0),
(61, 7, 7, 'Cách làm bánh bột lọc chuẩn vị xứ Huế', 2, 1, 0),
(62, 7, 8, 'Nguyên liệu cần chuẩn bị', 3, 2, 0),
(63, 7, 9, 'Các bước thực hiện', 3, 3, 0),
(64, 7, 9, 'Bước 1: Sơ Chế Phần Nhân Bánh', 4, 4, 0),
(65, 7, 9, 'Bước 2: Xào Nhân Bánh', 4, 5, 0),
(66, 7, 9, 'Bước 3: Làm Bột Bánh', 4, 6, 0),
(67, 7, 9, 'Bước 4 : Hoàn Thành Và Hấp Bánh', 4, 7, 0),
(68, 7, 13, 'Bí quyết làm cước chấm ngon ăn kèm', 3, 8, 0),
(70, 7, 13, 'Những điều cần lưu ý khi làm bánh\r\n', 3, 10, 0),
(71, 8, 8, 'Nguyên Liệu Nấu Phở Bò', 2, 1, 0),
(72, 8, 7, 'Cách Nấu Phở Bò', 2, 2, 0),
(73, 8, 9, 'Bước 1: Sơ Chế Nguyên Liệu', 3, 3, 0),
(74, 8, 9, 'Bước 2: Gói Gia Vị Nấu Phở', 3, 4, 0),
(75, 8, 9, ' Bước 3: Nấu Nước Dùng Phở Bò', 3, 5, 0),
(76, 8, 9, 'Trình Bày Và Thưởng Thức', 3, 6, 0),
(77, 8, 13, 'Những Bí Quyết Nấu Phở Bò Ngon', 2, 7, 0),
(78, 9, 7, 'Chả cá lã Vọng là gì?', 2, 0, 0),
(79, 9, 8, 'Nguyên liệu cần chuẩn bị', 2, 2, 0),
(80, 9, 7, 'Hướng dẫn làm chả cá Lã Vọng', 2, 3, 0),
(81, 9, 9, 'Bước 1: Sơ chế nguyên liệu làm chả cá', 3, 4, 0),
(82, 9, 9, 'Bước 2: Tẩm ướp chả cá lã vọng', 3, 5, 0),
(83, 9, 9, 'Bước 3: Nướng cá lăng bằng lò nướng', 3, 6, 0),
(84, 9, 9, ' Bước 4: Pha mắm tôm chả cá Lã Vọng', 3, 7, 0),
(85, 9, 9, 'Trình bày món ăn', 3, 8, 0),
(86, 9, 13, 'Lưu ý khi chế biến món chả cá Lã Vọng', 2, 9, 0),
(87, 10, 8, 'Nguyên liệu làm bánh cuốn', 2, 1, 0),
(88, 10, 7, 'Hướng dẫn cách làm bánh cuốn ngon tại nhà', 2, 2, 0),
(89, 10, 9, 'Bước 1: Làm hành phi', 3, 3, 0),
(90, 10, 9, 'Bước 2: Làm nhân bánh cuốn', 3, 4, 0),
(91, 10, 9, ' Bước 3: Pha bột bánh cuốn', 3, 5, 0),
(92, 10, 9, 'Bước 4: Tráng bánh cuốn bằng chảo chống dính', 3, 6, 0),
(93, 10, 9, 'Bước 5: Làm nước chấm bánh cuốn', 3, 7, 0),
(94, 10, 9, 'Thưởng thức', 3, 8, 0),
(95, 10, 13, 'Những lưu ý khi làm bánh cuốn bằng chảo chống dính', 2, 9, 0),
(96, 11, 8, 'Nguyên liệu nấu bún chả Hà Nội', 2, 0, 0),
(97, 11, 9, 'Cách làm bún chả Hà Nội', 2, 0, 0),
(98, 11, 9, 'Bước 1: Làm nước hàng để ướp thịt cho lên màu đẹp', 3, 3, 0),
(99, 11, 9, 'Bước 2: Ướp thịt', 3, 4, 0),
(100, 11, 9, 'Bước 3: Pha nước chấm', 3, 5, 0),
(101, 11, 9, 'Bước 4: Nướng thịt', 3, 6, 0),
(102, 11, 9, 'Bước 5: Trình bày', 3, 7, 0),
(103, 12, 8, 'Nguyên liệu làm Canh bún riêu cua', 2, 0, 0),
(104, 12, 7, 'Công thức nấu bún riêu cua ngon, ngọt nước', 2, 2, 0),
(105, 12, 9, 'Bước 1: Sơ chế cua và các nguyên liệu khác', 3, 3, 0),
(106, 12, 9, 'Bước 2: Chế biến riêu cua', 3, 4, 0),
(107, 12, 9, 'Bước 3: Nấu nước dùng bún riêu', 3, 5, 0),
(108, 12, 9, 'Trình bày và thưởng thức món ăn', 3, 6, 0),
(109, 12, 13, 'Bún riêu cua ăn kèm với gì ngon?', 2, 8, 0),
(110, 13, 7, 'Tại sao gọi là xôi xéo?', 2, 1, 0),
(111, 13, 7, 'Hướng dẫn cách làm xôi xéo Hà Nội ngon', 2, 2, 0),
(112, 13, 8, 'Nguyên liệu', 3, 4, 0),
(113, 13, 9, 'Các bước thực hiện', 3, 5, 0),
(114, 13, 9, 'Bước 1: Sơ chế nguyên liệu', 4, 6, 0),
(115, 13, 9, 'Bước 2: Nấu đậu xanh', 4, 7, 0),
(116, 13, 9, 'Bước 3: Nấu xôi', 4, 8, 0),
(118, 13, 9, 'Bước 4: Phi hành', 4, 8, 0),
(119, 13, 9, 'Trình bày và thưởng thức', 4, 9, 0),
(120, 13, 13, 'Lưu ý', 2, 10, 0),
(121, 14, 8, 'Nguyên liệu nấu Cơm tấm sườn bì chả', 2, 1, 0),
(122, 14, 7, 'Cách Nấu Cơm Tấm', 2, 2, 0),
(123, 14, 9, 'Bước 1: Nấu cơm tấm', 3, 3, 0),
(124, 14, 9, 'Bước 2: Làm sườn nướng', 3, 4, 0),
(125, 14, 9, 'Bước 3: Làm chả', 3, 5, 0),
(126, 14, 9, 'Bước 4: Làm bì', 3, 6, 0),
(127, 14, 9, 'Bước 5: Làm nước mắm', 3, 7, 0),
(128, 14, 9, 'Bước 6: Làm đồ chua', 3, 8, 0),
(129, 14, 9, 'Bước 6: Làm mỡ hành', 3, 9, 0),
(131, 14, 9, 'Bước 7: Thưởng thức', 3, 11, 0),
(132, 14, 13, 'Mẹo vặt', 2, 12, 0),
(133, 15, 8, 'Nguyên liệu nấu bò kho', 2, 1, 0),
(134, 15, 7, 'Cách nấu bò kho truyền thống', 2, 2, 0),
(136, 15, 9, 'Bước 1: Sơ chế nguyên liệu', 3, 3, 0),
(137, 15, 9, 'Bước 2: Uớp bò kho', 3, 4, 0),
(138, 15, 9, 'Bước 3: Xào thịt', 3, 5, 0),
(139, 15, 9, 'Bước 4: Nấu bò kho ', 3, 6, 0),
(140, 15, 9, 'Bước 5: Làm nước chấm bò kho', 3, 7, 0),
(141, 15, 9, 'Trình bày và thưởng thức', 3, 8, 0),
(142, 15, 13, 'Lưu ý và bí quyết để có món bò kho ngon', 2, 9, 0),
(143, 16, 7, 'Chi tiết cách nấu lẩu mắm miền tây ngon đúng điệu', 2, 1, 0),
(145, 16, 9, 'Các bước nấu', 2, 3, 0),
(146, 16, 9, 'Bước 1: Sơ chế nguyên liệu', 3, 4, 0),
(147, 16, 9, 'Luộc sơ các loại hải sản', 3, 5, 0),
(148, 16, 9, 'Bước 2: Luộc sơ các loại hải sản', 3, 6, 0),
(149, 16, 9, 'Bước 3: Nấu lẩu mắm', 3, 7, 0),
(150, 16, 13, 'Một số lưu ý', 2, 8, 0),
(151, 16, 8, 'Nguyên liệu', 2, 1, 0),
(152, 17, 7, 'Cách nấu bánh canh cua đơn giản', 2, 1, 0),
(153, 17, 8, 'Nguyên liệu nấu bánh canh cua', 3, 2, 0),
(154, 17, 9, 'Bước 1: Sơ chế nguyên liệu', 4, 3, 0),
(155, 17, 9, 'Bước 2: làm sợi bánh canh bằng bột gạo, bột năng', 4, 4, 0),
(156, 17, 9, 'Bước 3: Xào nguyên liệu', 4, 5, 0),
(157, 17, 9, 'Bước 4: Nấu bánh canh cua', 4, 6, 0),
(158, 17, 9, 'Bước 5: Làm nước chấm ăn kèm', 4, 7, 0),
(159, 17, 9, 'Trình bày và thưởng thức', 4, 8, 0),
(160, 18, 8, 'Nguyên Liệu Nấu Hủ Tiếu Nam Vang', 2, 1, 0),
(161, 18, 7, 'Cách Nấu Hủ Tiếu Nam Vang', 2, 2, 0),
(162, 18, 9, 'Bước 1: Sơ chế nguyên liệu', 3, 3, 0),
(163, 18, 9, 'Bước 2: Nấu nước dùng', 3, 4, 0),
(164, 18, 9, 'Bước 3: Chế biến thịt nạc xay', 3, 5, 0),
(165, 18, 9, 'Bước 4: Phi thêm tỏi băm để riêng để trộn với hủ tiếu khi ăn.', 3, 6, 0),
(166, 18, 9, 'Bước 5: Chuẩn bị các nguyên liệu chính ăn kèm', 3, 7, 0),
(167, 18, 9, 'Bước 6: Trình bày thành phẩm', 3, 8, 0),
(168, 19, 8, 'Nguyên liệu nấu cá lóc kho tộ', 2, 1, 0),
(169, 19, 7, 'Cách làm cá lóc kho tộ miền Tây', 2, 2, 0),
(170, 19, 9, 'Bước 1: Sơ chế cá lóc', 3, 3, 0),
(171, 19, 9, 'Bước 2: Ướp cá', 3, 4, 0),
(172, 19, 9, 'Bước 3: Làm nước màu', 3, 5, 0),
(173, 19, 9, 'Bước 4: Kho cá', 3, 6, 0),
(174, 19, 9, 'Thưởng thức', 3, 7, 0),
(175, 19, 13, 'Một số lưu ý để có món cá lóc kho tộ ngon', 2, 9, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `recipe_section_contents`
--

CREATE TABLE `recipe_section_contents` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `order_index` int(11) NOT NULL DEFAULT 0,
  `hide` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `recipe_section_contents`
--

INSERT INTO `recipe_section_contents` (`id`, `section_id`, `content`, `order_index`, `hide`) VALUES
(5, 19, 'Bánh xèo miền Trung ngon nhất khi được làm từ tôm đất hoặc tôm thẻ có kích thước nhỏ.\r\nNên chọn mua tôm còn tươi sống, mắt còn trong và phần đầu còn cứng cáp.\r\nPhần thân tôm phải săn chắc, có độ đàn hồi.', 1, 0),
(6, 20, 'Nên chọn mua thịt ba chỉ, xen kẽ giữa lớp nạc và mỡ sẽ giúp phần nhân thơm béo hơn.\r\nMiếng thịt ba chỉ còn tươi, có tỷ lệ nạc và mỡ cân bằng nhau.\r\nThịt màu đỏ hồng, săn chắc và có lớp da mỏng.\r\nTuyệt đối không mua thịt sẫm màu, có mùi ôi thiu hoặc dịch nhớt.', 1, 0),
(7, 21, 'Bánh xèo ngon nhất khi được chế biến từ bột gạo.\r\nSử dụng dầu đậu phộng sẽ giúp món bánh xèo thơm béo và đạt chuẩn hương vị miền Trung.\r\nKhi đổ bánh xèo, bạn nên lưu ý đợi dầu sôi già thì mới cho bột vào, khi nghe tiếng “xèo xèo” giòn tan thì thành phẩm mới thơm và ngon.\r\nBạn có thể biến tấu nhân bánh xèo bằng các nguyên liệu khác như thịt bò, mực, thịt vịt xay hoặc nấm cũng rất hấp dẫn.\r\nBạn nên bật lửa vừa và giữ mức nhiệt ổn định trong quá trình đổ bánh xèo để bánh chín vàng và giòn đều.', 1, 0),
(8, 22, 'Với món bánh xèo miền Trung, sẽ ngon hơn khi bạn thưởng thức với đa dạng các loại rau sống như xà lách, cải xanh, diếp cá, tía tô, giá đỗ, các loại rau thơm, dưa leo, xoài bào sợi, chuối chát, lá cóc non…', 1, 0),
(9, 22, 'Hy vọng, với công thức làm bánh xèo miền Trung chuẩn chỉnh mà Vị Việt đã chia sẻ ở trên sẽ giúp bạn nắm vững quy trình từ khâu lựa chọn nguyên liệu, cách pha nước chấm đến kỹ thuật đổ bánh xèo thơm giòn, hấp dẫn. Chúc bạn thực hiện thành công và thưởng thức món bánh xèo miền Trung ngon miệng bên những người thân yêu của mình nhé! ', 2, 0),
(10, 37, 'Xương ống heo, bắp bò, bắp giò cần phải được trụng qua trong nồi nước sôi, sau đó mang ngâm nước đá cho nguội hoặc rửa sạch lại với nước lạnh để giúp nước dùng bún bò trong hơn.\r\nĐộ mặn của mỗi loại mắm ruốc là khác nhau nên bạn chú ý nêm một cách từ từ hoặc gia giảm lại cho phù hợp với khẩu vị của mình.\r\nRau muống và hoa chuối sau khi bào cần ngâm vào âu nước có pha với nước cốt chanh để không bị đen.\r\n', 1, 0),
(11, 51, 'Thịt cá vừa chín tới, giòn ngon thấm đều gia vị, không bị hôi tanh.\r\nCanh có vị chua ngọt hài hòa, thêm chút cay cay tê tê từ ớt vô cùng hấp dẫn.\r\nRau củ quả vừa chín tới, không bị rục rã. Tổng thể món ăn có màu sắc hài hòa, đẹp mắt.\r\nMón ăn sẽ hấp dẫn hơn nếu chấm cùng với nước mắm ớt.', 1, 0),
(12, 60, 'Nên chọn gà ta để thịt chắc và món ăn ngon hơn.\r\nBạn nên gọt măng cụt trong 1 thau nước lớn để loại bỏ nhựa.\r\nVì vỏ măng cụt rất dày, nên bạn nên gọt sâu vào để lấy phần thịt trắng bên trong.\r\nNên loại bỏ hoàn toàn vỏ măng cụt để không bị chát.\r\nNgâm thịt măng cụt trong nước pha chanh, muối để trắng hơn.\r\nNgâm thịt măng cụt với đá lạnh để giòn hơn.\r\nBạn nên cho từ từ xốt trộn gỏi để kiểm soát độ mặn vừa với khẩu vị của mình.', 1, 0),
(13, 68, 'Để món bánh bột lọc thêm thơm ngon, hấp dẫn và đậm vị hơn, bạn làm thêm phần nước chấm để ăn kèm cùng bánh. Công thức pha nước mắm chấm bánh bột lọc ngon bao gồm: Nước 40ml, đường 15g, nước mắm 15ml, nước cốt chanh 10ml, tỏi và ớt tùy theo khẩu vị. Hòa tan đều các nguyên liệu trong tô nhỏ cho đường tan hết.', 1, 0),
(14, 70, 'Bánh bột lọc gói lá và làm chín bằng phương pháp hấp sẽ có hương vị thơm ngon, hấp dẫn hơn so với loại bánh luộc.\r\nBạn có thể làm nhiều bánh rồi bảo quản trong ngăn đá tủ lạnh, khi cần thưởng thức cho xuống ngăn mát rã đông rồi hấp bánh chín hoặc luộc lên là có thể ăn được.\r\nNếu công đoạn nhồi bột quá khó, bạn có thể pha loãng bột, sau đó đổ vào muỗng hoặc chén nhỏ để vào xửng hấp chín.\r\nNgười dân Huế thường làm bánh bằng bột sắn lọ chứ không sử dụng bột năng, nhân tôm đồng và thịt nạc vai. Nên nếu có điều kiện bạn có thể thử biến tấu hương vị nhé.', 1, 0),
(17, 77, 'Đừng quên gừng nướng vì đây là gia vị đặc biệt quan trọng cho món phở bò.\r\nThịt bắp bò luộc chín thì vớt ra, nhúng vào nước lạnh, treo lên cho ráo nước rồi bỏ vào tủ lạnh để tránh làm cho thịt bị đen.\r\nNhớ vớt váng trong quá trình hầm xương để nước dùng trong hơn.\r\nBạn nên dùng xương bò và thịt bò, đừng nên dùng thịt trâu sẽ làm hỏng ngay nồi phở.\r\nPhở bò không được nấu chung với xương heo hoặc gà sẽ làm mất đi mùi vị thuần túy của món ăn.\r\nNước trụng bánh phở phải thật sôi để đẩy hết chất hôi. Nên nhúng kỹ và lắc cho thật ráo nước rồi mới cho vào tô. Khi đổ vào tô, bạn nhớ dùng đũa xới lên cho đều để bánh không dính vào nhau.\r\nKhi chan nước dùng vào tô, bạn nhớ đổ đều vào những chỗ có thịt tái.\r\nNước dùng phải thật sôi mới chan vào tô bánh phở.\r\nLượng nước dùng chan cách mặt bánh phở và thịt tầm khoảng 1cm là vừa.', 1, 0),
(19, 86, 'Cá làm chả cá Lã Vọng thường là cá lăng. Loại cá này có phần thịt dày, ngọt, béo và ít xương.\r\nNếu không có cá lăng, bạn có thể thay thế bằng cá tầm, cá vược, cá rô phi… hoặc dùng phi lê cá đông lạnh nếu không tìm được cá tươi. Tuy nhiên vị cá đông lạnh sẽ hơi nhạt và không ngon bằng.\r\nKhi nướng cá, bạn có thể phết thêm 1 lớp dầu ăn cho cá được bóng đẹp, nướng cá không bị khét.\r\nChả cá Lã Vọng ngon nhất khi ăn cùng với mắm tôm. Nhưng nếu bạn không ăn được mắm tôm thì có thể thay thế bằng nước mắm tỏi ớt chua ngọt cũng rất vừa vị.\r\nKhi cho hành lá, thì là vào chảo, bạn chỉ cần đảo qua vài lần và ăn ngay, không nên xào quá lâu rau sẽ bị nhũn, mất ngon.\r\nKhông nên đảo cá quá nhiều lần, thịt cá sẽ bị nát.', 0, 0),
(20, 78, 'Nếu như bạn là một tín đồ của ẩm thực Hà Nội thì chắc hẳn bạn đã chẳng còn xa lạ gì với món chả cá Lã Vọng rồi đúng không nào. Chả cá Lã Vọng là một món ăn đặc sản có từ lâu đời của người Hà Nội. Đây là một món chả được làm từ cá thái miếng, sau đó ướp với các loại gia vị, đặc biệt là không thể thiếu riềng, nghệ và mẻ.\r\n\r\nMón ăn này có nguồn gốc từ số nhà 14 phố Hàng Sơn (nay là phố Chả Cá) của gia đình họ Đoàn vào thời kỳ Pháp thuộc. Món chả cá này vốn được chế biến từ cá Anh Vũ ở ngã ba sông Bạch Hạc của thành phố Việt Trì, Phú Thọ. Nhưng về sau, cá Anh Vũ rất hiếm và đắt nên người ta đã dùng cá lăng, cá quả… để thay thế.\r\n\r\nNgày nay, chả cá Lã Vọng không chỉ được người Hà Nội và du khách yêu thích mà còn được biết đến rộng rãi ở nhiều quốc gia trên thế giới. Năm 2003, nhà hàng Chả cá Lã Vọng Hà Nội đã được tác giả Patricia Schultz đưa vào cuốn sách 1.000 places to see before you die (1000 nơi nên biết đến trước khi chết) – một trong những cuốn sách bán chạy nhất theo theo xếp hạng của tờ New York Times.', 0, 0),
(21, 95, 'Bột bánh khi để nghỉ qua đêm sẽ dai và ngon hơn.\r\nKhông tráng bánh trên chảo quá nguội hoặc quá nóng vì nhiệt độ cao sẽ làm bột bánh bị khô và cháy, còn khi chảo nguội bánh sẽ không chín.\r\nBánh bị rỗng ở giữa là do bạn để dầu đọng lại trên chảo.\r\nĐể bánh mỏng, đẹp và không bị rỗ bạn không nên để bánh quá lâu trên chảo.', 0, 0),
(22, 109, 'Ngoài nước dùng, riêu cua, bạn có thể cho thêm vào nồi cà chua, huyết, đậu hũ, chả lụa, chả tôm, chả cá, xương hoặc giò heo, ốc,…\r\nMột số gia vị ăn kèm với bún riêu sẽ là chanh hoặc tắc, hành lá, hành phi, ớt xay, mắm tôm, nước me…\r\nRau ăn kèm với bún riêu không thể thiếu rau muống bào, kinh giới, giá đỗ, rau muống, rau thơm…', 0, 0),
(23, 110, 'Nhiều người thắc mắc vì sao món ăn này có tên gọi là xôi xéo. Có rất nhiều giả thiết xoay quanh tên gọi này, trong đó cách lý giải phổ biến nhất là do người ta thường cắt xéo viên đậu xanh thành từng lát mỏng đều nhau rồi rải lên xôi, nên món ăn này mới có cái tên xôi xéo. Người Hà Nội nói vui rằng, xôi tuy “xéo” nhưng lại là món ăn đuổi không đi, càng đuổi càng tấp lại bởi hương vị thơm ngon, đặc trưng của món xôi lừng danh này.\r\n\r\nXôi xéo là món ăn sáng phổ biến và được bán quanh năm, đặc biệt là ở Hà Nội, bạn có thể tìm những hàng xôi tấp nập người ra vào ở bất cứ con phố nào. Từng nắm xôi vàng óng ả được gói trong những chiếc lá xanh mát mắt luôn toát ra sự hấp dẫn đặc biệt. Nếu bạn yêu thích món xôi này và muốn tự làm để ăn hằng ngày, tham khảo ngay cách nấu xôi xéo bằng nồi cơm điện siêu ngon và đơn giản sau đây nhé.', 0, 0),
(24, 120, 'Những món truyền thống xưa, người Hà Nội thường gọi theo cách thức chế biến. Sở dĩ có tên xôi xéo bởi theo lối cổ khi đồ xôi có đỗ hấp ở trên cùng, lúc chín dùng đũa cả xéo cho đậu bở tơi áo vào hạt xôi màu vàng mơ tự nhiên.\r\n\r\nXôi xéo khởi thủy khác với phiên bản hiện tại. Cách đây 264 năm, trong tập \'\'Nữ công lãm thắng\'\' của Hải Thượng Lãn Ông Lê Hữu Trác viết năm 1760 và tới năm 1971 được Viện Nghiên cứu Đông y dịch phiên âm, phụ giải đề cập tới các cách thức chế biến món ăn cổ truyền. Khi viết về Xôi xổi - Xôi xéo có ghi chép: \'\'Hai phần gạo ngâm một đêm, một phần đỗ xay ra (cà nứt đôi vỏ) cũng ngâm một đêm. Rồi đãi đỗ, vò gạo cho sạch, trộn làm một, pha muối cho vừa để vào nồi chõ mà đồ cho chín. Xôi xéo cũng một thể ấy, nhưng phải đồ hai bận. Khi trước đổ gạo trên đỗ mà đồ, chín đem ra sẽ xéo [đánh lẫn đỗ với xôi] lại làm một. Lại đồ lần nữa\'\'. Như vậy, xôi xéo khởi thủy cách đây 264 năm chưa có nhuộm màu vàng từ nghệ cũng không có mỡ hành hay hành phi.\r\n\r\nTới năm 1930, sách dậy nấu ăn \'\'Ẩm thực tu tri\'\' do Tân dân Thư quán xuất bản tại Hà Nội cũng chi sẻ cách làm tương tự. Còn xôi lúa (xôi ngô) lại đề cập có đỗ xanh ngâm, đồ rồi giã nhỏ nắm và dùng dao hớt mỏng cùng mỡ hành, hành phi. Tới năm 1977 trong sách \'\'Từ điển Tiếng Việt\'\' do Nhà xuất bản Khoa học Xã hội xuất bản đề cập xôi xéo đã \'\'chuyển mình\'\' tiếp nhận từ xôi lúa khi có thêm mỡ hành. Theo thời gian và sau đổi mới, ẩm thực Hà Nội có sự giao thoa hội tụ nhiều đặc sản bốn phương cũng như để chiều thực khách, các hàng xôi đã \'\'khoác thêm áo mới\'\' nhuộm thêm màu vàng từ nghệ hoặc hạt dành dành và thêm đậu đồ giã mịn, nắm chắc hớt nhỏ mỏng, rưới mỡ hành, hành phi giống xôi lúa (xôi khô) khởi thủy.\r\n\r\nĐồ xôi qua 2 lần lửa thì hạt xôi luôn căng mọng, dẻo mềm dù để cả ngày.\r\n\r\nĐể tạo màu vàng cho xôi bằng cách dùng nghệ tươi giã lấy nước cốt ngâm hoặc bột nghệ, hạt dành dành đều được. Chỉ ngâm với lượng vừa đủ, nếu nghệ nhiều dễ bị hăng. Khi ngâm gạo và nghệ xong nên tráng nhẹ qua để ráo nước, xóc muối để không còn mùi nghệ nữa. Một số hàng hiện nay còn cách tân bằng cách làm dầu nghệ trộn nếp đã ngâm đem đồ cũng rút gọn thao tác và không còn mùi nghệ (tùy chọn).\r\n\r\nNgày nay, một số bạn trẻ ăn xôi xéo kèm các topping như ruốc bông, giò chả, thịt kho nhưng những người sành ăn vẫn chỉ thuần giữ cách cũ để cảm nhận được rõ nét từng hương vị món ăn.', 0, 0),
(25, 136, 'Thịt bò rửa sạch, sau đó mang chần qua nước sôi, cắt thành từng miếng vuông nhỏ có trọng lượng khoảng 40g.\r\nCà rốt, bào bỏ vỏ, rửa sạch, cắt miếng vừa ăn, luộc chín sơ qua.\r\nRiềng rửa sạch, đập đập. Sả rửa sạch, cắt khúc, đập dập. Hành tím, tỏi bỏ vỏ, băm nhuyễn. Hành tây bỏ vỏ, cắt múi cau nhỏ.\r\nRau ăn kèm rửa sạch.', 1, 0),
(26, 137, 'uớp thịt bò cùng 100g tương cà, 50g tương ớt, 60g tương ớt Quế Lâm, 20g dầu hào, 10g tiêu sọ trắng, 2g bột nghệ, 2g bột cà ri, 20ml dầu điều. Trộn tất cả cho thật đều và ướp trong thời gian ít nhất 30 phút.', 2, 0),
(27, 138, 'Cho 1 muỗng canh dầu ăn vào chảo, phi thơm 30g củ riềng, 60g sả cây cắt khúc, 20g hành tím băm, 10g tỏi băm. Sau đó cho bò đã ướp vào đảo đều đến khi thịt bò săn lại là được.', 1, 0),
(28, 139, 'Bắc nồi nước lên bếp, sau đó cho vào 15g muối, 20g bột ngọt, 65g đường phèn, 30g dầu hào. Tiếp theo, bạn cho thịt bò đã xào vào cùng với 3 nụ đinh hương, 2 bông đại hồi, 3g quế, 3g tiêu sọ, 1 trái thảo quả, 3 lá thơm và đun trong nồi áp suất là 18 phút tính từ lúc van xì. Nếu đun bằng bếp gas hay bếp điện bình thường thì thời gian đun là 1,5 giờ.\r\n\r\nSau khi đã hầm đủ thời gian, thêm cà rốt đã luộc và hành tây vào nồi. Cuối cùng, bạn cho 50ml bột năng đã pha loãng vào. Đun sôi hỗn hợp 5 phút thì tắt bếp.', 1, 0),
(29, 140, 'Cho 3 trái ớt hiểm cùng với 3 muỗng canh muối hạt vào cối giã nát. Sau đó cho thêm ½ muỗng cà phê đường, ¼ muỗng cà phê bột ngọt, trộn đều lên. Cuối cùng, bạn vắt thêm 1 trái tắc vào.', 1, 0),
(32, 132, 'Bạn có thể thêm hoặc giảm liều lương của nước mắm tùy theo loại nước mắm bạn đang sử dụng.\r\nSườn cốt lết đập nhẹ để khi ướp gia vị sẽ thấm đều vào thịt.', 1, 0),
(33, 142, 'Không nên cắt thịt bò quá nhỏ vì khi chín sẽ teo nhỏ lại.\r\nThời gian ướp thịt với các loại gia vị tối thiểu là 30 phút. Nếu có thời gian, bạn nên ướp 3 – 4 tiếng hoặc qua đêm. Nên để ướp trong ngăn mát tủ lạnh.\r\nKhông nên cho quá nhiều các loại thảo mộc, với lượng như trên là vừa đủ. Nếu cho quá nhiều sẽ khiến cho món bò kho bị gắt mùi.\r\nBạn có thể tỉa cà rốt thành hoa cho món ăn thêm đẹp mắt.\r\nThời gian xào thịt bò là khoảng 5 phút cho thịt săn lại.\r\nCách chọn mua thịt bò ngon: Đối với món bò kho, bạn nên chọn thịt bắp bò hoặc nạm bò sẽ ngon hơn. Thịt bắp bò có xen lẫn gân nên khi nấu lên sẽ mềm, giòn. Ngoài ra, bạn cũng có thể chọn phần gân, vai, cạnh sườn, ức bò. Các phần thịt này sau khi hầm hoặc kho sẽ có kết cấu săn chắc hơn, không bị khô và bở ra.\r\nCách sơ chế thịt bò sạch, không bị hôi: Thịt bò sau khi mua về, bạn rửa cùng với muối và gừng sau đó rửa sạch lại. Bắc một nồi nước lên bếp đun sôi, sau đó cho vào 1 muỗng cà phê muối, 5g gừng đập dập và 2 củ hành tím cắt lát, 1 cây sả. Tiếp theo, cho thịt bò vào trụng trong khoảng 3 phút, vớt ra, rửa sạch lại, cắt miếng nhỏ để nấu.\r\nCách chọn cà rốt tươi ngon: Bạn nên chọn những củ có màu vàng sẫm vì màu càng sẫm chứng tỏ củ có hàm lượng vitamin C càng cao. Nên chọn những củ có trọng lượng nặng hơn so với những củ còn lại. Những củ cà rốt có hình dạng méo mó hay hư hỏng bên ngoài thì không nên chọn. Bạn cũng có thể dùng móng tay ấn vào nếu thấy ra nước thì nên chọn vì đó là củ tươi ngon.', 1, 0),
(35, 150, 'Với cách nấu lẩu mắm Miền Tây đơn giản, dễ làm nhưng vẫn giữ đúng chuẩn hương vị, bạn có thể giúp thực đơn gia đình đa dạng, phong phú và ăn ngon miệng hơn.', 3, 0),
(36, 150, 'Một nồi lẩu mắm ngon đòi hỏi các nguyên liệu phải tươi và sạch. Thịt, cá, mực, tôm vừa chín tới, không quá mềm rã. Vì vậy khi sơ chế, cần chú ý không để nguyên liệu quá chín. Các loại rau ăn đến đâu trụng đến đó cho rau giòn và ngon. Khóm mua về nên gọt bớt phần mắt để khi ăn không bị rát lưỡi.', 1, 0),
(37, 175, 'Bạn nên cắt cá thành những khoanh tròn dày khoảng 2cm để khi kho dễ thấm gia vị vào từng thớ thịt cá hơn.\r\nĐể loại bỏ hoàn toàn mùi tanh của cá, bạn nên loại bỏ sạch phần máu đông dính trên xương sống.\r\nNước mắm để kho cá nên là 40 độ đạm. Trong trường hợp, bạn không có nước mắm 40 độ đạm thì có thể tăng thêm lượng mắm hoặc nêm 1 ít muối vào cá.\r\nSử dụng đường vàng để món ăn có màu đẹp mắt hơn.\r\nKhông đun nước màu đường quá lâu sẽ bị cháy, khiến cho món ăn bị đắng và có màu đen.\r\nBạn chỉ nên xếp 1 lớp cá, đừng xếp chồng lên nhau để dễ thấm gia vị hơn.', 1, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `recipe_steps`
--

CREATE TABLE `recipe_steps` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `step_number` int(11) NOT NULL,
  `content` text NOT NULL,
  `order_index` int(11) NOT NULL DEFAULT 0,
  `hide` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `recipe_steps`
--

INSERT INTO `recipe_steps` (`id`, `section_id`, `step_number`, `content`, `order_index`, `hide`) VALUES
(3, 12, 1, 'Với cách pha bột bánh xèo miền Trung truyền thống, bạn cần sử dụng gạo ngon sẽ giúp phần bột được khô ráo, thơm giòn và dễ đổ bánh xèo hơn. Đầu tiên, bạn vo sạch gạo rồi ngâm với nước trong khoảng từ 3 – 4 tiếng. Sau đó, bạn vớt gạo ra, thêm nước lọc và xay thành bột. Nước bột gạo thu được phải có dạng sền sệt chứ không quá lỏng hoặc quá đặc thì bánh xèo mới ngon. Tiếp theo, bạn xắt nhỏ hành lá và cho vào hỗn hợp bột cùng với nửa muỗng muối, 1 muỗng bột ngọt, 1 muỗng nghệ rồi khuấy đều tay để bột và gia vị tan đều, không bị vón cục.\r\n\r\nĐối với bột pha sẵn, bạn cho 1 gói bột ra thau lớn, thêm vào nửa muỗng muối và 1 muỗng bột nghệ, trộn đều. Tiếp theo, bạn đổ 250ml nước lọc và 100ml bia vào thau bột. Khuấy đều tay đến khi bột tan hết trong nước và không còn lợn cợn. Tiếp theo, bạn cho hành lá xắt nhuyễn vào trộn đều và đợi bột nghỉ trong khoảng 30 phút là đã có thể bắt đầu chế biến.', 1, 0),
(4, 13, 2, 'Tôm cắt râu, rửa sạch và để ráo. Nếu mua tôm lớn thì bạn cắt bỏ phần đầu, lột vỏ và xẻ đôi theo chiều dọc.\r\nThịt heo rửa qua nước muối rồi xả lại với nước lạnh, cắt thành lát mỏng vừa ăn.\r\nGiá đỗ rửa sạch, để lên rổ cho ráo nước.\r\nHành tím, tỏi, ớt băm nhuyễn.\r\nRau sống ăn kèm nhặt gốc, rửa sạch rồi để ráo.', 2, 0),
(5, 14, 3, 'Cho thịt heo vào bát, ướp vào nửa muỗng muối, nửa muỗng sa tế, nửa muỗng tiêu xay, nửa muỗng bột ngọt và một ít đầu hành lá xắt nhuyễn, khuấy đều và để thịt ngấm gia vị trong ít nhất 30 phút.\r\n\r\nTương tự, phần tôm sau khi đã ráo nước thì cũng cho vào bát, ướp với nửa muỗng muối, nửa muỗng sa tế, nửa muỗng bột ngọt và nửa muỗng tiêu rồi để yên trong vòng 30 phút.', 3, 0),
(6, 15, 4, 'Để thưởng thức bánh xèo chuẩn vị, chén nước chấm đóng vai trò rất quan trọng. Nếu pha nước chấm không phù hợp, món ăn sẽ không còn giữ được vị ngon truyền thống như ta mong muốn. Vì thế, cách làm nước chấm bánh xèo miền Trung sau đây tuy đơn giản nhưng sẽ chinh phục được khẩu vị gia đình bạn.\r\n\r\nĐầu tiên, bạn cho vào chén 1 muỗng nước sôi và 1 muỗng đường khuấy cho tan, đợi nguội bớt rồi cho vào 2 muỗng nước mắm, 2 muỗng ớt tỏi băm nhuyễn, nửa muỗng nước cốt chanh vào trộn đều. Nêm nếm lại sao cho bát nước chấm có hương vị chua cay mặn ngọt hòa quyện là thành công.', 4, 0),
(7, 16, 5, 'Để cho ra thành phẩm món bánh xèo chuẩn vị miền Trung, bạn nên sử dụng loại khuôn đổ bánh xèo chuyên dụng được đúc bằng gang, nếu không thì bạn có thể thay thế bằng chảo chống dính có kích thước nhỏ.\r\n\r\nĐầu tiên, bạn bắc chảo lên bếp, bật lửa vừa để chảo nóng đều. Sau đó cho vào 1 muỗng dầu ăn rồi thoa đều quanh chảo. Khi dầu đã sôi, bạn cho vào 2 – 3 miếng thịt heo và 2 – 3 con tôm nhỏ rồi trở đều 2 mặt để phần nhân bánh xèo chín sơ.\r\n\r\nTiếp đến, bạn múc một lượng bột vừa phải rồi tráng đều lên khuôn. Bạn lưu ý nên tráng bột bánh xèo mỏng và đồng đều để bánh xèo được giòn và khi ăn không bị ngán. Sau đó bạn cho thêm giá vào chính giữa bánh xèo rồi đậy nắp vung lại.\r\n\r\nChiên bánh xèo trong khoảng 30 giây thì mở nắp vung ra, đợi bánh khô thêm khoảng 10 giây nữa thì gập bánh lại và vớt ra đĩa có lót sẵn lá chuối hoặc giấy thấm dầu.\r\n\r\nLần lượt thực hiện cách đổ bánh xèo theo các bước như trên đến khi hết nguyên liệu.', 5, 0),
(9, 33, 1, 'Xương ống heo rửa sạch, để ráo nước, cho vào lò nướng với 2 cây sả đập dập, gừng tươi dập, hành tây, thơm, ớt đỏ trong vòng 30 phút.', 1, 0),
(10, 33, 1, 'Dùng chỉ hoặc lạt mỏng bó chặt bắp bò và bắp giò heo lại. Bạn nhớ bó thật chặt tay. Sau đó cho ít sả cây, hành tây vào nồi nước sôi, thả bắp bò, bắp giò heo vào chần sơ rồi vớt ra cho vào âu nước đá lạnh. Thả tiếp xương ống heo đã nướng vào nồi nước sôi, chần sơ rồi lại cho vào nước đá. Vớt ra để ráo.', 3, 0),
(11, 34, 2, 'Cho các nguyên liệu nấu bún bò Huế gồm hành tây, gừng đập dập, thơm cắt khoanh, ớt xanh, sả cây vào nồi nước. Khi nước sôi thì cho bắp bò, bắp giò heo, xương ống vào nấu chung, vớt bọt, hạ nhỏ lửa hầm cho đến khi bắp bò và bắp giò heo chín. Sau đó vớt bắp bò, bắp giò heo ra.\r\n\r\nTiếp theo, bạn vớt bỏ hành tây, sả, gừng, thơm trong nồi nước dùng ra bỏ và châm thêm nước sôi vào để thay thế lượng nước đã bay hơi trong lúc hầm.\r\n\r\nLúc này, bạn đun sôi và nêm lại ½ muỗng canh muối, 2 muỗng canh đường phèn, 3 muỗng canh nước mắm và 80g mắm ruốc (mắm ruốc hòa tan cùng với nước dùng), khuấy đều và bạn nên nêm nếm lại cho vừa với khẩu vị của mình.', 1, 0),
(12, 35, 3, 'Cho 1 muỗng canh dầu ăn vào chảo nóng, thêm hành lá, ngò rí, hành tím, tỏi, sả xay vào phi thơm, thêm ớt xay, 1 muỗng canh dầu điều vào trộn đều. Cho một nửa ra chén. Một nửa còn lại xào sơ với bắp bò cho thơm.', 3, 0),
(13, 36, 4, 'Bào mỏng hoa chuối và cọng rau muống.\r\n\r\nCắt lát mỏng bắp bò, bắp giò heo. Cắt miếng chả lá Huế hoặc để nguyên cây nếu thích.\r\n\r\nTrụng sơ bún qua nước sôi, cho lượng bún vừa đủ dùng vào tô, xếp bắp bò, bắp giò heo, chả lá vào tô. Chan nước dùng vào, rắc lên trên ít hành lá và đừng quên thưởng thức cùng hoa chuối, rau muống bào, sa tế.', 4, 0),
(14, 41, 1, 'Củ nén đập dập, sau đó băm nhỏ\r\n\r\nHành tím bóc vỏ, thái lát mỏng\r\n\r\nGừng gọt vỏ, thái sợi nhuyễn\r\n\r\nỚt đập dập\r\n\r\nGà mua về rửa sạch, xát muối và rửa kỹ nhiều lần dưới vòi nước sạch. Sau đó lóc xương gà để riêng. Thịt gà thái miếng vừa ăn. Ướp thịt gà với củ nén, gừng, hành tím, ớt, nước mắm, dầu điều, muối, tiêu và bột ngọt, trộn đều và để thấm trong vòng 30 phút ', 1, 0),
(15, 41, 1, 'Rau thơm nhặt kỹ, rửa sạch, sau đó vớt ra và xếp vào dĩa riêng', 3, 0),
(16, 41, 1, 'Trứng cút luộc chín, bóc vỏ', 5, 0),
(17, 42, 2, 'Làm nóng chảo với chút dầu ăn, cho củ nén băm nhỏ vào phi thơm. Tiếp tục cho thịt gà đã ướp vào chảo, đảo đều đến khi thịt gà săn lại. Thêm nước dùng vào chảo xâm xấp mặt thịt gà, đun với lửa vừa đến khi nước cạn bớt', 1, 0),
(18, 43, 3, ' Bắp chuối thái lát và thả vào tô nước đá có vài lát chanh để bắp chuối không bị thâm, giữ được độ giòn. Giũ nhẹ để bắp chuối tơi ra. Sau đó vớt bắp chuối ra và đặt vào dĩa cùng với các loại rau thơm', 1, 0),
(19, 44, 4, 'Xếp mì Quảng vào tô. Lần lượt xếp các nguyên liệu khác vào tô sao cho đẹp mắt gồm: rau húng lủi và húng quế, trứng cút luộc, bắp chuối. Sau đó múc phần thịt gà xào lên phía trên. Rưới nước sốt xào sau cùng.', 1, 0),
(20, 44, 4, 'Rắc đậu phộng rang lên bề mặt tô mì Quảng để tăng thêm phần hấp dẫn. Bánh đa bẻ thành miếng nhỏ và trang trí vào tô mì.', 3, 0),
(21, 44, 4, 'Vậy là tô mì Quảng chuẩn vị đã sẵn sàng để thưởng thức. Sợi mì dai, thấm nước sốt đậm đà cùng thịt gà mềm thơm, thấm vị đầy hấp dẫn. Vị cay nồng tự nhiên từ ớt tươi là nét đặc trưng của ẩm thực miền Trung. ', 5, 0),
(22, 48, 1, 'Cá bớp mua về chà xát với muối cho bớt mùi tanh, rửa sạch, để ráo và ướp với 1 ít tiêu, hạt nêm và nước mắm, trộn đều, để khoảng 5 – 10 phút cho thấm gia vị.', 1, 0),
(23, 49, 2, 'Cà chua rửa sạch, cắt múi cau.\r\nKhóm gọt vỏ, bỏ mắt, rửa sạch và cắt thành từng lát vừa ăn.\r\nĐậu bắp, ớt rửa sạch, cắt nhỏ. \r\nRau thơm nhặt kỹ, bỏ lá hư, già, rửa sạch, cắt nhỏ.\r\nHành tím bỏ vỏ, băm nhỏ.', 1, 0),
(24, 50, 3, 'Đặt nồi lên bếp, đun nóng một ít dầu ăn và phi hành tím cho thơm vàng. Sau đó cho cà chua đã cắt múi cau vào, đảo đều.\r\n\r\nTiếp tục cho cá bớp đã ướp gia vị vào xào chung, đảo đều và nhẹ tay để cá ngấm vị cà chua nhưng không bị nát. Xào cá trước sẽ giúp thịt cá chắc hơn và khử được mùi hôi tanh.\r\n\r\nTiến hành cho nước sôi vào nồi. Sau đó cho tiếp khóm vào rồi đậy nắp lại để tầm 5 phút.\r\n\r\nNước canh sôi, bạn cho đậu bắp, ớt vào chung. Lúc này, bạn cho me chua ra chén, múc nước canh để dầm lấy nước cốt me cho vào nồi, thực hiện thao tác này 2 – 3 lần.\r\n\r\nSau đó, bạn nêm nếm lại gia vị cho vừa miệng.\r\n\r\nCuối cùng cho rau thơm cắt nhỏ vào vào, đợi thêm 2 phút rồi tắt bếp. Múc canh ra tô là bạn đã thưởng thức được rồi.', 1, 0),
(25, 55, 1, 'Gà sau khi mua về rửa sạch với muối cả bên trong lẫn bên ngoài để khử mùi hôi. Sau đó, xả sạch lại. Cho gà vào nồi nước sao cho ngập. Tiếp theo, cho vào nồi 5g bột thịt gà, 10g đường, 10g nước mắm, đậy nắp đun sôi rồi tắt bếp, để ủ trong 20 phút cho gà chín đều.\r\n\r\nSau khi đã ủ đủ thời gian, bạn vớt gà ra để nguội, xé thành miếng nhỏ vừa ăn.', 1, 0),
(26, 56, 2, 'Chuẩn bị 2 thau nước (1 thau lớn, 1 thau nhỏ). Thau nhỏ, bạn pha thêm nước cốt của ½ trái chanh và 2 muỗng canh muối.\r\n\r\nGọt vỏ măng cụt để lấy phần thịt bên trong. Trong quá trình gọt, bạn liên tục nhúng vào thau nước lớn để loại bỏ nhựa. Sau khi gọt sạch vỏ, bạn cho măng cụt qua thau nước chanh muối và tiếp tục loại bỏ phần vỏ còn sót lại rồi xả sạch lại qua nước.\r\n\r\nNgâm thịt măng cụt với đá khoảng 20 phút rồi vớt ra, cắt thành lát dày khoảng 0.5cm.', 1, 0),
(27, 57, 3, 'Bắc chảo lên bếp, cho vào 100ml nước, 250g đường cát, 50g tương ớt, 100g nước mắm, 2g tiêu, khuấy đều, đun sôi. Sau đó cho vào 10g xí muội, khuấy đều, tắt bếp, để nguội.\r\n\r\nKhi xốt đã nguội, bạn cho vào 20g tỏi băm, 2g ớt sừng băm, 80g nước cốt chanh, khuấy đều.', 1, 0),
(28, 58, 4, 'Hành tây cắt lát mỏng, xả qua nước, ngâm với đá lạnh 5 phút, vớt ra để ráo. Rau răm rửa sạch, cắt nhỏ.\r\n\r\nCho thịt gà, hành tây, măng cụt, rau răm vào âu lớn. Tiếp theo từ từ rưới xốt trộn gỏi vào 1 lượng vừa đủ với khẩu vị của mình. Sau đó cho mè trắng rang và hạnh nhân rang vào, trộn đều lên cho các nguyên liệu hòa quyện và thấm gia vị.', 1, 0),
(29, 59, 5, 'Cho gỏi ra dĩa, rắc 1 ít mè lên trên, thưởng thức kèm với bánh phồng tôm chiên giòn và xốt trộn gỏi.\r\n\r\nBạn có thể trang trí món gỏi gà măng cụt với khoai tây và khoai lang tím chiên giòn để thêm đẹp mắt.', 1, 0),
(30, 64, 1, 'Làm sạch tôm đất, cắt bỏ phần râu và chân tôm, cho tôm vào ướp cùng với một chút đường, muối, hạt tiêu, thêm chút hành và tỏi băm nhuyễn, dầu điều rồi trộn đều các nguyên liệu với nhau.\r\n\r\nThịt ba chỉ bạn cắt thành những miếng nhỏ cỡ ngón tay, ướp với các gia vị tương tự như phần tôm. Trộn đều để gia vị ngấm gia vị đậm đà.', 1, 0),
(31, 65, 2, 'Cho chảo chống dính lên bếp, cho thêm chút dầu ăn vào đợi nóng thì đổ phần thịt vào xào săn lại, trút thêm phần tôm vào chảo thịt xào cùng cho tới khi tôm chín và chuyển màu là được.', 1, 0),
(32, 66, 3, 'Phần bột đã chuẩn bị bạn cho vào âu. Nước cho vào đun sôi cùng chút dầu ăn, sau khi nước sôi bạn đổ từ từ phần nước vào âu bột rồi khuấy đều cho bột hòa quyện với nhau tạo thành khối bột dẻo mịn.\r\n\r\nPhủ một lớp bột áo lên mặt phẳng, cho khối bột lên rồi dùng tay nhào lại bột thêm một lần nữa. Dùng cây cán bột cán cho bột mỏng, dùng khuôn tròn in lên mặt bột để tạo thành hình bánh.', 1, 0),
(33, 67, 4, 'Cho phần nhân bánh bao gồm thịt và tôm vào giữa, gấp đôi bánh lại sao cho nhân bánh được bao trọn trong vỏ bánh. Dùng hai ngón tay cái ép chặt mép bột lại với nhau tạo thành chiếc bánh có hình bán nguyệt.\r\n\r\nLót lá chuối xuống xuống xửng hấp, cho bánh vào hấp chín trong khoảng 10 phút. Khi thấy phần bột bánh trong lại và nhìn thấy nhân bên trong là được.', 1, 0),
(34, 63, 5, 'Kế tiếp, pha nước mắm ăn kèm theo định lượng: 1 chén nước lọc, 1 muỗng canh nước mắm, 3 muỗng cà phê đường, đun sôi hỗn hợp, để nguội rồi cho ớt băm nhỏ vào.\r\n\r\nCuối cùng, cho bánh bột lọc ra đĩa, rưới mỡ hành, nước mắm và hành phi lên là có thể thưởng thức.', 1, 0),
(35, 73, 1, 'Hành tây bóc vỏ, 1 phần thái lát mỏng, 1 phần thái múi cau\r\n\r\nNgò rí rửa sạch, thái nhỏ.\r\n\r\nHành lá để riêng phần đầu hành, phần lá thái nhỏ\r\n\r\nCác loại rau ăn kèm rửa sạch, để ráo.', 0, 0),
(36, 74, 2, 'Bạn cho quế khô, thảo quả, vỏ quýt, hoa hồi, đinh hương, hạt ngò vào túi vải sạch, buộc chặt lại.', 0, 0),
(37, 75, 3, 'Xương ống bò rửa sạch. Bắc nồi nước lên bếp cùng với một ít sả cây đun sôi. Cho xương vào chần sơ qua để khử đi mùi hôi.', 0, 0),
(38, 75, 3, 'Vớt xương đã chần ra, cho vào khay cùng với gừng, hành tím, hành tây cắt múi cau đem đi nướng đến khi xương vàng, lấy xương ra khỏi lò, cho ngay vào thau nước đá.', 3, 0),
(39, 75, 3, 'Đun sôi một nồi nước, cho xương bò đã nướng, gói gia vị vừa làm, hành tây, gừng đã nướng, sả vào nồi nước. Hầm xương khoảng 5 – 6 tiếng cho ra nước ngọt. Trong lúc hầm xương, bạn cho thịt bắp bò vào luộc chín. Lưu ý là luộc thịt bắp bò chín thì vớt ra ngay nếu để quá lâu thịt sẽ bị mềm nhũn. Sau đó vớt các nguyên liệu ra, lọc lấy nước dùng.\r\n\r\nBắc nồi nước dùng đã lọc lên bếp, nêm một ít muối, bột ngọt, hạt nêm, đường phèn sao cho vừa ăn, đun sôi và tắt bếp.\r\n\r\n', 5, 0),
(40, 76, 4, 'Thịt bò phi lê rửa sạch, thái lát mỏng.\r\n\r\nThịt bò bắp thái lát mỏng.\r\n\r\nChần giá và đầu hành qua nước sôi.\r\n\r\nChần bánh phở qua nước sôi.\r\n\r\nCho giá, đầu hành, bánh phở vào tô, xếp thịt bắp bò, thịt phi lê, hành lá, ngò rí, hành tây, ớt cắt lát rồi chan nước dùng vào.\r\n\r\nBạn thưởng thức phở cùng với các loại rau ăn kèm, tương ớt, tương đen.', 1, 0),
(41, 81, 1, 'Rau thì là, hành lá rửa sạch, cắt khúc nhỏ khoảng 5cm.\r\n\r\nSả bóc lớp vỏ già bên ngoài, rửa sạch, băm nhỏ. Hành tím bóc vỏ, băm nhuyễn.\r\n\r\nNghệ cạo sạch vỏ, xay nhuyễn. Ớt rửa sạch, cắt lát xéo.', 1, 0),
(42, 82, 2, 'Cho cá lăng phi lê vào tô, thêm hành tím băm, riềng giã nhỏ, sả băm, nghệ xay, ⅓ muỗng cà phê muối, ½ muỗng cà phê tiêu, ½ muỗng cà phê đường, 2 muỗng canh mẻ, 2 muỗng canh mắm tôm, ½ muỗng canh bột nghệ, ớt cắt lát. Trộn đều cho cá thấm gia vị và ướp trong khoảng 2 tiếng.', 1, 0),
(43, 83, 3, 'Sau khoảng 15 phút ướp cá, bạn hãy bọc một lớp giấy bạc lên khay nướng. Xếp đều cá lên khay và nướng cá ở 180 độ C trong khoảng 10 – 15 phút.', 1, 0),
(44, 84, 4, 'Cho vào chén 1 muỗng canh mắm tôm, 1 muỗng canh đường, nước cốt tắc, ớt cắt lát. Khuấy đều tay cho đường tan hết và mắm tôm sủi bọt là hoàn thành. Có thể nêm nếm lại theo khẩu vị.', 1, 0),
(45, 85, 5, 'Bắc lên bếp một chiếc chảo nhỏ, thêm 4 muỗng canh dầu ăn. Khi dầu nóng thì bạn hãy cho chả cá vào, áp chảo cho cá xém vàng. Khi ăn, bạn hãy cho hành lá, thì là cắt khúc vào. Dọn kèm với bún, mắm tôm vừa pha và thưởng thức ngay thôi.', 1, 0),
(46, 89, 1, 'Dùng dao bào mỏng hành khô, rửa qua nước cho thật sạch, đem phơi nắng cho hơi héo.\r\n\r\nKhi thấy hành đã được thì trộn hành với một chút bột năng rồi rây qua để loại bỏ phần bột thừa.\r\n\r\nBắc chảo lên bếp, đổ 400ml dầu vào đun. Đợi dầu sôi, cho hành khô vào phi vàng thơm, vớt ra để ráo.', 0, 0),
(47, 90, 2, 'Cho thịt xay vào âu cùng nước mắm, muối, hạt tiêu và hạt nêm, trộn đều, để yên khoảng 15 phút cho thịt thấm gia vị.\r\n\r\nPhi thơm hành tây trong chảo với một chút dầu ăn, sau đó đổ thịt vào xào săn. Tiếp theo, thêm mộc nhĩ và nấm hương vào chảo, đảo đếu trong 30 giây rồi tắt bếp.', 0, 0),
(48, 91, 3, 'rộn bột gạo với bột năng trong một chiếc nồi lớn, vừa đổ vừa khuấy 1.2 lit nước vào bột sao cho hỗn hợp hòa tan hoàn toàn, không bị vón cục.\r\n\r\nThêm dầu ăn, muối vào bột bánh và cho vào tủ lạnh để nghỉ khoảng 1 giờ đồng hồ.', 0, 0),
(49, 92, 4, 'Bắc chảo lên bếp, để lửa vừa, phết một lớp dầu ăn quanh chảo. Bạn cũng có thể dùng bông nhúng dầu và gắp bằng đũa để phết dầu.\r\n\r\nĐợi chảo nóng ở mức vừa phải, múc 1/2 muỗng canh bột đổ vào chảo. Nhanh tay cầm chảo tráng đều, đậy nặp lại từ 15 – 20 giây.\r\n\r\nKhi bánh chín thì tiến hành úp ngược chảo ra đĩa có phết sẵn một lớp dầu ăn. Sau đó cho nhân lên, dàn đều và nhẹ nhàng cuộn lại khi bánh còn nóng. Tiếp tục lặp lại thao tác đến khi hết phần nguyên liệu đã chuẩn bị.', 0, 0),
(50, 93, 5, 'Nước chấm là “phần hồn” trong cách làm bánh cuốn, giúp món ăn có được hương vị hoàn hảo, đậm đà và hấp dẫn. Để có được nước chấm ngon bạn cần pha nước mắm với phần đường đã chuẩn bị rồi bắc lên bếp nấu sôi đến khi đường tan hết.\r\n\r\nHỗn hợp nước mắm và đường sau khi nấu xong thì thêm 600ml nước, ớt băm và nước cốt chanh váo, khuấy đều là hoàn thành. Tùy vào khẩu vị của mình bạn có thể nêm nêm nước chấm cho vừa miệng.', 0, 0),
(51, 94, 6, 'Xếp bánh ra đĩa, rắc hành phi lên trên cùng với rau cải, chả, đồ chua… Khi thưởng thức, bạn chấm bánh với nước mắm đã pha, sự hòa quyện tuyệt vời giữa các nguyên liệu trong món bánh này chắc chắn sẽ khiến bạn không thể quên.', 0, 0),
(52, 98, 1, 'Cho khoảng 3 thìa đường vào chảo cùng với một chút nước đun đến khi đường chuyển sang màu cánh gián thì cho tiếp vào một chút nước nữa, đun sôi trở lại cho nước và đường tan lẫn vào nhau. Lưu ý: Không đun đường cháy quá sẽ làm màu chả nướng không đẹp mắt.\r\n\r\nThịt ba chỉ cạo rửa sạch, thái lát mỏng vừa phải.', 1, 0),
(53, 99, 2, 'Trộn đều thịt với hỗn hợp gồm: một muỗng hạt nêm, một muỗng đường, một muỗng nước mắm, một muỗng dầu hào, một muỗng nước hàng đã chưng sẵn, hành tím, tỏi băm nhỏ. Sau đó ướp trong khoảng từ 2 – 3 tiếng\r\n\r\nNếu có mật ong thì ướp cùng, khi nướng thịt sẽ thơm và màu cũng đẹp hơn. Thịt nạc vai xay nhỏ, nếu băm được là tốt nhất, cũng ướp tương tự như ướp thịt ba chỉ, để riêng trong một cái hộp khác rồi cho cả hai thứ vào ngăn mát tủ lạnh để khoảng 3-4 tiếng. Nếu ăn buổi trưa thì ướp từ sáng hoặc ướp từ trưa cho bữa chiều. Bạn cũng có thể ướp thịt để qua đêm nhé, như vậy chả sẽ càng mềm và ngon hơn.', 1, 0),
(54, 100, 3, 'Cà rốt, dưa chuột gọt vỏ. Dưa chuột bỏ bớt ruột, tỉa hoa hoặc thái lát mỏng cho vào một muỗng muối trộn đều để ra bớt nước, vớt ra một cái chén rồi trộn đường, giấm, tỏi vào để cho ngấm, dùng để ăn kèm với nước chấm và chả. Có thể thay dưa chuột bằng su hào, đu đủ xanh.\r\n\r\nLấy một lượng nước lọc tương đương với lượng nước chấm cần dùng, cho đường, (hoặc bột ngọt), tỏi băm nhỏ, giấm, nước cốt chanh vào khuấy đều tạo thành hỗn hợp chua ngọt tương đối.\r\n\r\nCho nước mắm ra thìa canh và từ từ nêm vào hỗn hợp chua ngọt, điều chỉnh sao cho độ chua mặt ngọt vừa khẩu vị.\r\n\r\nTiếp đến cho dưa chuột, cà rốt đã ngâm chua ngọt vào, thêm ớt tươi cắt lát băm nhỏ để đủ vị chua, cay, mặn, ngọt.\r\n\r\nRau sống gồm: xà lách, tía tô, kinh giới, bạc hà, húng thơm, giá đỗ ngâm nước muối, rửa sạch rồi để ráo.', 1, 0),
(55, 101, 4, 'Thịt nạc xay viên thành từng viên nhỏ vừa phải, xếp thịt vào vỉ và nướng bằng than hoa cho vàng đều hai mặt.\r\n\r\nNướng riêng chả miếng và chả viên để thịt chín đều. Vì thịt đã được ướp với dầu hào nên khi nướng không lo thịt bị khô hay cháy mà sẽ rất mềm, thành phẩm có màu nâu đẹp mắt.\r\n\r\nBạn cũng có thể nướng chả bằng lò nướng để không bị khói, sạch sẽ mà thịt chín vàng đều, không bị cháy.\r\n\r\nXếp thịt ba chỉ vào vỉ nướng rồi cho vào lò đặt chéo sang một bên để có thể đóng kín cửa lò lại, khoảng trống còn lại đặt một miếng giấy bạc rồi xếp chả viên vào nướng cùng.\r\n\r\nĐể nhiệt độ lò nướng ở khoảng 220 độ C cho thật nóng rồi mới cho thịt vào nướng cả trên và dưới, khoảng 10 phút là xong một mẻ. Dùng đũa lật chả viên cho chín vàng đều hai mặt, còn chả miếng có thể không cần lật vì nướng ở chế độ cả trên cả dưới thịt sẽ chín vàng đều.', 0, 0),
(56, 102, 5, 'Dọn bún, chả và rau sống ra đĩa. Dưa góp cho vào ăn cùng với chả và nước chấm.\r\n\r\nDù chỉ “khoác” lên mình màu sắc dân dã, bình dị nhưng món bún chả Hà Nội vẫn nức tiếng xa gần, không chỉ được nhiều người yêu thích mà còn được nhiều đầu bếp hàng đầu thế giới đánh giá cao. Những dịp cuối tuần chuẩn bị món bún chả Hà Nội cho gia đình thưởng thức vừa giúp đổi vị bữa ăn, vừa là nét đẹp trong văn hóa ẩm thực của người Việt. Chúc bạn thực hiện thành công với món bún chả Hà Nội!', 0, 0),
(57, 105, 1, 'Cà chua rửa sạch, cắt múi cau lớn. Hành lá rửa sạch, cắt nhỏ.\r\nHuyết heo cắt miếng vừa ăn, rửa qua nước nóng.\r\nTôm khô ngâm nước cho nở mềm, rửa sạch, để ráo, giã nhuyễn. Sau đó cho 2 quả trứng vịt vào phần tôm khô này, trộn đều lên.', 0, 0),
(58, 105, 1, 'Bắc chảo khác lên bếp, cho vào 2 muỗng canh dầu màu điều. Khi dầu nóng, cho cà chua vào xào sơ qua trong khoảng 1 phút, tắt bếp.\r\n\r\nCua đồng rửa sạch, tách mai riêng, bỏ yếm, xay nhuyễn. Phần mai lấy gạch, để riêng. Bắc chảo lên bếp cho vào 5 muỗng canh dầu màu điều. Khi dầu nóng, cho hành tím xay, tỏi xay vào phi thơm. Sau đó đổ phần gạch cua vào xào trong khoảng 2 phút, tắt bếp.', 3, 0),
(59, 106, 2, 'Cua đồng đã xay nhuyễn đem đi ngâm với nước lạnh (3 lít) trong khoảng 15 phút. Bạn thêm vào nước ngâm 1 muỗng cà phê muối, dùng đũa khuấy đều lên.\r\n\r\nSau đó, bạn lọc phần nước cua này qua rây để lấy nước, bỏ xác. Tiếp theo, nêm vào nước cua đã lọc này 3 muỗng cà phê đường, 2 muỗng cà phê muối, 2 muỗng mắm tôm, ½ muỗng cà phê bột ngọt, khuấy đều lên. Bạn tiếp tục đổ phần tôm khô, trứng ở trên vào nước cua này và khuấy đều lên.\r\n\r\nBắc nồi nước cua lên bếp, đun sôi. Khi sôi, riêu cua sẽ nổi lên trên mặt nước, bạn vớt lớp riêu này ra tô, để riêng. Bạn dùng vá, ép phần riêu trong tô xuống để lọc bỏ nước.', 0, 0),
(60, 106, 2, 'Tiếp theo, bạn trộn cho riêu tơi ra rồi đập vào 2 trứng vịt, 1 muỗng canh hành lá cắt nhỏ, trộn đều lên, múc phần gạch cua đã xào ở trên và dàn đều trên mặt riêu, cho tô riêu vào lò vi sóng quay ở mức nhiệt trung bình trong 3 phút cho chín trứng.', 3, 0),
(61, 107, 3, 'Sau khi đã vớt hết lớp riêu cua nổi lên trên, bạn đổ cà chua đã xào vào nồi nước, nêm gia vị gồm: 2 muỗng canh nước mắm, 3 muỗng cà phê muối, 1 muỗng cà phê đường, ½ muỗng cà phê bột ngọt, khuấy đều để gia vị tan ra, tắt bếp.\r\n\r\nBạn cũng có thể nêm nếm lại cho phù hợp với khẩu vị của gia đình mình. Lưu ý là không nêm quá đậm vì lúc ăn còn cho thêm mắm tôm.\r\n\r\nCuối cùng, bạn cho huyết, đậu hũ vào, đợi sôi lại, tắt bếp.', 1, 0),
(62, 108, 4, 'Cho bún ra tô, múc riêu, chan nước dùng cùng với cà chua, huyết, đậu hũ vào, rắc lên trên hành lá. Bạn cũng có thể thêm chả lụa.\r\n\r\nBạn có thể vắt thêm chanh hoặc tắc, mắm tôm, ớt xay, cho rau sống vào trộn đều lên và thưởng thức.', 0, 0),
(63, 114, 1, 'Gạo nấu xôi nên chọn loại gạo nếp cái hoa vàng, khi nấu xôi sẽ dẻo mịn, không bị nát, nhão khi ăn nóng hoặc bị cứng khi để nguội. Gạo nếp mua về vo sạch, ngâm với ½ muỗng bột nghệ và ¼ muỗng muối trong 8 tiếng. Cách này giúp hạt nếp có màu vàng tự nhiên và vị đậm đà hơn. Nếu nấu xôi để ăn sáng, bạn có thể tranh thủ ngâm gạo và đậu vào tối trước khi đi ngủ.\r\n\r\nĐậu xanh cà vỏ vo sạch rồi ngâm trong nước khoảng 3 – 4 tiếng, sau đó vớt ra để ráo nước.\r\n\r\nHành tím bóc vỏ, rửa sạch, thái lát mỏng.', 1, 0),
(64, 115, 2, 'Trộn 1 muỗng muối với phần đậu đã ngâm rồi đổ vào nồi cơm điện. Thêm lượng nước vừa phải rồi bật chế độ nấu như nấu cơm bình thường.\r\nhi thấy đậu đã chín bạn thêm 2 muỗng dầu ăn vào, dùng muỗng tán nhuyễn, trộn đều rồi vo tròn lại thành các viên cầu. Nếu thấy đậu chưa nhuyễn, bạn có thể cho vào cối giã hoặc máy xay để làm nhuyễn. Cách làm xôi xéo ngon là bạn nên giã đậu xanh khi đậu còn nóng, độ ẩm của hơi nước sẽ giúp đậu dễ kết dính hơn.', 1, 0),
(65, 116, 3, 'Gạo để ráo nước rồi cho vào nồi cơm điện, thêm lượng nước cách mặt gạo khoảng 1cm. Tiến hành nấu xôi với chế độ nấu cơm bình thường. Sau khi xôi đã chín, bạn cho vào 2 muỗng dầu ăn, trộn thật đều để xôi dẻo mịn và ngon hơn.', 1, 0),
(66, 118, 4, 'Bắc chảo lên bếp, đổ vào một lượng dầu vừa đủ để làm ngập hành tím. Khi dầu sôi, bạn cho phần hành đã thái vào, đảo đều với lửa to để phi thơm hành tím. Quan sát thấy hành săn lại, chuyển màu vàng sậm, thơm giòn thì tắt bếp, vớt ra đĩa có lót sẵn khăn giấy thấm dầu và để nguội.', 1, 0),
(67, 119, 5, 'Khi ăn, bạn xới xôi ra đĩa, xắt đậu xanh thành các lát mỏng lên trên và rắc thêm hành phi giòn tan là có thể thưởng thức rồi. Xôi xéo ăn cùng chả quế hoặc chà bông đều rất ngon. Nếu thích, bạn có thể rưới thêm dầu hành phi hoặc nước mỡ để tăng độ béo ngậy cho món xôi.\r\n\r\nGạo nếp vàng óng, đậu xanh thơm bùi, hành phi giòn ruộm tạo thành sự kết hợp hấp dẫn, từng miếng xôi dẻo bùi, thơm lừng, nóng hổi cứ thế mà tan trong miệng, đọng lại dư vị khó quên. Chỉ một miếng xôi xéo mà đã có đủ vị ngọt, mặn, béo, bùi của nếp, đậu xanh, hành phi và nước mỡ béo ngậy, sóng sánh.', 1, 0),
(68, 119, 5, 'Với cách làm xôi xéo bằng nồi cơm điện, bạn có thể tự tin nấu những đĩa xôi ngon miệng, bổ dưỡng cho gia đình mình cùng thưởng thức. Ngoài ra, từ cách làm xôi xéo bằng nồi cơm điện như trên, bạn có thể áp dụng để làm xôi xéo hạt sen, xôi xéo dừa… rất nhanh và đơn giản.', 3, 0),
(69, 136, 1, 'Cách nấu bò kho với phần thịt bò mềm, thơm, thấm đều các loại gia vị, thảo mộc hòa quyện trong nước xốt sóng sánh dưới đây sẽ giúp bạn có ngay món ăn ngon. Bò kho là món ăn có lịch sử lâu đời. Chúng xuất hiện từ những năm 60 tại Sài Gòn và dần trở thành món đặc sắc trong ẩm thực Việt.\r\n', 1, 0),
(70, 136, 1, 'Cà rốt, bào bỏ vỏ, rửa sạch, cắt miếng vừa ăn, luộc chín sơ qua.\r\n\r\nRiềng rửa sạch, đập đập. Sả rửa sạch, cắt khúc, đập dập. Hành tím, tỏi bỏ vỏ, băm nhuyễn. Hành tây bỏ vỏ, cắt múi cau nhỏ.\r\n\r\nRau ăn kèm rửa sạch.', 3, 0),
(71, 123, 1, 'Nấu 1kg gạo tấm với 1 lít nước.\r\n\r\n', 1, 0),
(72, 124, 2, 'Trộn đều hành tím với nước ấm, lọc xác. Nêm 4g muối, 120g mật ong, 30g sốt thịt nướng, 50g nước mắm, 30g nước cốt chanh, 10g tương ớt, 3g tiêu xay, 50g dầu ăn. Ướp sườn 1 giờ sau đó nướng sườn.', 1, 0),
(73, 125, 3, 'Cho 300g thịt xay, 30g bún tàu, 30g nấm mèo, 3 trứng vịt vào. Nêm 3g muối, 5g hạt nêm, 6g đường, 1g tiêu, 20g dầu ăn rồi trộn đều.\r\n\r\nLót bọc nilon dưới đáy dĩa, đổ chả vào.\r\n\r\n', 1, 0),
(74, 125, 3, 'Hấp 25-30 phút, sau đó quét lòng đỏ trứng vịt lên và hấp thêm 5 phút.', 3, 0),
(75, 126, 4, 'Luộc sơ thịt ba chỉ rồi vớt ra.\r\n\r\nCho nước mắm, nước lọc, đường, dầu ăn vào chảo, khìa cho vàng đều.\r\n\r\nTrộn 50g thính, 200g bì, 2g muối, 4g đường, 2g hạt nêm, 5g dầu ăn. Cắt thịt thành sợi nhỏ rồi rải lên trên.', 1, 0),
(76, 127, 5, ' Nấu tan 100g nước lọc, 100g đường, 70g nước mắm, 10g dấm. Thêm tỏi bằm và ớt bằm.', 1, 0),
(77, 128, 6, 'Ngâm muối củ cải trắng và cà rốt. Xả nước sau đó ngâm với 150g dấm, 300g nước và 50g đường trong 1 giờ.', 1, 0),
(78, 129, 7, 'Rang mỡ heo vàng giòn. Cho vào hành lá và nêm hạt nêm.', 1, 0),
(79, 131, 8, 'Cho cơm ra dĩa, để sườn nướng, bì, chả, đồ chua lên. Chan mỡ hành và ăn với nước mắm.', 1, 0),
(80, 137, 2, 'Ướp thịt bò cùng 100g tương cà, 50g tương ớt, 60g tương ớt Quế Lâm, 20g dầu hào, 10g tiêu sọ trắng, 2g bột nghệ, 2g bột cà ri, 20ml dầu điều. Trộn tất cả cho thật đều và ướp trong thời gian ít nhất 30 phút.', 1, 0),
(81, 138, 2, 'Cho 1 muỗng canh dầu ăn vào chảo, phi thơm 30g củ riềng, 60g sả cây cắt khúc, 20g hành tím băm, 10g tỏi băm. Sau đó cho bò đã ướp vào đảo đều đến khi thịt bò săn lại là được..', 1, 0),
(82, 139, 4, 'Bắc nồi nước lên bếp, sau đó cho vào 15g muối, 20g bột ngọt, 65g đường phèn, 30g dầu hào. Tiếp theo, bạn cho thịt bò đã xào vào cùng với 3 nụ đinh hương, 2 bông đại hồi, 3g quế, 3g tiêu sọ, 1 trái thảo quả, 3 lá thơm và đun trong nồi áp suất là 18 phút tính từ lúc van xì. Nếu đun bằng bếp gas hay bếp điện bình thường thì thời gian đun là 1,5 giờ.\r\n\r\nSau khi đã hầm đủ thời gian, thêm cà rốt đã luộc và hành tây vào nồi. Cuối cùng, bạn cho 50ml bột năng đã pha loãng vào. Đun sôi hỗn hợp 5 phút thì tắt bếp.', 1, 0),
(83, 140, 5, 'Cho 3 trái ớt hiểm cùng với 3 muỗng canh muối hạt vào cối giã nát. Sau đó cho thêm ½ muỗng cà phê đường, ¼ muỗng cà phê bột ngọt, trộn đều lên. Cuối cùng, bạn vắt thêm 1 trái tắc vào.', 1, 0),
(84, 141, 6, 'Múc bò kho ra tô, thưởng thức cùng với bánh mì và các loại rau ăn kèm. Đừng quên chấm thêm muối ớt chanh để món ăn thêm đậm đà.', 1, 0),
(85, 146, 1, 'Rau củ mua về làm sạch: rau muống bào sợi, bông súng, rau nhút, lục bình tây cắt khúc vừa ăn.\r\n\r\nCà tím chẻ đôi rồi cắt thành từng miếng xéo dày 1-2 cm.\r\n\r\nThịt ba chỉ rửa với muối để khử mùi tanh, sau đó xắt lát mỏng.\r\n\r\nTôm bóc vỏ hoặc để nguyên vỏ tùy thích.\r\n\r\nMực thái thành khúc dài khoảng 2 – 3cm.\r\n\r\nCá ba sa làm sạch rồi cắt thành từng khứa.\r\n\r\nSả đập dập, băm nhuyễn phần gốc, lá sả cắt khúc.\r\n\r\nHành, tỏi băm nhuyễn.\r\n\r\nKhóm xắt thành từng lát.\r\n\r\nỚt sừng xắt lát xéo hoặc tỉa hoa dùng để nêm và trang trí nồi lẩu.', 1, 0),
(86, 148, 2, 'Bắc lên bếp 1 lít nước. Chờ nước sôi bỏ 3 củ hành tím vào để khi luộc hải sản thơm hơn. Lần lượt cho tôm, mực, cá ba sa vào luộc chín sơ qua. Giữ lại phần nước luộc.', 1, 0),
(87, 149, 3, 'Cho 500ml nước lạnh + 500ml nước dừa + 100g mắm cá linh + 100g mắm cá sặc vào nồi rồi bật lên bếp đun sôi. Khuấy đều cho mắm rã ra, sau đó tắt bếp, dùng vợt để lượt bỏ phần xương cá. Cho phần nước nấu mắm vào nồi nước luộc ở bước trên để tạo thành nước nêm.\r\n\r\nBắc chảo lên bếp, cho 3 muỗng canh dầu ăn và phi hỗn hợp tỏi, sả, hành cho thơm vàng. Cho thịt ba chỉ vào xào chung, thêm một muỗng cà phê hạt nêm, đảo đều cho đến khi thịt săn lại.', 1, 0),
(88, 149, 4, 'Đổ phần nước nêm vào nồi. Chờ nước sôi thì cho khóm và sả đập dập vào. Nêm 2 muỗng cà phê đường phèn. Chờ khóm mềm thì vớt ra, cho phần cà tím đã xắt sẵn vào nồi, chờ 2 phút thì tắt bếp.', 3, 0),
(89, 149, 3, 'Sau đó múc nước nêm ra nồi lẩu, bày biện các nguyên liệu ăn kèm như rau sống, mực, cá, tôm, thịt heo quay, bún tươi và thưởng thức.', 5, 0),
(90, 154, 1, 'Trứng cút luộc chín, bóc vỏ. Chả cá cắt miếng vừa ăn.\r\n\r\nCủ sắn, hành tây, củ cải trắng bỏ vỏ, rửa sạch, cắt miếng to. Gừng rửa sạch, đập dập. Nấm rơm rửa sạch, để ráo. Hành lá, ngò rí rửa sạch, cắt nhỏ. Giữ lại phần gốc ngò rí, rửa sạch để nấu nước dùng.\r\n\r\nTôm rửa sạch, cắt bỏ râu.\r\n\r\nCách sơ chế cua như sau: để nguyên dây cột như lúc mua về, lật ngửa cua lên, lật yếm dưới bụng, dùng sao đâm thẳng vào hõm cho đến khi thấy các chân cua duỗi thẳng ra là được. Sau đó, tháo dây cột, dùng bàn chải chà thật kỹ bên ngoài và trong các kẽ để loại bỏ bùn đất. Tách bỏ yếm, lông nằm trong yếm. Tách mai, bỏ phổi, cạo lấy gạch.', 1, 0),
(91, 154, 1, 'Huyết cắt thành miếng vuông vừa ăn. Sau đó, thả vào nồi nước sôi đun cùng ½ muỗng cà phê muối và gừng đập dập. Đun khoảng 5 phút, vớt ra cho vào thau nước đá lạnh ngâm 5 phút, vớt ra, để ráo. Đây là cách giúp loại bỏ bớt chất bẩn của huyết và làm chúng thơm, giòn hơn.', 3, 0),
(92, 154, 1, 'Xương heo rửa sạch, Cho vào nồi nước sôi, chần 3 phút, vớt ra, rửa sạch lại. Cho tất cả xương vào nồi nước lạnh (2.5 lít) cùng với hành tây, gốc ngò rí, củ sắn, củ cải trắng, bắc lên bếp đun sôi, vớt bọt, hạ nhỏ lửa, hầm 60 phút để lấy nước dùng. Sau khi đã hầm đủ thời gian, bạn lọc bỏ rau củ, xương và lấy nước dùng.', 5, 0),
(93, 155, 2, 'Trộn đều 150g bột gạo với 15g bột năng và ½ muỗng cà phê muối.\r\n\r\nĐổ từ từ 150ml nước sôi vào hỗn hợp bột. Vừa đổ vừa trộn đều. Sau khi đổ hết nước vào, nhồi bột thành khối và để bột nghỉ 30 phút.\r\n\r\nSau khi bột đã nghỉ đủ thời gian, bạn thoa 2 muỗng cà phê dầu ăn lên tay và tiếp tục nhồi khối bột thêm 2 – 3 phút nữa, tiếp tục để bột nghỉ 15 phút nữa.\r\n\r\nĐổ 1 lớp mỏng bột gạo ra mặt bàn để làm bột áo và đặt khối bột lên cán mỏng thành miếng có độ dày 1cm, dùng dao cắt làm những sợi nhỏ.\r\n\r\nĐun 1 nồi nước trên bếp, khi nước sôi cho vào 1 muỗng cà phê dầu ăn và ½ muỗng cà phê muối, thả sợi bánh canh vào luộc. Khi bạn thấy sợi bánh canh nổi lên thì tiếp tục đun thêm 2 phút nữa, vớt ra cho vào thay nước lạnh cho nguội, vớt ra, xả sạch lại 1 lần nữa, để ráo.\r\n\r\n', 1, 0),
(94, 156, 3, 'Bắc chảo lên bếp, cho vào 2 muỗng canh dầu ăn, đổ ½ số tỏi vào phi thơm, vàng. Sau đó cho nấm rơm vào xào 2 phút. Nêm ½ muỗng cà phê hạt nêm, đảo đều cho tan gia vị, tắt bếp.\r\n\r\nBắc chảo lên bếp, cho vào 2 muỗng canh dầu ăn, đổ số tỏi còn lại vào phi thơm. Sau đó cho gạch cua, cua vào xào 2 phút. Nêm 1 muỗng cà phê hạt nêm, đảo đều cho tan gia vị, tắt bếp.', 1, 0),
(95, 157, 4, 'Bắc nồi nước dùng lên bếp, đun sôi. Sau đó cho tôm vào luộc 5 phút, vớt ra, ngâm vào nước lạnh 5 phút, lột bỏ vỏ.\r\n\r\nSau khi vớt tôm ra, bạn cho cua đã xào vào nồi nước dùng. Tiếp theo cho nấm, huyết, tôm đã lột vỏ vào nồi. Nêm 1 muỗng canh đường, 1 muỗng canh nước mắm, 2 muỗng canh hạt nêm, đảo đều cho tan gia vị. Bạn cũng có thể nêm nếm tùy theo khẩu vị của mình.\r\n\r\nHòa tan 3 muỗng canh bột năng với 5 muỗng canh nước rồi đổ từ từ vào nồi bánh canh. Vừa đổ nước bột năng vừa khuấy đều nồi bánh canh. Cuối cùng, cho sợi bánh canh, trứng cút, 3 muỗng canh dầu màu điều vào nồi, khuấy đều, tắt bếp.', 1, 0),
(96, 158, 5, 'Pha 1 muỗng canh nước mắm với 1 muỗng canh đường và nước cốt của 1 trái tắc, khuấy đều cho tan đường. Cuối cùng cho thêm 1 ít tiêu xay vào là hoàn thành.', 1, 0),
(97, 159, 7, 'Múc sợi bánh canh cùng với nước lèo, thịt cua, huyết, nấm rơm, trứng cút, tôm, cho chả cá vào tô. Bạn rắc lên trên 1 ít tiêu, hành lá, ngò rí, hành phi là đã thưởng thức được rồi đấy. Đừng quên chấm với nước mắm đã làm ở trên nhé!\r\n\r\n', 1, 0),
(98, 162, 1, 'Xà lách, giá sống và lá hẹ rửa sạch, để ráo.\r\n\r\nGừng gọt vỏ rửa sạch, hành lá thái nhỏ, cần tàu thái khúc.\r\n\r\nBăm nhuyễn tỏi, hành tây thái hạt lựu một ít và phần còn lại bổ múi cau để sử dụng cho phần nước chần.\r\n\r\nChần nạc lưng, xương ống, gan heo, tim trong nồi nước sôi có hành lá, hành tây, cần tàu, gừng rồi vớt ra cho vào nước lạnh.\r\n\r\n', 1, 0),
(99, 162, 1, 'ương tự, bạn cũng cho tiếp mực, tôm sú vào trụng chín và vớt ra cho vào nước lạnh.', 3, 0),
(100, 162, 1, 'Khô mực bạn nướng bằng cồn, cho tiếp tôm khô vào nướng, sau đó cho ra đĩa khô.', 5, 0),
(101, 163, 2, 'Cho hành tây, hành lá, cần tàu, gừng, boa rô, mực khô, tôm khô, củ cải muối, nạc lưng, xương ống, tim, gan heo vào nồi nước nấu chung cho đến khi các nguyên liệu chín thì vớt ra và nêm nếm gia vị cho vừa ăn.', 1, 0),
(102, 164, 3, 'Đặt chảo lên bếp, cho dầu vào rồi phi thơm tỏi cùng với hành tây, tiếp đến cho thịt nạc xay vào và đảo đều để thịt chín vàng rồi nêm thịt với hạt nêm và hành lá.', 1, 0),
(103, 166, 5, 'Bạn bóc vỏ trứng cút, vỏ tôm để vào một đĩa.\r\n\r\nMực thái khoanh, thịt nạc lưng, gan heo và tim thái miếng vừa ăn để sẵn.', 0, 0),
(104, 167, 6, 'Bạn cho hủ tiếu đã trộn tỏi phi vào bát, sau đó xếp các nguyên liệu chín như tôm, thịt, trứng cút, tim, gan heo, mực lên trên rồi chan nước dùng và cho vào một ít lá hẹ, xà lách, tần ô là có thể thưởng thức.\r\n\r\n', 1, 0),
(105, 167, 6, 'Như vậy là bạn đã hoàn thành món hủ tiếu Nam Vang ngon chuẩn vị Nam Bộ rồi đấy. Món ăn sẽ mang đến cho bạn cùng người thân yêu hương vị hấp dẫn và nhiều giá trị dinh dưỡng. ', 3, 0),
(106, 170, 1, 'Cá lóc sau khi mua về rửa sạch trong nước pha loãng với muối và chanh để loại bỏ hoàn toàn nhớt và mùi tanh. Sau đó xả sạch lại, cắt thành khoanh dày khoảng 2cm. Tiếp theo, bạn rửa sạch phần máu đông còn sót lại ở phần xương sống trên mỗi lát cá rồi để ráo.', 1, 0),
(107, 171, 2, 'Ướp cá với 3 muỗng canh nước mắm, 1 muỗng canh đường vàng, ½ muỗng cà phê tiêu, 1 muỗng canh tương ớt, 1 muỗng canh dầu ăn, ½ số hành tím băm và ½ số tỏi băm trong thời gian 30 – 60 phút.', 2, 0),
(108, 172, 3, 'Bắc nồi đất lên bếp, cho vào 2 muỗng canh nước. Khi nước sôi, bạn cho vào 2 muỗng canh đường vàng tiếp tục đun cho nước đường sôi và chuyển sang màu nâu nhạt. Tiếp theo, bạn cho vào 2 muỗng canh dầu ăn, hạ nhỏ lửa, đun cho đến khi thấy chuyển sang màu nâu cánh gián.', 1, 0),
(109, 173, 4, 'Khi đường đã chuyển sang màu nâu cánh gián, bạn cho số hành tím, tỏi băm, ớt hiểm đập dập còn lại vào xào thơm. Tiếp theo, bạn xếp cá vào, lật trở mặt 1 lần, cho luôn phần nước ướp vào, đậy nắp, đun trên lửa trung bình 10 phút. Sau đó, lật trở, đậy nắp lại, đun thêm 10 phút nữa, mở nắp lật trở. Lúc này, bạn có thể nêm nếm lại gia vị cho phù hợp với khẩu vị của mình.\r\n\r\nTiếp tục đun thêm 10 phút nữa cho đến khi nước cạn sệt lại. Bạn nêm vào nồi 1/3 muỗng cà phê bột ngọt, lật trở cho tan. Cuối cùng, rắc hành lá cắt nhỏ và tiêu xay lên trên, tắt bếp, hoàn thành món ăn.', 0, 0),
(110, 174, 6, 'Cá lóc kho tộ được ăn cùng với cơm trắng. Ngoài ra, trong mâm cơm bạn có thể dùng kèm với rau luộc hoặc cà chua, dưa leo, thêm tô canh chua nữa là bữa ăn thêm trọn vị.', 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `recipe_step_images`
--

CREATE TABLE `recipe_step_images` (
  `id` int(11) NOT NULL,
  `step_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `order_index` int(11) NOT NULL DEFAULT 0,
  `hide` tinyint(1) NOT NULL DEFAULT 0,
  `section_content_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `recipe_step_images`
--

INSERT INTO `recipe_step_images` (`id`, `step_id`, `image_path`, `caption`, `order_index`, `hide`, `section_content_id`) VALUES
(3, 3, 'assets/img/banhxeo_1.webp', 'Công thức pha bột bánh xèo chuẩn gốc người miền Trung ', 1, 0, NULL),
(4, 5, 'assets/img/banhxeo_3.webp', 'Ướp gia vị cho phần nhân bánh xèo', 3, 0, NULL),
(5, 6, 'assets/img/banhxeo_4.webp', 'Ăn kèm bánh xèo với bát nước chấm chuẩn vị đậm đà thì mới ngon', 4, 0, NULL),
(6, 7, 'assets/img/banhxeo_5.webp', 'Các bước đổ bánh xèo miền Trung', 5, 0, NULL),
(8, NULL, 'assets/img/chon_thit_heo.webp', 'Chọn mua nguyên liệu tươi ngon để nhân bánh xèo dậy mùi thơm hấp dẫn ', 2, 0, 6),
(9, NULL, 'assets/img/rau.webp', 'Rau sống ăn kèm với bánh xèo miền Trung', 2, 0, 8),
(10, 9, 'assets/img/bunbo_1.webp', 'Nướng xương ống heo', 1, 0, NULL),
(11, 12, 'assets/img/bunbo3.webp', 'Nêm nếm gia vị lại cho vừa miệng', 1, 0, NULL),
(12, 11, 'assets/img/bunbo2.webp', 'Nêm nếm gia vị lại cho vừa miệng', 1, 0, NULL),
(13, 13, 'assets/img/bunbo4.webp', 'Cho các nguyên liệu vào tô và chan nước dùng', 1, 0, NULL),
(14, 14, 'assets/img/miga1.webp', 'Ướp thịt gà với các loại gia vị', 2, 0, NULL),
(15, 15, 'assets/img/miga2.webp', 'Sơ chế các loại gia vị', 4, 0, NULL),
(16, 17, 'assets/img/miga3.webp', 'Xào săn thịt gà', 1, 0, NULL),
(17, 18, 'assets/img/miga4.webp', 'Ngâm bắp chuối non trong nước lạnh có thả vài lát chanh', 1, 0, NULL),
(18, 19, 'assets/img/miga6.png', 'Rưới nước sốt kho vào tô mì Quảng', 1, 0, NULL),
(19, 20, 'assets/img/miga7.png', 'Rắc đậu phộng rang sau cùng và hoàn thiện món mì Quảng', 2, 0, NULL),
(20, 22, 'assets/img/cabop1.jpg', 'Sơ chế và ướp cá với những gia vị cần thiết.', 1, 0, NULL),
(21, 23, 'assets/img/cabop2.jpg', 'Cà chua cắt múi cau. ', 2, 0, NULL),
(22, 23, 'assets/img/cabop3.jpg', 'Khóm có vị chua ngọt giúp món canh thêm phần hấp dẫn.', 3, 0, NULL),
(23, 24, 'assets/img/cabop4.jpg', 'Canh chua cá bớp vừa ngon vừa bổ.', 1, 0, NULL),
(24, 25, 'assets/img/goiga1.webp', 'Luộc và xé gà thành miếng vừa ăn', 1, 0, NULL),
(25, 26, 'assets/img/goiga2.webp', 'Sơ chế và cắt măng cụt thành lát dày khoảng 0.5cm', 1, 0, NULL),
(26, 27, 'assets/img/goiga3.webp', 'Xốt trộn gỏi chua ngọt', 1, 0, NULL),
(27, 28, 'assets/img/goiga4.webp', 'Trộn đều các nguyên liệu với xốt', 1, 0, NULL),
(28, 29, 'assets/img/goiga5.webp', 'Gỏi gà măng cụt có thể ăn kèm với bánh phồng tôm chiên giòn', 1, 0, NULL),
(29, 30, 'assets/img/botloc1.jpg', 'Thành phần làm nhân bánh', 1, 0, NULL),
(30, 32, 'assets/img/botloc2.webp', 'Tạo hình bánh\r\n', 1, 0, NULL),
(31, 33, 'assets/img/botloc2.png', 'Gói bánh bột lọc', 1, 0, NULL),
(32, 33, 'assets/img/botloc4.png', 'Thành phẩm bánh bột lọc Huế', 1, 0, NULL),
(33, 35, 'assets/img/phobo1.jpg', 'Nguyên liệu chính để nấu phở', 1, 0, NULL),
(34, 36, 'assets/img/phobo1.png', 'Túi gia vị thảo mộc rất quan trọng trong quy trình nấu phở', 1, 0, NULL),
(35, 37, 'assets/img/phobo3.png', 'Chần xương bò qua nước sôi để làm sạch', 1, 0, NULL),
(36, 40, 'assets/img/phobo5.webp', 'Xếp thịt cùng các nguyên liệu vào tô và chan nước dùng', 0, 0, NULL),
(37, 41, 'assets/img/chaca1.webp', 'Sơ chế các nguyên liệu trước khi làm món chả cá lăng', 2, 0, NULL),
(38, 41, 'assets/img/chaca2.webp', 'Chuẩn bị nguyên liệu làm chả cá Lã Vọng kiểu Hà Nội', 3, 0, NULL),
(39, 42, 'assets/img/chaca3.webp', 'Cách ướp chả cá lăng với các loại gia vị để tăng thêm hương thơm và giúp cá đậm vị hơn ', 1, 0, NULL),
(40, 43, 'assets/img/chaca4.webp', 'Nướng cá lăng với lò nướng cho cá chín và tỏa mùi thơm hấp dẫn', 1, 0, NULL),
(41, 44, 'assets/img/chaca5.webp', 'Pha mắm tôm ăn cùng với chả cá Lã Vọng', 0, 0, NULL),
(42, 45, 'assets/img/ch7.jpg', 'Thưởng thức món chả cá Lã Vọng với hành lá, thì là, bún và mắm tôm', 0, 0, NULL),
(43, 46, 'assets/img/banhcuon1.webp', 'Phi hành đến khi vàng thơm', 1, 0, NULL),
(44, 47, 'assets/img/bc2.webp', 'Ướp thịt bằm với gia vị', 0, 0, NULL),
(45, 49, 'assets/img/bc3.webp', 'Bánh sau khi cuốn với nhân', 0, 0, NULL),
(46, 51, 'assets/img/bc4.webp', 'Bánh cuốn nóng là món khoái khẩu của nhiều người', 0, 0, NULL),
(47, 53, 'assets/img/buncha3.png', NULL, 1, 0, NULL),
(48, 54, 'assets/img/buncha4.png', NULL, 0, 0, NULL),
(49, 55, 'assets/img/buncha5.png', NULL, 0, 0, NULL),
(50, 52, 'assets/img/buncha2.png', NULL, 0, 0, NULL),
(51, 56, 'assets/img/buncha6.jpeg', NULL, 0, 0, NULL),
(52, 57, 'assets/img/bunriu2.png', NULL, 2, 0, NULL),
(53, 57, 'assets/img/bunriu3.png', NULL, 4, 0, NULL),
(54, 59, 'assets/img/bunriu4.png', 'Làm riêu cua', 1, 0, NULL),
(55, 61, 'assets/img/bunriu5.png', 'Nước dùng bún riêu hấp dẫn. ', 1, 0, NULL),
(56, 62, 'assets/img/buriu8.jpg', 'Trình bày và thưởng thức món bún riêu cua thơm ngon', 0, 0, NULL),
(57, 63, 'assets/img/xoixeo2.jpg', 'Sơ chế nguyên liệu nấu xôi', 1, 0, NULL),
(58, 64, 'assets/img/xoixeo3.jpg', 'Nấu đậu xanh chín mềm', 2, 0, NULL),
(59, 65, 'assets/img/xoixeo4.jpg', 'Nấu gạo nếp trong nồi cơm điện', 0, 0, NULL),
(60, 66, 'assets/img/xoixeo5.webp', 'Phi thơm hành tím trên chảo dầu nóng ', 0, 0, NULL),
(61, 67, 'assets/img/xoixeo6.jpg', 'Rắc hành phi lên xôi và thưởng thức món ăn nóng hổi', 2, 0, NULL),
(62, 72, 'assets/img/comtam2.jpg', NULL, 1, 0, NULL),
(63, 73, 'assets/img/comtam3.jpg', NULL, 1, 0, NULL),
(64, 75, 'assets/img/comtam5.jpg', NULL, 1, 0, NULL),
(65, 76, 'assets/img/comtam6.jpg', NULL, 0, 0, NULL),
(66, 77, 'assets/img/comtam7.jpg', NULL, 0, 0, NULL),
(67, 78, 'assets/img/comtam8.jpg', NULL, 0, 0, NULL),
(68, 79, 'assets/img/comtam10.webp', NULL, 0, 0, NULL),
(69, 84, 'assets/img/bokho4.webp', 'Bò kho thường ăn chung với bánh mì', 1, 0, NULL),
(70, 82, 'assets/img/bokho3.png', 'Thời gian hầm bò là hơn 1h', 0, 0, NULL),
(71, 69, 'assets/img/bokho2.webp', 'Sơ chế thịt bò sạch và cắt khối', 0, 0, NULL),
(72, 85, 'assets/img/laumam2.jpg', 'Nguyên liệu sống tươi sạch giúp món lẩu mắm Miền Tây thêm đậm đà mùi vị hơn.', 1, 0, NULL),
(73, 87, 'assets/img/laumam3.jpg', 'Có thể dùng dầu điều thay dầu ăn để nồi lẩu mắm có màu sắc bắt mắt hơn.', 2, 0, NULL),
(74, 89, 'assets/img/laumam4.jpg', 'Cà tím là thành phần không thể thiếu của món lẩu mắm. ', 4, 0, NULL),
(75, NULL, '', NULL, 0, 0, NULL),
(76, NULL, 'assets/img/laumam5.jpg', 'Lẩu mắm có vị đậm đà cùng mùi thơm hấp dẫn. ', 2, 0, 36),
(77, 90, 'assets/img/banhcanh1.webp', 'Sơ chế cua sạch, tách lấy gạch', 2, 0, NULL),
(78, 91, 'assets/img/banhcanh2.webp', 'Sơ chế cua sạch, tách lấy gạch', 4, 0, NULL),
(79, 92, 'assets/img/banhcanh3.webp', 'Hầm xương cùng rau củ để lấy nước dùng. ', 6, 0, NULL),
(80, 93, 'assets/img/banhcanh4.webp', 'Bạn có thể tự làm bánh canh dai ngon tại nhà\r\n\r\nXào nguyên liệu', 2, 0, NULL),
(81, 94, 'assets/img/banhcanh5.webp', 'Xào cua và gạch cua.', 2, 0, NULL),
(82, 95, 'assets/img/banhcanh6.webp', 'Nồi bánh canh với nhiều nguyên liệu hấp dẫn.', 2, 0, NULL),
(83, 97, 'assets/img/banhcanh7.webp', 'Cách làm bánh canh cua rất đơn giản nhưng vô cùng thơm ngon. ', 1, 0, NULL),
(84, 98, 'assets/img/hutieu1.png', 'Chần qua thịt nạc lưng, xương ống, gan heo, tim', 2, 0, NULL),
(85, 99, 'assets/img/hutieu2.png', 'Trụng chín tôm, mực', 4, 0, NULL),
(86, 101, 'assets/img/hutieu3.webp', 'Nấu nước dùng cùng mực khô sẽ thêm ngọt thơm', 1, 0, NULL),
(87, 104, 'assets/img/hutieucuoi.webp', NULL, 1, 0, NULL),
(88, 106, 'assets/img/ca1.webp', 'Cắt cá thành lát dày khoảng 2cm để khi kho dễ thấm gia vị', 1, 0, NULL),
(89, 107, 'assets/img/ca2.webp\r\n', 'Ướp cá cùng các loại gia vị trong 30 – 60 phút', 0, 0, NULL),
(90, 108, 'assets/img/ca3.webp', 'Khi nước đường chuyển sang màu vàng nâu thì bạn thêm dầu vào đun cho đến khi chuyển sang màu nâu đậm.', 0, 0, NULL),
(91, 109, 'assets/img/ca4.webp', 'Kho cho đến khi xốt sánh sệt lại, thấm đều vào cá.', 0, 0, NULL),
(93, 110, 'assets/img/ca5.jpg', 'Cá lóc kho tộ ăn cùng cơm trắng rất hấp dẫn', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `section_types`
--

CREATE TABLE `section_types` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `default_title` varchar(100) NOT NULL,
  `heading_level` tinyint(4) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `section_types`
--

INSERT INTO `section_types` (`id`, `code`, `default_title`, `heading_level`) VALUES
(7, 'title_body', 'Cách làm bánh xèo miền trung thơm ngon', 2),
(8, 'ingredients', 'Nguyên liệu cần chuẩn bị', 3),
(9, 'steps', 'Các bước thực hiện chi tiết', 3),
(13, 'tips', 'Mẹo', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tac_gia`
--

CREATE TABLE `tac_gia` (
  `id_tacgia` int(11) NOT NULL,
  `ten_tg` text NOT NULL,
  `mo_ta` text NOT NULL,
  `hinh_anh` varchar(255) NOT NULL,
  `khu_vuc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tac_gia`
--

INSERT INTO `tac_gia` (`id_tacgia`, `ten_tg`, `mo_ta`, `hinh_anh`, `khu_vuc`) VALUES
(1, 'Minh Quân', '\"Mỗi món ăn không chỉ là hương vị mà còn là một câu chuyện văn hóa.\"', 'assets/img/Quan.jpg', 'Chuyên gia ẩm thực miền Bắc'),
(2, 'Thu Trang', '\"Ẩm thực miền Trung đậm đà, khiến ai thưởng thức một lần là nhớ mãi.\"', 'assets/img/Trang.jpg', 'Tín đồ của ẩm thực miền Trung'),
(3, 'Benjuly\r\n\r\n\r\n', '\"Mình tin rằng nấu ăn là cách thể hiện tình yêu thương trọn vẹn nhất.\"', 'assets/img/ben.jpg', 'Người yêu ẩm thực miền Nam');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_verified` tinyint(1) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `otp_expiry` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`, `is_verified`, `otp_code`, `otp_expiry`, `created_at`) VALUES
(1, 'ben', 'joumitthavong@gmail.com', '$2y$10$yKCMkdiHmHJLR6p2je0zqO9U2EgYEOu17qAg4OYg72Sf3Ka/Cbvpu', 1, '', '0000-00-00 00:00:00', '2025-05-02 13:27:00');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id_banner`);

--
-- Chỉ mục cho bảng `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id_cmt`),
  ADD KEY `FK_comments_recipeid` (`recipe_id`);

--
-- Chỉ mục cho bảng `comment_ratings`
--
ALTER TABLE `comment_ratings`
  ADD PRIMARY KEY (`id_comment_rating`),
  ADD KEY `FK_comment_rating` (`comment_id`);

--
-- Chỉ mục cho bảng `id_demuc`
--
ALTER TABLE `id_demuc`
  ADD PRIMARY KEY (`id_de_muc`);

--
-- Chỉ mục cho bảng `mon_an`
--
ALTER TABLE `mon_an`
  ADD PRIMARY KEY (`id_monan`),
  ADD KEY `fk_mon_an_demuc` (`id_de_muc`),
  ADD KEY `fk_mon_an_recipe` (`recipe_id`);

--
-- Chỉ mục cho bảng `mon_an_bac_trung_nam`
--
ALTER TABLE `mon_an_bac_trung_nam`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_recipe_id` (`recipe_id`);

--
-- Chỉ mục cho bảng `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `recipe_ingredients`
--
ALTER TABLE `recipe_ingredients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`);

--
-- Chỉ mục cho bảng `recipe_sections`
--
ALTER TABLE `recipe_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `section_type_id` (`section_type_id`);

--
-- Chỉ mục cho bảng `recipe_section_contents`
--
ALTER TABLE `recipe_section_contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_section` (`section_id`);

--
-- Chỉ mục cho bảng `recipe_steps`
--
ALTER TABLE `recipe_steps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`);

--
-- Chỉ mục cho bảng `recipe_step_images`
--
ALTER TABLE `recipe_step_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `step_id` (`step_id`),
  ADD KEY `fk_recipe_images_section_content` (`section_content_id`);

--
-- Chỉ mục cho bảng `section_types`
--
ALTER TABLE `section_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Chỉ mục cho bảng `tac_gia`
--
ALTER TABLE `tac_gia`
  ADD PRIMARY KEY (`id_tacgia`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `banner`
--
ALTER TABLE `banner`
  MODIFY `id_banner` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `id_cmt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT cho bảng `comment_ratings`
--
ALTER TABLE `comment_ratings`
  MODIFY `id_comment_rating` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT cho bảng `id_demuc`
--
ALTER TABLE `id_demuc`
  MODIFY `id_de_muc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `mon_an`
--
ALTER TABLE `mon_an`
  MODIFY `id_monan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `mon_an_bac_trung_nam`
--
ALTER TABLE `mon_an_bac_trung_nam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `recipe_ingredients`
--
ALTER TABLE `recipe_ingredients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT cho bảng `recipe_sections`
--
ALTER TABLE `recipe_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=176;

--
-- AUTO_INCREMENT cho bảng `recipe_section_contents`
--
ALTER TABLE `recipe_section_contents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT cho bảng `recipe_steps`
--
ALTER TABLE `recipe_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT cho bảng `recipe_step_images`
--
ALTER TABLE `recipe_step_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT cho bảng `section_types`
--
ALTER TABLE `section_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `tac_gia`
--
ALTER TABLE `tac_gia`
  MODIFY `id_tacgia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `FK_comments_recipeid` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`);

--
-- Các ràng buộc cho bảng `comment_ratings`
--
ALTER TABLE `comment_ratings`
  ADD CONSTRAINT `FK_comment_rating` FOREIGN KEY (`comment_id`) REFERENCES `comments` (`id_cmt`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `mon_an`
--
ALTER TABLE `mon_an`
  ADD CONSTRAINT `fk_mon_an_demuc` FOREIGN KEY (`id_de_muc`) REFERENCES `id_demuc` (`id_de_muc`),
  ADD CONSTRAINT `fk_mon_an_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`);

--
-- Các ràng buộc cho bảng `mon_an_bac_trung_nam`
--
ALTER TABLE `mon_an_bac_trung_nam`
  ADD CONSTRAINT `fk_monatr_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `recipe_ingredients`
--
ALTER TABLE `recipe_ingredients`
  ADD CONSTRAINT `recipe_ingredients_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `recipe_sections` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `recipe_sections`
--
ALTER TABLE `recipe_sections`
  ADD CONSTRAINT `recipe_sections_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_sections_ibfk_2` FOREIGN KEY (`section_type_id`) REFERENCES `section_types` (`id`);

--
-- Các ràng buộc cho bảng `recipe_section_contents`
--
ALTER TABLE `recipe_section_contents`
  ADD CONSTRAINT `fk_section` FOREIGN KEY (`section_id`) REFERENCES `recipe_sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_section_contents_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `recipe_sections` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `recipe_steps`
--
ALTER TABLE `recipe_steps`
  ADD CONSTRAINT `recipe_steps_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `recipe_sections` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `recipe_step_images`
--
ALTER TABLE `recipe_step_images`
  ADD CONSTRAINT `fk_recipe_images_section_content` FOREIGN KEY (`section_content_id`) REFERENCES `recipe_section_contents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `recipe_step_images_ibfk_1` FOREIGN KEY (`step_id`) REFERENCES `recipe_steps` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
