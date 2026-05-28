# Sistema de Gestión de Cursos - PHP MVC

Sistema robusto y seguro para la gestión de cursos, profesores, espacios y alquileres con arquitectura MVC.

## ✨ Características Principales

### 🔐 Seguridad
- Variables de entorno (.env) para credenciales
- Protección CSRF en todos los formularios
- Hash bcrypt para contraseñas y respuestas de seguridad
- Regeneración de sesión contra fijación
- Validación completa de uploads (MIME, extensión, tamaño)
- Prepared Statements en todas las consultas SQL
- Ocultamiento de errores en producción

### 🏗️ Arquitectura
- Patrón MVC (Model-View-Controller)
- Autoloading PSR-4
- Separación de responsabilidades
- Código modular y mantenible

### 💾 Base de Datos
- Schema normalizado con foreign keys
- Tipos DECIMAL(10,2) para valores monetarios
- Índices optimizados para consultas frecuentes
- Columnas de auditoría (created_at, updated_at)
- Bitácora mejorada con IP y user agent

### 🎨 Frontend
- CSS externo organizado
- Validación JavaScript del lado del cliente
- Diseño responsive
- Accesibilidad (labels, ARIA attributes)
- Extensiones PHP: PDO, pdo_mysql, fileinfo

## 🔧 Instalación

### 1. Clonar el repositorio
```bash
cd /workspace
```

### 2. Configurar variables de entorno
Copiar el archivo de ejemplo y ajustar los valores:
```bash
cp .env.example .env
```

Editar `.env` con tus credenciales:
```env
DB_HOST=localhost
DB_NAME=proyecto
DB_USER=tu_usuario
DB_PASS=tu_contraseña
DB_CHARSET=utf8mb4
APP_URL=http://localhost
APP_SECRET=cambia_esta_clave_secreta
MAX_FILE_SIZE=5242880
ALLOWED_EXTENSIONS=jpg,jpeg,png,gif,webp
SESSION_LIFETIME=3600
```

### 3. Importar la base de datos
```bash
mysql -u tu_usuario -p proyecto < BD/proyecto.sql
```

### 4. Configurar permisos
Asegurar que el servidor web tenga permisos de escritura en:
- `img_cursos/`
- `.env` (solo lectura después de configurar)

### 5. Acceder al sistema
- URL principal: `http://localhost/pagina14.php`
- Login admin: `http://localhost/Backend%20php/login.php`

## 🛡️ Medidas de Seguridad Implementadas

| Medida | Descripción |
|--------|-------------|
| 🔐 Hash de contraseñas | bcrypt con PASSWORD_DEFAULT |
| 🛡️ Protección CSRF | Tokens únicos por sesión |
| 🔄 Regeneración de sesión | Previene fijación de sesión |
| 📝 Validación de uploads | Verificación de tipo MIME y extensión |
| 🚫 Prepared Statements | Previene inyección SQL |
| 👁️ Ocultamiento de errores | Mensajes genéricos en producción |
| 📊 Bitácora | Registro de todas las acciones |
| 🔒 HttpOnly cookies | Previene XSS en cookies de sesión |

## 📁 Estructura del Proyecto

```
/workspace
├── .env                 # Variables de entorno (NO versionar)
├── .env.example         # Ejemplo de variables de entorno
├── .gitignore           # Archivos ignorados por Git
├── README.md            # Este archivo
├── BD/
│   └── proyecto.sql     # Schema de la base de datos
├── Backend php/
│   ├── config.php       # Configuración global y utilidades
│   ├── conexion.php     # Conexión segura a BD
│   ├── login.php        # Autenticación
│   ├── logout.php       # Cierre de sesión
│   ├── admin11.php      # Panel de administración
│   ├── profesores.php   # Gestión de profesores
│   ├── bitacora.php     # Vista de bitácora
│   └── ...              # Otros módulos
├── css/
│   ├── ad11.css         # Estilos del panel admin
│   ├── formulario.css   # Estilos de formularios
│   └── ...              # Otras hojas de estilo
└── img_cursos/          # Imágenes de cursos subidas
```

## 🔑 Funcionalidades por Módulo

### Administración (admin11.php)
- ✅ Ver todos los usuarios registrados
- ✅ Gestionar cursos (crear, editar, eliminar)
- ✅ Subir imágenes para cursos con validación
- ✅ Ver inscritos por curso
- ✅ Gestionar servicios técnicos
- ✅ Gestionar alquiler de espacios
- ✅ Imprimir reportes de inscritos

### Autenticación (login.php)
- ✅ Inicio de sesión seguro
- ✅ Registro de nuevos administradores
- ✅ Recuperación de contraseña por pregunta de seguridad
- ✅ Protección CSRF en todos los formularios

### Profesores (profesores.php)
- ✅ CRUD de profesores
- ✅ Asignación a cursos

### Bitácora (bitacora.php)
- ✅ Registro automático de acciones
- ✅ Vista filtrable de eventos

## 🗄️ Esquema de Base de Datos

### Tablas Principales
- `usuario_admin`: Administradores con credenciales seguras
- `usuarios`: Usuarios regulares
- `cursos`: Cursos disponibles
- `profesores`: Profesores
- `espacios`: Espacios físicos
- `inscripciones`: Relación usuario-curso
- `soporte_tecnico`: Servicios técnicos
- `alquiler_espacios`: Alquileres de espacios
- `solicitudes_soporte`: Solicitudes de usuarios
- `solicitudes_alquiler`: Solicitudes de alquiler
- `bitacora`: Log de actividades

## 🐛 Solución de Problemas

### Error de conexión a la base de datos
1. Verificar credenciales en `.env`
2. Asegurar que la BD existe
3. Verificar que el usuario tiene permisos

### Error al subir imágenes
1. Verificar permisos en `img_cursos/`
2. Revisar `MAX_FILE_SIZE` en `.env`
3. Comprobar extensiones permitidas

### Sesión expira inmediatamente
1. Verificar configuración de sesiones en PHP
2. Revisar `SESSION_LIFETIME` en `.env`
3. Asegurar que las cookies están habilitadas

## 📝 Mejoras Futuras

- [ ] Implementar recuperación por email
- [ ] Agregar sistema de roles más granular
- [ ] Implementar API REST
- [ ] Agregar notificaciones por email
- [ ] Dashboard con estadísticas
- [ ] Exportación a PDF/Excel
- [ ] Sistema de mensajería interna

## 📄 Licencia

Este proyecto es de uso interno. Todos los derechos reservados.

## 👥 Contacto

Para soporte técnico, contactar al administrador del sistema.
