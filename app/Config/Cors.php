<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Cross-Origin Resource Sharing (CORS) Configuration
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
 */
class Cors extends BaseConfig
{
    /**
     * The default CORS configuration.
     *
     * @var array{
     *      allowedOrigins: list<string>,
     *      allowedOriginsPatterns: list<string>,
     *      supportsCredentials: bool,
     *      Credentials: bool,
     *      allowedHeaders: list<string>,
     *      exposedHeaders: list<string>,
     *      allowedMethods: list<string>,
     *      maxAge: int,
     *  }
     */
  public array $default = [
    'allowedOrigins'         => ['*'], // Change to specific origins for better security
    'allowedOriginsPatterns' => [],
    'supportsCredentials'    => true,
    'Credentials'            =>true,
    'allowedHeaders'         => ['Content-Type', 'Authorization', 'X-Requested-With', 'Accept', 'X-Pagination-Page', 'X-Pagination-Total'], // Add pagination headers if used
    'exposedHeaders'         => ['X-Pagination-Page', 'X-Pagination-Total'], // Expose pagination headers
    'allowedMethods'         => ['GET', 'POST', 'OPTIONS', 'PUT', 'DELETE'],
    'maxAge'                 => 0,
    ];
}
