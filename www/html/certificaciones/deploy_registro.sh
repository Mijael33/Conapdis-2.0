#!/usr/bin/env bash
# Script para actualizar la carpeta de registro con el contenido de dist
# Este script:
# 1. Hace pull del repositorio
# 2. Compila los archivos con Grunt
# 3. Copia los archivos compilados a la carpeta registro

set -euo pipefail  # Salir si hay algún error

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="${DEPLOY_PROJECT_DIR:-$SCRIPT_DIR}"
DEFAULT_TARGET_DIR="/var/www/html/registro"
TARGET_DIR="${DEPLOY_TARGET_DIR:-$DEFAULT_TARGET_DIR}"

if [ ! -w "$TARGET_DIR" ] 2>/dev/null; then
    if mkdir -p "$TARGET_DIR" 2>/dev/null; then
        echo "Usando directorio destino: $TARGET_DIR"
    else
        FALLBACK_TARGET_DIR="$PROJECT_DIR/registro"
        mkdir -p "$FALLBACK_TARGET_DIR"
        TARGET_DIR="$FALLBACK_TARGET_DIR"
        echo "La ruta $DEFAULT_TARGET_DIR no es escribible; usando $TARGET_DIR"
    fi
else
    mkdir -p "$TARGET_DIR"
fi

echo "========================================="
echo "Iniciando despliegue..."
echo "========================================="
echo "Directorio del proyecto: $PROJECT_DIR"
echo "Directorio destino: $TARGET_DIR"

# Cambiar al directorio del proyecto
echo "Cambiando al directorio del proyecto..."
cd "$PROJECT_DIR" || exit 1

# Actualizar el repositorio
echo "Haciendo pull del repositorio..."
git pull || {
    echo "ERROR: No se pudo hacer pull del repositorio"
    exit 1
}

# Verificar que node y npm estén disponibles
if ! command -v node &> /dev/null; then
    echo "ERROR: Node.js no está instalado o no está en el PATH"
    exit 1
fi

if ! command -v npm &> /dev/null; then
    echo "ERROR: npm no está instalado o no está en el PATH"
    exit 1
fi

# Verificar que Grunt esté disponible
if ! command -v grunt &> /dev/null; then
    echo "ERROR: Grunt no está instalado. Instalando dependencias..."
    npm install || {
        echo "ERROR: No se pudieron instalar las dependencias"
        exit 1
    }
    
    # Verificar si grunt está en node_modules/.bin
    if [ ! -f "./node_modules/.bin/grunt" ]; then
        echo "ERROR: Grunt no se encuentra después de instalar dependencias"
        exit 1
    fi
    
    # Usar grunt desde node_modules si no está en PATH
    GRUNT_CMD="./node_modules/.bin/grunt"
else
    GRUNT_CMD="grunt"
fi

# Instalar dependencias si node_modules no existe o package.json cambió
if [ ! -d "node_modules" ] || [ "package.json" -nt "node_modules" ]; then
    echo "Instalando/actualizando dependencias npm..."
    npm install || {
        echo "ERROR: No se pudieron instalar las dependencias"
        exit 1
    }
fi

# Compilar los archivos con Grunt
echo "Compilando archivos con Grunt..."
$GRUNT_CMD || {
    echo "ERROR: La compilación con Grunt falló"
    exit 1
}

# Verificar que dist/ existe y tiene contenido
if [ ! -d "dist" ]; then
    echo "ERROR: La carpeta dist/ no existe después de la compilación"
    exit 1
fi

if [ -z "$(ls -A dist)" ]; then
    echo "ERROR: La carpeta dist/ está vacía después de la compilación"
    exit 1
fi

# Copiar archivos de dist/ a registro/
echo "Copiando archivos de dist/ a $TARGET_DIR/ ..."
rsync -av --delete "$PROJECT_DIR/dist/" "$TARGET_DIR/" || {
    echo "ERROR: No se pudieron copiar los archivos"
    exit 1
}

echo "========================================="
echo "¡Despliegue completado exitosamente!"
echo "========================================="
