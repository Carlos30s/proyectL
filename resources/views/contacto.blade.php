<h1>Formulario de Contacto</h1>

<form method="POST" action="/contacto">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre"><br><br>

    <label>Email:</label>
    <input type="email" name="email"><br><br>

    <label>Mensaje:</label>
    <textarea name="mensaje"></textarea><br><br>

    <button type="submit">Enviar</button>
</form>