# 🎫 DeskFlow — Sistema de Gestión de Incidencias (Help Desk)

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-InnoDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Architecture](https://img.shields.io/badge/Architecture-MVC%20Vanilla-0D6EFD?style=for-the-badge)

**DeskFlow** es una aplicación web centralizada de **Help Desk / Mesa de Ayuda** desarrollada en **PHP puro (Vanilla)** bajo el patrón **MVC** y persistencia en **MySQL (PDO)**. Permite organizar, priorizar, auditar y resolver incidencias técnicas o de atención al cliente en un flujo estructurado de punta a punta, reemplazando canales informales como correos sueltos o mensajería instantánea.

---

## ✨ Funcionalidades Principales

### 👤 Portal del Cliente (Autoservicio)
* **Dashboard personal:** Visualización exclusiva de sus propios tickets con filtros en vivo por estado, prioridad y texto.
* **Alta de incidencias:** Creación de tickets con selección dinámica de categorías, prioridad y carga de archivos adjuntos.
* **Seguimiento y chat:** Hilo de conversación bidireccional con vista previa de imágenes y descarga de documentos.
* **Cierre por resolución:** Posibilidad de dar por resuelto un ticket enviando un mensaje de cierre obligatorio.

### 🎧 Portal del Agente (Mesa de Ayuda)
* **Bandeja Global y Personal:** Separación entre tickets *Abiertos* sin asignar y casos *En Proceso* a cargo del agente.
* **Gestión operativa:** Tomar tickets, responder con adjuntos, cambiar nivel de prioridad (`Baja`, `Media`, `Alta`, `Crítica`), derivar/reasignar a otro agente (con notificación automática en el chat), cerrar y reabrir casos cerrados por error.

### 🛡️ Portal del Administrador (Panel de Control)
* **Gestión de Usuarios:** Alta de nuevos agentes con validación de seguridad, edición de roles, desactivación (borrado lógico) y reactivación.
* **Gestión de Categorías:** CRUD completo de categorías de incidencias con borrado lógico y reactivación.
* **Supervisión Global:** Control total de todos los tickets del sistema (estado, prioridad, agente asignado), restauración de tickets eliminados y auditoría completa.
* **Moderación de Contenido:** Eliminación lógica de mensajes inapropiados con **motivo obligatorio**, registro del moderador y toggle de auditoría visible solo para administradores.

### 🔐 Autenticación, Perfil y Seguridad
* **Verificación de correo en el registro:** Generación de código token temporal de 8 caracteres (hasheado con **SHA-256** en tabla dedicada `verificacion_registros`) enviado vía **Brevo SMTP / PHPMailer** antes de activar la cuenta.
* **Recuperación de contraseña:** Flujo de restablecimiento mediante tokens con expiración de 1 hora (`recuperacion_passwords`) y limpieza automática de registros vencidos.
* **Mi Perfil:** Edición de datos personales, cambio de contraseña con verificación previa y baja lógica de cuenta.
* **Buenas prácticas de seguridad:**
  * Contraseñas encriptadas con `password_hash()` / `password_verify()` y política de complejidad (mín. 8 caracteres, mayúscula, número y símbolo).
  * Prevención de Inyección SQL mediante **PDO y sentencias preparadas**.
  * Control de acceso estricto basado en roles (Middlewares por controlador).
  * Validación real de archivos adjuntos por tipo MIME (`finfo_file`) y límite de tamaño (5 MB).
  * **Auditoría y trazabilidad completa:** Campos `creado_por`, `modificado_por`, `eliminado_por`, `fecha_eliminacion` y bitácora de eventos en `historial_tickets`.

---

## 🛠️ Stack Tecnológico

| Capa | Tecnología |
| :--- | :--- |
| **Backend** | PHP 8+ (MVC Vanilla, Autoloader propio, PDO) |
| **Base de Datos** | MySQL / MariaDB (InnoDB, claves foráneas y borrado lógico) |
| **Frontend** | HTML5, CSS3, Bootstrap 5, FontAwesome 6, JavaScript Vanilla |
| **Dependencias** | Composer (`vlucas/phpdotenv`, `phpmailer/phpmailer`) |
| **Email Transaccional** | Brevo (SMTP Relay) |

---

## 📂 Estructura del Proyecto

```text
DeskFlow/
├── app/
│   ├── controllers/    # AccountController, ClienteController, AgenteController, AdminController, SessionController...
│   ├── core/           # Enrutador (App), Autoloader, Controller, Model, DataBase (PDO), Response
│   ├── helpers/        # BrevoHelper (envío de correos con PHPMailer)
│   ├── models/         # UserModel, TicketsModel, MensajesModel, CategoriasModel, ArchivosModel, HistorialTicketsModel, RecuperacionModel, VerificacionModel
│   └── views/          # Vistas organizadas por módulo (account, cliente, agente, admin, inc)
├── database/           # Script SQL de la base de datos (deskflow_db.sql)
├── public/             # Punto de entrada (index.php), assets estáticos y carpeta uploads/
├── vendor/             # Dependencias instaladas por Composer
├── .env.example        # Plantilla de variables de entorno
└── composer.json