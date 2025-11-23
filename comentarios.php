<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentarios | Real Madrid C.F.</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>👑</text></svg>">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="header">
        <div class="contenedor">
            <h1>REAL MADRID C.F. | HALA MADRID Y NADA MAS</h1>
            <nav class="nav">
                <a href="index.html">Inicio</a>
                <a href="palmares.html">Palmarés</a>
                <a href="jugadores.html">Leyendas</a>
                <a href="comentarios.php" class="activo">Comentarios</a>
            </nav>
        </div>
    </header>

    <main>
        <section id="formulario" class="seccion">
            <div class="contenedor">
                <h2>Envía tu Comentario</h2>
                <p>Comparte tus opiniones sobre el Real Madrid. Ingresa tu nombre y apellido, y el comentario. La fecha se agregará automáticamente.</p>
                <form id="formComentario">
                    <div class="grid-elementos">
                        <div class="tarjeta">
                            <label for="nombre"><strong>Nombre:</strong></label>
                            <input type="text" id="nombre" required>
                        </div>
                        <div class="tarjeta">
                            <label for="apellido"><strong>Apellido:</strong></label>
                            <input type="text" id="apellido" required>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <label for="comentario"><strong>Comentario:</strong></label>
                        <textarea id="comentario" rows="4" required></textarea>
                    </div>
                    <button type="submit" style="background-color: var(--azul-marino); color: var(--blanco); padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Enviar Comentario</button>
                </form>
            </div>
        </section>

        <section id="comentarios" class="seccion">
            <div class="contenedor">
                <h2>Comentarios Recientes</h2>
                <div id="listaComentarios" class="grid-elementos">

                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="contenedor">
            <p>© 2025 Real Madrid C.F. / Madrid, Madrid, Madrid ¡Hala Madrid! Y nada más Y nada más ¡Hala Madrid!</p>
        </div>
    </footer>

    <script>
        const form = document.getElementById('formComentario');
        const listaComentarios = document.getElementById('listaComentarios');
        let comentarios = JSON.parse(localStorage.getItem('comentarios')) || [];


        window.onload = function() {
            comentarios.forEach((com, index) => agregarComentario(com.nombre, com.apellido, com.texto, com.fecha, index));
        };

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nombre = document.getElementById('nombre').value;
            const apellido = document.getElementById('apellido').value;
            const comentario = document.getElementById('comentario').value;
            const fecha = new Date().toLocaleString('es-ES'); 

            
            agregarComentario(nombre, apellido, comentario, fecha, comentarios.length);

            
            comentarios.push({ nombre, apellido, texto: comentario, fecha });
            localStorage.setItem('comentarios', JSON.stringify(comentarios));

           
            form.reset();
        });

        function agregarComentario(nombre, apellido, texto, fecha, index) {
            const comentarioDiv = document.createElement('div');
            comentarioDiv.classList.add('tarjeta');
            comentarioDiv.setAttribute('data-index', index);
            comentarioDiv.innerHTML = `
                <h3>${nombre} ${apellido}</h3>
                <p><strong>Fecha:</strong> ${fecha}</p>
                <p>${texto}</p>
                <div class="acciones">
                    <button class="editar">Editar</button>
                    <button class="eliminar">Eliminar</button>
                </div>
                <div class="editar-form" style="display: none;">
                    <input type="text" class="edit-nombre" value="${nombre}" required>
                    <input type="text" class="edit-apellido" value="${apellido}" required>
                    <textarea class="edit-texto" rows="3" required>${texto}</textarea>
                    <button class="guardar">Guardar</button>
                    <button class="cancelar">Cancelar</button>
                </div>
            `;
            listaComentarios.appendChild(comentarioDiv);

            // Event listeners para editar y eliminar
            comentarioDiv.querySelector('.editar').addEventListener('click', () => editarComentario(comentarioDiv, index));
            comentarioDiv.querySelector('.eliminar').addEventListener('click', () => eliminarComentario(index));
            comentarioDiv.querySelector('.guardar').addEventListener('click', () => guardarEdicion(comentarioDiv, index));
            comentarioDiv.querySelector('.cancelar').addEventListener('click', () => cancelarEdicion(comentarioDiv));
        }

        function editarComentario(div, index) {
            div.querySelector('.acciones').style.display = 'none';
            div.querySelector('.editar-form').style.display = 'block';
        }

        function guardarEdicion(div, index) {
            const nuevoNombre = div.querySelector('.edit-nombre').value;
            const nuevoApellido = div.querySelector('.edit-apellido').value;
            const nuevoTexto = div.querySelector('.edit-texto').value;

            comentarios[index] = { ...comentarios[index], nombre: nuevoNombre, apellido: nuevoApellido, texto: nuevoTexto };
            localStorage.setItem('comentarios', JSON.stringify(comentarios));
            // Recargar la página para reflejar cambios (o actualizar manualmente)
            location.reload();
        }

        function cancelarEdicion(div) {
            div.querySelector('.acciones').style.display = 'block';
            div.querySelector('.editar-form').style.display = 'none';
        }

        function eliminarComentario(index) {
            comentarios.splice(index, 1);
            localStorage.setItem('comentarios', JSON.stringify(comentarios));
            location.reload(); // Recargar para actualizar índices
        }
    </script>
</body>
</html>