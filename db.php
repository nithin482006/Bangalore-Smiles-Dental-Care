<?php
// ============================================================
//  Bangalore Smiles – SQLite Database Initialiser
// ============================================================
require_once __DIR__ . '/config.php';

function getDB(): PDO {
    $dir = dirname(DB_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $db = new PDO('sqlite:' . DB_PATH);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Appointments table
    $db->exec("
        CREATE TABLE IF NOT EXISTS appointments (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            name        TEXT NOT NULL,
            phone       TEXT NOT NULL,
            email       TEXT,
            service     TEXT,
            date        TEXT NOT NULL,
            time        TEXT NOT NULL,
            message     TEXT,
            status      TEXT DEFAULT 'pending',
            created_at  TEXT DEFAULT (datetime('now','localtime')),
            updated_at  TEXT DEFAULT (datetime('now','localtime'))
        )
    ");

    // Index for date-based queries (performance)
    $db->exec("CREATE INDEX IF NOT EXISTS idx_appt_date ON appointments(date)");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_appt_status ON appointments(status)");

    // Contact messages table
    $db->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            name        TEXT NOT NULL,
            phone       TEXT NOT NULL,
            email       TEXT,
            message     TEXT,
            created_at  TEXT DEFAULT (datetime('now','localtime'))
        )
    ");

    return $db;
}
