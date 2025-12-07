<?php

declare(strict_types=1);

/** TuDongTai: PSR-4 autoloader cho không gian tên UngDung. */

spl_autoload_register(static function (string $class): void {
    // Tiền tố không gian tên ứng dụng
    $prefix = 'UngDung\\';
    // Thư mục gốc chứa các lớp
    $baseDir = __DIR__ . '/../';

    // Kiểm tra xem tên lớp có bắt đầu bằng UngDung\ hay không
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    // Loại bỏ tiền tố "UngDung\" từ tên lớp
    $relativeClass = substr($class, strlen($prefix));
    // Tạo đường dẫn tệp bằng cách thay thế \ bằng DIRECTORY_SEPARATOR
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    // Nếu tệp tồn tại, require nó
    if (file_exists($file)) {
        require_once $file;
    }
});
?>