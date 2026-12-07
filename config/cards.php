<?php

return [
    /*
     * Slugs cards may not use, since cards are served from the site root (/name/).
     * A card whose slug is listed here gets a suffix (contact → contact-1).
     * Add every new route and every new public/ directory here.
     */
    'reserved' => [
        // Application routes (routes/web.php)
        'login',
        'logout',
        'admin',
        'creer-ma-carte',
        'carte-creee',
        'supprimer-ma-carte',
        'carte',
        'mentions-legales',
        'politique-confidentialite',
        'conditions-utilisation',

        // Laravel health route (bootstrap/app.php)
        'up',

        // Package routes
        'altcha-challenge', // grantholle/laravel-altcha

        // public/ directories
        'c',
        'build',
        'fonts',
        'icons',
        'images',
        'storage',

        // Possible future routes
        'api',
        'aide',
        'tarifs',
        'contact',
        'connexion',
        'inscription',
        'compte',
        'blog',
        'recherche',
        'sitemap',
        'assets',
        'auth',
        'dashboard',
        'register',
        'password',
        'profile',
        'settings',
        'help',
        'support',
        'about',
        'terms',
        'privacy',
        'search',
        'robots',
    ],
];
