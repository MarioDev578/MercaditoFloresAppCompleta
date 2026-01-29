# 📘 Guía Rápida - MySQLi en MercaditoFlores

## 🔗 Conexión a Base de Datos

**Archivo:** `database/conexion.php`

```php
<?php
// Conexión a MySQL usando MySQLi
$servername = "localhost";
$username = "root";
$password = "";
$database = "MercaditoFloresDB";

$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer charset a UTF-8
$conn->set_charset("utf8mb4");
?>
```

---

## 📝 Patrones de Consultas MySQLi

### **1. SELECT Simple (Sin Parámetros)**

```php
$query = "SELECT * FROM Productos";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo $row['nombre_producto'];
}
```

### **2. SELECT con Parámetro (Prepared Statement)**

```php
$query = "SELECT * FROM Productos WHERE id_producto = ?";
$stmt = $conn->prepare($query);

$id = 5;
$stmt->bind_param('i', $id);  // 'i' = integer
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row['nombre_producto'];
}
$stmt->close();
```

### **3. INSERT (Prepared Statement)**

```php
$query = "INSERT INTO Productos (nombre_producto, precio, stock, id_categoria) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);

$nombre = "Nuevo Producto";
$precio = 99.99;
$stock = 50;
$categoria = 1;

$stmt->bind_param('sdii', $nombre, $precio, $stock, $categoria);
// 's' = string, 'd' = double, 'i' = integer

if ($stmt->execute()) {
    $id_nuevo = $conn->insert_id;  // Obtener ID insertado
    echo "Producto creado con ID: " . $id_nuevo;
} else {
    echo "Error: " . $conn->error;
}
$stmt->close();
```

### **4. UPDATE (Prepared Statement)**

```php
$query = "UPDATE Productos SET nombre_producto = ?, precio = ? WHERE id_producto = ?";
$stmt = $conn->prepare($query);

$nombre = "Nombre Actualizado";
$precio = 149.99;
$id = 5;

$stmt->bind_param('sdi', $nombre, $precio, $id);

if ($stmt->execute()) {
    echo "Producto actualizado";
} else {
    echo "Error: " . $conn->error;
}
$stmt->close();
```

### **5. DELETE (Prepared Statement)**

```php
$query = "DELETE FROM Productos WHERE id_producto = ?";
$stmt = $conn->prepare($query);

$id = 5;
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    echo "Producto eliminado";
} else {
    echo "Error: " . $conn->error;
}
$stmt->close();
```

### **6. JOIN (Prepared Statement)**

```php
$query = "SELECT p.nombre_producto, c.nombre_categoria, p.precio 
          FROM Productos p
          JOIN Categorias c ON p.id_categoria = c.id_categoria
          WHERE p.id_producto = ?";

$stmt = $conn->prepare($query);
$id = 5;
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

$row = $result->fetch_assoc();
echo $row['nombre_producto'] . " - " . $row['nombre_categoria'];

$stmt->close();
```

---

## 🔤 Tipos de Binding (bind_param)

| Código | Tipo | Ejemplo |
|--------|------|---------|
| `'s'` | String | `"Producto", "Descripción"` |
| `'i'` | Integer | `1, 50, 100` |
| `'d'` | Double/Float | `99.99, 0.05` |
| `'b'` | Blob | Datos binarios, imágenes |

**Ejemplo con múltiples tipos:**
```php
$stmt->bind_param('ssdiii', $nombre, $descripcion, $precio, $stock, $min_stock, $categoria);
//                  s s d  i   i      i
//                  | | |  |   |      |
//        string --+ | |  |   |      |
//        string ----+ |  |   |      |
//        double ------+  |   |      |
//        integer --------+   |      |
//        integer -----------+      |
//        integer ------------------+
```

---

## 🔀 Transacciones (Para operaciones múltiples)

```php
// Iniciar transacción
$conn->begin_transaction();

try {
    // Operación 1
    $stmt1 = $conn->prepare("INSERT INTO Ventas (id_cliente, total) VALUES (?, ?)");
    $stmt1->bind_param('id', $cliente, $total);
    $stmt1->execute();
    $id_venta = $conn->insert_id;
    $stmt1->close();
    
    // Operación 2
    $stmt2 = $conn->prepare("INSERT INTO DetallesVenta (id_venta, id_producto, cantidad) VALUES (?, ?, ?)");
    $stmt2->bind_param('iii', $id_venta, $producto, $cantidad);
    $stmt2->execute();
    $stmt2->close();
    
    // Confirmar cambios
    $conn->commit();
    echo "Transacción completada";
    
} catch (Exception $e) {
    // Deshacer cambios si hay error
    $conn->rollback();
    echo "Error: " . $e->getMessage();
}
```

---

## 📊 Funciones Útiles

```php
// Obtener número de filas afectadas
$filas = $conn->affected_rows;

// Obtener número de filas en resultado
$cantidad = $result->num_rows;

// Obtener ID de último insert
$id = $conn->insert_id;

// Obtener error
$error = $conn->error;

// Obtener número de error
$errno = $conn->errno;

// Escapar caracteres especiales (alternativa)
$safe = $conn->real_escape_string($datos);
```

---

## ✅ API de Respuesta JSON

Todos los APIs devuelven respuestas en este formato:

```json
{
    "exito": true,
    "mensaje": "Descripción de la operación",
    "datos": [
        {"id": 1, "nombre": "Producto 1"},
        {"id": 2, "nombre": "Producto 2"}
    ]
}
```

### **Ejemplos en PHP:**

```php
// Éxito con datos
echo json_encode([
    'exito' => true,
    'mensaje' => 'Productos obtenidos',
    'datos' => $productos
]);

// Error
echo json_encode([
    'exito' => false,
    'mensaje' => 'Error: Base de datos no disponible'
]);
```

---

## 🛡️ Seguridad

### **✓ LO QUE HACES (Seguro)**

```php
// Prepared statements - Previene SQL Injection
$stmt = $conn->prepare("SELECT * FROM Usuarios WHERE usuario = ? AND contraseña = ?");
$stmt->bind_param('ss', $usuario, $contraseña);
$stmt->execute();
```

### **✗ LO QUE NUNCA HAGAS (Inseguro)**

```php
// Concatenación directa - ¡VULNERABLE A SQL INJECTION!
$query = "SELECT * FROM Usuarios WHERE usuario = '$usuario' AND contraseña = '$contraseña'";
$result = $conn->query($query);
```

---

## 🔧 Debugging

### **Verificar Errores**

```php
if (!$stmt->execute()) {
    echo "Error SQL: " . $stmt->error;
    echo "Código de error: " . $stmt->errno;
}
```

### **Ver Resultado de Query**

```php
$result = $stmt->get_result();
echo "Filas encontradas: " . $result->num_rows;

while ($row = $result->fetch_assoc()) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}
```

### **Verificar Afectadas**

```php
$stmt->execute();
echo "Filas afectadas: " . $conn->affected_rows;
```

---

## 📋 Checklist para Nuevas Consultas

- [ ] ¿Usé `prepare()` para prepared statement?
- [ ] ¿Usé `bind_param()` con el tipo correcto ('s', 'i', 'd')?
- [ ] ¿Ejecuté `execute()`?
- [ ] Para SELECT: ¿Usé `get_result()` y `fetch_assoc()`?
- [ ] ¿Cerré el statement con `close()`?
- [ ] ¿Verifiqué `$conn->error` si hay fallo?
- [ ] ¿Manejé excepciones en transacciones?

---

## 🚀 Ejemplo Completo - CRUD

```php
<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../database/conexion.php';

$action = $_GET['action'] ?? '';

// CREATE
if ($action === 'crear') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $query = "INSERT INTO Productos (nombre_producto, precio, stock, id_categoria) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sdii', $data['nombre'], $data['precio'], $data['stock'], $data['categoria']);
    
    if ($stmt->execute()) {
        echo json_encode(['exito' => true, 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['exito' => false, 'error' => $conn->error]);
    }
    $stmt->close();
}

// READ
else if ($action === 'obtener') {
    $id = $_GET['id'] ?? 0;
    
    $query = "SELECT * FROM Productos WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['exito' => true, 'datos' => $result->fetch_assoc()]);
    } else {
        echo json_encode(['exito' => false, 'error' => 'No encontrado']);
    }
    $stmt->close();
}

// UPDATE
else if ($action === 'actualizar') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $query = "UPDATE Productos SET nombre_producto = ?, precio = ?, stock = ? WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sdii', $data['nombre'], $data['precio'], $data['stock'], $data['id']);
    
    if ($stmt->execute()) {
        echo json_encode(['exito' => true]);
    } else {
        echo json_encode(['exito' => false, 'error' => $conn->error]);
    }
    $stmt->close();
}

// DELETE
else if ($action === 'eliminar') {
    $id = $_GET['id'] ?? 0;
    
    $query = "DELETE FROM Productos WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(['exito' => true]);
    } else {
        echo json_encode(['exito' => false, 'error' => $conn->error]);
    }
    $stmt->close();
}
?>
```

---

## 📞 Referencia Rápida

```php
require_once '../database/conexion.php';  // Usar $conn

// Prepared statement (LO NORMAL)
$stmt = $conn->prepare($query);
$stmt->bind_param('tipos', $var1, $var2, ...);
$stmt->execute();

// Para SELECT
$result = $stmt->get_result();
$row = $result->fetch_assoc();  // Un registro
$all = $result->fetch_all(MYSQLI_ASSOC);  // Todos

// Para INSERT, UPDATE, DELETE
echo $conn->affected_rows;  // Cuántos registros afectados
echo $conn->insert_id;  // ID del último insert
```

---

**Última actualización:** 2024
**Versión:** MySQLi - Compatible XAMPP
