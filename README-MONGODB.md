# DnShop — Carrito + Pasarela de Pagos con MongoDB

## Archivos nuevos / modificados

| Archivo | Descripción |
|---|---|
| `db/mongodb.php` | Conexión a MongoDB y función helper `obtenerUsuarioMongo()` |
| `cart-add.php` | API: agrega producto al carrito (colección `usuarios`) |
| `cart-remove.php` | API: elimina o decrementa ítem del carrito |
| `cart-count.php` | API: retorna total de ítems (para el badge del header) |
| `cart.php` | Página del carrito completo |
| `checkout.php` | Formulario de datos de envío + selección de método de pago |
| `order-process.php` | Procesa el pedido → guarda en colección `ordenes` → limpia carrito |
| `order-success.php` | Confirmación de pedido con instrucciones de pago |
| `css/cart.css` | Estilos del carrito, checkout y confirmación |
| `home.php` | ✏️ Modificado: ícono carrito en header + botón "Agregar al carrito" |
| `product.php` | ✏️ Modificado: ícono carrito en header + botón "Agregar al carrito" |
| `composer.json` | Dependencia: `mongodb/mongodb ^1.16` |

---

## Colecciones MongoDB

### `usuarios`
```json
{
  "_id": ObjectId,
  "mysql_user_id": 1,
  "email": "user@email.com",
  "carrito": [
    {
      "producto_id": "42",
      "titulo": "Bolso Negro",
      "precio": 80000,
      "imagen": "uploads/bolso.jpg",
      "cantidad": 2
    }
  ],
  "creado_en": ISODate
}
```

### `productos`
> Colección de referencia (puedes migrar los productos de MySQL aquí).
```json
{
  "_id": ObjectId,
  "mysql_id": 42,
  "titulo": "Bolso Negro",
  "descripcion": "Bolso de cuero italiano",
  "precio": 80000,
  "imagen": "uploads/bolso.jpg",
  "categoria": "carteras",
  "url_whatsapp": "wa.me/573100000000"
}
```

### `ordenes`
```json
{
  "_id": ObjectId,
  "usuario_id": 1,
  "usuario_email": "user@email.com",
  "productos": [ { ...snapshot del carrito... } ],
  "total": 160000,
  "metodo_pago": "nequi",
  "estado": "pendiente",
  "fecha": ISODate,
  "datos_envio": {
    "nombre": "Juan Pérez",
    "telefono": "3001234567",
    "direccion": "Calle 123 #45-67",
    "ciudad": "Bogotá",
    "departamento": "Cundinamarca",
    "notas": ""
  }
}
```

---

## Instalación paso a paso

### 1. Instalar extensión PHP MongoDB
```bash
# Ubuntu/Debian
sudo apt install php-mongodb

# O via PECL
pecl install mongodb
# Luego agregar en php.ini: extension=mongodb.so
```

### 2. Instalar dependencias con Composer
```bash
cd /ruta/a/DnShop
composer install
```

### 3. Configurar conexión en `db/mongodb.php`
```php
$mongo_host     = 'localhost';   // o tu host de MongoDB Atlas
$mongo_port     = '27017';
$mongo_db       = 'dnshop';
$mongo_user     = '';            // si tienes auth
$mongo_password = '';
```

### 4. Iniciar MongoDB
```bash
# Local
sudo systemctl start mongod

# Verificar
mongosh --eval "db.adminCommand('ping')"
```

### 5. (Opcional) Crear índices recomendados
```js
// En mongosh:
use dnshop

db.usuarios.createIndex({ mysql_user_id: 1 }, { unique: true })
db.ordenes.createIndex({ usuario_id: 1, fecha: -1 })
db.ordenes.createIndex({ estado: 1 })
```

---

## Flujo de compra

```
home.php / product.php
   └─ Botón "Agregar al carrito"
         └─ POST → cart-add.php (MongoDB: usuarios.carrito[])
               └─ cart.php (ver/editar carrito)
                     └─ checkout.php (datos envío + método pago)
                           └─ POST → order-process.php
                                 ├─ Inserta en MongoDB: ordenes
                                 ├─ Vacía carrito en MongoDB: usuarios
                                 └─ order-success.php (confirmación)
```

---

## Estados de una orden
| Estado | Descripción |
|---|---|
| `pendiente` | Orden creada, esperando pago |
| `confirmado` | Pago verificado |
| `enviado` | En camino |
| `entregado` | Recibido por el cliente |
| `cancelado` | Orden cancelada |

Para cambiar el estado desde tu panel admin puedes usar:
```php
$colOrdenes->updateOne(
    ['_id' => new MongoDB\BSON\ObjectId($orden_id)],
    ['$set' => ['estado' => 'confirmado']]
);
```
