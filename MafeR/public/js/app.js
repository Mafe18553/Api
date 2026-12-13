document.addEventListener('DOMContentLoaded', () => {
    // Carga de ciudades al seleccionar un departamento (API propia que consume API Colombia).
    const departamento = document.querySelector('#departamento');
    const ciudad = document.querySelector('#ciudad');
    const mensaje = document.querySelector('#geo-message');
    if (departamento && ciudad) {
        departamento.addEventListener('change', async () => {
            const id = departamento.selectedOptions[0]?.dataset.id;
            ciudad.innerHTML = '<option value="">Cargando ciudades...</option>';
            ciudad.disabled = true;
            if (!id) { ciudad.innerHTML = '<option value="">Selecciona departamento primero</option>'; return; }
            try {
                const response = await fetch(`/api/v1/departamentos/${id}/ciudades`, {headers: {'Accept': 'application/json'}});
                const payload = await response.json();
                if (!response.ok) throw new Error(payload.mensaje || 'Servicio no disponible');
                ciudad.innerHTML = '<option value="">Selecciona una ciudad</option>';
                (payload.data || []).forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.name || item.nombre || '';
                    option.textContent = option.value;
                    ciudad.appendChild(option);
                });
                ciudad.disabled = false;
                if (mensaje) mensaje.textContent = 'Ciudades cargadas correctamente.';
            } catch (error) {
                ciudad.innerHTML = '<option value="">No se pudieron cargar las ciudades</option>';
                if (mensaje) mensaje.textContent = 'Servicio externo no disponible. Recarga el formulario o registra la ubicación manualmente.';
            }
        });
    }

    // En el formulario web, los productos marcados se incluyen en el pedido.
    document.querySelectorAll('.product-toggle').forEach(toggle => {
        toggle.addEventListener('change', () => {
            const quantity = document.getElementById(toggle.dataset.target);
            const hiddenProduct = quantity?.parentElement?.querySelector('input[type="hidden"]');
            if (quantity) quantity.disabled = !toggle.checked;
            if (hiddenProduct) hiddenProduct.disabled = !toggle.checked;
        });
    });
});
