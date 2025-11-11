<?php
require_once __DIR__ . '/../models/Semestre.php';

class SemestreController {
    private function url(string $c, string $a, array $p = []): string {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $q = http_build_query(array_merge(['controller'=>$c,'action'=>$a], $p));
        return $base . '/index.php?' . $q;
    }

    public function store() {
        $nombre = $_POST['semestre'] ?? '';
        try {
            (new Semestre())->crear($nombre);
            header('Location: '.$this->url('home','semestre',['ok'=>'Semestre creado']));
        } catch (InvalidArgumentException $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'Nombre requerido']));
        } catch (RuntimeException $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'Ya existe ese semestre']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'No se pudo crear']));
        }
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $M = new Semestre();
        $sem = $M->find($id);
        if (!$sem) {
            header('Location: '.$this->url('home','semestre',['error'=>'No encontrado']));
            return;
        }
        include __DIR__ . '/../views/home/semestre_edit.php';
    }

    public function update() {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = $_POST['semestre'] ?? '';
        try {
            (new Semestre())->actualizar($id, $nombre);
            header('Location: '.$this->url('home','semestre',['ok'=>'Semestre actualizado']));
        } catch (InvalidArgumentException $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'Datos inválidos']));
        } catch (RuntimeException $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'Ya existe ese semestre']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'No se pudo actualizar']));
        }
    }

    public function destroy() {
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new Semestre())->eliminar($id);
            header('Location: '.$this->url('home','semestre',['ok'=>'Semestre eliminado']));
        } catch (RuntimeException $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'No puedes eliminar: está en uso']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','semestre',['error'=>'No se pudo eliminar']));
        }
    }
}
