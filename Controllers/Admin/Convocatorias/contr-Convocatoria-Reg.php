<?php
session_start();

require_once '../../../Models/Admin/Convocatorias/models-convocatoria.php';
require_once '../../../Controllers/Admin/Convocatorias/file-upload-helper.php';

class ConvocatoriaController {
    private $model;
    
    public function __construct() {
        $this->model = new ConvocatoriaModel();
    }
     // Método para mostrar el formulario con los datos necesarios
    public function mostrarFormulario() {
        try {
            $datosVista = [
                // 'convenios' => $this->model->obtenerConvenios(),
                'programas' => $this->model->obtenerProgramasCurriculares()
            ];
            
            // Incluir la vista y pasarle los datos
            include '../../../Views/Page/Admin/convocatorias-form.php';
            
        } catch (Exception $e) {
            error_log("Error al mostrar formulario: " . $e->getMessage());
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron cargar los datos del formulario'
            ];
            header('Location: ../../../Views/Page/Admin/convocatorias.php');
            exit();
        }
    }
    public function registrar() {
        try {
            // 1. Validar método HTTP
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método no permitido', 405);
            }
            
            // 2. Validar campos obligatorios
            $camposRequeridos = [
                'convocatoria', 'convenio', 'programa-curricular', 
                'descripcion', 'inicio', 'cierre', 'inicio-programa',
                'duracion', 'requisitos-generales', 'requisitos-academicos',
                'documentos', 'preseleccion', 'cronograma', 'aclaraciones',
                'financiacion', 'informacion'
            ];
            
            $faltantes = [];
            foreach ($camposRequeridos as $campo) {
                if (empty($_POST[$campo])) {
                    $faltantes[] = $campo;
                }
            }
            
            if (!empty($faltantes)) {
                throw new Exception('Campos requeridos faltantes: ' . implode(', ', $faltantes), 400);
            }
            
            // 3. Validar fechas
            $fechaInicio = new DateTime($_POST['inicio']);
            $fechaCierre = new DateTime($_POST['cierre']);
            $fechaInicioPrograma = new DateTime($_POST['inicio-programa']);
            
            if ($fechaCierre <= $fechaInicio) {
                throw new Exception('La fecha de cierre debe ser posterior a la fecha de inicio', 400);
            }
            
            if ($fechaInicioPrograma < $fechaCierre) {
                throw new Exception('El programa no puede iniciar antes del cierre de la convocatoria', 400);
            }
            
            // 4. Validar duración
            if (!is_numeric($_POST['duracion']) || $_POST['duracion'] <= 0) {
                throw new Exception('La duración debe ser un número positivo', 400);
            }
            
            // 5. Manejar archivo subido
            $fileUpload = new FileUpload('carta-aceptacion');
            $rutaCarta = null;
            
            if ($fileUpload->isUploaded()) {
                if (!$fileUpload->validate(['pdf', 'doc', 'docx'], 2 * 1024 * 1024)) { // 2MB
                    throw new Exception('Archivo no válido: ' . $fileUpload->getError(), 400);
                }
                
                $rutaCarta = $fileUpload->upload('../../../Views/Img/Convocatorias');
                if (!$rutaCarta) {
                    throw new Exception('Error al subir archivo: ' . $fileUpload->getError(), 500);
                }
            } else {
                throw new Exception('La carta de aceptación es requerida', 400);
            }
            
            // 6. Sanitizar entradas
            $datos = [
                'nombre' => htmlspecialchars(trim($_POST['convocatoria'])),
                'id_convenio' => (int)$_POST['convenio'],
                'id_programa' => (int)$_POST['programa-curricular'],
                'descripcion' => htmlspecialchars(trim($_POST['descripcion'])),
                'fecha_inicio' => $fechaInicio->format('Y-m-d'),
                'fecha_cierre' => $fechaCierre->format('Y-m-d'),
                'fecha_inicio_programa' => $fechaInicioPrograma->format('Y-m-d'),
                'duracion' => (float)$_POST['duracion'],
                'requisitos_generales' => htmlspecialchars(trim($_POST['requisitos-generales'])),
                'requisitos_academicos' => htmlspecialchars(trim($_POST['requisitos-academicos'])),
                'documentos' => htmlspecialchars(trim($_POST['documentos'])),
                'ruta_carta_aceptacion' => $rutaCarta,
                'proceso_preseleccion' => htmlspecialchars(trim($_POST['preseleccion'])),
                'cronograma' => htmlspecialchars(trim($_POST['cronograma'])),
                'aclaraciones' => htmlspecialchars(trim($_POST['aclaraciones'])),
                'financiacion' => htmlspecialchars(trim($_POST['financiacion'])),
                'informacion_contacto' => htmlspecialchars(trim($_POST['informacion'])),
                'estado' => 'activa'
            ];
            
            // 7. Registrar en la base de datos
            $resultado = $this->model->registrarConvocatoria(
                $datos['nombre'],
                $datos['id_convenio'],
                $datos['id_programa'],
                $datos['descripcion'],
                $datos['fecha_inicio'],
                $datos['fecha_cierre'],
                $datos['fecha_inicio_programa'],
                $datos['duracion'],
                $datos['requisitos_generales'],
                $datos['requisitos_academicos'],
                $datos['documentos'],
                $datos['ruta_carta_aceptacion'],
                $datos['proceso_preseleccion'],
                $datos['cronograma'],
                $datos['aclaraciones'],
                $datos['financiacion'],
                $datos['informacion_contacto'],
                $datos['estado']
            );
            
            if (!$resultado) {
                // Eliminar archivo si falló el registro
                if ($rutaCarta && file_exists($rutaCarta)) {
                    unlink($rutaCarta);
                }
                throw new Exception('Error al registrar la convocatoria en la base de datos', 500);
            }
            
            // 8. Éxito
            $_SESSION['alerta'] = [
                'tipo' => 'success',
                'titulo' => 'Convocatoria registrada',
                'mensaje' => 'La convocatoria se ha creado correctamente'
            ];
            
        } catch (Exception $e) {
            // Manejo de errores
            $mensaje = $e->getMessage();
            $codigo = $e->getCode();
            
            // Log del error
            error_log("Error en ConvocatoriaController (Código {$codigo}): {$mensaje}");
            
            $_SESSION['alerta'] = [
                'tipo' => 'error',
                'titulo' => 'Error al registrar',
                'mensaje' => $mensaje
            ];
            
            // Para desarrollo - mostrar más detalles
            if ($codigo >= 500) {
                $_SESSION['alerta']['debug'] = $e->getTraceAsString();
            }
        } finally {
            // Redirección
            header('Location: ../../../Views/Page/Admin/convocatorias.php');
            exit();
        }
    }
}

// Ejecutar controlador
if (isset($_GET['action']) && $_GET['action'] === 'registrar') {
    $controller = new ConvocatoriaController();
    $controller->registrar();
}


?>