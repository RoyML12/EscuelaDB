<?php
require_once __DIR__ . '/../models/Grupo.php';

class GrupoController {
    private function url(string $c, string $a, array $p = []): string {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $q = http_build_query(array_merge(['controller'=>$c,'action'=>$a], $p));
        return $base . '/index.php?' . $q;
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $M = new Grupo();
        $grupo = $M->find($id);
        if (!$grupo) {
            header('Location: '.$this->url('home','grupos',['error'=>'No encontrado']));
            return;
        }
        $semestres = $M->opcionesSemestres();
        include __DIR__ . '/../views/home/grupos_edit.php';
    }

    public function store() {
        $nombre = $_POST['nombre'] ?? '';
        $idSem  = (int)($_POST['id_semestre'] ?? 0);
        try {
            (new Grupo())->crear($nombre, $idSem);
            header('Location: '.$this->url('home','grupos',['ok'=>'Grupo creado']));
        } catch (InvalidArgumentException $e) {
            header('Location: '.$this->url('home','grupos',['error'=>'Datos inválidos']));
        } catch (RuntimeException $e) {
            header('Location: '.$this->url('home','grupos',['error'=>'Ya existe ese grupo en el semestre']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','grupos',['error'=>'No se pudo crear']));
        }
    }

    public function update() {
        $id     = (int)($_POST['id'] ?? 0);
        $nombre = $_POST['nombre'] ?? '';
        $idSem  = (int)($_POST['id_semestre'] ?? 0);
        try {
            (new Grupo())->actualizar($id, $nombre, $idSem);
            header('Location: '.$this->url('home','grupos',['ok'=>'Grupo actualizado']));
        } catch (InvalidArgumentException $e) {
            header('Location: '.$this->url('home','grupos',['error'=>'Datos inválidos']));
        } catch (RuntimeException $e) {
            header('Location: '.$this->url('home','grupos',['error'=>'Ya existe ese grupo en el semestre']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','grupos',['error'=>'No se pudo actualizar']));
        }
    }

    public function destroy() {
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new Grupo())->eliminar($id);
            header('Location: '.$this->url('home','grupos',['ok'=>'Grupo eliminado']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','grupos',['error'=>'No se pudo eliminar']));
        }
    }
}
