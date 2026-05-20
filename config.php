<?php
$db_file = 'zacinet_reports.db';

try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // ========== TABLA DE REPORTES ==========
    $pdo->exec("CREATE TABLE IF NOT EXISTS reportes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nombre TEXT NOT NULL,
        email TEXT NOT NULL,
        tipo TEXT NOT NULL,
        descripcion TEXT NOT NULL,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // ========== TABLA DE USUARIOS ADMIN ==========
    $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL
    )");
    
    // Crear admin por defecto
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO usuarios (email, password) VALUES ('admin@zacinet.com', '$hash')");
    }
    
    // ========== TABLA DE CONTENIDO EDITABLE ==========
    $pdo->exec("CREATE TABLE IF NOT EXISTS contenido (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        seccion TEXT NOT NULL,
        tipo TEXT NOT NULL,
        clave TEXT NOT NULL,
        valor TEXT,
        UNIQUE(seccion, tipo, clave)
    )");
    
    // ========== TABLA DE GALERÍA DE IMÁGENES ==========
    $pdo->exec("CREATE TABLE IF NOT EXISTS galeria_imagenes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        descripcion TEXT,
        imagen_url TEXT NOT NULL,
        orden INTEGER DEFAULT 0,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // ========== TABLA DE MARCAS CON LOGOS ==========
    $pdo->exec("CREATE TABLE IF NOT EXISTS marcas_logos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nombre TEXT NOT NULL,
        logo_url TEXT NOT NULL,
        orden INTEGER DEFAULT 0
    )");
    
    // ========== DATOS POR DEFECTO ==========
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM contenido");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        // Servicios
        $pdo->exec("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES 
            ('servicios', 'titulo', 'servicio1', 'Internet de fibra'),
            ('servicios', 'descripcion', 'servicio1', 'Velocidad simétrica hasta 1Gbps'),
            ('servicios', 'icono', 'servicio1', '📡'),
            ('servicios', 'titulo', 'servicio2', 'Cámaras IP 4K'),
            ('servicios', 'descripcion', 'servicio2', 'Visión nocturna, detección IA'),
            ('servicios', 'icono', 'servicio2', '📹'),
            ('servicios', 'titulo', 'servicio3', 'Mantenimiento 24/7'),
            ('servicios', 'descripcion', 'servicio3', 'Instalación y monitoreo profesional'),
            ('servicios', 'icono', 'servicio3', '🔧')");
        
        // Paquetes
        $pdo->exec("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES 
            ('paquetes', 'nombre', 'paquete1', 'Básico + Cámara'),
            ('paquetes', 'precio', 'paquete1', '599'),
            ('paquetes', 'descripcion', 'paquete1', '100 Mbps + 1 cámara'),
            ('paquetes', 'nombre', 'paquete2', 'Premium Seguridad'),
            ('paquetes', 'precio', 'paquete2', '999'),
            ('paquetes', 'descripcion', 'paquete2', '300 Mbps + 4 cámaras'),
            ('paquetes', 'nombre', 'paquete3', 'Corporativo'),
            ('paquetes', 'precio', 'paquete3', '1899'),
            ('paquetes', 'descripcion', 'paquete3', '1 Gbps + 12 cámaras + NVR')");
        
        // Contacto
        $pdo->exec("INSERT INTO contenido (seccion, tipo, clave, valor) VALUES 
            ('contacto', 'email', 'principal', 'soporte@zacinet.com'),
            ('contacto', 'telefono', 'principal', '+52 555 123 4567'),
            ('contacto', 'direccion', 'principal', 'Av. Tecnología #234, Col. Electrónica'),
            ('contacto', 'horario', 'principal', 'Lun-Vie: 9am-7pm, Sáb: 10am-2pm')");
    }
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM galeria_imagenes");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO galeria_imagenes (titulo, descripcion, imagen_url, orden) VALUES 
            ('Proyecto Residencial Aurora', 'Instalación de 8 cámaras 4K', 'uploads/galeria/default1.jpg', 1),
            ('Centro Comercial Plaza Mayor', 'Sistema de vigilancia completo', 'uploads/galeria/default2.jpg', 2),
            ('Oficinas Corporativas', 'Control de acceso y videovigilancia', 'uploads/galeria/default3.jpg', 3)");
    }
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM marcas_logos");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO marcas_logos (nombre, logo_url, orden) VALUES 
            ('Hikvision', 'uploads/marcas/hikvision.png', 1),
            ('Dahua', 'uploads/marcas/dahua.png', 2),
            ('Ubiquiti', 'uploads/marcas/ubiquiti.png', 3),
            ('TP-Link', 'uploads/marcas/tplink.png', 4)");
    }
    
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// ==============================================
// ========== FUNCIONES NECESARIAS ==========
// ==============================================

// Obtener un valor específico
function obtenerContenido($pdo, $seccion, $tipo, $clave) {
    $stmt = $pdo->prepare("SELECT valor FROM contenido WHERE seccion = ? AND tipo = ? AND clave = ?");
    $stmt->execute([$seccion, $tipo, $clave]);
    $resultado = $stmt->fetchColumn();
    return $resultado !== false ? $resultado : '';
}

// Obtener TODOS los elementos de una sección (FUNCIÓN QUE TE FALTABA)
function obtenerTodosPorSeccion($pdo, $seccion, $tipo) {
    $stmt = $pdo->prepare("SELECT clave, valor FROM contenido WHERE seccion = ? AND tipo = ? ORDER BY clave");
    $stmt->execute([$seccion, $tipo]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $resultados !== false ? $resultados : [];
}

// Obtener galería completa
function obtenerGaleria($pdo) {
    $stmt = $pdo->query("SELECT * FROM galeria_imagenes ORDER BY orden");
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $resultados !== false ? $resultados : [];
}

// Obtener marcas completas
function obtenerMarcas($pdo) {
    $stmt = $pdo->query("SELECT * FROM marcas_logos ORDER BY orden");
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $resultados !== false ? $resultados : [];
}

// Actualizar contenido
function actualizarContenido($pdo, $seccion, $tipo, $clave, $valor) {
    $stmt = $pdo->prepare("INSERT OR REPLACE INTO contenido (seccion, tipo, clave, valor) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$seccion, $tipo, $clave, $valor]);
}

// Eliminar contenido
function eliminarContenido($pdo, $seccion, $clave) {
    $stmt = $pdo->prepare("DELETE FROM contenido WHERE seccion = ? AND clave = ?");
    return $stmt->execute([$seccion, $clave]);
}
?>