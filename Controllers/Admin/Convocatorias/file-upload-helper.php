<?php
class FileUpload {
    private $inputName;
    private $file;
    private $error;
    
    public function __construct($inputName) {
        $this->inputName = $inputName;
        $this->file = $_FILES[$inputName] ?? null;
    }
    
    public function isUploaded() {
        return isset($this->file) && $this->file['error'] === UPLOAD_ERR_OK;
    }
    
    public function validate($allowedExtensions, $maxSize) {
        if (!$this->isUploaded()) {
            $this->error = 'No se ha subido ningún archivo';
            return false;
        }
        
        // Validar extensión
        $extension = strtolower(pathinfo($this->file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions)) {
            $this->error = 'Tipo de archivo no permitido. Formatos aceptados: ' . implode(', ', $allowedExtensions);
            return false;
        }
        
        // Validar tamaño
        if ($this->file['size'] > $maxSize) {
            $sizeMB = round($maxSize / (1024 * 1024), 2);
            $this->error = "El archivo excede el tamaño máximo permitido ({$sizeMB}MB)";
            return false;
        }
        
        // Validar tipo MIME (opcional)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $this->file['tmp_name']);
        finfo_close($finfo);
        
        $allowedMimes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        
        if (!in_array($mime, $allowedMimes)) {
            $this->error = 'Tipo de archivo no permitido (verificación MIME)';
            return false;
        }
        
        return true;
    }
    
    public function upload($destinationDir) {
        if (!$this->isUploaded()) {
            $this->error = 'No hay archivo para subir';
            return false;
        }
        
        // Crear directorio si no existe
        if (!file_exists($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }
        
        // Generar nombre único
        $extension = pathinfo($this->file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('convocatoria_') . '.' . $extension;
        $destination = rtrim($destinationDir, '/') . '/' . $filename;
        
        if (move_uploaded_file($this->file['tmp_name'], $destination)) {
            return $destination;
        } else {
            $this->error = 'Error al mover el archivo subido';
            return false;
        }
    }
    
    public function getError() {
        return $this->error ?? 'Error desconocido';
    }
}
?>