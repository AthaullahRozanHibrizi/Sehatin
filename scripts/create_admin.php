<?php
// Quick script to create admin user
$name = 'Admin Sehatin';
$email = 'admin@sehatin.com';
$password = 'admin123456'; // Ganti ini dengan password yang Anda inginkan
$role = 'admin';

try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;port=3306;dbname=sehatin_db',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        echo "ADMIN_EXISTS: Email sudah terdaftar.\n";
        exit(0);
    }

    // Hash password using bcrypt (simulating Laravel's bcrypt)
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert admin user
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, role, created_at, updated_at)
        VALUES (?, ?, ?, ?, NOW(), NOW())
    ");

    $stmt->execute([$name, $email, $hashedPassword, $role]);

    echo "ADMIN_CREATED_OK\n";
    echo "Email: $email\n";
    echo "Password: $password\n";

} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
