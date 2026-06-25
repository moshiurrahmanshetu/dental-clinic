<?php
/**
 * Base Middleware
 * 
 * Provides interface for middleware implementation
 */

namespace App\Middleware;

abstract class Middleware
{
    /**
     * Handle incoming request
     *
     * @param callable $next
     * @return mixed
     */
    abstract public function handle(callable $next): mixed;
}
