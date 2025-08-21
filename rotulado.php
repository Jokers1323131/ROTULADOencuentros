<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Gestión de Productos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:linear-gradient(135deg,#f3f6fb,#e9eef6);font-family:"Segoe UI",Tahoma,Arial,sans-serif}
    .navbar{background:linear-gradient(90deg,#0d6efd,#6610f2)}
    .navbar-brand{color:#fff!important;font-weight:800;letter-spacing:.5px;text-transform:uppercase}
    .card{border:none;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.08)}
    .tab-content .table{background:#fff;border-radius:10px;overflow:hidden}
    thead{background:linear-gradient(90deg,#0d6efd,#6610f2);color:#fff;text-transform:uppercase;letter-spacing:.5px}
    .badge{font-weight:700;border-radius:20px}
    .btn-gradient{background:linear-gradient(90deg,#0d6efd,#6610f2);color:#fff;border:none;border-radius:50px}
    .btn-gradient:hover{opacity:.92}
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
      <a class="navbar-brand" href="#"><span class="me-2">📦</span>ROTULADO DE PRODUCTOS</a>
    </div>
  </nav>

  <div class="container pb-5">
    <div class="row g-4">
      <!-- Formulario -->
      <div class="col-lg-4">
        <div class="card p-4">
          <h5 class="text-primary fw-bold text-uppercase mb-3">Añadir producto</h5>
          <form id="formProducto" class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">Nombre</label>
              <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Producción</label>
              <input type="date" name="produccion" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Vencimiento</label>
              <input type="date" name="vencimiento" class="form-control" required>
            </div>
            <div class="col-12 d-grid">
              <button type="submit" class="btn btn-gradient py-2 fw-bold text-uppercase">➕ Guardar</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Tabs + tablas -->
      <div class="col-lg-8">
        <div class="card p-4">
          <ul class="nav nav-tabs" id="tabsProductos" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab-todos" data-bs-toggle="tab" data-bs-target="#pane-todos" type="button" role="tab">
                📋 Todos
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-proximos" data-bs-toggle="tab" data-bs-target="#pane-proximos" type="button" role="tab">
                ⏳ Próximos a vencer
              </button>
            </li>
          </ul>

          <div class="tab-content pt-3">
            <div class="tab-pane fade show active" id="pane-todos" role="tabpanel">
              <div id="tablaProductos" class="table-responsive"></div>
            </div>
            <div class="tab-pane fade" id="pane-proximos" role="tabpanel">
              <div id="tablaProximos" class="table-responsive"></div>
            </div>
          </div>
        </div>
      </div>
    </div> 
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Carga tablas
    function cargarProductos() {
      fetch('productos.php?action=listar')
        .then(r => r.text())
        .then(html => document.getElementById('tablaProductos').innerHTML = html);
    }
    function cargarProximos() {
      fetch('productos.php?action=proximos')
        .then(r => r.text())
        .then(html => document.getElementById('tablaProximos').innerHTML = html);
    }

    // Agregar
    document.getElementById('formProducto').addEventListener('submit', function(e){
      e.preventDefault();
      const datos = new FormData(this);
      fetch('productos.php?action=agregar', { method:'POST', body: datos })
        .then(() => {
          this.reset();
          cargarProductos();
          cargarProximos();
        });
    });

    // Eliminar (expuesto en global porque lo llama el HTML generado por productos.php)
    window.eliminarProducto = function(id){
      if (!confirm('¿Eliminar este producto?')) return;
      fetch('productos.php?action=eliminar&id=' + id)
        .then(() => { cargarProductos(); cargarProximos(); });
    };

    // Inicial
    cargarProductos();
    cargarProximos();
  </script>
</body>
</html>
