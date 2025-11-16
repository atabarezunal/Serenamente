function setFontSize(size) {
    let body = document.body;
        
    body.classList.remove('font-size-normal', 'font-size-medium', 'font-size-large');

    if (size === 'normal') body.classList.add('font-size-normal');
    if (size === 'medium') body.classList.add('font-size-medium');
    if (size === 'large') body.classList.add('font-size-large');

    // Guardar preferencia en localStorage
    localStorage.setItem('fontSize', size);
}

// Cargar la preferencia al iniciar la página
document.addEventListener('DOMContentLoaded', () => {
    const savedSize = localStorage.getItem('fontSize') || 'normal';
    setFontSize(savedSize);
});
