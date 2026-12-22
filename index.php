<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Departamentos</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 2rem; }
    table { border-collapse: collapse; margin: 1rem 0; }
    th, td { border: 1px solid #999; padding: 0.5rem 1rem; }
    th { background: #eee; }
  </style>
</head>
<body>
  <h1>Listado de departamentos</h1>
  <p>Consulta los departamentos disponibles.</p>
  <p id="mensaje">Cargando departamentos…</p>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th></tr></thead>
    <tbody id="filas"></tbody>
  </table>
    <a href="prueba.php">Recargar página</a>

  <script>
    async function cargarDepartamentos() {
      const mensaje = document.getElementById('mensaje');
      const filas = document.getElementById('filas');

      try {
        const respuesta = await fetch('departamentos.php');
        if (!respuesta.ok) {
          throw new Error('Error al consultar los departamentos');
        }
        const departamentos = await respuesta.json();

        departamentos.forEach(function (departamento) {
          const fila = document.createElement('tr');
          const id = document.createElement('td');
          const nombre = document.createElement('td');
          id.textContent = departamento.id;
          nombre.textContent = departamento.nombre;
          fila.append(id, nombre);
          filas.appendChild(fila);
        });

        mensaje.textContent = departamentos.length
          ? ''
          : 'No hay departamentos.';
      } catch (error) {
        mensaje.textContent = 'No se han podido cargar los datos.';
      }
    }

    cargarDepartamentos();
  </script>
</body>
</html>
