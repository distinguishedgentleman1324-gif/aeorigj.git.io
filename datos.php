<?php
/**
 * =========================================================================
 * PHP/DATOS.PHP - Base de datos de artículos del blog
 * Puedes editar este arreglo o conectarlo a MySQL con PDO fácilmente.
 * =========================================================================
 */

$articulos = [
    [
        'id'           => 1,
        'categoria'    => 'Categoría 1',
        'fecha_iso'    => '2026-12-04',
        'fecha_texto'  => '4 de diciembre, 2026',
        'imagen_texto' => 'Imagen destacada (16:9)',
        'titulo'       => 'Título del primer artículo de ejemplo',
        'extracto'     => 'Este es el extracto inicial del artículo. Sirve para darle contexto rápido al lector antes de que haga clic para leer la publicación completa.',
        'contenido'    => [
            'Este es el contenido completo del primer artículo cargado dinámicamente desde PHP y mostrado mediante JavaScript.',
            'Puedes agregar tantos párrafos como necesites dentro de este arreglo para construir entradas extensas, guías o ensayos.'
        ]
    ],
    [
        'id'           => 2,
        'categoria'    => 'Categoría 2',
        'fecha_iso'    => '2026-11-28',
        'fecha_texto'  => '28 de noviembre, 2026',
        'imagen_texto' => 'Imagen destacada (16:9)',
        'titulo'       => 'Título del segundo artículo de ejemplo',
        'extracto'     => 'Un resumen breve que explica el tema principal de esta entrada. Puedes duplicar este bloque tantas veces como artículos necesites.',
        'contenido'    => [
            'Desarrollo completo de la segunda entrada del blog. Al hacer clic en "Leer más", el lector puede leer el texto completo sin perder su posición en la página.',
            'Además, el sistema actualiza automáticamente la URL (?articulo=2) para que puedas compartir el enlace directo.'
        ]
    ],
    [
        'id'           => 3,
        'categoria'    => 'Categoría 1',
        'fecha_iso'    => '2026-11-15',
        'fecha_texto'  => '15 de noviembre, 2026',
        'imagen_texto' => 'Imagen destacada (16:9)',
        'titulo'       => 'Título del tercer artículo de ejemplo',
        'extracto'     => 'Texto provisional para visualizar cómo se comporta el ritmo vertical entre varias tarjetas dentro de la columna principal.',
        'contenido'    => [
            'Tercer artículo de ejemplo dentro de la Categoría 1. Observa cómo el contador lateral en PHP calcula automáticamente cuántas entradas existen por cada tema.'
        ]
    ]
];
