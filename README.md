# ERP IntegralTech

## 1. Contexto del Proyecto

**ERP IntegralTech** es un sistema de Planificación de Recursos Empresariales (ERP) diseñado para la gestión integral de la empresa. Actualmente, el proyecto cuenta con un módulo centralizado para la **Gestión de Compras (Purchases)** y administración de entidades comerciales.

### Módulos Principales:
- **Gestión de Compras**: Registro y seguimiento de compras, detalles de compra, conceptos y tipos de compra.
- **Directorio Comercial**: Gestión unificada de Clientes y Proveedores (`CustomerProvider`).
- **Configuración Empresarial**: Administración de datos de la compañía (`Company`) y usuarios.
- **Panel de Control**: Dashboard administrativo y configuración de perfil de usuario.

El sistema está construido sobre una arquitectura moderna ("TALL stack" evolucionado) priorizando la reactividad y una experiencia de usuario fluida.

---

## 2. Instalación y Configuración Local

Sigue estos pasos para descargar y configurar el entorno de desarrollo en tu máquina local.

### Prerrequisitos
- PHP 8.2 o superior
- Composer
- Node.js y NPM

### Paso a Paso

1. **Clonar el Repositorio**
   Descarga el código fuente desde GitHub:
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd erp_integraltech
   ```

2. **Instalar Dependencias de Backend (PHP)**
   ```bash
   composer install
   ```

3. **Instalar Dependencias de Frontend (JS)**
   ```bash
   npm install
   ```

4. **Configurar Variables de Entorno**
   Duplica el archivo de ejemplo y genera la clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurar Base de Datos**
   El proyecto está preconfigurado para usar SQLite en desarrollo. El script de inicialización puede crear el archivo por ti, o puedes hacerlo manualmente:
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```
   *(Nota: Ejecuta `--seed` si existen seeders para poblar datos iniciales)*.

6. **Iniciar el Entorno de Desarrollo**
   Este proyecto incluye un comando personalizado que ejecuta todos los procesos necesarios (servidor Laravel, colas, logs y Vite) en paralelo:
   ```bash
   composer dev
   ```
   Alternativamente, puedes ejecutar los comandos por separado en terminales distintas:
   ```bash
   php artisan serve
   npm run dev
   ```

Accede al sitio en `http://localhost:8000`.

---

## 3. Librerías y Tecnologías

El proyecto utiliza un stack tecnológico robusto y moderno. A continuación, se detallan las principales librerías:

### Backend (PHP/Laravel)
- **[Laravel Framework](https://laravel.com/) (v12.x)**: Framework PHP base.
- **[Livewire](https://livewire.laravel.com/)**: Framework full-stack para interfaces dinámicas sin salir de PHP.
  - **Flux**: Kit de componentes UI para Livewire (Gestión de interfaz).
  - **Volt**: API funcional para componentes Livewire de un solo archivo (usado en configuraciones y componentes reactivos).
- **[Laravel Sail](https://laravel.com/docs/sail)**: Entorno de desarrollo ligero basado en Docker.
- **[Laravel Pint](https://laravel.com/docs/pint)**: Corrector de estilo de código PHP (CS Fixer).

### Frontend
- **[Tailwind CSS](https://tailwindcss.com/) (v4.0)**: Framework de utilidades CSS para el diseño.
- **[Vite](https://vitejs.dev/)**: Herramienta de compilación frontend rápida.
- **Axios**: Cliente HTTP para peticiones asíncronas.

### Base de Datos
- **SQLite**: Configuración por defecto para desarrollo ágil.

---

## 4. Buenas Prácticas y Estándares

Para mantener la calidad y consistencia del código, se deben seguir las siguientes directrices:

### Flujo de Desarrollo
- Utiliza **`composer dev`** para levantar el entorno. Esto asegura que los procesos de colas y compilación de assets estén siempre activos.
- Utiliza **`php artisan make:model Nombre -m`** para crear modelos junto con sus migraciones.

### Estilo de Código
- Ejecuta **Pint** antes de realizar un commit para asegurar el estándar de código PSR-12:
  ```bash
  ./vendor/bin/pint
  ```
- Mantén los controladores limpios (`Skinny Controllers`). Mueve la lógica de negocio compleja a Servicios o Acciones si es necesario.
- Para componentes de UI simples o páginas reactivas, prefiere **Livewire Volt**.

### Arquitectura
- **Modelos**: Deben ubicarse en `app/Models`. Usa PascalCase.
- **Rutas**:
  - Rutas de página completa (`Route::get`) para vistas principales.
  - `Volt::route` para componentes de página completa que requieren alta interactividad.
- **Componentes**: Utiliza la librería **Flux** para elementos de UI consistentes (botones, modales, tablas). No reinventes componentes básicos.

### Convenciones de Nombres
- **Clases/Modelos**: Singular PascalCase (ej. `Purchase`, `PurchaseDetail`).
- **Tablas de BD**: Plural snake_case (ej. `purchases`, `purchase_details`).
- **Variables**: camelCase (ej. `totalAmount`).
