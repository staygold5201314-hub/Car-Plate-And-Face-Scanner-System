<?php
// SQLite database (single file next to this config)
define('DB_PATH', __DIR__ . DIRECTORY_SEPARATOR . 'car_plate_system.db');
// OCR.Space API key (kept server-side; do not expose in client JS)
define('OCRSPACE_API_KEY', 'K84058332488957');

function ensure_schema(PDO $pdo): void {
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vehicles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            plate_number TEXT NOT NULL UNIQUE,
            owner_name TEXT NOT NULL,
            phone_number TEXT,
            role TEXT NOT NULL,
            class_name TEXT,
            other_details TEXT,
            created_at TEXT DEFAULT (datetime('now')),
            updated_at TEXT DEFAULT (datetime('now'))
        )
    ");
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_vehicles_created_at ON vehicles(created_at DESC)');
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS face_data (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            face_id TEXT NOT NULL UNIQUE,
            plate_number TEXT NOT NULL,
            owner_name TEXT NOT NULL,
            phone_number TEXT,
            role TEXT DEFAULT 'STUDENT',
            class_name TEXT,
            other_details TEXT,
            face_encoding TEXT NOT NULL,
            face_image BLOB,
            created_at TEXT DEFAULT (datetime('now')),
            updated_at TEXT DEFAULT (datetime('now')),
            FOREIGN KEY (plate_number) REFERENCES vehicles(plate_number) ON DELETE CASCADE ON UPDATE CASCADE
        )
    ");
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_face_data_face_id ON face_data(face_id)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_face_data_plate ON face_data(plate_number)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_face_data_owner ON face_data(owner_name)');
}

function get_pdo(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $dsn = 'sqlite:' . DB_PATH;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        $pdo = new PDO($dsn, null, null, $options);
        ensure_schema($pdo);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Database connection failed', 'details' => $e->getMessage()]);
        exit;
    }
}

