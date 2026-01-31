<?php
class SecureUpload {
    private $maxFileSize = 5 * 1024 * 1024; // 5MB
    private $allowedMimeTypes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'application/pdf'
    ];
    
    /**
     * Upload sécurisé d'un fichier
     */
    public function upload($file, $customAllowedTypes = []) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Erreur lors du téléchargement'];
        }
        
        // Vérification de la taille
        if ($file['size'] > $this->maxFileSize) {
            return ['success' => false, 'error' => 'Fichier trop volumineux'];
        }
        
        // Vérification du type MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowedTypes = empty($customAllowedTypes) ? $this->allowedMimeTypes : $customAllowedTypes;
        
        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'error' => 'Type de fichier non autorisé'];
        }
        
        // Génération d'un nom de fichier sécurisé
        $extension = $this->getExtensionFromMime($mimeType);
        $filename = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $uploadPath = __DIR__ . '/../uploads/' . $filename;
        
        // Déplacement du fichier
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $uploadPath
            ];
        }
        
        return ['success' => false, 'error' => 'Erreur lors du déplacement du fichier'];
    }
    
    private function getExtensionFromMime($mimeType) {
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf'
        ];
        
        return $extensions[$mimeType] ?? 'bin';
    }
}
?>