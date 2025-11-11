<?php
require_once __DIR__ . '/../models/Ciudad.php';

class GeoController {
    public function ciudades() {
        header('Content-Type: application/json; charset=utf-8');
        $estadoId = (int)($_GET['estado_id'] ?? 0);
        if ($estadoId <= 0) { echo json_encode([]); return; }
        $M = new Ciudad();
        echo json_encode($M->porEstado($estadoId), JSON_UNESCAPED_UNICODE);
    }
}
