<?php
require_once __DIR__ . '/../models/Calificacion.php';

class CalificacionController {
    private function url(string $c, string $a, array $p=[]): string {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $q = http_build_query(array_merge(['controller'=>$c,'action'=>$a], $p));
        return $base.'/index.php?'.$q;
    }

    public function store() {
        $idAlumno     = (int)($_POST['id_alumno'] ?? 0);
        $idAsignatura = (int)($_POST['id_asignatura'] ?? 0);
        $idSemestre   = (int)($_POST['id_semestre'] ?? 0);
        $calif        = (float)($_POST['calif'] ?? 0);

        if ($idAlumno<=0 || $idAsignatura<=0 || $idSemestre<=0) {
            header('Location: '.$this->url('home','calificaciones',['error'=>'Datos incompletos']));
            return;
        }

        try {
            (new Calificacion())->crearConSP($idAsignatura, $idSemestre, $calif, $idAlumno);
            header('Location: '.$this->url('home','calificaciones',['ok'=>'Calificación registrada']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','calificaciones',['error'=>'No se pudo crear']));
        }
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $M = new Calificacion();
        $row = $M->find($id);
        if (!$row) {
            header('Location: '.$this->url('home','calificaciones',['error'=>'No encontrada']));
            return;
        }
        $estudiantes = $M->opcionesEstudiantes();
        $asignaturas = $M->opcionesAsignaturas();
        $semestres   = $M->opcionesSemestres();
        include __DIR__ . '/../views/home/calificaciones_edit.php';
    }

    public function update() {
        $idCalif      = (int)($_POST['id'] ?? 0);
        $idAlumno     = (int)($_POST['id_alumno'] ?? 0);
        $idAsignatura = (int)($_POST['id_asignatura'] ?? 0);
        $idSemestre   = (int)($_POST['id_semestre'] ?? 0);
        $calif        = (float)($_POST['calif'] ?? 0);

        try {
            (new Calificacion())->actualizar($idCalif, $idAsignatura, $idSemestre, $calif, $idAlumno);
            header('Location: '.$this->url('home','calificaciones',['ok'=>'Calificación actualizada']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','calificaciones',['error'=>'No se pudo actualizar']));
        }
    }

    public function destroy() {
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new Calificacion())->eliminar($id);
            header('Location: '.$this->url('home','calificaciones',['ok'=>'Eliminada']));
        } catch (Throwable $e) {
            header('Location: '.$this->url('home','calificaciones',['error'=>'No se pudo eliminar']));
        }
    }
}
