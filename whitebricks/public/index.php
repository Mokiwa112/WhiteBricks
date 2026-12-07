<?php
/** Homepage entry point. */

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

render('home', [
    'page'      => 'home',
    'bodyClass' => 'page-home',
    'preload'   => asset('img/hero-architecture.svg'),
]);
