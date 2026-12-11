document.querySelectorAll('textarea').forEach((campo) => {
    const ajustar = () => {
        campo.style.height = 'auto';
        campo.style.height = Math.min(campo.scrollHeight + 4, 240) + 'px';
    };
    campo.addEventListener('input', ajustar);
    ajustar();
});
