#!/bin/bash

# Directorio donde se clona el repositorio
deploy_dir="/var/www/html/conapdis"

# Ingresar al directorio del proyecto
cd $deploy_dir

# Extraer los cambios de la rama
git fetch origin Master
if [ $? -ne 0 ]; then
  echo "Error al ejecutar git fetch origin"
  exit 1
fi
git checkout Master
git pull

# Reiniciar el servidor web
sudo systemctl restart apache2
