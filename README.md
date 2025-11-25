# Sistema de Control de Cochera

Sistema completo de gestión para estacionamientos desarrollado en PHP con arquitectura MVC.

## 🚀 Características

- **Gestión de Ingresos**: Registro de vehículos con generación automática de tickets PDF
- **Control de Salidas**: Búsqueda por placa y cálculo automático de tarifas
- **Reportes Diarios**: Estadísticas de ingresos, salidas y ganancias
- **Gestión de Tarifas**: Configuración flexible por tipo de vehículo (auto/moto/camión) y modalidad (hora/día/mes)
- **Sistema de Usuarios**: Autenticación con roles (Administrador/Usuario)
- **Responsive Design**: Optimizado para móviles y tablets

## 📋 Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache (incluido en XAMPP)
- Composer

## 🔧 Instalación

1. **Clonar o descargar el proyecto** en la carpeta `htdocs` de XAMPP

2. **Instalar dependencias**:
```bash
composer install
```

3. **Crear la base de datos**:
   - Importar el archivo `database/create_parking_database.sql` en phpMyAdmin
   - O ejecutar desde línea de comandos:
```bash
mysql -u root -p < database/create_parking_database.sql
```

4. **Configurar conexión** (si es necesario):
   - Editar `includes/config.php`
   - Ajustar credenciales de MySQL

5. **Acceder al sistema**:
   - URL: `http://localhost/Trabajo - copia/`
   - Usuario por defecto: `admin`
   - Contraseña: `admin123`

## 📁 Estructura del Proyecto

```
├── assets/
│   └── css/                    # Estilos (style.css, responsive.css)
├── controllers/                # Controladores MVC
│   ├── AuthController.php     # Autenticación
│   ├── ParkingController.php  # Lógica principal cochera
│   └── UserController.php     # Gestión de usuarios
├── database/
│   └── create_parking_database.sql  # Script completo de BD
├── includes/                   # Archivos de configuración
│   ├── config.php             # Configuración de BD
│   ├── database.php           # Clase Database (Singleton)
│   ├── dompdf_config.php      # Configuración PDF
│   └── init.php               # Inicialización global
├── lib/
│   └── dompdf-3.1.4/          # Librería para generar PDFs
├── models/                     # Modelos de datos
│   ├── IngresoVehiculo.php    # Modelo de ingresos/salidas
│   ├── Tarifa.php             # Modelo de tarifas
│   └── User.php               # Modelo de usuarios
├── vendor/                     # Dependencias Composer
├── views/                      # Vistas
│   ├── auth/
│   │   └── login.php          # Página de login
│   ├── parking/               # Vistas del sistema cochera
│   │   ├── ingreso.php        # Formulario ingreso
│   │   ├── salidas.php        # Lista y búsqueda salidas
│   │   ├── confirmar_salida.php  # Confirmación con cálculo
│   │   ├── descargar_ticket.php  # Descarga automática ticket
│   │   ├── reportes.php       # Dashboard reportes
│   │   ├── tarifas.php        # Gestión de tarifas
│   │   └── print.php          # Template ticket PDF
│   ├── users/                 # CRUD de usuarios
│   ├── header.php             # Navegación principal
│   └── footer.php             # Pie de página
├── composer.json              # Dependencias
└── index.php                  # Punto de entrada

```

## 🎯 Uso del Sistema

### Registro de Ingreso
1. Ir a **Ingresos**
2. Ingresar placa del vehículo
3. Seleccionar tipo (auto/moto/camión) y modalidad (hora/día/mes)
4. Click en "Registrar Ingreso y Generar Ticket"
5. Se descarga automáticamente un ticket PDF

### Registro de Salida
1. Ir a **Salidas**
2. Buscar vehículo por placa
3. Verificar información y monto calculado
4. Confirmar salida

### Reportes
- Ver estadísticas diarias
- Filtrar por fecha
- Exportar información

### Gestión de Tarifas
- Solo **Administradores**
- Editar precios por tipo y modalidad
- Cambios reflejados inmediatamente

### Gestión de Usuarios
- Solo **Administradores**
- Crear, editar y eliminar usuarios
- Asignar roles

## 🔒 Seguridad

- Contraseñas hasheadas con `password_hash()`
- Sesiones PHP para autenticación
- Validación de roles en cada acción
- Protección contra SQL Injection (PDO con prepared statements)
- Whitelist de controladores permitidos

## 💰 Moneda

Todos los precios están en **Soles Peruanos (S/)**

## ⏰ Zona Horaria

Sistema configurado en **America/Lima (UTC-5)**

## 🛠️ Tecnologías

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+
- **Frontend**: Bootstrap 5.3.2, Bootstrap Icons
- **PDF**: Dompdf 2.0
- **Arquitectura**: MVC (Model-View-Controller)

## 📝 Notas

- La base de datos `parking_system` se crea automáticamente con el script SQL
- Usuario admin creado por defecto (cambiar contraseña en producción)
- Los tickets PDF están optimizados para impresoras térmicas de 80mm

## 🐛 Solución de Problemas

**Error de conexión a MySQL**:
- Verificar que XAMPP esté corriendo
- Comprobar credenciales en `includes/config.php`

**No se genera el PDF**:
- Verificar que `/vendor/dompdf` esté instalado
- Ejecutar `composer install` si falta

**Sesión expirada constantemente**:
- Verificar configuración de PHP `session.gc_maxlifetime`

## 📄 Licencia

Sistema desarrollado para uso privado.

## 👨‍💻 Soporte

Para consultas o reportar problemas, contactar al administrador del sistema.
