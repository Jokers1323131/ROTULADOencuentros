<?php
session_start();
date_default_timezone_set('America/Lima');

// Si algún día usas librerías externas (ejemplo PhpSpreadsheet), van aquí:
# use PhpOffice\PhpSpreadsheet\Spreadsheet;
# use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$file = __DIR__ . '/productos.json';

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

function cargarProductos() {
    global $file;
    return json_decode(file_get_contents($file), true) ?: [];
}

function guardarProductos($productos) {
    global $file;
    file_put_contents($file, json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function esFechaValidaYmd(string $f): bool {
    return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $f);
}

function diasEntreHoy(string $fechaYmd): int {
    $hoy = new DateTime('today');
    $d   = DateTime::createFromFormat('Y-m-d', $fechaYmd);
    if (!$d) return -9999;
    return (int)$hoy->diff($d)->format('%r%a');
}

$action = $_GET["action"] ?? "";

/** Agregar **/
if ($action === "agregar" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $productos   = cargarProductos();
    $nombre      = htmlspecialchars(trim($_POST["nombre"] ?? ""));
    $produccion  = $_POST["produccion"]  ?? "";
    $vencimiento = $_POST["vencimiento"] ?? "";

    if ($nombre && esFechaValidaYmd($produccion) && esFechaValidaYmd($vencimiento)) {
        if (diasEntreHoy($produccion) <= diasEntreHoy($vencimiento)) {
            $productos[] = [
                "nombre"      => $nombre,
                "produccion"  => $produccion,
                "vencimiento" => $vencimiento
            ];
            guardarProductos($productos);
        }
    }
    exit;
}

/** Eliminar **/
if ($action === "eliminar" && isset($_GET["id"])) {
    $productos = cargarProductos();
    $id = (int) $_GET["id"];
    if (isset($productos[$id])) {
        unset($productos[$id]);
        $productos = array_values($productos);
        guardarProductos($productos);
    }
    exit;
}

/** Editar **/
if ($action === "editar" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $productos   = cargarProductos();
    $id          = (int) ($_POST["id"] ?? -1);
    $nombre      = htmlspecialchars(trim($_POST["nombre"] ?? ""));
    $produccion  = $_POST["produccion"]  ?? "";
    $vencimiento = $_POST["vencimiento"] ?? "";

    if (isset($productos[$id]) && $nombre && esFechaValidaYmd($produccion) && esFechaValidaYmd($vencimiento)) {
        $productos[$id] = [
            "nombre"      => $nombre,
            "produccion"  => $produccion,
            "vencimiento" => $vencimiento
        ];
        guardarProductos($productos);
    }
    exit;
}

/** Listar **/
if ($action === "listar") {
    $productos = cargarProductos();

    if (empty($productos)) {
        echo "<p class='text-muted'>No hay productos registrados</p>";
        exit;
    }

    echo '<table class="table table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Producción</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>';

    foreach ($productos as $i => $p) {
        $dias = diasEntreHoy($p["vencimiento"]);
        if ($dias < 0) {
            $estado = "<span class='badge bg-danger'>❌ Vencido</span>";
        } elseif ($dias === 0) {
            $estado = "<span class='badge bg-warning text-dark'>⚠️ Vence hoy</span>";
        } elseif ($dias === 1) {
            $estado = "<span class='badge bg-warning text-dark'>⚠️ Vence mañana</span>";
        } else {
            $estado = "<span class='badge bg-success'>✅ Vigente</span> <small>(faltan $dias días)</small>";
        }

        echo "<tr>
                <td>".($i+1)."</td>
                <td>".htmlspecialchars($p["nombre"])."</td>
                <td>{$p["produccion"]}</td>
                <td>{$p["vencimiento"]}</td>
                <td>{$estado}</td>
                <td>
                    <button class='btn btn-sm btn-primary' onclick='editarProducto($i)'>✏️ Editar</button>
                    <button class='btn btn-sm btn-danger' onclick='eliminarProducto($i)'>🗑 Eliminar</button>
                </td>
              </tr>";
    }

    echo '</tbody></table>';
    exit;
}

/** Próximos a vencer **/
if ($action === "proximos") {
    $productos = cargarProductos();
    $proximos = [];

    foreach ($productos as $i => $p) {
        $dias = diasEntreHoy($p["vencimiento"]);
        if ($dias >= 0 && $dias <= 2) {
            $proximos[] = $p + ["dias" => $dias];
        }
    }

    if (empty($proximos)) {
        echo "<p class='text-success'>✅ No hay productos próximos a vencer</p>";
        exit;
    }

    echo '<h4 class="mt-4">📌 Productos próximos a vencer</h4>';
    echo '<ul class="list-group">';
    foreach ($proximos as $p) {
        $txt = $p["dias"] === 0 ? "vence HOY" : ($p["dias"] === 1 ? "vence MAÑANA" : "vence en {$p["dias"]} días");
        echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                <strong>".htmlspecialchars($p["nombre"])."</strong>
                <span class='badge bg-warning text-dark'>$txt</span>
              </li>";
    }
    echo '</ul>';
    exit;
}
