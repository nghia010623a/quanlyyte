-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th8 21, 2026 lúc 09:43 AM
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
-- Cơ sở dữ liệu: `qlphongyte`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `status` enum('pending','completed','cancelled','missed') DEFAULT 'pending',
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reminder_24h_sent` tinyint(4) DEFAULT 0,
  `reminder_2h_sent` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `appointment_date`, `appointment_time`, `status`, `note`, `created_at`, `reminder_24h_sent`, `reminder_2h_sent`) VALUES
(17, 2, '2026-05-07', '18:59:00', 'completed', 'Khám lại', '2026-05-07 07:59:57', 0, 0),
(18, 3, '2026-05-21', '17:24:00', 'completed', 'Tái khám\r\n', '2026-05-21 07:24:18', 0, 0),
(19, 1, '2026-06-02', '22:16:00', 'missed', '', '2026-06-02 13:14:15', 0, 0),
(20, 1, '2026-06-08', '13:23:00', 'completed', 'aaaaaaa', '2026-06-08 03:24:00', 0, 0),
(21, 3, '2026-06-10', '23:32:00', 'cancelled', 'aaaaaaaaa', '2026-06-09 14:32:31', 0, 0),
(22, 1, '2026-06-09', '22:33:00', 'completed', '1111111', '2026-06-09 14:33:21', 0, 0),
(23, 1, '2026-06-12', '11:55:00', 'completed', 'đến khám lại', '2026-06-12 02:56:05', 0, 0),
(24, 1, '2026-06-16', '12:52:00', 'missed', 'tái khám lại', '2026-06-16 15:52:29', 0, 0),
(25, 1, '2026-06-18', '10:00:00', 'pending', 'tái khám lại', '2026-06-18 00:40:45', 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `export_details`
--

CREATE TABLE `export_details` (
  `export_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `lot_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `dosage` text DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `export_details`
--

INSERT INTO `export_details` (`export_id`, `medicine_id`, `lot_id`, `quantity`, `dosage`, `unit`) VALUES
(16, 6, 6, 1, 'mỗi bữa 2 viên', 'Hộp'),
(17, 4, 4, 11, '2 viên 1 ngày', 'Viên'),
(18, 2, 12, 10, '2 viên 1 ngày', 'Lọ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `import_details`
--

CREATE TABLE `import_details` (
  `import_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `unit` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `medical_records`
--

CREATE TABLE `medical_records` (
  `record_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `symptoms` text DEFAULT NULL,
  `examination_date` date DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `medical_records`
--

INSERT INTO `medical_records` (`record_id`, `patient_id`, `staff_id`, `diagnosis`, `symptoms`, `examination_date`, `updated_at`) VALUES
(16, 2, 1, 'Ngộ độc thức ăn', 'Nôn', '2026-05-07', '2026-05-07 14:59:31'),
(17, 3, 1, 'sốt', 'Ho, hắt hơi', '2026-05-20', '2026-05-21 14:23:54'),
(18, 3, 1, 'Ruột thừa', 'Nôn', '2026-05-21', '2026-05-21 15:24:01'),
(19, 1, 1, 'Viêm họng', 'Sốt ban', '2026-06-02', '2026-06-02 20:13:35'),
(22, 4, 1, 'sốt nặng', 'nôn khó thở', '2026-06-17', '2026-06-17 21:58:44');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `medical_record_logs`
--

CREATE TABLE `medical_record_logs` (
  `log_id` int(11) NOT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_diagnosis` text DEFAULT NULL,
  `old_symptoms` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `medical_record_logs`
--

INSERT INTO `medical_record_logs` (`log_id`, `record_id`, `old_diagnosis`, `old_symptoms`, `updated_at`, `updated_by`) VALUES
(9, 22, 'sốt', 'nôn khó thở', '2026-06-17 12:19:07', 1),
(10, 22, 'sốt', 'nôn khó thở', '2026-06-17 21:58:44', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `medicines`
--

CREATE TABLE `medicines` (
  `medicine_id` int(11) NOT NULL,
  `medicine_name` varchar(100) DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `conversion_factor` int(11) DEFAULT NULL,
  `min_quantity` int(11) DEFAULT 50
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `medicines`
--

INSERT INTO `medicines` (`medicine_id`, `medicine_name`, `unit`, `conversion_factor`, `min_quantity`) VALUES
(1, 'Thuốc nôn', 'Viên', 1, 50),
(2, 'Amoxicillin', 'Lọ', 1, 50),
(3, 'Vitamin C', 'Hộp', 1, 50),
(4, 'Ibuprofen', 'Viên', 1, 50),
(5, 'Cetirizine', 'Lọ', 1, 50),
(6, 'Metformin', 'Hộp', 1, 100),
(7, 'Omeprazole', 'viên', 1, 50),
(8, 'Azithromycin', 'Hộp', 1, 150),
(9, 'Loratadine', 'Hộp', 1, 50),
(10, 'Calcium D3', 'Hộp', 1, 50),
(11, 'Paracetamol', 'Viên', 1, 50),
(12, 'aaa', 'viên', 1, 50);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `medicine_exports`
--

CREATE TABLE `medicine_exports` (
  `export_id` int(11) NOT NULL,
  `record_id` int(11) DEFAULT NULL,
  `export_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `medicine_exports`
--

INSERT INTO `medicine_exports` (`export_id`, `record_id`, `export_date`) VALUES
(16, 18, '2026-05-30'),
(17, 19, '2026-06-02'),
(18, 16, '2026-06-16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `medicine_imports`
--

CREATE TABLE `medicine_imports` (
  `import_id` int(11) NOT NULL,
  `import_date` date DEFAULT NULL,
  `file_hash` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `medicine_imports`
--

INSERT INTO `medicine_imports` (`import_id`, `import_date`, `file_hash`) VALUES
(1, '2026-05-29', 'e6ed283726ed7a2f72c2b497713cf642'),
(2, '2026-05-29', '28967627c92b2583063007ec8130409d');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `medicine_import_detail`
--

CREATE TABLE `medicine_import_detail` (
  `import_detail_id` int(11) NOT NULL,
  `import_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `manufacture_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `medicine_name` varchar(255) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `medicine_id` int(11) DEFAULT NULL,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `lot_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `medicine_import_detail`
--

INSERT INTO `medicine_import_detail` (`import_detail_id`, `import_id`, `quantity`, `manufacture_date`, `expiry_date`, `medicine_name`, `unit`, `medicine_id`, `unit_price`, `lot_id`) VALUES
(1, 1, 100, '2026-01-01', '2026-01-06', 'Thuốc nôn', 'Viên', 1, 3500.00, 1),
(2, 1, 50, '2026-02-01', '2026-01-12', 'Amoxicillin', 'Lọ', 2, 4000.00, 2),
(3, 1, 200, '2026-03-01', '2026-01-09', 'Vitamin C', 'Hộp', 3, 5000.00, 3),
(4, 1, 80, '2026-10-01', '2026-10-07', 'Ibuprofen', 'Viên', 4, 6000.00, 4),
(5, 1, 60, '2026-10-02', '2026-10-08', 'Cetirizine', 'Lọ', 5, 7000.00, 5),
(6, 1, 120, '2026-05-10', '2026-10-10', 'Metformin', 'Hộp', 6, 4500.00, 6),
(7, 1, 90, '2026-05-03', '2026-05-09', 'Omeprazole', 'viên', 7, 3500.00, 7),
(8, 1, 40, '2026-09-11', '2026-11-11', 'Azithromycin', 'Hộp', 8, 10000.00, 8),
(9, 1, 70, '2026-01-04', '2026-01-10', 'Loratadine', 'Hộp', 9, 15000.00, 9),
(10, 1, 150, '2026-09-05', '2026-11-12', 'Calcium D3', 'Hộp', 10, 16000.00, 10),
(11, 2, 100, '2026-01-01', '2027-09-06', 'Paracetamol', 'Viên', 11, 4000.00, 11),
(12, 2, 50, '2026-02-01', '2027-05-01', 'Amoxicillin', 'lọ', 2, 4000.00, 12),
(13, 2, 200, '2026-03-01', '2026-01-09', 'Vitamin C', 'hộp', 3, 5000.00, 3),
(14, 2, 80, '2026-10-01', '2026-10-07', 'Ibuprofen', 'Viên', 4, 6000.00, 4),
(15, 2, 60, '2026-10-02', '2026-10-08', 'Cetirizine', 'lọ', 5, 7000.00, 5),
(16, 2, 120, '2026-05-10', '2026-10-10', 'Metformin', 'hộp', 6, 4500.00, 6),
(17, 2, 90, '2026-05-03', '2026-05-09', 'Omeprazole', 'viên', 7, 3500.00, 7),
(18, 2, 40, '2026-09-11', '2026-11-11', 'Azithromycin', 'hộp', 8, 10000.00, 8),
(19, 2, 70, '2026-01-04', '2026-01-10', 'Loratadine', 'hộp', 9, 15000.00, 9),
(20, 2, 150, '2026-09-05', '2026-11-12', 'Calcium D3', 'hộp', 10, 16000.00, 10),
(21, 2, 100, '2026-09-06', '2026-11-13', 'aaa', 'viên', 12, 5000.00, 13);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `medicine_lots`
--

CREATE TABLE `medicine_lots` (
  `lot_id` int(11) NOT NULL,
  `lot_code` varchar(100) DEFAULT NULL,
  `medicine_id` int(11) NOT NULL,
  `manufacture_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `medicine_lots`
--

INSERT INTO `medicine_lots` (`lot_id`, `lot_code`, `medicine_id`, `manufacture_date`, `expiry_date`, `unit_price`, `quantity`, `created_at`) VALUES
(1, 'LOT-1780065728820', 1, '2026-01-01', '2026-01-06', 3500.00, 100, '2026-05-29 14:42:08'),
(2, 'LOT-1780065728631', 2, '2026-02-01', '2026-01-12', 4000.00, 49, '2026-05-29 14:42:08'),
(3, 'LOT-1780065728139', 3, '2026-03-01', '2026-01-09', 5000.00, 393, '2026-05-29 14:42:08'),
(4, 'LOT-1780065728684', 4, '2026-10-01', '2026-10-07', 6000.00, 149, '2026-05-29 14:42:08'),
(5, 'LOT-1780065728144', 5, '2026-10-02', '2026-10-08', 7000.00, 120, '2026-05-29 14:42:08'),
(6, 'LOT-1780065728721', 6, '2026-05-10', '2026-10-10', 4500.00, 239, '2026-05-29 14:42:08'),
(7, 'LOT-1780065728568', 7, '2026-05-03', '2026-05-09', 3500.00, 180, '2026-05-29 14:42:08'),
(8, 'LOT-1780065728463', 8, '2026-09-11', '2026-11-11', 10000.00, 80, '2026-05-29 14:42:08'),
(9, 'LOT-1780065728911', 9, '2026-01-04', '2026-01-10', 15000.00, 140, '2026-05-29 14:42:08'),
(10, 'LOT-1780065728220', 10, '2026-09-05', '2026-11-12', 16000.00, 300, '2026-05-29 14:42:08'),
(11, 'LOT-1780065850817', 11, '2026-01-01', '2027-09-06', 4000.00, 100, '2026-05-29 14:44:10'),
(12, 'LOT-1780065850731', 2, '2026-02-01', '2027-05-01', 4000.00, 40, '2026-05-29 14:44:10'),
(13, 'LOT-1780065850602', 12, '2026-09-06', '2026-11-13', 5000.00, 100, '2026-05-29 14:44:10');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `identifier` varchar(50) DEFAULT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `patient_type` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `blood_type` varchar(5) DEFAULT NULL,
  `faculty` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `cccd` varchar(20) DEFAULT NULL,
  `gmail` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `patients`
--

INSERT INTO `patients` (`patient_id`, `identifier`, `patient_name`, `date_of_birth`, `patient_type`, `address`, `blood_type`, `faculty`, `department`, `notes`, `status`, `cccd`, `gmail`) VALUES
(1, 'CB001', 'Nguyễn Văn Bình', '1980-02-15', 'Giảng viên', 'Hà Nội', 'A+', 'Công nghệ thông tin', NULL, 'Tăng huyết áp', 'active', '038205925471', 'lephuongthao14072005@gmail.com\r\n'),
(2, 'CB002', 'Trần Thị Hoa', '1982-07-10', 'Cán bộ', 'Hưng Yên', 'O+', 'NULL', NULL, 'Tiểu đường type 2', 'active', '038205925471', 'hoa@gmail.com'),
(3, 'CB003', 'Lê Văn Cường', '1981-05-22', 'Giảng viên', 'Ninh Bình', 'B+', 'Ngân hàng', NULL, 'Không bệnh nền', 'active', '038205925471', 'hoa@gmail.com'),
(4, 'CB004', 'Phạm Thị Đào', '1983-09-18', 'Cán bộ', 'Hà Nội', 'AB+', 'NULL', NULL, 'Tiền sử tim mạch', 'active', '038205925471', 'hoa@gmail.com'),
(5, 'CB005', 'Đỗ Văn Hùng', '1980-11-30', 'Cán bộ', 'Thanh Hóa', 'O+', 'Công nghệ thông tin', NULL, 'Thiếu máu nhẹ', 'active', '038205925471', 'hoa@gmail.com'),
(6, 'CB006', 'Vũ Thị Mai', '1982-04-25', 'Giảng viên', 'Hà Nội', 'A+', 'Tài chính', NULL, 'Dị ứng thuốc', 'active', '038205925471', 'hoa@gmail.com'),
(7, 'CB007', 'Hoàng Văn Đức', '1981-08-14', 'Cán bộ', 'Hà Nội', 'B+', 'NULL', NULL, 'Tiền sử đau đầu', 'active', '038205925471', 'hoa@gmail.com'),
(8, 'CB008', 'Bùi Thị Yến', '1983-03-09', 'Cán bộ', 'Hà Nội', 'AB+', 'NULL', NULL, 'Không bệnh nền', 'active', '038205925471', 'hoa@gmail.com'),
(9, 'CB009', 'Đặng Văn Long', '1980-06-20', 'Giảng viên', 'Bắc Ninh', 'O+', 'Công nghệ thông tin', NULL, 'Tiền sử cao huyết áp', 'active', '038205925471', 'hoa@gmail.com'),
(10, 'CB010', 'Phan Văn Phúc', '1982-12-11', 'Cán bộ', 'Hà Nội', 'A+', 'Luật', NULL, 'Tiểu đường', 'active', '038205925471', 'hoa@gmail.com'),
(11, 'SV001', 'Nguyễn Văn An', '2001-05-12', 'Sinh viên', 'Hưng Yên', 'A+', 'Công nghệ thông tin', NULL, 'Không có bệnh nền', 'active', '038205925471', 'hoa@gmail.com'),
(12, 'SV002', 'Trần Thị Bích', '2002-03-15', 'Sinh viên', 'Huế', 'O+', 'Ngân hàng', NULL, 'Không bệnh nền', 'active', '038205925471', 'hoa@gmail.com'),
(13, 'SV003', 'Lê Hoàng Nam', '2000-07-21', 'Sinh viên', 'Hà Nội', 'B+', 'Luật', NULL, 'Tiền sử hen suyễn', 'active', '038205925471', 'hoa@gmail.com'),
(14, 'SV004', 'Phạm Thu Trang', '2003-01-09', 'Sinh viên', 'Hà Nội', 'AB+', 'Ngôn ngữ Anh', NULL, 'Sức khỏe tốt', 'active', '038205925471', 'hoa@gmail.com'),
(15, 'SV005', 'Đỗ Minh Quân', '2001-11-30', 'Sinh viên', 'Ninh Bình', 'O+', 'Công nghệ thông tin', NULL, 'Không bệnh nền', 'active', '038205925471', 'hoa@gmail.com'),
(16, 'SV006', 'Vũ Thị Lan', '2002-06-18', 'Sinh viên', 'Thanh Hóa', 'A+', 'Tài chính', NULL, 'Không bệnh nền', 'active', '038205925471', 'hoa@gmail.com'),
(17, 'SV007', 'Hoàng Anh Tuấn', '2000-09-05', 'Sinh viên', 'Hà Nội', 'B+', 'Hệ thống thông tin', NULL, 'Tiền sử viêm mũi', 'active', '038205925471', 'hoa@gmail.com'),
(18, 'SV008', 'Bùi Ngọc Mai', '2003-04-22', 'Sinh viên', 'Hà Nội', 'AB+', 'Luật', NULL, 'Sức khỏe tốt', 'active', '038205925471', 'hoa@gmail.com'),
(19, 'SV009', 'Đặng Quang Huy', '2001-08-14', 'Sinh viên', 'Nghệ An', 'O+', 'Công nghệ thông tin', NULL, 'Không dị ứng', 'active', '038205925471', 'hoa@gmail.com'),
(20, 'SV010', 'Phan Thị Hoa', '2002-12-01', 'Sinh viên', 'Hà Nội', 'A+', 'Ngân hàng', NULL, 'Thiếu máu nhẹ', 'active', '038205925471', 'hoa@gmail.com'),
(21, 'SV011', 'Nguyễn Văn B', '2003-07-12', 'Sinh viên', 'Đống Đa, Hà Nội', 'A+', 'CNTT', '', 'Ko', 'active', '012345678', 'b@gmail.com'),
(22, 'SV012', 'Trần Văn Chiến', '2005-07-15', 'Sinh viên', 'Hà Nội', 'A+', 'Ngân hàng', '', 'ko', 'active', '012345678', 'chien@gmail.com'),
(23, 'SV013', 'Lê Anh Thư', '2004-06-14', 'Sinh viên', 'Hà Nội', 'O-', 'Ngôn Ngữ Anh', '', 'Ko', 'active', '038305010000', 'thu@gmail.com'),
(24, 'SV014', 'Lê Công Hoàng Phúc', '2003-10-10', 'Sinh viên', 'Hà Nội', 'A+', 'CNTT', '', 'Ko', 'active', '038305010001', 'phuc@gmail.com'),
(25, 'SV015', 'Lê Phương Thảo', '2005-07-14', 'Sinh viên', 'Hà Nội', 'B+', 'CNTT', '', 'Ko', 'active', '038305010000', 'thao@gmail.com');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `patient_import_logs`
--

CREATE TABLE `patient_import_logs` (
  `id` int(11) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `imported_at` datetime DEFAULT current_timestamp(),
  `imported_by` varchar(100) DEFAULT NULL,
  `total_rows` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `patient_import_logs`
--

INSERT INTO `patient_import_logs` (`id`, `file_name`, `imported_at`, `imported_by`, `total_rows`) VALUES
(1, 'sinhvien.csv', '2026-06-02 00:43:52', 'Nguyễn Thanh Hồng', 10),
(2, 'canbo.csv', '2026-06-02 00:44:11', 'Nguyễn Thanh Hồng', 10);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_name`, `email`, `phone`, `position`) VALUES
(1, 'Nguyen Van A', 'a@gmail.com', '0123456789', 'Bac si'),
(2, 'Tran Thi B', 'b@gmail.com', '0987654321', 'Y ta'),
(3, 'Le Van C', 'c@gmail.com', '0111222333', 'Dieu duong'),
(4, 'Nguyễn Thanh Hồng', 'admin@gmail.com', '012345678', 'Trưởng phòng'),
(9, 'Lê Quỳnh Anh', 'lequynhanh@gmal.com', '0948306264', 'Y tá'),
(10, 'Lê Phương Thảo', 'thao@gmail.com', '0901234567', 'Bác sĩ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `staff_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `staff_id`) VALUES
(1, 'nguyenthanhhong', '123456', 'admin', 4),
(2, 'nguyenvana', '123456', 'nhan_vien', 1),
(3, 'tranthib', '123456', 'nhan_vien', 2),
(4, 'levanc', '123456', 'nhan_vien', 3),
(5, 'nguyenthanhhong', '123456', 'admin', 4),
(10, 'lequynhanh', '1234567', 'nhan_vien', 9),
(11, 'lephuongthao', '123456', 'nhan_vien', 10);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `idx_appointments_lookup` (`appointment_date`,`appointment_time`);

--
-- Chỉ mục cho bảng `export_details`
--
ALTER TABLE `export_details`
  ADD PRIMARY KEY (`export_id`,`medicine_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Chỉ mục cho bảng `import_details`
--
ALTER TABLE `import_details`
  ADD PRIMARY KEY (`import_id`,`medicine_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Chỉ mục cho bảng `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Chỉ mục cho bảng `medical_record_logs`
--
ALTER TABLE `medical_record_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `fk_log_record` (`record_id`);

--
-- Chỉ mục cho bảng `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Chỉ mục cho bảng `medicine_exports`
--
ALTER TABLE `medicine_exports`
  ADD PRIMARY KEY (`export_id`),
  ADD UNIQUE KEY `unique_record` (`record_id`),
  ADD KEY `record_id` (`record_id`);

--
-- Chỉ mục cho bảng `medicine_imports`
--
ALTER TABLE `medicine_imports`
  ADD PRIMARY KEY (`import_id`),
  ADD UNIQUE KEY `file_hash` (`file_hash`),
  ADD KEY `idx_imports_hash` (`file_hash`);

--
-- Chỉ mục cho bảng `medicine_import_detail`
--
ALTER TABLE `medicine_import_detail`
  ADD PRIMARY KEY (`import_detail_id`),
  ADD KEY `import_id` (`import_id`),
  ADD KEY `idx_lot_id` (`lot_id`);

--
-- Chỉ mục cho bảng `medicine_lots`
--
ALTER TABLE `medicine_lots`
  ADD PRIMARY KEY (`lot_id`),
  ADD UNIQUE KEY `lot_code` (`lot_code`),
  ADD KEY `idx_lot_medicine` (`medicine_id`),
  ADD KEY `idx_lots_lookup` (`medicine_id`,`unit_price`,`manufacture_date`,`expiry_date`);

--
-- Chỉ mục cho bảng `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `unique_identifier` (`identifier`),
  ADD KEY `idx_patients_identifier` (`identifier`),
  ADD KEY `idx_patients_name` (`patient_name`);

--
-- Chỉ mục cho bảng `patient_import_logs`
--
ALTER TABLE `patient_import_logs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `FK_Users_Staff` (`staff_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `medical_record_logs`
--
ALTER TABLE `medical_record_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `medicines`
--
ALTER TABLE `medicines`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `medicine_exports`
--
ALTER TABLE `medicine_exports`
  MODIFY `export_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `medicine_imports`
--
ALTER TABLE `medicine_imports`
  MODIFY `import_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `medicine_import_detail`
--
ALTER TABLE `medicine_import_detail`
  MODIFY `import_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `medicine_lots`
--
ALTER TABLE `medicine_lots`
  MODIFY `lot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `patient_import_logs`
--
ALTER TABLE `patient_import_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`);

--
-- Các ràng buộc cho bảng `export_details`
--
ALTER TABLE `export_details`
  ADD CONSTRAINT `export_details_ibfk_1` FOREIGN KEY (`export_id`) REFERENCES `medicine_exports` (`export_id`),
  ADD CONSTRAINT `export_details_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`medicine_id`);

--
-- Các ràng buộc cho bảng `import_details`
--
ALTER TABLE `import_details`
  ADD CONSTRAINT `import_details_ibfk_1` FOREIGN KEY (`import_id`) REFERENCES `medicine_imports` (`import_id`),
  ADD CONSTRAINT `import_details_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`medicine_id`);

--
-- Các ràng buộc cho bảng `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`);

--
-- Các ràng buộc cho bảng `medical_record_logs`
--
ALTER TABLE `medical_record_logs`
  ADD CONSTRAINT `fk_log_record` FOREIGN KEY (`record_id`) REFERENCES `medical_records` (`record_id`);

--
-- Các ràng buộc cho bảng `medicine_exports`
--
ALTER TABLE `medicine_exports`
  ADD CONSTRAINT `medicine_exports_ibfk_1` FOREIGN KEY (`record_id`) REFERENCES `medical_records` (`record_id`);

--
-- Các ràng buộc cho bảng `medicine_import_detail`
--
ALTER TABLE `medicine_import_detail`
  ADD CONSTRAINT `fk_mid_import` FOREIGN KEY (`import_id`) REFERENCES `medicine_imports` (`import_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `FK_Users_Staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
