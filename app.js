/* =========================================================================
 * JS/APP.JS - Interactividad del blog conectada con PHP
 * ========================================================================= */

const { articulos, articuloInicialId } = window.BLOG_DATA || { articulos: [], articuloInicialId: 0 };

const progressBar     = document.getElementById('reading-progress');
const searchInput     = document.getElementById('search-input');
const postCards       = document.querySelectorAll('.post-card');
const feedHeading     = document.getElementById('feed-heading');
const resetFilterBtn  = document.getElementById('reset-filter-btn');
const themeToggleBtn  = document.getElementById('theme-toggle');

// 1. Barra de progreso de lectura al hacer scroll
window.addEventListener('scroll', () => {
    if (!progressBar) return;
    const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const percent = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    progressBar.style.width = `${Math.min(100, Math.max(0, percent))}%`;
});

// 2. Modo Oscuro / Claro persistente con localStorage
if (localStorage.getItem('blog_theme') === 'dark') {
    document.body.classList.add('dark-mode');
}

if (themeToggleBtn) {
    themeToggleBtn.addEventListener('click', () => {
        const isDark = document.body.classList.toggle('dark-mode');
        localStorage.setItem('blog_theme', isDark ? 'dark' : 'light');
    });
}

// 3. Buscador instantáneo en tiempo real sobre las tarjetas cargadas
if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        const termino = e.target.value.trim().toLowerCase();
        let visibles = 0;

        postCards.forEach(card => {
            const texto = card.textContent.toLowerCase();
            if (texto.includes(termino)) {
                card.classList.remove('hidden');
                visibles++;
            } else {
                card.classList.add('hidden');
            }
        });

        if (termino.length > 0) {
            feedHeading.textContent = `Buscando: "${e.target.value}" (${visibles})`;
            if (resetFilterBtn) resetFilterBtn.classList.remove('hidden');
        } else {
            feedHeading.textContent = 'Últimas entradas';
            if (resetFilterBtn) resetFilterBtn.classList.add('hidden');
        }
    });
}

// 4. Modal de lectura completa del artículo
function openArticleModal(id) {
    const articulo = articulos.find(a => a.id === id);
    if (!articulo) return;

    // Actualizar URL con parámetro ?articulo=ID sin recargar
    const url = new URL(window.location.href);
    url.searchParams.set('articulo', id);
    window.history.replaceState({}, '', url);

    document.getElementById('modal-badge').textContent = articulo.categoria;
    document.getElementById('modal-title').textContent = articulo.titulo;
    document.getElementById('modal-date').textContent  = articulo.fecha_texto;
    document.getElementById('modal-body').innerHTML    = articulo.contenido
        .map(parrafo => `<p>${parrafo}</p>`)
        .join('');

    document.getElementById('article-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeArticleModal() {
    const url = new URL(window.location.href);
    url.searchParams.delete('articulo');
    window.history.replaceState({}, '', url);

    document.getElementById('article-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

// Cerrar modal con tecla Escape o clic fuera de la caja
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeArticleModal();
});

const modalBackdrop = document.getElementById('article-modal');
if (modalBackdrop) {
    modalBackdrop.addEventListener('click', (e) => {
        if (e.target === modalBackdrop) closeArticleModal();
    });
}

// Abrir automáticamente el artículo si viene ?articulo=ID desde PHP
window.addEventListener('DOMContentLoaded', () => {
    if (articuloInicialId > 0) {
        openArticleModal(articuloInicialId);
    }
});
