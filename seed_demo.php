<?php
require_once __DIR__ . '/src/Auth.php';

$db = new Database();
$auth = new Auth();

$email = 'demo@jaspa.co.za';
$password = 'password';

// 1. Create or Get User
$user = $db->fetch("SELECT id FROM users WHERE email = ?", [$email]);
$userId = null;

if (!$user) {
    echo "Creating demo user...\n";
    // Manually insert to include phone
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $db->query(
        "INSERT INTO users (first_name, last_name, email, password_hash, phone) VALUES (?, ?, ?, ?, ?)",
        ['Demo', 'Client', $email, $hash, '0791234567']
    );
    $userId = $db->lastInsertId();
    echo "User created.\n";
} else {
    $userId = $user['id'];
    echo "User exists (ID: $userId).\n";
}

// 2. Clear existing related data to avoid duplicates for seed
$db->query("DELETE FROM services WHERE user_id = ?", [$userId]);
$db->query("DELETE FROM domains WHERE user_id = ?", [$userId]);
$db->query("DELETE FROM invoices WHERE user_id = ?", [$userId]);

// 3. Seed Service: WP Standard @ R 1148, 1 Jan 2026 - 31 Jan 2026
$db->query(
    "INSERT INTO services (user_id, name, price, billing_cycle, status, start_date, next_due_date) VALUES (?, ?, ?, ?, ?, ?, ?)",
    [$userId, 'WordPress Standard Hosting', 1148.00, 'Monthly', 'Active', '2026-01-01', '2026-01-31']
);
echo "Service seeded.\n";

// 4. Seed Domain: mddomai.co.za @ R 99, 1 Jan 2026 - 1 Jan 2027
$db->query(
    "INSERT INTO domains (user_id, domain_name, price, status, registration_date, expiry_date) VALUES (?, ?, ?, ?, ?, ?)",
    [$userId, 'mddomai.co.za', 99.00, 'Active', '2026-01-01', '2027-01-01']
);
echo "Domain seeded.\n";

// 5. Seed Invoice: Unpaid, created for above items (Total 1247)
$invoiceNum = 'INV-2026-001';
$total = 1148.00 + 99.00;
$db->query(
    "INSERT INTO invoices (user_id, invoice_number, amount, status, due_date, created_at) VALUES (?, ?, ?, ?, ?, ?)",
    [$userId, $invoiceNum, $total, 'Unpaid', '2026-01-31', '2026-01-01 10:00:00']
);
echo "Invoice seeded.\n";
