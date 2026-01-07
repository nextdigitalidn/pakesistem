<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseVerifier;

class VerifyCsrfToken extends BaseVerifier
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        '/install/details',
        '/install/post-details',
        '/install/install-alternate',
        '/api/ecom/customers',
        '/api/ecom/orders',
        '/webhook/*',
        '/ipay88/callback',
        '/ipay88/return',
        '/tripay/callback',
        '/tripay/return',
        '/subscription/ipay88/callback',
        '/subscription/ipay88/return',
        '/subscription/ipay88-callback',
        '/subscription/ipay88-return',
        '/subscription/tripay/callback',
        '/subscription/tripay/return',
        '/subscription/tripay-callback',
        '/module-subscription/ipay88-callback',
        '/module-subscription/ipay88-return',
    ];
}
