-- Tạo bảng lưu tin nhắn liên hệ từ khách hàng
CREATE TABLE IF NOT EXISTS `lien_he` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) DEFAULT NULL,
  `chu_de` varchar(200) NOT NULL,
  `noi_dung` text NOT NULL,
  `ngay_gui` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trang_thai` enum('chua_doc','da_doc','da_tra_loi') DEFAULT 'chua_doc',
  `ghi_chu_admin` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
