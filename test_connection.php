<?php
require_once __DIR__ . '/config/database.php';

$db = new Database();
$conn = $db->getConnection();

if ($conn) {
    echo "✅ Conectado correctamente a SQL Server";
} else {
    echo "❌ Error al conectar";
}
