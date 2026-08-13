<?php

/* =====================================================
   STRIPE CONFIG - SECURISE
===================================================== */

/*
 * Ne jamais stocker les clés Stripe directement dans GitHub.
 * Définir sur le serveur :
 * STRIPE_SECRET_KEY=cle_secrete_stripe
 * STRIPE_PUBLIC_KEY=pk_test_...
 */

$secretKey = getenv('STRIPE_SECRET_KEY');
$publicKey = getenv('STRIPE_PUBLIC_KEY');

if (!$secretKey || !$publicKey) {
    die("Configuration Stripe manquante : variables d'environnement non définies.");
}

define('STRIPE_SECRET_KEY', $secretKey);
define('STRIPE_PUBLIC_KEY', $publicKey);

/* =====================================================
   SITE URL
===================================================== */

define(
    'SITE_URL',
    'https://minicartransgps.synology.me/minicartrans'
);

/* =====================================================
   STRIPE MODE
===================================================== */

define(
    'STRIPE_MODE',
    'test'
);
