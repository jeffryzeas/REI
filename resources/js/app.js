import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import { createIcons, icons } from 'lucide';

window.Swal = Swal;
window.lucide = {
    icons,
    createIcons(options = {}) {
        return createIcons({ icons, ...options });
    },
};

window.Alpine = Alpine;
Alpine.start();

// Renderiza los iconos iniciales una vez que el DOM esté listo.
document.addEventListener('DOMContentLoaded', () => {
    window.lucide.createIcons();
});
