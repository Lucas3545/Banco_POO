(function () {
    const form = document.getElementById('form-registro');
    const storageKey = 'banco_poo_registro';
    if (!form) return;

    try {
        const rawData = localStorage.getItem(storageKey);
        if (rawData) {
            const saved = JSON.parse(rawData);
            const fields = ['nombre', 'edad', 'saldo', 'tipo_operacion', 'monto_operacion'];
            fields.forEach((name) => {
                if (saved[name] !== undefined && form.elements[name]) {
                    form.elements[name].value = saved[name];
                }
            });
        }
    } catch (error) {
        console.error('No se pudo leer localStorage:', error);
    }

    form.addEventListener('input', () => {
        const data = {
            nombre: form.elements.nombre.value,
            edad: form.elements.edad.value,
            saldo: form.elements.saldo.value,
            tipo_operacion: form.elements.tipo_operacion.value,
            monto_operacion: form.elements.monto_operacion.value
        };
        localStorage.setItem(storageKey, JSON.stringify(data));
    });

    form.addEventListener('submit', () => {
        localStorage.removeItem(storageKey);
    });
})();
