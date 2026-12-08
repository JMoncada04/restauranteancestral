# Módulo para GastroControl: solicitudes de clientes + factura SAR

El zip del proyecto solo traía el portal de clientes; GastroControl no venía incluido. Por eso este
módulo es autónomo (Laravel 11/12, PHP 8.2) y se copia dentro de GastroControl. No modifica ningún archivo existente.

## 1. Copiar archivos
Copia estas carpetas a la raíz de GastroControl, respetando rutas:

- `app/Models/*`  (SolicitudPedido, SolicitudDetalle, Cliente*, Platillo*, CategoriaMenu*, ConfigFiscalSar, FacturaSar, FacturaSarDetalle)
- `app/Support/*` (Dinero, CalculoSar, NumeroLetras)
- `app/Services/FacturaSarService.php`, `app/Events/SolicitudAprobada.php`
- `app/Http/Controllers/Admin/*`
- `config/facturacion.php`
- `resources/views/admin/*`
- `routes/gastrocontrol_solicitudes.php`
- `tests/Unit/FacturaSarTest.php`

\* Si GastroControl ya tiene modelos de clientes o platillos, **no copies los tuyos encima**: deja los existentes y ajusta
`$table`/columnas. Los modelos copiados asumen `clientes(id_cliente, nombre_completo, telefono, dni_rtn)` y `platillos(id_platillo, nombre, precio, tasa_isv)`.

## 2. Rutas
Al final de `routes/web.php` de GastroControl agrega:
```php
require __DIR__.'/gastrocontrol_solicitudes.php';
```
En ese archivo cambia el middleware `auth` por el de empleados/administradores que ya uses (y su permiso).

## 3. Base de datos (phpMyAdmin, con respaldo previo)
1. `database/sql/catalogo_solicitudes.sql` del portal (si aún no está importado).
2. `database/sql/facturacion_sar.sql` de este módulo.
3. Inserta **una fila** en `config_fiscal_sar` con tus datos reales: RTN, dirección, CAI, rango autorizado,
   fecha límite de emisión y `correlativo_actual = rango_inicial - 1`. El ejemplo está al final del SQL.

## 4. Cómo funciona
- El cliente envía su pedido en el portal → fila `pendiente` en `solicitudes_pedido`.
- `/admin/solicitudes` lista pendientes (se refresca cada 30 s). Aprobar/rechazar es atómico: si otro empleado la atendió primero, no se pisa.
- Al aprobar se dispara `App\Events\SolicitudAprobada`. **Aquí conectas tu comanda real**: crea un listener que lea
  `$event->solicitud->detalles` y cree la comanda en las tablas de GastroControl (no pude ver ese esquema). Guarda su id en `solicitudes_pedido.id_comanda`.
- Con la solicitud aprobada, **Emitir factura** asigna el siguiente correlativo bajo bloqueo de fila, valida fecha límite y rango, y guarda la factura.
  `/admin/facturas/{id}` muestra el formato listo para imprimir (Ctrl+P, tamaño carta).

## 5. Formato de factura (SAR / Honduras)
Incluye: nombre, RTN, dirección, teléfono y correo del emisor; denominación «Factura»; número correlativo `EEE-PPP-TT-CCCCCCCC`; CAI; rango autorizado;
fecha límite de emisión; fecha y hora; nombre y RTN del cliente (o «Consumidor Final»); detalle con cantidad, precio, descuento y total;
descuentos y rebajas, importe exonerado, exento, gravado 15 % y 18 %, ISV 15 % y 18 %, total a pagar y total en letras;
campos de compra exonerada (orden de compra exenta, constancia de registro, registro SAG); datos de imprenta; destino de ejemplares (Original: Cliente / Copia: Emisor).

Supuestos que debes confirmar con tu contador:
- Los precios del menú **incluyen** ISV (`FACTURA_PRECIOS_INCLUYEN_ISV=true`). Pon `false` si se suma aparte.
- `platillos.tasa_isv`: 15 normal, 18 bebidas alcohólicas, 0 exento.
- No incluí impuestos adicionales ni propina; agrégalos si tu negocio los cobra.
- No hay anulación ni notas de crédito todavía (la columna `estado` queda lista).
- Verifica con el SAR que el diseño cumple tu autorización de CAI antes de usarlo en producción.

## 6. Pruebas
`php artisan test --filter=FacturaSarTest` (no usa base de datos).
