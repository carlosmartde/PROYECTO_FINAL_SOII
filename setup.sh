#!/bin/bash

# ==============================================================================
# Script de Despliegue Automatizado - Agenda de Contactos (Laravel & MariaDB)
# Compatible con: Debian y Kali Linux
# ==============================================================================

# Colores para salida en consola
GREEN='\033[0;32m'
RED='\033[0;31m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${BLUE}======================================================================${NC}"
echo -e "${BLUE}        Instalador y Configuración Local - Agenda de Contactos        ${NC}"
echo -e "${BLUE}======================================================================${NC}"
echo -e "Este script instalará las dependencias necesarias de PHP, MariaDB y"
echo -e "configurará la aplicación para ejecutarse localmente en Debian/Kali Linux."
echo ""

# Verificar si el script se ejecuta como Root/Sudo
if [ "$EUID" -ne 0 ]; then
  echo -e "${RED}[ERROR] Por favor, ejecuta este script usando sudo:${NC}"
  echo -e "sudo bash setup.sh"
  exit 1
fi

# 1. Actualizar repositorio e instalar dependencias
echo -e "${YELLOW}[1/7] Actualizando repositorios e instalando paquetes necesarios...${NC}"
apt update
apt install -y php-cli php-mysql php-xml php-mbstring php-curl php-zip php-gd mariadb-server mariadb-client composer curl unzip

if [ $? -ne 0 ]; then
    echo -e "${RED}[ERROR] Ocurrió un error al instalar los paquetes. Verifica tu conexión de red.${NC}"
    exit 1
fi
echo -e "${GREEN}[OK] Dependencias del sistema instaladas correctamente.${NC}"
echo ""

# 2. Iniciar y habilitar MariaDB
echo -e "${YELLOW}[2/7] Iniciando y configurando el servicio de MariaDB...${NC}"
systemctl start mariadb
systemctl enable mariadb
echo -e "${GREEN}[OK] Servicio MariaDB en ejecución.${NC}"
echo ""

# 3. Crear Base de Datos y Usuario en MariaDB
echo -e "${YELLOW}[3/7] Creando base de datos 'agenda' y credenciales...${NC}"
DB_NAME="agenda"
DB_USER="agenda_user"
DB_PASS="agenda_pass"

# Crear base de datos, usuario y otorgar permisos
mysql -u root -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME};"
mysql -u root -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
mysql -u root -e "GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';"
mysql -u root -e "FLUSH PRIVILEGES;"

if [ $? -ne 0 ]; then
    echo -e "${RED}[ERROR] No se pudo crear la base de datos en MariaDB. Verifica los permisos de root.${NC}"
    exit 1
fi
echo -e "${GREEN}[OK] Base de datos y usuario creados con éxito.${NC}"
echo ""

# 4. Configurar variables de entorno (.env)
echo -e "${YELLOW}[4/7] Configurando el archivo de entorno de Laravel (.env)...${NC}"
if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        echo -e "${BLUE}Copiado .env.example a .env${NC}"
    else
        echo -e "${RED}[ERROR] No se encuentra .env.example para generar el archivo .env${NC}"
        exit 1
    fi
fi

# Cambiar credenciales de base de datos en el archivo .env
sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=mysql/g' .env
sed -i 's/DB_HOST=.*/DB_HOST=127.0.0.1/g' .env
sed -i 's/DB_PORT=.*/DB_PORT=3306/g' .env
sed -i 's/DB_DATABASE=.*/DB_DATABASE='"$DB_NAME"'/g' .env
sed -i 's/DB_USERNAME=.*/DB_USERNAME='"$DB_USER"'/g' .env
sed -i 's/DB_PASSWORD=.*/DB_PASSWORD='"$DB_PASS"'/g' .env

echo -e "${GREEN}[OK] Archivo .env configurado para MariaDB.${NC}"
echo ""

# 5. Instalar dependencias de Composer
echo -e "${YELLOW}[5/7] Instalando dependencias de PHP vía Composer...${NC}"
# Ejecutar como usuario no root si es posible (obteniendo el usuario que invocó sudo)
ACTUAL_USER=${SUDO_USER:-root}
if [ "$ACTUAL_USER" != "root" ]; then
    sudo -u $ACTUAL_USER composer install --no-interaction --prefer-dist --optimize-autoloader
else
    composer install --no-interaction --prefer-dist --optimize-autoloader --allow-root
fi

if [ $? -ne 0 ]; then
    echo -e "${RED}[ERROR] Error durante la instalación de dependencias con Composer.${NC}"
    exit 1
fi
echo -e "${GREEN}[OK] Composer completado.${NC}"
echo ""

# 6. Generar claves y ejecutar migraciones/seeders
echo -e "${YELLOW}[6/7] Generando clave de aplicación y ejecutando base de datos...${NC}"
if [ "$ACTUAL_USER" != "root" ]; then
    sudo -u $ACTUAL_USER php artisan key:generate
    sudo -u $ACTUAL_USER php artisan migrate:fresh --seed --force
    sudo -u $ACTUAL_USER php artisan storage:link
else
    php artisan key:generate
    php artisan migrate:fresh --seed --force --allow-root
    php artisan storage:link
fi

if [ $? -ne 0 ]; then
    echo -e "${RED}[ERROR] Error al migrar y sembrar la base de datos.${NC}"
    exit 1
fi
echo -e "${GREEN}[OK] Base de datos configurada y sembrada con datos de prueba.${NC}"
echo ""

# 7. Finalización y Lanzamiento
echo -e "${GREEN}======================================================================${NC}"
echo -e "${GREEN}     ¡DESPLIEGUE EXITOSO! La aplicación está lista para usarse.     ${NC}"
echo -e "${GREEN}======================================================================${NC}"
echo -e "Puedes ingresar con las siguientes cuentas de prueba:"
echo -e "  - ${YELLOW}Administrador:${NC} admin@agenda.local | Contraseña: password123"
echo -e "  - ${YELLOW}Usuario Estándar:${NC} user@agenda.local | Contraseña: password123"
echo ""
echo -e "${BLUE}Iniciando el servidor de desarrollo local...${NC}"
echo -e "Abre en tu navegador la siguiente dirección: ${GREEN}http://localhost:8000${NC}"
echo -e "Presiona CTRL+C para detener el servidor."
echo ""

if [ "$ACTUAL_USER" != "root" ]; then
    sudo -u $ACTUAL_USER php artisan serve --host=0.0.0.0 --port=8000
else
    php artisan serve --host=0.0.0.0 --port=8000
fi
