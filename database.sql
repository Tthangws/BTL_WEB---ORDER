SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS web_order CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web_order;

DROP TABLE IF EXISTS chi_tiet_don_hang;
DROP TABLE IF EXISTS don_hang;
DROP TABLE IF EXISTS dong_von;
DROP TABLE IF EXISTS san_pham;
DROP TABLE IF EXISTS danh_muc;
DROP TABLE IF EXISTS nguoi_dung;
DROP TABLE IF EXISTS quan;
DROP TABLE IF EXISTS cau_hinh;

-- 1. Bảng Cấu hình giao diện & vốn của trang web (Do 1 Admin cầm quyền tùy chỉnh)
CREATE TABLE cau_hinh (
    id INT PRIMARY KEY,
    ten_quan VARCHAR(100) NOT NULL,
    loai_hinh VARCHAR(50) NOT NULL,
    mo_ta VARCHAR(255) DEFAULT 'Mở cửa 07:00 - 22:00 mỗi ngày',
    dia_chi_lien_he VARCHAR(255) DEFAULT '123 Đường Phố Mới - Hotline: 0912.345.678',
    logo VARCHAR(255) DEFAULT '',
    banner VARCHAR(255) DEFAULT '',
    mau_nen VARCHAR(20) DEFAULT '#fdf6ec',
    mau_chu_dao VARCHAR(20) DEFAULT '#5a3825',
    von_ban_dau INT DEFAULT 0
);

-- 2. Bảng Người dùng (Tài khoản Admin duy nhất cầm quyền)
CREATE TABLE nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap VARCHAR(30) NOT NULL,
    mat_khau VARCHAR(30) NOT NULL,
    ho_ten VARCHAR(100) NOT NULL
);

-- 3. Bảng Danh mục món (Admin tự thêm nhóm Nước uống hoặc Đồ ăn tùy quán)
CREATE TABLE danh_muc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL
);

-- 4. Bảng Sản phẩm / Món (Có giá vốn & giá bán để tính doanh thu, lợi nhuận)
CREATE TABLE san_pham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    danh_muc_id INT NOT NULL,
    ten_sp VARCHAR(120) NOT NULL,
    gia_von INT NOT NULL DEFAULT 0,
    gia_ban INT NOT NULL,
    hinh_anh VARCHAR(255) DEFAULT '',
    trang_thai INT DEFAULT 1
);

-- 5. Bảng Đơn hàng khách order từ trang index.php
CREATE TABLE don_hang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    sdt VARCHAR(15) NOT NULL,
    ban_dia_chi VARCHAR(100) NOT NULL,
    ghi_chu VARCHAR(255) DEFAULT '',
    tong_gia_von INT NOT NULL DEFAULT 0,
    tong_tien INT NOT NULL DEFAULT 0,
    trang_thai VARCHAR(30) DEFAULT 'Chờ xác nhận',
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 6. Bảng Chi tiết đơn hàng (Lưu nhiều món khác nhau trong 1 lần đặt)
CREATE TABLE chi_tiet_don_hang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    don_hang_id INT NOT NULL,
    san_pham_id INT NOT NULL,
    ten_sp VARCHAR(120) NOT NULL,
    so_luong INT NOT NULL,
    gia_von INT NOT NULL,
    gia_ban INT NOT NULL,
    thanh_tien INT NOT NULL
);

-- 7. Bảng Dòng vốn (Quản lý thu bổ sung vốn & chi nhập nguyên liệu, vận hành)
CREATE TABLE dong_von (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loai_giao_dich VARCHAR(30) NOT NULL,
    so_tien INT NOT NULL,
    noi_dung VARCHAR(255) NOT NULL,
    ngay_giao_dich DATE NOT NULL
);

-- ================= DỮ LIỆU MẶC ĐỊNH BAN ĐẦU =================

INSERT INTO cau_hinh (id, ten_quan, loai_hinh, mo_ta, dia_chi_lien_he, logo, banner, mau_nen, mau_chu_dao, von_ban_dau) VALUES
(1, 'Góc Nhỏ - Ẩm Thực & Đồ Uống', 'Quán Cafe & Quán Ăn', 'Thực đơn đa dạng - Mở cửa 07:00 - 22:30 mỗi ngày', 'Số 18 Phố Viên, Hà Nội | SĐT: 0912.345.678', '../anh/logo.svg', '../anh/hd1.jpg', '#fdf6ec', '#5a3825', 25000000);

-- 1 Tài khoản Admin duy nhất cầm quyền toàn bộ hệ thống
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten) VALUES
('admin', '123456', 'Quản Trị Viên');

-- Danh mục mẫu (Admin vào trang quản trị có thể xóa/sửa thành chuyên đồ uống hoặc chuyên đồ ăn tùy quán)
INSERT INTO danh_muc (id, ten_danh_muc) VALUES
(1, 'Cà phê & Đồ uống'),
(2, 'Trà trái cây'),
(3, 'Đồ ăn & Điểm tâm');

-- Sản phẩm mẫu
INSERT INTO san_pham (danh_muc_id, ten_sp, gia_von, gia_ban, hinh_anh, trang_thai) VALUES
(1, 'Cà phê đen đá', 7000, 20000, '', 1),
(1, 'Cà phê sữa đá', 9000, 25000, '', 1),
(1, 'Bạc xỉu cốt dừa', 12000, 32000, '', 1),
(2, 'Trà đào cam sả', 13000, 35000, '', 1),
(3, 'Bánh mì chảo đặc biệt', 18000, 40000, '', 1),
(3, 'Mì Ý sốt bò bằm', 22000, 45000, '', 1);

-- Dòng vốn mẫu
INSERT INTO dong_von (loai_giao_dich, so_tien, noi_dung, ngay_giao_dich) VALUES
('Chi', 3200000, 'Nhập nguyên liệu pha chế và thực phẩm đầu tháng', '2026-12-01'),
('Thu', 5000000, 'Bổ sung thêm vốn lưu động cho quán', '2026-12-05');

-- Đơn hàng mẫu đã hoàn thành
INSERT INTO don_hang (id, ho_ten, sdt, ban_dia_chi, ghi_chu, tong_gia_von, tong_tien, trang_thai, ngay_tao) VALUES
(1, 'Nguyễn Thành Công', '0912345678', 'Bàn 02', 'Cà phê ít đá', 40000, 100000, 'Đã hoàn thành', '2026-12-15 09:30:00');

INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, ten_sp, so_luong, gia_von, gia_ban, thanh_tien) VALUES
(1, 2, 'Cà phê sữa đá', 1, 9000, 25000, 25000),
(1, 4, 'Trà đào cam sả', 1, 13000, 35000, 35000),
(1, 5, 'Bánh mì chảo đặc biệt', 1, 18000, 40000, 40000);
