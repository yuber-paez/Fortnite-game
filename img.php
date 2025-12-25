<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form id="registroForm" enctype="multipart/form-data">
        <div>
            <label for="imagen" class="form-label">Imagen de perfil</label>
            <input
                type="file"
                class="form-control"
                id="imagen"
                name="imagen"
                accept=".png"
                required />
            <div id="errorImagen"></div>
        </div>

        <div>
            <button type="submit" >Guardar</button>
          </div>
    </form>


    <script>
      const form = document.getElementById("registroForm");

      form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const formData = new FormData();
        formData.append("imagen", document.getElementById("imagen").files[0]);

        try {
          const response = await fetch("guardar.php", {
            method: "POST",
            body: formData,
          });

          const result = await response.json();

          if (result.message) {
            alert(result.message);
            limpiarFormulario();
          } else if (result.error) {
            alert(result.error);
          }
        } catch (error) {
          console.error(error);
          alert("Error al conectar con el servidor.");
        }

        function limpiarFormulario() {
          document.getElementById("imagen").value = "";
        }
      });
    </script>


</body>
</html>