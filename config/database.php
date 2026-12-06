<?php
$envPath = __DIR__ . '/../.env';

if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $val] = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val);

            // Bỏ dấu nháy đơn hoặc nháy kép bao quanh giá trị nếu có
            if (strlen($val) >= 2) {
                $first = $val[0];
                $last = $val[strlen($val) - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $val = substr($val, 1, -1);
                }
            }

            $_ENV[$key] = $val;
            putenv("$key=$val");
        }
    }
}

$host = $_ENV['DB_HOST'] ?? (getenv('DB_HOST') ?: '');
$port = (int)($_ENV['DB_PORT'] ?? (getenv('DB_PORT') ?: 3306));
$user = $_ENV['DB_USERNAME'] ?? ($_ENV['DB_USER'] ?? (getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: '')));
$pass = $_ENV['DB_PASSWORD'] ?? ($_ENV['DB_PASS'] ?? (getenv('DB_PASSWORD') ?: (getenv('DB_PASS') ?: '')));
$db   = $_ENV['DB_NAME'] ?? (getenv('DB_NAME') ?: '');
$ca   = $_ENV['DB_SSL_CA'] ?? (getenv('DB_SSL_CA') ?: '');

if ($host === '' || $user === '' || $db === '') {
    die('Thiếu cấu hình CSDL. Hãy kiểm tra DB_HOST, DB_USERNAME và DB_NAME trong file .env');
}

try {
    $mysqli = mysqli_init();
    if (!$mysqli) {
        die("Không khởi tạo được mysqli");
    }

    // Bật SSL cho Aiven (nếu có file CA cert thì truyền vào, không có thì để null)
    $caPath = ($ca !== '' && file_exists($ca)) ? $ca : null;
    $mysqli->ssl_set(null, null, $caPath, null, null);

    $connected = $mysqli->real_connect(
        $host,
        $user,
        $pass,
        $db,
        $port,
        null,
        MYSQLI_CLIENT_SSL
    );

    if (!$connected) {
        die("Kết nối DB lỗi ({$host}:{$port}): " . $mysqli->connect_error);
    }

    $conn = $mysqli;
    $conn->set_charset("utf8mb4");
    $GLOBALS['conn'] = $conn;
} catch (Throwable $e) {
    die("Không thể kết nối MySQL tại {$host}:{$port} — kiểm tra lại .env và kết nối Aiven. Chi tiết: " . $e->getMessage());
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
    } catch (Throwable $e) {
        // Bỏ qua nếu bảng chưa tồn tại hoặc bị chặn bởi cấu hình DB
    }
}
?>