import html2pdf from 'html2pdf.js';

window.html2pdf = html2pdf;

/**
 * Generador de documentos institucionales en calidad de impresión (~300 DPI).
 * Los diseños del sistema miden 816x1056 px, equivalentes a Carta a 96 DPI.
 * 816 * 3.125 = 2550 y 1056 * 3.125 = 3300 px (aprox. 300 DPI).
 */
function reiNombreDescargaUnico(filename) {
    const ahora = new Date();
    const p = (n, l = 2) => String(n).padStart(l, '0');
    const sello = `${ahora.getFullYear()}${p(ahora.getMonth()+1)}${p(ahora.getDate())}-${p(ahora.getHours())}${p(ahora.getMinutes())}${p(ahora.getSeconds())}-${p(ahora.getMilliseconds(),3)}`;
    const base = String(filename || 'documento.pdf').replace(/\.pdf$/i, '');
    return `${base}-${sello}.pdf`;
}

window.REIPdf = {
    async save(element, filename, { pages = 1 } = {}) {
        if (!element) {
            throw new Error('No se encontró el documento para generar el PDF.');
        }

        if (document.fonts?.ready) {
            await document.fonts.ready;
        }

        const images = Array.from(element.querySelectorAll('img'));
        await Promise.all(images.map((img) => {
            if (img.complete && img.naturalWidth > 0) return Promise.resolve();
            return new Promise((resolve) => {
                const done = () => resolve();
                img.addEventListener('load', done, { once: true });
                img.addEventListener('error', done, { once: true });
            });
        }));

        // Un frame es suficiente una vez que el iframe fue precargado.
        await new Promise((resolve) => requestAnimationFrame(resolve));

        const options = {
            margin: 0,
            filename: reiNombreDescargaUnico(filename),
            image: { type: 'png', quality: 1 },
            html2canvas: {
                scale: 3.125,
                useCORS: false,
                allowTaint: false,
                backgroundColor: '#ffffff',
                logging: false,
                width: 816,
                windowWidth: 816,
                scrollX: 0,
                scrollY: 0,
                imageTimeout: 0,
                removeContainer: true,
            },
            jsPDF: {
                unit: 'in',
                format: 'letter',
                orientation: 'portrait',
                compress: true,
                precision: 16,
            },
            pagebreak: {
                mode: ['css', 'legacy'],
            },
        };

        // Ayuda a html2pdf a respetar exactamente las hojas pre-maquetadas.
        element.setAttribute('data-rei-pdf-pages', String(pages));
        try {
            await html2pdf().set(options).from(element).save();
        } finally {
            element.removeAttribute('data-rei-pdf-pages');
        }
    },
};
