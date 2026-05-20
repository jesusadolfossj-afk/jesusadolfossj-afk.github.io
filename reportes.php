<?php
// reportes.php - Módulo de reportes con MySQL
require_once 'config.php';

// Procesar envío
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_reporte'])) {
    $nombre = trim($_POST['nombre_reporte']);
    $email = trim($_POST['email_reporte']);
    $tipo = trim($_POST['tipo_reporte']);
    $descripcion = trim($_POST['descripcion_reporte']);
    
    if (!empty($nombre) && !empty($email) && !empty($descripcion)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO reportes (nombre, email, tipo, descripcion) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $email, $tipo, $descripcion]);
            echo '<div class="mensaje-exito">✅ Reporte enviado correctamente. Nuestro equipo lo atenderá pronto.</div>';
        } catch (Exception $e) {
            echo '<div class="mensaje-exito" style="background:#ffe0b3; color:#a65500;">⚠️ Error al guardar, intente nuevamente.</div>';
        }
    } else {
        echo '<div class="mensaje-exito" style="background:#ffe0b3; color:#a65500;">⚠️ Complete todos los campos requeridos.</div>';
    }
}
?>

<div class="report-form-area">
    <h3>📝 Nuevo reporte</h3>
    <form method="POST" action="">
        <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" name="nombre_reporte" required placeholder="Ej: Carlos Pérez">
        </div>
        <div class="form-group">
            <label>Correo electrónico</label>
            <input type="email" name="email_reporte" required placeholder="cliente@zacinet.com">
        </div>
        <div class="form-group">
            <label>Tipo de reporte</label>
            <select name="tipo_reporte">
                <option value="Fallo de cámara">Fallo de cámara</option>
                <option value="Internet lento">Internet lento</option>
                <option value="Corte de servicio">Corte de servicio</option>
                <option value="Instalación">Solicitud de instalación</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div class="form-group">
            <label>Descripción detallada</label>
            <textarea name="descripcion_reporte" rows="3" required placeholder="Describa el problema..."></textarea>
        </div>
        <button type="submit" name="enviar_reporte" class="btn-red">Enviar reporte</button>
    </form>

    <?php
    // Mostrar últimos 5 reportes
    try {
        $stmt = $pdo->query("SELECT id, nombre, tipo, descripcion, fecha FROM reportes ORDER BY id DESC LIMIT 5");
        $reportes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($reportes) > 0) {
            echo '<h3 style="margin-top: 2rem;">📌 Últimos reportes registrados</h3>';
            echo '<table class="report-table">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Descripción corta</th><th>Fecha</th></tr>
                    </thead>
                    <tbody>';
            foreach ($reportes as $rep) {
                $descCorta = strlen($rep['descripcion']) > 45 ? substr($rep['descripcion'], 0, 45) . '…' : $rep['descripcion'];
                echo '<tr>
                        <td>' . htmlspecialchars($rep['id']) . '</td>
                        <td>' . htmlspecialchars($rep['nombre']) . '</td>
                        <td>' . htmlspecialchars($rep['tipo']) . '</td>
                        <td>' . htmlspecialchars($descCorta) . '</td>
                        <td>' . date('d/m H:i', strtotime($rep['fecha'])) . '</td>
                    </tr>';
            }
            echo '</tbody>
                </table>
                <p style="font-size:0.8rem; margin-top:8px;">⬆️ Historial reciente</p>';
        } else {
            echo '<p style="margin-top:1rem; background:#eef2f5; padding:0.8rem; border-radius:1rem;">📭 No hay reportes aún. ¡Sé el primero en reportar!</p>';
        }
    } catch (Exception $e) {
        echo '<p style="margin-top:1rem;">⚠️ No se pudo cargar el historial.</p>';
    }
    ?>
</div>

<style>
    .report-form-area {
        background: #f1f9fe;
        padding: 1.5rem;
        border-radius: 1.5rem;
        margin-top: 1rem;
    }
    .form-group {
        margin-bottom: 1.2rem;
    }
    label {
        font-weight: 600;
        color: #135b7a;
    }
    input, textarea, select {
        width: 100%;
        padding: 0.8rem;
        border-radius: 1rem;
        border: 1px solid #bdd4e4;
        font-family: inherit;
        margin-top: 0.3rem;
    }
    input:focus, textarea:focus {
        border-color: #d62828;
        outline: none;
        box-shadow: 0 0 0 2px rgba(214,40,40,0.2);
    }
    .btn-red {
        background: #d62828;
        color: white;
        border: none;
        padding: 0.7rem 1.8rem;
        border-radius: 2rem;
        font-weight: bold;
        cursor: pointer;
    }
    .btn-red:hover {
        background: #b11f1f;
        transform: scale(1.02);
    }
    .mensaje-exito {
        background: #c8e9d0;
        color: #155724;
        padding: 0.8rem;
        border-radius: 1rem;
        margin-top: 1rem;
    }
    .report-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 1rem;
        overflow: hidden;
        margin-top: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .report-table th, .report-table td {
        padding: 0.8rem;
        text-align: left;
        border-bottom: 1px solid #e2edf2;
    }
    .report-table th {
        background: #0a5c8e;
        color: white;
    }
</style>