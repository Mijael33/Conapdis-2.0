# Instrucciones de Despliegue - deploy_registro.sh

## Script Actualizado

El script `deploy_registro.sh` ahora incluye:
1. ✅ Pull del repositorio Git
2. ✅ Compilación automática con Grunt
3. ✅ Copia de archivos compilados a la carpeta registro

## Configuración en el Servidor

### Paso 1: Hacer el script ejecutable

```bash
chmod +x /var/www/html/certificaciones/deploy_registro.sh
```

### Paso 2: Configurar permisos

Asegúrate de que el usuario que ejecutará el script tenga permisos para:
- Hacer `git pull` en el repositorio
- Ejecutar `npm install` y `grunt`
- Escribir en `/var/www/html/registro/`

### Paso 3: Opciones de Ejecución

#### Opción A: Ejecución Manual

Ejecutar manualmente cuando necesites actualizar:

```bash
/var/www/html/certificaciones/deploy_registro.sh
```

#### Opción B: Cron Job (Ejecución Automática)

Agregar un cron job para ejecutar el script periódicamente:

```bash
# Editar crontab
crontab -e

# Ejecutar cada día a las 2:00 AM
0 2 * * * /var/www/html/certificaciones/deploy_registro.sh >> /var/log/deploy_registro.log 2>&1

# Ejecutar cada hora
0 * * * * /var/www/html/certificaciones/deploy_registro.sh >> /var/log/deploy_registro.log 2>&1

# Ejecutar cada 30 minutos
*/30 * * * * /var/www/html/certificaciones/deploy_registro.sh >> /var/log/deploy_registro.log 2>&1
```

#### Opción C: Webhook de Git (Recomendado)

Configurar un webhook para que se ejecute automáticamente cuando hay un push al repositorio.

**En GitHub/GitLab/Bitbucket:**

1. Crear un endpoint que ejecute el script
2. Configurar el webhook para llamar a ese endpoint

**Ejemplo con PHP (webhook.php):**

```php
<?php
// webhook.php - Colocar en /var/www/html/certificaciones/
header('Content-Type: application/json');

// Validar que es una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Opcional: Validar token para seguridad
$token = $_GET['token'] ?? '';
$expected_token = 'TU_TOKEN_SECRETO'; // Cambiar esto

if ($token !== $expected_token) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Ejecutar el script de despliegue
$output = [];
$return_var = 0;
exec('/var/www/html/certificaciones/deploy_registro.sh 2>&1', $output, $return_var);

if ($return_var === 0) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Deployment completed successfully',
        'output' => implode("\n", $output)
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Deployment failed',
        'output' => implode("\n", $output)
    ]);
}
```

**URL del webhook en GitHub:**
```
http://tudominio.com/certificaciones/webhook.php?token=TU_TOKEN_SECRETO
```

#### Opción D: SSH Command Directo

Si tienes acceso SSH, puedes ejecutar directamente:

```bash
ssh usuario@servidor "/var/www/html/certificaciones/deploy_registro.sh"
```

## Requisitos Previos

Asegúrate de que el servidor tenga instalado:

- ✅ Git
- ✅ Node.js (versión 14 o superior)
- ✅ npm
- ✅ rsync
- ✅ Permisos de escritura en `/var/www/html/registro/`

## Verificación

Después de ejecutar el script, verifica que:

1. Los archivos se compilaron correctamente en `dist/`
2. Los archivos se copiaron a `/var/www/html/registro/`
3. La aplicación funciona correctamente en la carpeta registro

## Logs

Para ver los logs del despliegue si usas cron:

```bash
tail -f /var/log/deploy_registro.log
```

## Solución de Problemas

### Error: "Node.js no está instalado"
```bash
# Instalar Node.js (Ubuntu/Debian)
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Verificar instalación
node --version
npm --version
```

### Error: "Grunt no está instalado"
```bash
cd /var/www/html/certificaciones
npm install
```

### Error: "No se puede hacer pull"
```bash
# Verificar que el repositorio está configurado
cd /var/www/html/certificaciones
git remote -v

# Verificar permisos
ls -la /var/www/html/certificaciones/.git
```

### Error: "No se pueden copiar archivos"
```bash
# Verificar permisos en la carpeta destino
ls -la /var/www/html/registro/

# Ajustar permisos si es necesario
sudo chown -R www-data:www-data /var/www/html/registro/
sudo chmod -R 755 /var/www/html/registro/
```

