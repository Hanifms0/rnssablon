<?php
// Simple DB test script — adjust credentials if needed
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'rns_tracking';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    echo "DB connect error: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
    exit;
}

echo "Connected to database '$db'.<br>";

// Check tables
$tables = ['pesanan', 'produksi'];
foreach ($tables as $t) {
    $res = $mysqli->query("SHOW TABLES LIKE '" . $mysqli->real_escape_string($t) . "'");
    echo "Table $t: " . ($res && $res->num_rows ? 'exists' : 'missing') . "<br>";
}

// Show sample record id=2
$id = 2;
$stmt = $mysqli->prepare("SELECT pesanan.*, produksi.status_produksi FROM pesanan LEFT JOIN produksi ON produksi.id_pesanan=pesanan.id_pesanan WHERE pesanan.id_pesanan = ?");
if ($stmt) {
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        echo "<h3>Record for id_pesanan=$id</h3>";
        echo '<pre>' . htmlspecialchars(print_r($row, true)) . '</pre>';
    } else {
        echo "No record with id_pesanan=$id\n";
    }
    $stmt->close();
} else {
    echo "Query prepare failed: " . $mysqli->error;
}

$mysqli->close();
