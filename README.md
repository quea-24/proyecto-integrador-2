# 🍝 Sistema Q Díaz — Prototipo Funcional v1.0

**Sistema de Información Integrado para la Gestión de Inventarios,
Producción y Control Administrativo — Industria de Pastas Alimenticias "Q Díaz"**

---

## 🏗️ Arquitectura

```
MVC + POO — PHP 8+ / MySQL 8+ / HTML5 / CSS3 Vanilla
```

```
sistema_qdiaz/
├── config/
│   └── Database.php          ← Singleton PDO
├── models/
│   ├── Model.php             ← Clase base abstracta (CRUD genérico)
│   ├── Usuario.php           ← Autenticación + hashing bcrypt
<<<<<<< HEAD
│   ├── MateriaPrima.php      ← Stock (Harina en quintales qq), alertas, FIFO
│   ├── Producto.php          ← Producto, OrdenProduccion, MovimientoInventario
│   ├── Receta.php            ← Modificación de recetas e ingredientes por quintal (BOM)
│   └── OrdenCarguio.php      ← Despacho a camiones, chofer, placa y stock
├── controllers/
│   ├── Controller.php        ← Base: view(), redirect(), permisos, auditoría
│   ├── AuthController.php    ← Login / logout
│   ├── DashboardController.php ← KPIs gerenciales y de despacho
│   ├── MateriaPrimaController.php + ProductoController
│   ├── ProduccionController.php  ← Entrada en quintales (qq)
│   ├── RecetaController.php      ← Edición interactiva de recetas
│   ├── CarguioController.php     ← Órdenes de carguío e impresión
│   └── InventarioController.php  + ReportesController
├── views/
│   ├── layout/               ← header.php + footer.php (reutilizados)
│   ├── auth/login.php
│   ├── dashboard/index.php   ← Gráficas, KPIs, alertas, carguíos
│   ├── materias_primas/      ← index, create, edit
│   ├── productos/            ← index, create, edit (acceso a recetas)
│   ├── produccion/           ← index, create (por quintales), completar
│   ├── recetas/              ← index, edit (modificar ingredientes por quintal)
│   ├── carguio/              ← index, create, imprimir (orden oficial imprimible)
=======
│   ├── MateriaPrima.php      ← Stock, alertas, FIFO
│   └── Producto.php          ← Producto, OrdenProduccion, MovimientoInventario
├── controllers/
│   ├── Controller.php        ← Base: view(), redirect(), permisos, auditoría
│   ├── AuthController.php    ← Login / logout
│   ├── DashboardController.php ← KPIs gerenciales (RF-13)
│   ├── MateriaPrimaController.php + ProductoController
│   └── ProduccionController.php  + InventarioController
├── views/
│   ├── layout/               ← header.php + footer.php (reutilizados)
│   ├── auth/login.php
│   ├── dashboard/index.php   ← Gráficas, KPIs, alertas
│   ├── materias_primas/      ← index, create, edit
│   ├── productos/            ← index, create, edit
│   ├── produccion/           ← index, create, completar
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
│   └── inventario/           ← index, registrar
├── public/
│   ├── css/style.css         ← Sistema de diseño propio
│   └── js/main.js            ← Búsqueda, flash, validaciones
├── index.php                 ← Front Controller (Router)
└── database.sql              ← Schema + datos semilla
```

---

## ⚡ Instalación en 5 pasos

### 1. Requisitos
- PHP 8.0+  (extensiones: pdo, pdo_mysql)
- MySQL 8+ o MariaDB 10.6+
- Apache/Nginx con mod_rewrite (o PHP built-in server para desarrollo)

### 2. Clonar / copiar el proyecto
```bash
cp -r sistema_qdiaz/ /var/www/html/qdiaz/
```

### 3. Crear la base de datos
```bash
mysql -u root -p < database.sql
```
O desde phpMyAdmin: importar `database.sql`.

### 4. Configurar conexión
Editar `config/Database.php`:
```php
private string $host     = 'localhost';
private string $dbname   = 'sistema_qdiaz';
private string $username = 'root';
private string $password = 'TU_CONTRASEÑA';
```

### 5. Levantar el servidor
**Desarrollo rápido con PHP built-in:**
```bash
cd sistema_qdiaz
php -S localhost:8000
```
Abrir → `http://localhost:8000`

**Producción (Apache):**
```
DocumentRoot /var/www/html/qdiaz
```

---

## 🔑 Credenciales por defecto

| Usuario   | Contraseña | Rol                   |
|-----------|------------|-----------------------|
| admin     | password   | Administrador         |
| cquea     | password   | Jefe de Producción    |
| almacen   | password   | Almacenero            |

> ⚠️ **Cambiar las contraseñas en producción** mediante la consola MySQL:
> ```sql
> UPDATE usuarios SET password = '$2y$10$NUEVO_HASH' WHERE username = 'admin';
> ```

---

## 📋 Requisitos Funcionales Implementados

| RF | Módulo | Estado |
|----|--------|--------|
| RF-01 | Usuarios CRUD | ✅ |
| RF-02 | Autenticación + sesiones | ✅ |
| RF-03 | Roles y permisos JSON | ✅ |
| RF-04 | Registro materias primas | ✅ |
| RF-05 | Alertas stock mínimo | ✅ |
| RF-06 | Ingresos/egresos inventario | ✅ |
| RF-07 | Historial movimientos | ✅ |
| RF-08 | Productos terminados CRUD | ✅ |
| RF-09 | Órdenes de producción | ✅ |
| RF-10 | Descuento automático MP | ✅ |
| RF-11 | Verificación disponibilidad | ✅ |
| RF-12 | Reportes (base) | 🔜 Sprint 4 |
| RF-13 | Dashboard gerencial + gráfica | ✅ |
| RF-14 | Log de auditoría | ✅ |

---

## 🔒 Seguridad implementada
- Contraseñas con **bcrypt** (PASSWORD_BCRYPT)
- **Sesiones con timeout** 30 min (RNF-04)
- **Prepared statements** PDO en todas las consultas
- **Whitelist** de controladores y acciones en el router
- **htmlspecialchars()** en todas las salidas de vistas
- Control de acceso por **roles y permisos** por módulo
- **Log de auditoría** con IP, usuario, fecha y acción

---

## 🛣️ Próximos Sprints
- **Sprint 4:** Módulo de reportes PDF/Excel
- **Sprint 5:** CRUD de usuarios desde la UI, gestión de fórmulas BOM
- **Sprint 6:** Módulo de ventas y despachos

---

*Proyecto de Grado — UNIFRANZ — Carrera de Ingeniería de Sistemas — 2026*
*Postulante: Carlos Daniel Quea Chinche*
