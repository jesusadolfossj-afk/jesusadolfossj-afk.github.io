<?php
session_start();
require_once 'config.php';

$es_admin = isset($_SESSION['admin_logueado']) && $_SESSION['admin_logueado'] === true;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zacinet - Seguridad e Internet</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('imagenes/Fondo.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.5);
            z-index: -1;
            animation: fadeIn 1s ease-out;
        }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideInDown { from { transform: translateY(-100px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes slideInUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes zoomIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
        
        header {
            background: rgba(255,255,255,0.96);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            animation: slideInDown 0.6s ease-out;
        }
        
        .header-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .auth-area { display: flex; align-items: center; }
        
        .btn-login {
            background: transparent;
            border: 2px solid #0a5c8e;
            color: #0a5c8e;
            padding: 8px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-login:hover { background: #0a5c8e; color: white; transform: scale(1.05); }
        
        .admin-badge {
            background: #0a5c8e;
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            display: flex;
            gap: 15px;
            animation: pulse 2s infinite;
        }
        
        .btn-logout {
            color: white;
            background: #d62828;
            padding: 5px 12px;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-logout:hover { background: #b11f1f; transform: scale(1.05); }
        
        .nav-links {
            display: flex;
            gap: 20px;
            list-style: none;
            flex-wrap: wrap;
        }
        
        .nav-links li a {
            text-decoration: none;
            color: #0c4e6e;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            padding: 5px 0;
            position: relative;
        }
        
        .nav-links li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #d62828;
            transition: width 0.3s ease;
        }
        
        .nav-links li a:hover::after { width: 100%; }
        .nav-links li a:hover { color: #d62828; }
        
        .btn-volver {
            background: #0a5c8e;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-volver:hover { background: #d62828; transform: translateY(-2px); }
        
        .vista-principal {
            text-align: center;
            padding: 80px 20px;
            animation: fadeIn 0.8s ease-out;
        }
        
        .logo-grande {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            padding: 40px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: zoomIn 0.6s ease-out, float 3s ease-in-out infinite;
        }
        
        .logo-img-main {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
        }
        
        .logo-img-main img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            transition: transform 0.5s;
        }
        
        .logo-img-main img:hover { transform: rotate(360deg) scale(1.1); }
        
        .company-name-main {
            font-size: 40px;
            background: linear-gradient(135deg, #0a5c8e, #d62828);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .modulo-contenido {
            max-width: 1300px;
            margin: 40px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            animation: fadeIn 0.5s ease-out;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .section-title {
            font-size: 28px;
            border-left: 5px solid #d62828;
            padding-left: 15px;
        }
        
        .grid-placeholder {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .card-place {
            background: #f8fafd;
            border-radius: 20px;
            padding: 20px;
            width: 250px;
            text-align: center;
            transition: all 0.3s;
            position: relative;
        }
        
        .card-place:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .card-icon { font-size: 40px; transition: all 0.3s; }
        .card-place:hover .card-icon { transform: scale(1.2) rotate(10deg); }
        
        .img-placeholder {
            background: #e2edf7;
            height: 120px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 15px 0;
            font-size: 48px;
        }
        
        .admin-actions {
            margin-top: 15px;
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-edit-text, .btn-edit-desc, .btn-edit-precio, .btn-edit-icono, .btn-edit-img {
            padding: 5px 10px;
            border-radius: 15px;
            cursor: pointer;
            font-size: 11px;
            border: none;
            transition: all 0.2s;
        }
        
        .btn-edit-text, .btn-edit-desc, .btn-edit-precio, .btn-edit-icono, .btn-edit-img { background: #ffc107; }
        .btn-delete-item { background: #dc3545; color: white; padding: 5px 10px; border-radius: 15px; cursor: pointer; font-size: 11px; border: none; }
        .btn-edit-text:hover, .btn-edit-desc:hover, .btn-edit-precio:hover, .btn-edit-icono:hover, .btn-edit-img:hover { transform: scale(1.05); background: #e0a800; }
        .btn-delete-item:hover { transform: scale(1.05); background: #c82333; }
        
        .btn-admin-add {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-admin-add:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(40,167,69,0.3); }
        
        .precio {
            font-size: 24px;
            font-weight: bold;
            color: #d62828;
        }
        
        footer {
            background: rgba(10, 43, 62, 0.95);
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 50px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background: white;
            margin: 100px auto;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            border-radius: 20px;
            position: relative;
            animation: zoomIn 0.3s ease-out;
        }
        
        .close {
            position: absolute;
            right: 20px;
            top: 10px;
            font-size: 28px;
            cursor: pointer;
        }
        
        .close:hover { transform: rotate(90deg); color: #d62828; }
        
        .form-group { margin-bottom: 15px; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        
        .btn-red {
            background: #d62828;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            width: 100%;
        }
        
        .btn-red:hover { transform: translateY(-2px); }
        
        @media (max-width: 900px) {
            .company-name-main { font-size: 28px; }
            .nav-links { justify-content: center; }
            .section-header { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>
<header>
    <div class="header-container">
        <div class="auth-area">
            <?php if (!$es_admin): ?>
                <button id="btnLogin" class="btn-login">🔐 Iniciar sesión</button>
            <?php else: ?>
                <div class="admin-badge">
                    <span>👑 Administrador</span>
                    <a href="logout.php" class="btn-logout">Cerrar sesión</a>
                </div>
            <?php endif; ?>
        </div>

   <ul class="nav-links">
    <li><a href="#" data-modulo="servicios">🚀 Servicios</a></li>
    <li><a href="#" data-modulo="galeria">📸 Galería</a></li>
    <li><a href="#" data-modulo="marcas">🏆 Marcas</a></li>
    <li><a href="#" data-modulo="reportes">📋 Reportes</a></li>
    <li><a href="#" data-modulo="paquetes">💰 Paquetes</a></li>
    <li><a href="#" data-modulo="contacto">📞 Contacto</a></li>
</ul>

        <button id="btnVolverInicio" class="btn-volver">🏠 Volver al menú principal</button>
    </div>
</header>

<main>
    <div id="modalLogin" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Iniciar sesión</h2>
            <form method="POST" action="login.php">
                <div class="form-group">
                    <input type="email" name="email" placeholder="admin@zacinet.com" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Contraseña" required>
                </div>
                <button type="submit" class="btn-red">Ingresar</button>
            </form>
            <p style="font-size:12px; text-align:center; margin-top:15px;">Demo: admin@zacinet.com / admin123</p>
        </div>
    </div>

    <div id="vistaPrincipal" class="vista-principal">
        <div class="logo-grande">
            <div class="logo-img-main">
                <img src="imagenes/logo.png" alt="Logo Zacinet" onerror="this.style.display='none'">
            </div>
            <h1 class="company-name-main">Zacinet</h1>
            <p>Servicios de internet y cámaras de seguridad.</p>
        </div>
    </div>

    <!-- MÓDULO SERVICIOS -->
    <div id="modulo-servicios" class="modulo-contenido" style="display:none;">
        <div class="section-header">
            <h2 class="section-title">🚀 Servicios</h2>
            <?php if ($es_admin): ?>
                <button class="btn-admin-add" data-seccion="servicios">+ Agregar servicio</button>
            <?php endif; ?>
        </div>
        <div class="grid-placeholder" id="servicios-container">
            <?php
            $servicios = obtenerTodosPorSeccion($pdo, 'servicios', 'titulo');
            foreach ($servicios as $servicio):
                $clave = $servicio['clave'];
                $titulo = $servicio['valor'];
                $descripcion = obtenerContenido($pdo, 'servicios', 'descripcion', $clave);
                $icono = obtenerContenido($pdo, 'servicios', 'icono', $clave);
            ?>
            <div class="card-place" data-id="<?= $clave ?>">
                <div class="card-icon" data-field="icono" data-seccion="servicios" data-clave="<?= $clave ?>"><?= htmlspecialchars($icono) ?></div>
                <h4 data-field="titulo" data-seccion="servicios" data-clave="<?= $clave ?>"><?= htmlspecialchars($titulo) ?></h4>
                <div class="img-placeholder">[IMAGEN]</div>
                <p data-field="descripcion" data-seccion="servicios" data-clave="<?= $clave ?>"><?= htmlspecialchars($descripcion) ?></p>
                <?php if ($es_admin): ?>
                <div class="admin-actions">
                    <button class="btn-edit-text" data-seccion="servicios" data-clave="<?= $clave ?>" data-tipo="titulo">✏️ Título</button>
                    <button class="btn-edit-text" data-seccion="servicios" data-clave="<?= $clave ?>" data-tipo="descripcion">✏️ Descripción</button>
                    <button class="btn-edit-text" data-seccion="servicios" data-clave="<?= $clave ?>" data-tipo="icono">✏️ Icono</button>
                    <button class="btn-delete-item" data-seccion="servicios" data-clave="<?= $clave ?>">🗑️ Eliminar</button>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

   <!-- MÓDULO GALERÍA -->
<div id="modulo-galeria" class="modulo-contenido" style="display:none;">
    <div class="section-header">
        <h2 class="section-title">📸 Galería de Proyectos</h2>
        <?php if ($es_admin): ?>
            <button id="btnAgregarFoto" class="btn-admin-add">+ Agregar foto</button>
        <?php endif; ?>
    </div>
    
    <div class="grid-placeholder" id="galeria-container">
        <?php 
        $galeria = obtenerGaleria($pdo);
        foreach ($galeria as $item): 
        ?>
        <div class="card-place galeria-item" data-id="<?= $item['id'] ?>">
            <div class="img-placeholder" style="padding:0; overflow:hidden; height:180px;">
                <img src="<?= $item['imagen_url'] ?>" alt="<?= htmlspecialchars($item['titulo']) ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <h4><?= htmlspecialchars($item['titulo']) ?></h4>
            <p><?= htmlspecialchars($item['descripcion']) ?></p>
            <?php if ($es_admin): ?>
            <div class="admin-actions">
                <button class="btn-edit-galeria-titulo" data-id="<?= $item['id'] ?>">✏️ Título</button>
                <button class="btn-edit-galeria-desc" data-id="<?= $item['id'] ?>">✏️ Descripción</button>
                <button class="btn-delete-galeria" data-id="<?= $item['id'] ?>">🗑️ Eliminar</button>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal para agregar foto -->
<div id="modalAgregarFoto" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close-modal-foto" style="float:right; cursor:pointer; font-size:28px;">&times;</span>
        <h2>Agregar foto a la galería</h2>
        <form id="formAgregarFoto" enctype="multipart/form-data">
            <div class="form-group">
                <label>Título</label>
                <input type="text" id="fotoTitulo" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea id="fotoDescripcion" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Imagen</label>
                <input type="file" id="fotoImagen" accept="image/*" required>
            </div>
            <button type="submit" class="btn-red">Subir foto</button>
        </form>
    </div>
</div>

    <!-- MÓDULO MARCAS -->
<div id="modulo-marcas" class="modulo-contenido" style="display:none;">
    <div class="section-header">
        <h2 class="section-title">🏆 Marcas que confían</h2>
        <?php if ($es_admin): ?>
            <button id="btnAgregarMarca" class="btn-admin-add">+ Agregar marca</button>
        <?php endif; ?>
    </div>
    <div class="grid-placeholder" id="marcas-container">
        <?php 
        $marcas = obtenerMarcas($pdo);
        foreach ($marcas as $marca): 
        ?>
        <div class="card-place marca-item" data-id="<?= $marca['id'] ?>">
            <div class="img-placeholder" style="padding:10px; display:flex; align-items:center; justify-content:center;">
                <img src="<?= $marca['logo_url'] ?>" alt="<?= htmlspecialchars($marca['nombre']) ?>" style="max-width:100px; max-height:80px; object-fit:contain;">
            </div>
            <h4><?= htmlspecialchars($marca['nombre']) ?></h4>
            <?php if ($es_admin): ?>
            <div class="admin-actions">
                <button class="btn-edit-marca-nombre" data-id="<?= $marca['id'] ?>">✏️ Editar nombre</button>
                <button class="btn-delete-marca" data-id="<?= $marca['id'] ?>">🗑️ Eliminar</button>
                <button class="btn-cambiar-logo" data-id="<?= $marca['id'] ?>">🖼️ Cambiar logo</button>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal para agregar marca -->
<div id="modalAgregarMarca" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close-modal-marca" style="float:right; cursor:pointer; font-size:28px;">&times;</span>
        <h2>Agregar nueva marca</h2>
        <form id="formAgregarMarca" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nombre de la marca</label>
                <input type="text" id="marcaNombre" required>
            </div>
            <div class="form-group">
                <label>Logo (imagen)</label>
                <input type="file" id="marcaLogo" accept="image/*" required>
            </div>
            <button type="submit" class="btn-red">Agregar marca</button>
        </form>
    </div>
</div>

<!-- Modal para cambiar logo -->
<div id="modalCambiarLogo" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close-modal-logo" style="float:right; cursor:pointer; font-size:28px;">&times;</span>
        <h2>Cambiar logo de la marca</h2>
        <form id="formCambiarLogo" enctype="multipart/form-data">
            <input type="hidden" id="marcaId" name="marca_id">
            <div class="form-group">
                <label>Nuevo logo</label>
                <input type="file" id="nuevoLogo" accept="image/*" required>
            </div>
            <button type="submit" class="btn-red">Actualizar logo</button>
        </form>
    </div>
</div>

    <!-- MÓDULO CONTACTO -->
    <div id="modulo-contacto" class="modulo-contenido" style="display:none;">
        <div class="section-header">
            <h2 class="section-title">📞 Ponte en contacto</h2>
        </div>
        <div class="grid-placeholder" style="justify-content: center;">
            <div class="card-place" style="width: 300px;">
                <h4>📧 Email</h4>
                <p data-field="email" data-seccion="contacto" data-clave="principal" style="font-size: 16px;"><?= htmlspecialchars(obtenerContenido($pdo, 'contacto', 'email', 'principal')) ?></p>
                <h4>📞 Teléfono</h4>
                <p data-field="telefono" data-seccion="contacto" data-clave="principal"><?= htmlspecialchars(obtenerContenido($pdo, 'contacto', 'telefono', 'principal')) ?></p>
                <h4>📍 Dirección</h4>
                <p data-field="direccion" data-seccion="contacto" data-clave="principal"><?= htmlspecialchars(obtenerContenido($pdo, 'contacto', 'direccion', 'principal')) ?></p>
                <h4>🕐 Horario</h4>
                <p data-field="horario" data-seccion="contacto" data-clave="principal"><?= htmlspecialchars(obtenerContenido($pdo, 'contacto', 'horario', 'principal')) ?></p>
                <?php if ($es_admin): ?>
                <div class="admin-actions">
                    <button class="btn-edit-text" data-seccion="contacto" data-clave="principal" data-tipo="email">✏️ Editar email</button>
                    <button class="btn-edit-text" data-seccion="contacto" data-clave="principal" data-tipo="telefono">✏️ Editar teléfono</button>
                    <button class="btn-edit-text" data-seccion="contacto" data-clave="principal" data-tipo="direccion">✏️ Editar dirección</button>
                    <button class="btn-edit-text" data-seccion="contacto" data-clave="principal" data-tipo="horario">✏️ Editar horario</button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- MÓDULO PAQUETES -->
    <div id="modulo-paquetes" class="modulo-contenido" style="display:none;">
        <div class="section-header">
            <h2 class="section-title">💰 Paquetes y precios</h2>
            <?php if ($es_admin): ?>
                <button class="btn-admin-add" data-seccion="paquetes">+ Agregar paquete</button>
            <?php endif; ?>
        </div>
        <div class="grid-placeholder" id="paquetes-container">
            <?php
            $paquetes = obtenerTodosPorSeccion($pdo, 'paquetes', 'nombre');
            foreach ($paquetes as $paquete):
                $clave = $paquete['clave'];
                $nombre = $paquete['valor'];
                $precio = obtenerContenido($pdo, 'paquetes', 'precio', $clave);
                $descripcion = obtenerContenido($pdo, 'paquetes', 'descripcion', $clave);
            ?>
            <div class="card-place" data-id="<?= $clave ?>">
                <h4 data-field="nombre" data-seccion="paquetes" data-clave="<?= $clave ?>"><?= htmlspecialchars($nombre) ?></h4>
                <p class="precio" data-field="precio" data-seccion="paquetes" data-clave="<?= $clave ?>">$<?= htmlspecialchars($precio) ?>/mes</p>
                <div class="img-placeholder">📦</div>
                <p data-field="descripcion" data-seccion="paquetes" data-clave="<?= $clave ?>"><?= htmlspecialchars($descripcion) ?></p>
                <?php if ($es_admin): ?>
                <div class="admin-actions">
                    <button class="btn-edit-text" data-seccion="paquetes" data-clave="<?= $clave ?>" data-tipo="nombre">✏️ Nombre</button>
                    <button class="btn-edit-text" data-seccion="paquetes" data-clave="<?= $clave ?>" data-tipo="precio">✏️ Precio</button>
                    <button class="btn-edit-text" data-seccion="paquetes" data-clave="<?= $clave ?>" data-tipo="descripcion">✏️ Descripción</button>
                    <button class="btn-delete-item" data-seccion="paquetes" data-clave="<?= $clave ?>">🗑️ Eliminar</button>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <p style="text-align:center; margin-top:20px;">📢 *Precios sujetos a disponibilidad. Contáctanos para personalizar tu paquete.</p>
    </div>

    <!-- MÓDULO REPORTES -->
    <div id="modulo-reportes" class="modulo-contenido" style="display:none;">
        <h2 class="section-title">📋 Reportes</h2>
        <p class="section-sub">Sistema de incidencias y reportes técnicos.</p>
        <?php include 'reportes.php'; ?>
    </div>
</main>

<footer>
    <p>Zacinet - Servicios de Internet y Cámaras de Seguridad</p>
    <p>© 2026 Zacinet. Todos los derechos reservados.</p>
</footer>

<script>
// ========== SCRIPT COMPLETO CON TODAS LAS FUNCIONES ==========
document.addEventListener('DOMContentLoaded', function() {
    
    // ---------- MODAL DE LOGIN ----------
    const modal = document.getElementById('modalLogin');
    const btnLogin = document.getElementById('btnLogin');
    const closeBtn = document.querySelector('.close');
    
    if (btnLogin && modal) {
        btnLogin.onclick = function(e) {
            e.preventDefault();
            modal.style.display = 'block';
        }
    }
    
    if (closeBtn) {
        closeBtn.onclick = function() {
            modal.style.display = 'none';
        }
    }
    
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
    
    // ---------- FUNCIÓN PARA EDITAR (GENERAL) ----------
    function hacerEditables() {
        const botonesEditar = document.querySelectorAll('.btn-edit-text');
        
        botonesEditar.forEach(btn => {
            // Evitar duplicar eventos
            if (btn.hasAttribute('data-listener')) return;
            btn.setAttribute('data-listener', 'true');
            
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const seccion = this.dataset.seccion;
                const clave = this.dataset.clave;
                const tipo = this.dataset.tipo;
                
                // Buscar el elemento que muestra el valor
                let elemento = document.querySelector(`[data-field="${tipo}"][data-seccion="${seccion}"][data-clave="${clave}"]`);
                
                if (!elemento) {
                    // Si no encuentra por data-field, buscar por texto directo
                    elemento = this.parentElement.parentElement.querySelector(`h4, p, .precio, .card-icon`);
                }
                
                if (elemento) {
                    const valorActual = elemento.innerText;
                    const nuevoValor = prompt(`Editar ${tipo}:`, valorActual);
                    
                    if (nuevoValor && nuevoValor !== valorActual) {
                        // Guardar mediante API
                        fetch('admin_api.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: `action=update&seccion=${seccion}&tipo=${tipo}&clave=${clave}&valor=${encodeURIComponent(nuevoValor)}`
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                elemento.innerText = nuevoValor;
                                // Mostrar feedback visual
                                elemento.style.backgroundColor = '#d4edda';
                                setTimeout(() => {
                                    elemento.style.backgroundColor = '';
                                }, 500);
                            } else {
                                alert('Error al guardar: ' + (data.error || 'Desconocido'));
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Error de conexión con el servidor');
                        });
                    }
                } else {
                    console.error('Elemento no encontrado para', seccion, clave, tipo);
                }
            });
        });
    }
    
    // ---------- FUNCIÓN PARA ELIMINAR ----------
    function hacerEliminables() {
        const botonesEliminar = document.querySelectorAll('.btn-delete-item');
        
        botonesEliminar.forEach(btn => {
            if (btn.hasAttribute('data-listener')) return;
            btn.setAttribute('data-listener', 'true');
            
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const seccion = this.dataset.seccion;
                const clave = this.dataset.clave;
                
                if (confirm(`¿Eliminar este elemento de "${seccion}" permanentemente?`)) {
                    fetch('admin_api.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `action=delete&seccion=${seccion}&clave=${clave}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Eliminar la tarjeta del DOM
                            const tarjeta = this.closest('.card-place');
                            if (tarjeta) {
                                tarjeta.style.opacity = '0';
                                setTimeout(() => {
                                    tarjeta.remove();
                                }, 300);
                            } else {
                                location.reload();
                            }
                        } else {
                            alert('Error al eliminar: ' + (data.error || 'Desconocido'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error de conexión con el servidor');
                    });
                }
            });
        });
    }
    
    // ---------- FUNCIÓN PARA AGREGAR ----------
    function hacerAgregables() {
        const botonesAgregar = document.querySelectorAll('.btn-admin-add');
        
        botonesAgregar.forEach(btn => {
            if (btn.hasAttribute('data-listener')) return;
            btn.setAttribute('data-listener', 'true');
            
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const seccion = this.dataset.seccion;
                let nombre = '';
                let mensaje = '';
                
                switch(seccion) {
                    case 'servicios':
                        mensaje = 'Nombre del nuevo servicio:';
                        break;
                    case 'galeria':
                        mensaje = 'Nombre del nuevo proyecto:';
                        break;
                    case 'marcas':
                        mensaje = 'Nombre de la nueva marca:';
                        break;
                    case 'paquetes':
                        mensaje = 'Nombre del nuevo paquete:';
                        break;
                    default:
                        mensaje = 'Nombre del nuevo elemento:';
                }
                
                nombre = prompt(mensaje);
                
                if (nombre && nombre.trim() !== '') {
                    fetch('admin_api.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `action=add&seccion=${seccion}&tipo=elemento&nombre=${encodeURIComponent(nombre)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Recargar la página para mostrar el nuevo elemento
                            location.reload();
                        } else {
                            alert('Error al agregar: ' + (data.error || 'Desconocido'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error de conexión con el servidor');
                    });
                }
            });
        });
    }
    
    // ---------- MÓDULOS SPA ----------
    const vistaPrincipal = document.getElementById('vistaPrincipal');
    const modulos = {
        servicios: document.getElementById('modulo-servicios'),
        galeria: document.getElementById('modulo-galeria'),
        marcas: document.getElementById('modulo-marcas'),
        contacto: document.getElementById('modulo-contacto'),
        paquetes: document.getElementById('modulo-paquetes'),
        reportes: document.getElementById('modulo-reportes')
    };
    
    function mostrarModulo(moduloId) {
        vistaPrincipal.style.display = 'none';
        for (let key in modulos) {
            if (modulos[key]) modulos[key].style.display = 'none';
        }
        if (modulos[moduloId]) {
            modulos[moduloId].style.display = 'block';
            // Reactivar botones después de cambiar de módulo
            setTimeout(() => {
                hacerEditables();
                hacerEliminables();
                hacerAgregables();
            }, 100);
        }
    }
    
    function mostrarPrincipal() {
        vistaPrincipal.style.display = 'block';
        for (let key in modulos) {
            if (modulos[key]) modulos[key].style.display = 'none';
        }
    }
    
    const enlaces = document.querySelectorAll('.nav-links a');
    for (let i = 0; i < enlaces.length; i++) {
        enlaces[i].addEventListener('click', function(e) {
            e.preventDefault();
            const modulo = this.getAttribute('data-modulo');
            if (modulo && modulos[modulo]) {
                mostrarModulo(modulo);
            }
        });
    }
    
    const btnVolver = document.getElementById('btnVolverInicio');
    if (btnVolver) {
        btnVolver.addEventListener('click', mostrarPrincipal);
    }
    
    // Inicializar
    mostrarPrincipal();
    
    // Activar funciones de admin si el usuario está logueado
    <?php if ($es_admin): ?>
    setTimeout(() => {
        hacerEditables();
        hacerEliminables();
        hacerAgregables();
    }, 500);
    <?php endif; ?>
    
    console.log('Script cargado correctamente');
});

// ========== FUNCIONES PARA GALERÍA ==========
<?php if ($es_admin): ?>
// Agregar foto
const btnAgregarFoto = document.getElementById('btnAgregarFoto');
const modalFoto = document.getElementById('modalAgregarFoto');
const closeModalFoto = document.querySelector('.close-modal-foto');

if (btnAgregarFoto) {
    btnAgregarFoto.onclick = () => modalFoto.style.display = 'block';
}
if (closeModalFoto) {
    closeModalFoto.onclick = () => modalFoto.style.display = 'none';
}

document.getElementById('formAgregarFoto')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('action', 'upload_galeria');
    formData.append('titulo', document.getElementById('fotoTitulo').value);
    formData.append('descripcion', document.getElementById('fotoDescripcion').value);
    formData.append('imagen', document.getElementById('fotoImagen').files[0]);
    
    const response = await fetch('admin_api.php', { method: 'POST', body: formData });
    const data = await response.json();
    if (data.success) {
        location.reload();
    } else {
        alert('Error: ' + data.error);
    }
});

// Eliminar foto de galería
document.querySelectorAll('.btn-delete-galeria').forEach(btn => {
    btn.addEventListener('click', async () => {
        if (confirm('¿Eliminar esta foto permanentemente?')) {
            const id = btn.dataset.id;
            const formData = new FormData();
            formData.append('action', 'delete_galeria');
            formData.append('id', id);
            
            const response = await fetch('admin_api.php', { method: 'POST', body: formData });
            const data = await response.json();
            if (data.success) {
                btn.closest('.galeria-item').remove();
            } else {
                alert('Error al eliminar');
            }
        }
    });
});

// ========== FUNCIONES PARA MARCAS ==========
const btnAgregarMarca = document.getElementById('btnAgregarMarca');
const modalMarca = document.getElementById('modalAgregarMarca');
const closeModalMarca = document.querySelector('.close-modal-marca');

if (btnAgregarMarca) {
    btnAgregarMarca.onclick = () => modalMarca.style.display = 'block';
}
if (closeModalMarca) {
    closeModalMarca.onclick = () => modalMarca.style.display = 'none';
}

document.getElementById('formAgregarMarca')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('action', 'upload_marca');
    formData.append('nombre', document.getElementById('marcaNombre').value);
    formData.append('logo', document.getElementById('marcaLogo').files[0]);
    
    const response = await fetch('admin_api.php', { method: 'POST', body: formData });
    const data = await response.json();
    if (data.success) {
        location.reload();
    } else {
        alert('Error: ' + data.error);
    }
});

// Cambiar logo de marca
const modalLogo = document.getElementById('modalCambiarLogo');
const closeModalLogo = document.querySelector('.close-modal-logo');

document.querySelectorAll('.btn-cambiar-logo').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('marcaId').value = btn.dataset.id;
        modalLogo.style.display = 'block';
    });
});

if (closeModalLogo) {
    closeModalLogo.onclick = () => modalLogo.style.display = 'none';
}

document.getElementById('formCambiarLogo')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('action', 'cambiar_logo');
    formData.append('id', document.getElementById('marcaId').value);
    formData.append('logo', document.getElementById('nuevoLogo').files[0]);
    
    const response = await fetch('admin_api.php', { method: 'POST', body: formData });
    const data = await response.json();
    if (data.success) {
        location.reload();
    } else {
        alert('Error: ' + data.error);
    }
});

// Eliminar marca
document.querySelectorAll('.btn-delete-marca').forEach(btn => {
    btn.addEventListener('click', async () => {
        if (confirm('¿Eliminar esta marca?')) {
            const id = btn.dataset.id;
            const formData = new FormData();
            formData.append('action', 'delete_marca');
            formData.append('id', id);
            
            const response = await fetch('admin_api.php', { method: 'POST', body: formData });
            const data = await response.json();
            if (data.success) {
                btn.closest('.marca-item').remove();
            } else {
                alert('Error al eliminar');
            }
        }
    });
});
<?php endif; ?>
</script>
</body>
</html>