# Restaurante Ancestral · Portal de clientes

Base Laravel 12 del portal. GastroControl continúa en su propia carpeta. Ambos apuntan a MariaDB con la conexión Laravel `mysql` y el cotejamiento `utf8mb4_general_ci`.

## Instalación en XAMPP

Se necesitan PHP 8.2.12 con las extensiones de Laravel y PDO MySQL, Composer 2, MariaDB 10.4.32 de XAMPP y Node.js 22.12 o posterior con npm. Verifica que el PHP de la terminal corresponda a XAMPP con `where.exe php`.

Desde `C:\xampp2\htdocs`, sustituye `URL_DEL_REPOSITORIO` por la dirección que comparta el equipo y ejecuta en PowerShell:

```powershell
git clone URL_DEL_REPOSITORIO restaurante_ancestral
cd restaurante_ancestral
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
```

Si ya tienes la carpeta, empieza dentro de ella con `composer install`. Conserva tu clave local al actualizar. Mantén los archivos de bloqueo de Composer y npm junto al código. Revisa las credenciales en `.env`. La configuración de desarrollo usa sesiones y caché en archivos, cola síncrona y correo en el registro. En la demostración y en servidores configura `APP_DEBUG=false`. Sirve solo la carpeta `public` si configuras Apache.

## Esquema compartido y respaldo

La instalación y el inicio funcionan sin importar tablas. El equipo gestiona el esquema manualmente. La persona responsable debe coordinar cualquier cambio con GastroControl.

1. En phpMyAdmin selecciona **gastrocontrol_db → Exportar** y descarga un respaldo SQL completo con estructura y datos. Comprueba que el respaldo corresponde a la base seleccionada y se puede recuperar.
2. Cuando el responsable entregue `database/sql/portal_clientes.sql`, revisa sus operaciones y la base de destino. Si falta, deja pendiente la importación.
3. Con autorización para aplicar el cambio y el respaldo listo, selecciona **gastrocontrol_db → Importar**, elige el archivo SQL revisado y ejecuta la importación una sola vez. Verifica el resultado antes de reintentar una operación parcial.

## Menú, carrito y pedidos del cliente

El cliente ve el menú en `/menu` (búsqueda, categoría, precio máximo y orden), agrega platillos a su pedido en `/carrito` y, con sesión iniciada, indica su mesa y lo envía. La solicitud queda en `solicitudes_pedido` con estado `pendiente` y el personal la aprueba o rechaza desde GastroControl (ver `gastrocontrol-modulo/`). El cliente sigue el estado en `/pedidos`.

1. Importa `database/sql/catalogo_solicitudes.sql` (con respaldo previo). Opcional en pruebas: `database/sql/menu_ejemplo.sql`.
2. Para mostrar fotos de platillos ejecuta `php artisan storage:link` y guarda la ruta relativa en `platillos.imagen`.
3. Ejecuta `npm run build` para compilar los estilos nuevos.
4. Ajusta el número de mesas con `PORTAL_MESAS` en `.env` (30 por defecto).

El precio y el nombre de cada platillo se leen siempre de la base de datos al enviar el pedido; el navegador nunca decide importes.

## Desarrollo y pruebas

Abre dos terminales en el proyecto. Ejecuta `npm run dev` en la primera y `php artisan serve` en la segunda. Abre http://127.0.0.1:8000. Para trabajar con los recursos compilados, ejecuta `npm run build`.

Para preparar futuras pruebas de integración, en phpMyAdmin abre **Bases de datos**, crea **gastrocontrol_test** y selecciona **utf8mb4_general_ci**. Utiliza credenciales con permisos exclusivos sobre esa base en el entorno de pruebas. Revisa cualquier script antes de importarlo allí, especialmente instrucciones USE y nombres de tablas calificados. Evita copiar datos reales. PHPUnit fuerza la conexión MySQL y el nombre de la base de pruebas. Ejecuta las pruebas con configuración sin cachear (`php artisan config:clear` si procede).

```powershell
npm run build
php artisan route:list
php artisan test
```

Las pruebas HTTP actuales funcionan sin tablas ni servidor de base de datos. No uses migraciones automáticas ni RefreshDatabase en este proyecto.

## Integración de los módulos

- Cada módulo registra sus rutas en `routes/{modulo}.php` y sus enlaces en `resources/views/menu/{modulo}.blade.php`. El cargador y el layout admiten archivos ausentes. La portada activa «Ver el menú» cuando existe la ruta `catalogo.index`.
- Cuentas aporta la portada y los marcadores de acceso, registro, perfil y recuperación. Los POST de esta etapa solo muestran «En construcción». El perfil y la salida requieren `auth:cliente`. Para implementar acceso, usa `Auth::guard('cliente')` y `Password::broker('cuentas')`. Confirma la columna de correo del esquema antes de implementar la recuperación. Laravel asume `email`. El modelo usa `id_cuenta`, `password_hash` y `remember_token`.
- Extiende `layouts.app`, define las secciones `title` y `content` y usa `@push('scripts')` para scripts de página. Para mensajes de sesión usa `success`, `status` o `error`.
- Los componentes anónimos están en `components/ui`. Usa `<x-ui.button variante="principal">`, con `href` para enlaces o `type="submit"` para enviar formularios. Las otras variantes son `secundaria` y `peligro`. Un campo admite, por ejemplo, `<x-ui.input name="email" label="Correo electrónico" type="email" autocomplete="email" />`. Usa `x-ui.card` para agrupar contenido, `x-ui.empty-state` con `titulo` y `x-ui.alert` con `tipo` igual a `exito`, `advertencia`, `error` o `informacion`.
- Renderiza paginadores con `{{ $resultados->links() }}`. Tailwind escanea las vistas de paginación de Laravel y las traducciones residen en `lang/es*`. Los colores y el foco se definen en `resources/css/app.css`.

La [guía de diseño](docs/DESIGN.md) documenta tipografía, paleta, fotografía, estados accesibles y adaptación de la portada.
