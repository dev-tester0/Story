<?php
// db.php

$db_file = __DIR__ . '/pharmacy.sqlite';
$needs_seeding = !file_exists($db_file);

try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS medicines (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        item_id TEXT UNIQUE NOT NULL,
        name TEXT NOT NULL,
        category TEXT NOT NULL,
        stockLevel INTEGER NOT NULL DEFAULT 0,
        price REAL NOT NULL DEFAULT 0.0,
        status TEXT NOT NULL,
        expirationDate TEXT NOT NULL
    )");

    if ($needs_seeding) {
        $initial_data = [
            ["MED-001", "Amoxicillin 500mg", "Antibiotics", 450, 12.99, "In Stock", "2025-10-15"],
            ["MED-002", "Ibuprofen 400mg", "Pain Relief", 45, 8.50, "Low Stock", "2026-02-20"],
            ["MED-003", "Lisinopril 10mg", "Cardiovascular", 0, 15.75, "Out of Stock", "2024-11-30"],
            ["MED-004", "Metformin 500mg", "Diabetes", 320, 9.25, "In Stock", "2025-08-10"],
            ["MED-005", "Omeprazole 20mg", "Gastrointestinal", 25, 14.00, "Low Stock", "2025-05-05"],
            ["MED-006", "Amlodipine 5mg", "Cardiovascular", 150, 11.50, "In Stock", "2026-01-12"],
            ["MED-007", "Sertraline 50mg", "Antidepressants", 85, 18.20, "In Stock", "2025-09-22"]
        ];

        $stmt = $pdo->prepare("INSERT INTO medicines (item_id, name, category, stockLevel, price, status, expirationDate) VALUES (?, ?, ?, ?, ?, ?, ?)");

        foreach ($initial_data as $row) {
            $stmt->execute($row);
        }
    }
} catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}

// Helper function to determine status dynamically based on stock level
function calculateStatus($stockLevel) {
    if ($stockLevel <= 0) return "Out of Stock";
    if ($stockLevel <= 50) return "Low Stock";
    return "In Stock";
}
?>