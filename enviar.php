<?php
// 1. Configurar la dirección a donde llegará el correo corporativo
$correo_destino = "ggonzalez@gggcontadores.com"; // <-- Cambia esto por tu correo real de recepción
$asunto_correo = "Consulta Guillermo González Garza y Asociados SC";

// 2. Validar que la petición sea realmente por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Recoger y sanitizar los datos para evitar inyecciones de código (Seguridad)
    $nombre   = strip_tags(trim($_POST["nombre"]));
    $correo   = filter_var(trim($_POST["correo"]), FILTER_SANITIZE_EMAIL);
    $telefono = isset($_POST["telefono"]) ? strip_tags(trim($_POST["telefono"])) : "No proporcionado";
    $mensaje  = htmlspecialchars(trim($_POST["mensaje"]));

    // Validar campos obligatorios de respaldo
    if (empty($nombre) || empty($mensaje) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Por favor complete todos los campos requeridos correctamente.";
        exit;
    }

    // 4. Construir la estructura del correo en formato HTML elegante
    $contenido_html = "
    <html>
    <head>
        <title>Nueva Consulta Web</title>
    </head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #334155; background-color: #f8fafc; padding: 20px;'>
        <div style='max-w-xl; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);'>
            <h2 style='color: #0284c7; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px;'>Formulario de Contacto</h2>
            <p><strong>Nombre del Prospecto:</strong> {$nombre}</p>
            <p><strong>Correo Electrónico:</strong> <a href='mailto:{$correo}'>{$correo}</a></p>
            <p><strong>Teléfono:</strong> {$telefono}</p>
            <div style='margin-top: 20px; padding: 15px; background: #f1f5f9; border-radius: 8px;'>
                <strong>Mensaje o Requerimiento:</strong><br>
                " . nl2br($mensaje) . "
            </div>
            <p style='font-size: 11px; color: #94a3b8; margin-top: 30px; text-align: center;'>Este correo fue generado automáticamente desde la sección de contacto del sitio web corporativo (2026).</p>
        </div>
    </body>
    </html>
    ";

    // 5. Configurar los encabezados (Headers) para envío de email HTML
    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    // Esto hace que cuando le des 'Responder' en tu correo, le responda directo al cliente
    $headers .= "From: GGG Web <no-reply@gggcontadores.com>" . "\r\n";
    $headers .= "Reply-To: {$correo}" . "\r\n";

    // 6. Ejecutar el envío mediante la función de servidor
    if (mail($correo_destino, $asunto_correo, $contenido_html, $headers)) {
        http_response_code(200);
        echo "Mensaje enviado con éxito.";
    } else {
        http_response_code(500);
        echo "Error interno del servidor al intentar enviar el correo.";
    }

} else {
    // Si intentan entrar directo al archivo por URL, bloquearlos
    http_response_code(403);
    echo "Acceso denegado.";
}
?>