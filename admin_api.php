<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logueado']) || $_SESSION['admin_logueado'] !== true) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$action = $_POST['action'] ?? '';

// ========== ACTUALIZAR TEXTO ==========
if ($action === 'update') {
    $seccion = $_POST['seccion'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $clave = $_POST['clave'] ?? '';
    $valor = $_POST['valor'] ?? '';
    
    try {
        $stmt = $pdo->prepare("INSERT OR REPLACE INTO contenido (seccion, tipo, clave, valor) VALUES (?, ?, ?, ?)");
        $success = $stmt->execute([$seccion, $tipo, $clave, $valor]);
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ========== SUBIR IMAGEN A GALERÍA ==========
if ($action === 'upload_galeria') {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;
        $rutaDestino = 'uploads/galeria/' . $nombreArchivo;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            $stmt = $pdo->prepare("INSERT INTO galeria_imagenes (titulo, descripcion, imagen_url, orden) VALUES (?, ?, ?, (SELECT IFNULL(MAX(orden), 0) + 1 FROM galeria_imagenes))");
            $success = $stmt->execute([$titulo, $descripcion, $rutaDestino]);
            echo json_encode(['success' => $success, 'imagen_url' => $rutaDestino]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al mover el archivo']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'No se recibió ninguna imagen']);
    }
    exit;
}

// ========== ELIMINAR IMAGEN DE GALERÍA ==========
if ($action === 'delete_galeria') {
    $id = $_POST['id'] ?? 0;
    
    try {
        $stmt = $pdo->prepare("SELECT imagen_url FROM galeria_imagenes WHERE id = ?");
        $stmt->execute([$id]);
        $imagen = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($imagen && file_exists($imagen['imagen_url'])) {
            unlink($imagen['imagen_url']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM galeria_imagenes WHERE id = ?");
        $success = $stmt->execute([$id]);
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ========== SUBIR LOGO DE MARCA ==========
if ($action === 'upload_marca') {
    $nombre = $_POST['nombre'] ?? '';
    
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;
        $rutaDestino = 'uploads/marcas/' . $nombreArchivo;
        
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $rutaDestino)) {
            $stmt = $pdo->prepare("INSERT INTO marcas_logos (nombre, logo_url, orden) VALUES (?, ?, (SELECT IFNULL(MAX(orden), 0) + 1 FROM marcas_logos))");
            $success = $stmt->execute([$nombre, $rutaDestino]);
            echo json_encode(['success' => $success, 'logo_url' => $rutaDestino]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al mover el archivo']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'No se recibió ningún logo']);
    }
    exit;
}

// ========== CAMBIAR LOGO DE MARCA (EDITAR) ==========
if ($action === 'cambiar_logo') {
    $id = $_POST['id'] ?? 0;
    
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        // Obtener el logo antiguo para eliminarlo
        $stmt = $pdo->prepare("SELECT logo_url FROM marcas_logos WHERE id = ?");
        $stmt->execute([$id]);
        $logoAntiguo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($logoAntiguo && file_exists($logoAntiguo['logo_url'])) {
            unlink($logoAntiguo['logo_url']);
        }
        
        $extension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;
        $rutaDestino = 'uploads/marcas/' . $nombreArchivo;
        
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $rutaDestino)) {
            $stmt = $pdo->prepare("UPDATE marcas_logos SET logo_url = ? WHERE id = ?");
            $success = $stmt->execute([$rutaDestino, $id]);
            echo json_encode(['success' => $success]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al mover el archivo']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'No se recibió ningún logo']);
    }
    exit;
}

// ========== EDITAR NOMBRE DE MARCA ==========
if ($action === 'editar_marca_nombre') {
    $id = $_POST['id'] ?? 0;
    $nombre = $_POST['nombre'] ?? '';
    
    try {
        $stmt = $pdo->prepare("UPDATE marcas_logos SET nombre = ? WHERE id = ?");
        $success = $stmt->execute([$nombre, $id]);
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ========== ELIMINAR MARCA ==========
if ($action === 'delete_marca') {
    $id = $_POST['id'] ?? 0;
    
    try {
        $stmt = $pdo->prepare("SELECT logo_url FROM marcas_logos WHERE id = ?");
        $stmt->execute([$id]);
        $logo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($logo && file_exists($logo['logo_url'])) {
            unlink($logo['logo_url']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM marcas_logos WHERE id = ?");
        $success = $stmt->execute([$id]);
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ========== EDITAR TÍTULO DE GALERÍA ==========
if ($action === 'editar_galeria_titulo') {
    $id = $_POST['id'] ?? 0;
    $titulo = $_POST['titulo'] ?? '';
    
    try {
        $stmt = $pdo->prepare("UPDATE galeria_imagenes SET titulo = ? WHERE id = ?");
        $success = $stmt->execute([$titulo, $id]);
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ========== EDITAR DESCRIPCIÓN DE GALERÍA ==========
if ($action === 'editar_galeria_desc') {
    $id = $_POST['id'] ?? 0;
    $descripcion = $_POST['descripcion'] ?? '';
    
    try {
        $stmt = $pdo->prepare("UPDATE galeria_imagenes SET descripcion = ? WHERE id = ?");
        $success = $stmt->execute([$descripcion, $id]);
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ========== ELIMINAR CONTENIDO TEXTO ==========
if ($action === 'delete') {
    $seccion = $_POST['seccion'] ?? '';
    $clave = $_POST['clave'] ?? '';
    
    try {
        $stmt = $pdo->prepare("DELETE FROM contenido WHERE seccion = ? AND clave = ?");
        $success = $stmt->execute([$seccion, $clave]);
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ========== AGREGAR ELEMENTO ==========
if ($action === 'add') {
    $seccion = $_POST['seccion'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM contenido WHERE seccion = ? AND tipo = 'nombre'");
        $stmt->execute([$seccion]);
        $count = $stmt->fetchColumn();
        $nuevaClave = $seccion . ($count + 1);
        
        $stmt = $pdo->prepare("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES (?, 'nombre', ?, ?)");
        $success = $stmt->execute([$seccion, $nuevaClave, $nombre]);
        
        if ($seccion == 'servicios') {
            $pdo->prepare("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES (?, 'descripcion', ?, 'Nuevo servicio')")->execute([$seccion, $nuevaClave]);
            $pdo->prepare("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES (?, 'icono', ?, '🔹')")->execute([$seccion, $nuevaClave]);
        }
        if ($seccion == 'paquetes') {
            $pdo->prepare("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES (?, 'precio', ?, '0')")->execute([$seccion, $nuevaClave]);
            $pdo->prepare("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES (?, 'descripcion', ?, 'Descripción del paquete')")->execute([$seccion, $nuevaClave]);
        }
        
        echo json_encode(['success' => $success]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Acción no válida']);
?>