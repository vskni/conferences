<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/local.php';

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['port'],
    $config['database']
);

$pdo = new PDO($dsn, $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$roleQuery = $pdo->prepare(
    "SELECT id FROM roles WHERE name = 'admin'"
);
$roleQuery->execute();
$adminRoleId = $roleQuery->fetchColumn();

if (!$adminRoleId) {
    throw new RuntimeException(
        'Роль admin не найдена. Сначала выполните seed.sql.'
    );
}

$login = 'Conf2027';
$passwordHash = password_hash('Demo77', PASSWORD_DEFAULT);

$check = $pdo->prepare(
    'SELECT id FROM users WHERE login = ?'
);
$check->execute([$login]);
$adminId = $check->fetchColumn();

if ($adminId) {
    $update = $pdo->prepare(
        'UPDATE users
         SET password_hash = ?, role_id = ?
         WHERE id = ?'
    );

    $update->execute([
        $passwordHash,
        $adminRoleId,
        $adminId
    ]);

    echo "Администратор {$login} уже существует. Данные обновлены.\n";
} else {
    $insert = $pdo->prepare(
        'INSERT INTO users
         (login, password_hash, full_name, phone, email, role_id)
         VALUES (?, ?, ?, ?, ?, ?)'
    );

    $insert->execute([
        $login,
        $passwordHash,
        'Администратор портала',
        '+70000000000',
        'admin@example.com',
        $adminRoleId
    ]);

    echo "Администратор {$login} успешно создан.\n";
}
