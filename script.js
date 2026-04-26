document.addEventListener('DOMContentLoaded', function() {
    const btnSaludo = document.getElementById('btnSaludo');
    const mensaje = document.getElementById('mensaje');
    
    const saludos = [
        '¡Hola! Que tengas un excelente día.',
        '¡Bienvenido! Gracias por visitarnos.',
        '¡Saludos! Es un placer verte aquí.',
        '¡Hey! Esperamos que disfrutes tu visita.'
    ];
    
    btnSaludo.addEventListener('click', function() {
        const randomIndex = Math.floor(Math.random() * saludos.length);
        mensaje.textContent = saludos[randomIndex];
        
        // Efecto visual
        mensaje.style.opacity = '0';
        setTimeout(() => {
            mensaje.style.transition = 'opacity 0.5s';
            mensaje.style.opacity = '1';
        }, 50);
    });
});