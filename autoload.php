<?php
/**
 * Autoloader simple pour charger automatiquement les classes
 */
function autoloadClasses($className) {
    $classFile = __DIR__ . '/classes/' . $className . '.php';
    if (file_exists($classFile)) {
        require_once $classFile;
        return true;
    }
    return false;
}

// Enregistrer l'autoloader
spl_autoload_register('autoloadClasses');
?>