<?php
$conn = new mysqli("localhost", "root", "", "qlphongyte");

if ($conn->connect_error) {
    die("Kết nối DB lỗi: " . $conn->connect_error);
}

// Tự động tạo index nếu chưa có để tối ưu tốc độ import và tìm kiếm
$indexes = [
    ['patients', 'identifier', 'idx_patients_identifier'],
    ['patients', 'patient_name', 'idx_patients_name'],
    ['medicines', 'medicine_name(150), unit(50)', 'idx_medicines_lookup'],
    ['medicine_lots', 'medicine_id, unit_price, manufacture_date, expiry_date', 'idx_lots_lookup'],
    ['appointments', 'appointment_date, appointment_time', 'idx_appointments_lookup'],
    ['medicine_imports', 'file_hash', 'idx_imports_hash']
];

foreach ($indexes as $item) {
    [$table, $columns, $indexName] = $item;
    try {
        $check = $conn->query("SHOW INDEX FROM `$table` WHERE Key_name = '$indexName'");
        if ($check && $check->num_rows === 0) {
            $conn->query("ALTER TABLE `$table` ADD INDEX `$indexName` ($columns)");
        }
    } catch (Exception $e) {
        // Bỏ qua nếu bảng chưa tồn tại hoặc lỗi khác
    }
}
?>