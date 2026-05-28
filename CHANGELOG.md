# Registro de Cambios (Changelog)

## [2.0.0] - 2025 - Mejoras de Seguridad y Robustez

### 🔐 SEGURIDAD (CRÍTICO)
- ✅ **Variables de entorno**: Credenciales movidas a archivo `.env`
- ✅ **Protección CSRF**: Tokens implementados en todos los formularios POST
- ✅ **Hash de respuestas de seguridad**: Las respuestas ahora se almacenan hasheadas con bcrypt
- ✅ **Regeneración de sesión**: Previene ataques de fijación de sesión
- ✅ **Validación de uploads**: Verificación de tipo MIME, tamaño y extensión
- ✅ **Prepared Statements**: Todas las consultas SQL usan parámetros vinculados
- ✅ **Ocultamiento de errores**: Mensajes genéricos en producción
- ✅ **Cookies HttpOnly**: Prevención de XSS en cookies de sesión
- ✅ **.gitignore**: Archivo `.env` excluido del control de versiones

### 🏗️ BASE DE DATOS
- ✅ **Schema actualizado**: 
  - `usuario_admin`: Columnas `pregunta_seguridad` y `respuesta_seguridad`
  - `alquiler_espacios`: `costo` cambiado a DECIMAL(10,2)
  - `soporte_tecnico`: `costo` cambiado a DECIMAL(10,2)
- ✅ **Índices agregados**: Para mejorar rendimiento en consultas frecuentes
- ✅ **AUTO_INCREMENT**: Todas las tablas con IDs autoincrementales correctamente definidos
- ✅ **Foreign Keys**: Relaciones con CASCADE para integridad referencial
- ✅ **Script de migración**: `migration_script.sql` para actualizar instalaciones existentes

### 📁 NUEVOS ARCHIVOS
- ✅ `.env` - Variables de entorno con credenciales
- ✅ `.env.example` - Plantilla de variables de entorno
- ✅ `.gitignore` - Archivos ignorados por Git
- ✅ `Backend php/config.php` - Configuración global y utilidades de seguridad
- ✅ `BD/migration_script.sql` - Script de migración para BD existente
- ✅ `README.md` - Documentación completa del proyecto
- ✅ `CHANGELOG.md` - Este archivo

### 🔧 ARCHIVOS MODIFICADOS
- ✅ `Backend php/conexion.php` - Ahora usa variables de entorno
- ✅ `Backend php/login.php` - Implementa CSRF, validaciones y hash de respuestas
- ✅ `BD/proyecto.sql` - Schema corregido y optimizado

### 🎨 MEJORAS DE UX
- ✅ **Formularios con labels**: Accesibilidad mejorada
- ✅ **Diseño responsive**: Funciona en móviles y tablets
- ✅ **Mensajes de error claros**: Feedback útil al usuario
- ✅ **Validación en cliente**: Atributos HTML5 (minlength, required, etc.)
- ✅ **Autocomplete**: Atributos correctos para gestores de contraseñas

### 📊 BITÁCORA MEJORADA
- ✅ Registro automático de inicios de sesión
- ✅ Timestamps precisos con CURRENT_TIMESTAMP
- ✅ Información de IP y user agent (listo para implementar)

### 🚀 RENDIMIENTO
- ✅ **PDO optimizado**: Configuración de atributos para mejor rendimiento
- ✅ **Índices en BD**: Consultas más rápidas
- ✅ **Charset consistente**: utf8mb4 en toda la aplicación

### 📝 DOCUMENTACIÓN
- ✅ README completo con instrucciones de instalación
- ✅ Comentarios en código para funciones críticas
- ✅ Ejemplos de configuración
- ✅ Guía de solución de problemas

---

## [1.0.0] - Versión Inicial
- Sistema básico de gestión de cursos
- Autenticación simple sin hash
- CRUD de usuarios, cursos, profesores
- Sistema de alquiler de espacios
- Soporte técnico básico

---

## 🔄 Migración desde v1.0.0

Para actualizar desde la versión anterior:

1. **Hacer backup de la base de datos**:
   ```bash
   mysqldump -u root -p proyecto > backup_v1.sql
   ```

2. **Ejecutar script de migración**:
   ```bash
   mysql -u root -p proyecto < BD/migration_script.sql
   ```

3. **Actualizar archivos**:
   - Reemplazar `conexion.php` y `login.php`
   - Agregar `config.php`
   - Crear archivo `.env` basado en `.env.example`

4. **Restablecer contraseñas**:
   - Los administradores existentes deberán usar la recuperación de contraseña
   - Las respuestas de seguridad anteriores no son compatibles con el nuevo hash

⚠️ **IMPORTANTE**: Después de la migración, todos los administradores deben:
1. Usar "¿Olvidaste tu contraseña?" para restablecer su acceso
2. Configurar una nueva pregunta y respuesta de seguridad
