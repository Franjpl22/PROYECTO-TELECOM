# Análisis Completo del Sistema - CIS Y TELECOM

## 📋 Resumen Ejecutivo

**Sistema de Gestión de Cursos y Servicios (CIS Y TELECOM)**

Este es un sistema web desarrollado en PHP para la gestión de cursos, servicios técnicos y alquiler de espacios de la Universidad UPTAG. El sistema permite a los usuarios inscribirse en cursos, solicitar servicios de mantenimiento técnico y alquilar espacios físicos, mientras que los administradores pueden gestionar todos estos recursos desde un panel de control.

---

## 🏗️ Arquitectura del Sistema

### 1. **Patrón de Diseño**
- **Arquitectura MVC (Model-View-Controller)** implementada parcialmente
- **Autoloading PSR-4** para carga automática de clases
- **Singleton Pattern** en la clase Database para conexión única a BD

### 2. **Estructura de Directorios**

```
/workspace
├── 📁 BD/                          # Scripts de base de datos
│   ├── proyecto.sql                # Schema principal con datos de ejemplo
│   ├── proyectonn.sql              # Schema alternativo
│   ├── migration_script.sql        # Script de migración
│   └── migration_complete.sql      # Migración completa
│
├── 📁 Backend php/                 # Controladores y vistas legacy
│   ├── config.php                  # Configuración global y utilidades
│   ├── conexion.php                # Conexión PDO a base de datos
│   ├── login.php                   # Autenticación (versión legacy)
│   ├── logout.php                  # Cierre de sesión
│   ├── admin11.php                 # Panel administrativo principal
│   ├── pagina14.php                # Página pública de cursos
│   ├── profesores.php              # Gestión de profesores
│   ├── bitacora.php                # Vista de bitácora de auditoría
│   ├── formulario.php              # Formulario de inscripción
│   ├── existe.php                  # Verificación de usuario
│   ├── editar12.php                # Edición de registros
│   ├── eliminar.php                # Eliminación de registros
│   ├── registerpost13.php          # Procesamiento de registro
│   ├── solicitar_soporte.php       # Solicitud de servicio técnico
│   ├── solicitar_alquiler.php      # Solicitud de alquiler
│   ├── procesar_servicio.php       # Procesamiento de servicios
│   └── ...                         # Otros módulos
│
├── 📁 Controllers/                 # Controladores MVC
│   ├── AuthController.php          # Autenticación y autorización
│   └── CursoController.php         # Gestión de cursos
│
├── 📁 Models/                      # Modelos de datos
│   ├── Database.php                # Singleton de conexión BD
│   ├── AdminUser.php               # Modelo de usuario administrador
│   └── Curso.php                   # Modelo de cursos
│
├── 📁 Views/                       # Vistas MVC
│   ├── login.view.php              # Vista de login
│   └── admin11.view.php            # (Pendiente de implementación completa)
│
├── 📁 css/                         # Hojas de estilo
│   ├── ad11.css                    # Estilos del panel admin
│   ├── formulario.css              # Estilos de formularios
│   ├── paginacis.css               # Estilos página principal
│   ├── servicios.css               # Estilos de servicios
│   ├── editar13.css                # Estilos de edición
│   └── form15.css                  # Estilos adicionales
│
├── 📁 public/                      # Recursos públicos
│   ├── css/styles.css              # Estilos globales
│   └── js/validation.js            # Validación JavaScript
│
├── 📁 img_cursos/                  # Imágenes de cursos
│   ├── curso_1.png, curso_2.jpg... # Imágenes por ID de curso
│   ├── html.jpg, redes.jpg...      # Imágenes genéricas
│   ├── UPTAG.JPG                   # Logo universidad
│   └── SPT.jpg                     # Imagen soporte técnico
│
├── autoload.php                    # Autoloader PSR-4 manual
├── composer.json                   # Dependencias Composer
├── .env.example                    # Ejemplo variables entorno
├── README.md                       # Documentación principal
├── CHANGELOG.md                    # Historial de cambios
└── SECURITY.md                     # Políticas de seguridad
```

---

## 💾 Base de Datos

### Esquema Relacional (MySQL/MariaDB)

#### **Tablas Principales:**

| Tabla | Descripción | Campos Clave |
|-------|-------------|--------------|
| `usuario_admin` | Administradores del sistema | ID, Usuario, Contraseña (hash), pregunta_seguridad, respuesta_seguridad (hash), reset_token, created_at, updated_at |
| `usuarios` | Usuarios regulares | CI_US (PK), nombre, apellido, email (unique) |
| `cursos` | Catálogo de cursos | id, nombre, cupos, IDC_espacio (FK), costo, fecha_inicio, fecha_fin, profesor_id (FK), descripcion, horario |
| `profesores` | Profesores disponibles | id, nombre, email |
| `espacios` | Espacios físicos | id, nombre, capacidad, evento |
| `inscripciones` | Relación usuario-curso | id, usuario_id (FK), curso_id (FK), fecha_registro |
| `soporte_tecnico` | Servicios de mantenimiento | id, tipo_mantenimiento, Fecha, costo |
| `alquiler_espacios` | Alquileres programados | id, ID_espacio (FK), Horario, evento, costo |
| `solicitudes_soporte` | Solicitudes de usuarios | id, Solicitante, Telefono, tipo_mantenimiento, Fecha, costo |
| `solicitudes_alquiler` | Solicitudes de alquiler | ID, Solicitante, Num_Telefono, evento, Horas |
| `bitacora` | Log de auditoría | id, usuario, accion, fecha (timestamp) |
| `asesorias` | Asesorías académicas | id, materia, fecha, costo |

### **Relaciones y Restricciones:**

```sql
-- Cursos → Espacios (CASCADE)
ALTER TABLE cursos ADD CONSTRAINT curso_espacio_ibfk_1 
  FOREIGN KEY (IDC_espacio) REFERENCES espacios(id) ON DELETE CASCADE

-- Cursos → Profesores (CASCADE)  
ALTER TABLE cursos ADD CONSTRAINT fk_profesor_curso
  FOREIGN KEY (profesor_id) REFERENCES profesores(id) ON DELETE CASCADE

-- Inscripciones → Usuarios (SET NULL on delete)
ALTER TABLE inscripciones ADD CONSTRAINT inscripciones_ibfk_1
  FOREIGN KEY (usuario_id) REFERENCES usuarios(CI_US) ON DELETE CASCADE ON UPDATE SET NULL

-- Inscripciones → Cursos (CASCADE)
ALTER TABLE inscripciones ADD CONSTRAINT inscripciones_ibfk_2
  FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE

-- Alquiler → Espacios (CASCADE)
ALTER TABLE alquiler_espacios ADD CONSTRAINT espacio_alquiler_ibfk_1
  FOREIGN KEY (ID_espacio) REFERENCES espacios(id) ON DELETE CASCADE
```

### **Índices Implementados:**
- Primary Keys en todas las tablas
- Unique Key en `usuario_admin.Usuario`
- Unique Key en `usuarios.email`
- Unique Key en `espacios.nombre`
- Composite Unique Key en `inscripciones(usuario_id, curso_id)`
- Index en `usuario_admin.idx_usuario`

---

## 🔐 Seguridad Implementada

### **Nivel de Aplicación:**

| Medida | Implementación | Estado |
|--------|---------------|---------|
| **Hash de Contraseñas** | `password_hash()` con `PASSWORD_DEFAULT` (bcrypt) | ✅ Completado |
| **Hash de Respuestas Seguridad** | `password_hash()` en minúsculas y trim | ✅ Completado |
| **Protección CSRF** | Tokens únicos por sesión con `generateCsrfToken()` | ⚠️ Parcial (solo en MVC) |
| **Regeneración de Sesión** | `session_regenerate_id(true)` en login | ⚠️ Solo en AuthController |
| **Prepared Statements** | PDO con parámetros enlazados | ⚠️ Mezclado (MVC sí, legacy no siempre) |
| **Sanitización de Inputs** | `htmlspecialchars()`, `trim()`, `stripslashes()` | ⚠️ Inconsistente |
| **Validación de Uploads** | MIME type, extensión, tamaño máximo | ⚠️ Solo en CursoController |
| **HttpOnly Cookies** | `ini_set('session.cookie_httponly', 1)` | ✅ Completado |
| **Ocultamiento de Errores** | `error_log()` + mensaje genérico en producción | ✅ Completado |
| **Bitácora de Auditoría** | Registro de todas las acciones con timestamp | ✅ Completado |

### **Vulnerabilidades Identificadas:**

1. **⚠️ Credenciales Hardcodeadas en Legacy**
   - Archivo: `/Backend php/login.php` (línea 15)
   ```php
   $pdo = new PDO('mysql:host=localhost;dbname=proyecto', 'root', '#123400');
   ```
   - **Riesgo**: Exposición de credenciales en control de versiones
   - **Recomendación**: Usar exclusivamente variables de entorno

2. **⚠️ CSRF No Implementado en Archivos Legacy**
   - Archivos como `admin11.php`, `formulario.php` no validan tokens CSRF
   - **Riesgo**: Ataques de Cross-Site Request Forgery
   - **Recomendación**: Extender validación CSRF a todos los formularios

3. **⚠️ Validación de Inputs Inconsistente**
   - Algunos archivos legacy usan `$_POST` directamente sin sanitizar
   - **Riesgo**: XSS almacenado o reflejado
   - **Recomendación**: Aplicar `sanitizeInput()` universalmente

4. **⚠️ Subida de Archivos sin Validación en Legacy**
   - `admin11.php` sube imágenes sin verificar MIME o tamaño
   ```php
   move_uploaded_file($_FILES['imagen']['tmp_name'], $destino);
   ```
   - **Riesgo**: Subida de archivos maliciosos
   - **Recomendación**: Usar `validateUpload()` de config.php

5. **⚠️ Ausencia de Rate Limiting**
   - No hay límite de intentos de login
   - **Riesgo**: Ataques de fuerza bruta
   - **Recomendación**: Implementar bloqueo temporal tras N intentos fallidos

6. **⚠️ Session Fixation Potencial**
   - No todos los puntos de entrada regeneran el session_id
   - **Recomendación**: Regenerar sesión en cada autenticación exitosa

---

## 🎯 Funcionalidades del Sistema

### **Módulo Público (pagina14.php)**

#### Para Usuarios No Autenticados:
- ✅ Visualizar catálogo completo de cursos
- ✅ Ver detalles: descripción, profesor, fechas, costo, cupos disponibles
- ✅ Inscribirse en cursos mediante formulario
- ✅ Solicitar servicio técnico (mantenimiento preventivo/correctivo)
- ✅ Solicitar alquiler de espacios
- ✅ Consultar servicios disponibles y precios

### **Módulo Administrativo (admin11.php)**

#### Requiere Autenticación:

**Gestión de Cursos:**
- ✅ CRUD completo de cursos (Crear, Leer, Actualizar, Eliminar)
- ✅ Subida de imágenes por curso con validación (MVC)
- ✅ Asignación de profesores a cursos
- ✅ Asignación de espacios físicos
- ✅ Visualización de inscritos por curso
- ✅ Impresión de reportes de inscritos

**Gestión de Profesores:**
- ✅ CRUD de profesores
- ✅ Listado con nombre y email
- ✅ Asignación múltiple por curso

**Gestión de Espacios:**
- ✅ CRUD de espacios (aulas, laboratorios, salones)
- ✅ Definición de capacidad máxima
- ✅ Tipos de eventos permitidos

**Gestión de Usuarios:**
- ✅ Visualización de todos los usuarios registrados
- ✅ Edición de datos de usuario
- ✅ Eliminación de usuarios (mantiene histórico de inscripciones)

**Servicios Técnicos:**
- ✅ Crear tipos de mantenimiento con costos
- ✅ Editar/eliminar servicios existentes
- ✅ Ver solicitudes de usuarios

**Alquiler de Espacios:**
- ✅ Programar alquileres con fecha/hora
- ✅ Asignar eventos a espacios
- ✅ Gestionar costos por alquiler
- ✅ Ver solicitudes pendientes

**Bitácora:**
- ✅ Visualizar log de todas las acciones
- ✅ Filtrar por usuario o fecha
- ✅ Auditoría de operaciones críticas

**Autenticación:**
- ✅ Login seguro con hash bcrypt
- ✅ Registro de nuevos administradores
- ✅ Recuperación de contraseña por pregunta de seguridad
- ✅ Cierre de sesión seguro

---

## 🔄 Flujo de Trabajo

### **Inscripción en Curso:**
```
1. Usuario visita pagina14.php
2. Visualiza cursos disponibles con cupos
3. Click en "Inscribirse" → formulario.php
4. Completa datos personales (CI, nombre, apellido, email)
5. Sistema verifica si ya está inscrito (evita duplicados)
6. Registra en tabla `inscripciones`
7. Redirige con mensaje de confirmación
```

### **Solicitud de Servicio Técnico:**
```
1. Usuario selecciona tipo de mantenimiento
2. Completa formulario (nombre, teléfono, fecha)
3. Datos guardados en `solicitudes_soporte`
4. Admin recibe notificación (pendiente de implementar)
5. Admin programa servicio en `soporte_tecnico`
```

### **Solicitud de Alquiler:**
```
1. Usuario selecciona espacio disponible
2. Indica tipo de evento y duración
3. Completa datos de contacto
4. Solicitud guardada en `solicitudes_alquiler`
5. Admin revisa y confirma en `alquiler_espacios`
```

### **Gestión Administrativa:**
```
1. Admin se autentica en login.php
2. Accede a admin11.php
3. Navega por sidebar: Cursos, Profesores, Espacios, Servicios
4. Realiza operaciones CRUD según módulo
5. Todas las acciones se registran en `bitacora`
```

---

## 🛠️ Tecnologías Utilizadas

### **Backend:**
- **PHP 7.4+** (recomendado 8.2+)
- **PDO** para acceso a base de datos
- **Composer** para autoloading PSR-4
- **Session Management** nativo de PHP

### **Frontend:**
- **HTML5** semántico
- **CSS3** con diseño responsive
- **JavaScript Vanilla** para validación cliente
- **Font Awesome 6** para iconos

### **Base de Datos:**
- **MySQL 8.0** o **MariaDB 10.4+**
- **phpMyAdmin** para administración

### **Servidor:**
- **Apache** o **Nginx**
- **PHP-FPM** recomendado

---

## 📊 Métricas del Código

### **Archivos PHP:**
- **Total:** ~25 archivos
- **Controllers:** 2 (AuthController, CursoController)
- **Models:** 3 (Database, AdminUser, Curso)
- **Views:** 2 (login.view, admin11.view pendiente)
- **Legacy:** ~20 archivos en "Backend php/"

### **Líneas de Código (estimado):**
- **Backend:** ~4,500 líneas
- **Base de Datos:** ~1,300 líneas (SQL)
- **Frontend:** ~800 líneas (CSS + JS)
- **Total:** ~6,600 líneas

### **Complejidad:**
- **Acoplamiento:** Alto en archivos legacy, Bajo en MVC
- **Cohesión:** Media (mezcla de responsabilidades en algunos archivos)
- **Mantenibilidad:** Media-Baja (deuda técnica en legacy)

---

## ⚠️ Problemas Detectados

### **1. Duplicidad de Código**
- `login.php` (legacy) y `AuthController.php` (MVC) hacen lo mismo
- `conexion.php` duplica lógica de `Database.php`
- `config.php` tiene funciones duplicadas

### **2. Inconsistencia Arquitectónica**
- Coexisten dos patrones: procedural legacy + MVC moderno
- Algunos archivos usan PDO correctamente, otros no
- Mezcla de estilos de codificación

### **3. Falta de Vistas MVC**
- Solo existe `login.view.php`
- `admin11.php` mezcla lógica y presentación (violación MVC)
- No hay separación clara en la mayoría de módulos

### **4. Manejo de Errores**
- Algunos archivos usan `die()` en lugar de excepciones
- No hay handler global de errores
- Logs podrían centralizarse mejor

### **5. Validaciones**
- Validaciones de negocio dispersas en controladores y vistas
- No hay capa de servicio intermedia
- Reglas de negocio hardcodeadas

---

## 🚀 Recomendaciones de Mejora

### **Corto Plazo (Crítico):**

1. **Eliminar Credenciales Hardcodeadas**
   ```php
   // ❌ MAL
   $pdo = new PDO('...', 'root', '#123400');
   
   // ✅ BIEN
   loadEnv();
   $pdo = new PDO('...', getenv('DB_USER'), getenv('DB_PASS'));
   ```

2. **Extender CSRF a Todo el Sistema**
   - Agregar token a TODOS los formularios POST
   - Validar en cada endpoint que reciba datos

3. **Unificar Validación de Uploads**
   - Centralizar en una función reusable
   - Aplicar en todos los puntos de subida

4. **Implementar Rate Limiting**
   ```php
   // Ejemplo: máximo 5 intentos por IP en 15 minutos
   function checkLoginAttempts($ip) {
       // Verificar en BD o cache
       // Bloquear si excede límite
   }
   ```

5. **Sanitización Universal**
   - Aplicar `sanitizeInput()` a TODO input de usuario
   - Nunca confiar en datos del cliente

### **Mediano Plazo (Importante):**

6. **Migrar Completamente a MVC**
   - Convertir `admin11.php` en Controller + View separados
   - Mover toda lógica de negocio a Controllers
   - Dejar vistas solo con HTML + mínimo PHP para display

7. **Crear Capa de Servicios**
   ```
   /Services/
   ├── CursoService.php
   ├── UserService.php
   ├── AlquilerService.php
   └── SoporteService.php
   ```

8. **Implementar API REST**
   - Endpoints JSON para frontend moderno
   - Autenticación vía JWT o tokens de sesión
   - Documentación con OpenAPI/Swagger

9. **Mejorar Bitácora**
   - Agregar dirección IP
   - Registrar user agent
   - Nivel de severidad (INFO, WARNING, ERROR)
   - Exportación a CSV/PDF

10. **Sistema de Notificaciones**
    - Emails automáticos al inscribirse
    - Confirmación de alquileres
    - Recordatorios de fechas de cursos

### **Largo Plazo (Deseable):**

11. **Framework Moderno**
    - Considerar migración a Laravel o Symfony
    - Beneficios: ORM, validaciones, colas, jobs

12. **Frontend Framework**
    - React, Vue o Angular para SPA
    - Mejor experiencia de usuario
    - Validaciones en tiempo real

13. **Tests Automatizados**
    - PHPUnit para tests unitarios
    - Selenium para tests E2E
    - CI/CD con GitHub Actions

14. **Contenerización**
    - Docker para desarrollo y producción
    - Docker Compose para orquestación
    - Kubernetes para escalabilidad

15. **Monitoreo y Logging**
    - ELK Stack (Elasticsearch, Logstash, Kibana)
    - Prometheus + Grafana para métricas
    - Sentry para tracking de errores

---

## 📈 Roadmap Sugerido

### **Fase 1: Consolidación de Seguridad (2-3 semanas)**
- [ ] Eliminar credenciales hardcodeadas
- [ ] Implementar CSRF en todo el sistema
- [ ] Unificar validación de uploads
- [ ] Agregar rate limiting a login
- [ ] Revisar y sanitizar todos los inputs

### **Fase 2: Refactorización MVC (4-6 semanas)**
- [ ] Migrar admin11.php a Controller + View
- [ ] Crear modelos faltantes (Usuario, Profesor, Espacio)
- [ ] Centralizar lógica de negocio en Services
- [ ] Eliminar código duplicado
- [ ] Documentar arquitectura

### **Fase 3: Mejoras de UX (3-4 semanas)**
- [ ] Dashboard con estadísticas visuales
- [ ] Notificaciones en tiempo real (WebSocket o polling)
- [ ] Búsqueda y filtrado avanzado
- [ ] Exportación a Excel/PDF
- [ ] Responsive design mejorado

### **Fase 4: Escalabilidad (4-6 semanas)**
- [ ] Implementar caché (Redis/Memcached)
- [ ] Optimizar consultas SQL con índices
- [ ] Paginación en listados grandes
- [ ] Lazy loading de imágenes
- [ ] CDN para assets estáticos

---

## 🎓 Conclusiones

### **Fortalezas:**
✅ Arquitectura MVC iniciada correctamente  
✅ Buenas prácticas de seguridad en nueva capa (hash, prepared statements)  
✅ Base de datos bien normalizada con foreign keys  
✅ Sistema de bitácora implementado  
✅ Validación JavaScript del lado del cliente  
✅ Diseño responsive y accesible  

### **Debilidades:**
❌ Duplicidad de código entre legacy y MVC  
❌ Credenciales hardcodeadas en archivos legacy  
❌ Protección CSRF inconsistente  
❌ Validación de uploads no universal  
❌ Falta de rate limiting  
❌ Mezcla de lógica y presentación en varios archivos  

### **Oportunidades:**
🔹 Migración completa a MVC mejorará mantenibilidad  
🔹 Implementar API REST habilitará aplicaciones móviles  
🔹 Framework moderno aceleraría desarrollo futuro  
🔹 Tests automatizados reducirían bugs en producción  

### **Amenazas:**
⚠️ Vulnerabilidades de seguridad en código legacy  
⚠️ Escalabilidad limitada sin caché  
⚠️ Deuda técnica acumulada dificulta nuevas features  
⚠️ Falta de documentación actualizada  

---

## 📞 Soporte y Mantenimiento

Para futuras mejoras o reporte de bugs, contactar al equipo de desarrollo manteniendo:
- Versión actual del sistema
- Pasos para reproducir errores
- Capturas de pantalla si aplica
- Logs del servidor cuando sea posible

---

**Documento generado:** Diciembre 2025  
**Versión del sistema:** 1.0 (con deuda técnica)  
**Próxima revisión recomendada:** Enero 2026
