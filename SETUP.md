# Configuración del Proyecto

Este documento contiene las instrucciones para configurar el proyecto correctamente después de clonarlo.

## Pasos Iniciales

### 1. Instalar Dependencias PHP
```bash
composer install
```

### 2. Instalar Dependencias Node.js
```bash
npm install
```

### 3. Crear el archivo .env
```bash
cp .env.example .env
```

### 4. Generar la APP_KEY
```bash
php artisan key:generate
```

### 5. Crear la base de datos SQLite
```bash
touch database/database.sqlite
```

### 6. Ejecutar migraciones
```bash
php artisan migrate
```

### 7. (Opcional) Ejecutar seeders
```bash
php artisan db:seed
```

## Desarrollo

Para iniciar el servidor de desarrollo:

```bash
# En una terminal: servidor Laravel
php artisan serve

# En otra terminal: compilación Vite
npm run dev
```

## Deployment

Para preparar el proyecto para producción:

```bash
# Compilar assets
npm run build

# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Notas

- El archivo `.env` contiene datos sensibles y **nunca debe ser commiteado** a git
- El archivo `.env.example` sirve como plantilla para nuevas instalaciones
- El directorio `node_modules` y `vendor` están excluidos de git según `.gitignore`
- La base de datos SQLite será creada en `database/database.sqlite`
