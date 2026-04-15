-- Face Scanner schema (SQLite)
-- Database file: car_plate_system.db (see config.php)

PRAGMA foreign_keys = ON;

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
);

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
);

CREATE INDEX IF NOT EXISTS idx_face_data_face_id ON face_data(face_id);
CREATE INDEX IF NOT EXISTS idx_face_data_plate ON face_data(plate_number);
CREATE INDEX IF NOT EXISTS idx_face_data_owner ON face_data(owner_name);
CREATE INDEX IF NOT EXISTS idx_face_data_created ON face_data(created_at);

-- Optional sample data (requires matching vehicle row first)
-- INSERT INTO vehicles (plate_number, owner_name, phone_number, role, class_name, other_details)
-- VALUES ('ABC1234', 'John Doe', '0123456789', 'student', 'Programming', '');
-- INSERT INTO face_data (face_id, plate_number, owner_name, phone_number, role, class_name, other_details, face_encoding)
-- VALUES ('face_sample_001', 'ABC1234', 'John Doe', '0123456789', 'student', 'Programming', '', '[]');

-- Overview-style query (replaces MySQL VIEW example)
-- SELECT fd.face_id, fd.plate_number, fd.owner_name, fd.phone_number, fd.role, fd.class_name, fd.created_at, fd.updated_at,
--        CASE WHEN fd.face_encoding = '[]' THEN 'Not Registered' ELSE 'Registered' END AS face_status,
--        LENGTH(fd.face_image) AS image_size_bytes
-- FROM face_data fd ORDER BY fd.created_at DESC;

