<?php
/**
 * =========================================================================
 * INDEX.PHP - Tu estructura HTML original potenciada con lógica PHP
 * =========================================================================
 */
require_once __DIR__ . '/php/datos.php';

// Obtener filtros desde la URL (?categoria=Categoría 1 o ?q=texto)
$categoriaActiva = isset($_GET['categoria']) ? trim($_GET['categoria']) : 'Todas';
$busqueda        = isset($_GET['q']) ? trim($_GET['q']) : '';
$articuloModalId = isset($_GET['articulo']) ? (int)$_GET['articulo'] : 0;

// Calcular automáticamente cuántas entradas tiene cada categoría
$conteoCategorias = [];
foreach ($articulos as $art) {
    $cat = $art['categoria'];
    $conteoCategorias[$cat] = ($conteoCategorias[$cat] ?? 0) + 1;
}

// Filtrar artículos en el servidor PHP
$articulosFiltrados = array_filter($articulos, function ($art) use ($categoriaActiva, $busqueda) {
    $coincideCat = ($categoriaActiva === 'Todas' || strcasecmp($art['categoria'], $categoriaActiva) === 0);
    $coincideBusq = true;
    if ($busqueda !== '') {
        $texto = mb_strtolower($art['titulo'] . ' ' . $art['extracto'] . ' ' . $art['categoria'], 'UTF-8');
        $coincideBusq = (mb_strpos($texto, mb_strtolower($busqueda, 'UTF-8')) !== false);
    }
    return $coincideCat && $coincideBusq;
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrador de Blog</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <!-- Barra superior de progreso de lectura (controlada por JS) -->
    <div id="reading-progress" class="reading-progress"></div>

    <!-- ENCABEZADO Y NAVEGACIÓN -->
    <header class="site-header">
        <div class="container header-content">
            <div class="brand">
                <a href="index.php" class="logo">NombreDelBlog</a>
                <span class="tagline">Subtítulo breve de divulgación o temática</span>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" data-cat="Todas" class="nav-filter <?php echo $categoriaActiva === 'Todas' ? 'active' : ''; ?>">Inicio</a></li>
                    <li><a href="?categoria=Categoría 1" data-cat="Categoría 1" class="nav-filter <?php echo $categoriaActiva === 'Categoría 1' ? 'active' : ''; ?>">Categoría 1</a></li>
                    <li><a href="?categoria=Categoría 2" data-cat="Categoría 2" class="nav-filter <?php echo $categoriaActiva === 'Categoría 2' ? 'active' : ''; ?>">Categoría 2</a></li>
                    <li><a href="#acerca" class="btn-nav">Sobre el Blog</a></li>
                    <li>
                        <button type="button" id="theme-toggle" class="btn-theme" title="Cambiar tema">🌓</button>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL DEL BLOG -->
    <main id="inicio" class="container blog-layout">
        
        <!-- COLUMNA PRINCIPAL: FEED DE ARTÍCULOS -->
        <section class="posts-feed">
            <div class="feed-header">
                <h1 class="feed-title" id="feed-heading">
                    <?php 
                        if ($busqueda !== '') {
                            echo 'Resultados para: "' . htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') . '"';
                        } elseif ($categoriaActiva !== 'Todas') {
                            echo 'Categoría: ' . htmlspecialchars($categoriaActiva, ENT_QUOTES, 'UTF-8');
                        } else {
                            echo 'Últimas entradas';
                        }
                    ?>
                </h1>
                <?php if ($categoriaActiva !== 'Todas' || $busqueda !== ''): ?>
                    <a href="index.php" class="reset-filter" id="reset-filter-btn">✕ Ver todas</a>
                <?php else: ?>
                    <a href="index.php" class="reset-filter hidden" id="reset-filter-btn">✕ Ver todas</a>
                <?php endif; ?>
            </div>

            <div id="posts-container" class="posts-list">
                <?php if (count($articulosFiltrados) === 0): ?>
                    <div class="empty-state">
                        <p>No se encontraron artículos que coincidan con tu búsqueda.</p>
                        <a href="index.php" class="btn-nav">Volver al inicio</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($articulosFiltrados as $art): ?>
                        <article class="post-card" data-category="<?php echo htmlspecialchars($art['categoria'], ENT_QUOTES, 'UTF-8'); ?>" data-id="<?php echo $art['id']; ?>">
                            <div class="post-image-placeholder">
                                <?php echo htmlspecialchars($art['imagen_texto'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <div class="post-content">
                                <div class="post-meta">
                                    <span class="badge"><?php echo htmlspecialchars($art['categoria'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <time datetime="<?php echo htmlspecialchars($art['fecha_iso'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($art['fecha_texto'], ENT_QUOTES, 'UTF-8'); ?>
                                    </time>
                                </div>
                                <h2 class="post-title">
                                    <a href="?articulo=<?php echo $art['id']; ?>" onclick="openArticleModal(<?php echo $art['id']; ?>); return false;">
                                        <?php echo htmlspecialchars($art['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h2>
                                <p class="post-excerpt">
                                    <?php echo htmlspecialchars($art['extracto'], ENT_QUOTES, 'UTF-8'); ?>
                                </p>
                                <a href="?articulo=<?php echo $art['id']; ?>" onclick="openArticleModal(<?php echo $art['id']; ?>); return false;" class="read-more">
                                    Leer más &rarr;
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- BARRA LATERAL (SIDEBAR) -->
        <aside class="sidebar">
            
            <!-- Widget: Buscador en tiempo real (JS) y por GET (PHP) -->
            <div class="widget">
                <h3 class="widget-title">Buscar en el blog</h3>
                <form method="GET" action="index.php" class="search-form">
                    <input 
                        type="text" 
                        name="q" 
                        id="search-input" 
                        value="<?php echo htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8'); ?>" 
                        placeholder="Escribe una palabra clave..."
                    >
                    <button type="submit">Buscar</button>
                </form>
            </div>

            <!-- Widget: Sobre el proyecto -->
            <div id="acerca" class="widget">
                <h3 class="widget-title">Sobre este espacio</h3>
                <p>Breve presentación del autor o del propósito del blog. Ideal para conectar con quienes llegan por primera vez.</p>
            </div>

            <!-- Widget: Categorías dinámicas desde PHP -->
            <div class="widget">
                <h3 class="widget-title">Categorías</h3>
                <ul class="widget-list">
                    <?php foreach ($conteoCategorias as $nombreCat => $total): ?>
                        <li>
                            <a href="?categoria=<?php echo urlencode($nombreCat); ?>" data-cat="<?php echo htmlspecialchars($nombreCat, ENT_QUOTES, 'UTF-8'); ?>" class="sidebar-cat-link">
                                <?php echo htmlspecialchars($nombreCat, ENT_QUOTES, 'UTF-8'); ?> 
                                <span>(<?php echo $total; ?>)</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Widget: Entradas populares -->
            <div class="widget">
                <h3 class="widget-title">Entradas populares</h3>
                <ul class="widget-list">
                    <?php foreach (array_slice($articulos, 0, 3) as $pop): ?>
                        <li>
                            <a href="?articulo=<?php echo $pop['id']; ?>" onclick="openArticleModal(<?php echo $pop['id']; ?>); return false;">
                                <?php echo htmlspecialchars($pop['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </aside>

    </main>

    <!-- MODAL DE LECTURA COMPLETA (JS + PHP) -->
    <div id="article-modal" class="modal-backdrop hidden">
        <div class="modal-box">
            <div class="modal-header">
                <span id="modal-badge" class="badge">Categoría</span>
                <button type="button" onclick="closeArticleModal()" class="modal-close">✕ Cerrar</button>
            </div>
            <h2 id="modal-title" class="modal-title">Título del artículo</h2>
            <p id="modal-date" class="modal-date">Fecha</p>
            <div id="modal-body" class="modal-body"></div>
        </div>
    </div>

    <!-- PIE DE PÁGINA -->
    <footer class="site-footer">
        <div class="container footer-content">
            <p>&copy; <?php echo date('Y'); ?> NombreDelBlog. Borrador en desarrollo con PHP y JS.</p>
            <ul class="footer-links">
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#acerca">Sobre el Blog</a></li>
            </ul>
        </div>
    </footer>

    <!-- Puente de datos desde PHP hacia JavaScript -->
    <script>
        window.BLOG_DATA = {
            articulos: <?php echo json_encode($articulos, JSON_UNESCAPED_UNICODE); ?>,
            articuloInicialId: <?php echo (int)$articuloModalId; ?>
        };
    </script>
    <script src="js/app.js"></script>
</body>
</html>
