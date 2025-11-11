<?php
require_once __DIR__ . '/../models/Asignatura.php';

class AsignaturaController {

    private function url(string $controller, string $action, array $params = []): string {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $q = http_build_query(array_merge(['controller'=>$controller,'action'=>$action], $params));
        return $base . '/index.php?' . $q;
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $q = $_GET['q'] ?? '';
        $M = new Asignatura();
        $asignaturas = $M->listar($q);

        include __DIR__ . '/../views/home/asignaturas.php';
    }

    public function store() {
        $nombre = trim($_POST['nombre_materia'] ?? '');
    
        try {
            $id = (new Asignatura())->crear($nombre);
            header('Location: '.$this->url('asignatura','index',['ok'=>'Asignatura creada']));
        } catch (InvalidArgumentException $e) {
            header('Location: '.$this->url('home','asignaturas',['error'=>'Nombre requerido']));
        } catch (RuntimeException $e) {
            // Código DUPLICADO
            header('Location: '.$this->url('home','asignaturas',['error'=>'Ya existe una asignatura con ese nombre']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','asignaturas',['error'=>'No se pudo crear (revisa el log)']));
        }
    }
    

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $M = new Asignatura();
        $asignatura = $M->find($id);
        if (!$asignatura) {
            header('Location: '.$this->url('asignatura','index',['error'=>'No encontrada']));
            return;
        }
        include __DIR__ . '/../views/home/asignaturas_edit.php';
    }

    public function update() {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre_materia'] ?? '');
    
        if ($id <= 0 || $nombre === '') {
            header('Location: '.$this->url('asignatura','index',['error'=>'Datos inválidos']));
            return;
        }
    
        try {
            (new Asignatura())->actualizar($id, $nombre);
            header('Location: '.$this->url('asignatura','index',['ok'=>'Asignatura actualizada']));
        } catch (RuntimeException $e) { // DUPLICADO
            header('Location: '.$this->url('asignatura','edit',['id'=>$id,'error'=>'Ya existe una asignatura con ese nombre']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('asignatura','edit',['id'=>$id,'error'=>'No se pudo actualizar']));
        }
    }
    

    public function destroy() {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            (new Asignatura())->eliminar($id);
            header('Location: '.$this->url('asignatura','index',['ok'=>'Eliminada']));
            return;
        }
        header('Location: '.$this->url('asignatura','index',['error'=>'ID inválido']));
    }
}
