<?php
/**
 * Base Controller
 * 
 * Provides common functionality for all controllers
 */

namespace App\Controllers;

use App\Helpers\View;
use App\Helpers\Request;
use App\Helpers\Response;
use App\Helpers\Auth;
use App\Helpers\Session;

abstract class Controller
{
    /**
     * @var Request
     */
    protected Request $request;

    /**
     * @var array
     */
    protected array $middleware = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->request = new Request();
    }

    /**
     * Render a view
     *
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function view(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    /**
     * Get request input
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    protected function input(?string $key = null, mixed $default = null): mixed
    {
        return $this->request->input($key, $default);
    }

    /**
     * Validate request data
     *
     * @param array $rules
     * @return array
     */
    protected function validate(array $rules): array
    {
        return $this->request->validate($rules);
    }

    /**
     * Get authenticated user
     *
     * @return mixed
     */
    protected function auth(): mixed
    {
        return Auth::user();
    }

    /**
     * Check if user is authenticated
     *
     * @return bool
     */
    protected function isAuthenticated(): bool
    {
        return Auth::check();
    }

    /**
     * Get session data
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function session(string $key, mixed $default = null): mixed
    {
        return Session::get($key, $default);
    }

    /**
     * Set session data
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    protected function setSession(string $key, mixed $value): void
    {
        Session::set($key, $value);
    }

    /**
     * Get flash message
     *
     * @param string $key
     * @return mixed
     */
    protected function flash(string $key): mixed
    {
        return Session::flash($key);
    }

    /**
     * Set flash message
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    protected function setFlash(string $key, mixed $value): void
    {
        Session::setFlash($key, $value);
    }

    /**
     * Redirect to URL
     *
     * @param string $url
     * @return Response
     */
    protected function redirect(string $url): Response
    {
        return Response::redirect($url);
    }

    /**
     * Redirect back
     *
     * @return Response
     */
    protected function back(): Response
    {
        return Response::back();
    }

    /**
     * Return JSON response
     *
     * @param array $data
     * @param int $status
     * @return void
     */
    protected function json(array $data, int $status = 200): void
    {
        Response::json($data, $status);
    }

    /**
     * Abort request with error
     *
     * @param int $code
     * @param string $message
     * @return void
     */
    protected function abort(int $code, string $message = ''): void
    {
        Response::abort($code, $message);
    }

    /**
     * Get middleware for the controller
     *
     * @return array
     */
    public function getMiddleware(): array
    {
        return $this->middleware;
    }
}
