<?php
class Database {
    private ?PDO $conn = null;

    private function boolFromEnv($v): bool {
        if ($v === null) return false;
        $v = strtolower(trim((string)$v));
        return in_array($v, ['1','true','yes','y','si','sí'], true);
    }

    public function getConnection(): ?PDO {
        if ($this->conn instanceof PDO) return $this->conn;

        $envPath = __DIR__ . '/.env';
        if (!file_exists($envPath)) {
            die("No se encontró el archivo .env en: $envPath");
        }

        // OJO: parse_ini_file NO admite comillas dobles escapadas complejas; está bien para este uso
        $env = parse_ini_file($envPath);

        $host     = $env['DB_HOST']   ?? 'localhost\\SQLEXPRESS'; // soporta instancia ej: localhost\SQLEXPRESS
        $port     = $env['DB_PORT']   ?? '';                      // si usas puerto fijo (1433)
        $database = $env['DB_NAME']   ?? '';
        $username = $env['DB_USER']   ?? '';
        $password = $env['DB_PASS']   ?? '';
        $encrypt  = $this->boolFromEnv($env['DB_ENCRYPT']   ?? 'no') ? 'Yes' : 'No';
        $trust    = $this->boolFromEnv($env['DB_TRUST_CERT']?? 'yes') ? 'Yes' : 'No';

        // Si viene puerto, SQLSRV usa coma: Server=HOST,PORT; con instancia ignora el puerto si no está expuesto
        $server = $host;
        if ($port !== '') {
            // Si ya trae instancia (host\instancia), manténlo y agrega coma+puerto
            $server .= ',' . $port;
        }

        $dsn = "sqlsrv:Server=$server;Database=$database;Encrypt=$encrypt;TrustServerCertificate=$trust";

        try {
            $this->conn = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Requiere driver sqlsrv para PDO
                PDO::SQLSRV_ATTR_ENCODING    => PDO::SQLSRV_ENCODING_UTF8,
            ]);
            return $this->conn;
        } catch (PDOException $e) {
            // Muestra host para depurar, pero NO la contraseña
            die("Error de conexión a SQL Server ($server/$database): " . $e->getMessage());
        }
    }
}
