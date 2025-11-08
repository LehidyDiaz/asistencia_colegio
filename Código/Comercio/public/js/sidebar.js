document.addEventListener('DOMContentLoaded', function() {
    try {
        // Obtener elementos
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar-custom');

        // Verificar si los elementos existen
        if (!sidebarToggle) {
            console.warn('No se encontró el elemento sidebarToggle');
            return;
        }
        if (!sidebar) {
            console.warn('No se encontró el elemento sidebar-custom');
            return;
        }

        // Toggle del sidebar
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            if (sidebar && sidebar.classList) {
                sidebar.classList.toggle('active');
            }
        });

        // Cerrar sidebar al hacer clic fuera en dispositivos móviles
        document.addEventListener('click', function(event) {
            if (!sidebar || !sidebarToggle || !event.target) return;

            try {
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickOnToggle = sidebarToggle.contains(event.target);
                
                if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth < 768) {
                    sidebar.classList.remove('active');
                }
            } catch (error) {
                console.warn('Error al manejar el click:', error);
            }
        });

    } catch (error) {
        console.error('Error al inicializar el sidebar:', error);
    }
}); 