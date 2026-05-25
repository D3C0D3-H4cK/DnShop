function agregarUno(producto_id, titulo, precio, imagen) {
    
    const enSeccion = window.location.pathname.includes('/sections/');
    const urlDestino = enSeccion ? '../cart-add.php' : 'cart-add.php';

    fetch(urlDestino, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `producto_id=${producto_id}&titulo=${encodeURIComponent(titulo)}&precio=${precio}&imagen=${encodeURIComponent(imagen)}&cantidad=1`
    })
    .then(response => {
        if (!response.ok) throw new Error('Error en la red o archivo no encontrado (404)');
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert('¡Bolso agregado al carrito con éxito!');
            const badge = document.getElementById('cart-badge');
            if (badge) location.reload();
        } else {
            alert('Error del servidor: ' + data.error);
            console.log('Datos recibidos incompletos:', data.recibido);
        }
    })
    .catch(error => {
        console.error('Error en la petición Fetch:', error);
        alert('Hubo un problema al conectar con el carrito. Revisa la consola (F12).');
    });
}