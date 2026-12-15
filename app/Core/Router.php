<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Core;

/**
 * Gestiona les rutes de l'aplicació i executa els seus controladors.
 */
class Router
{
    private array $routes = [];

    /**
     * Registra una nova ruta al sistema.
     *
     * @param string   $method  mètode HTTP de la ruta
     * @param string   $path    camí associat a la ruta
     * @param callable $handler funció que s'executarà quan coincideixi la ruta
     */
    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[] = [
            'path' => $this->trimPath($path),
            'method' => strtoupper($method),
            'handler' => $handler,
        ];
    }

    /**
     * Busca la ruta corresponent al camí i al mètode HTTP indicats
     * i executa el seu controlador si existeix.
     *
     * @param string $path   camí de la petició HTTP
     * @param string $method mètode HTTP de la petició
     */
    public function dispatch(string $path, string $method): void
    {
        $path = $this->trimPath($path);
        $method = strtoupper($method);

        $foundRoute = false;
        foreach ($this->routes as $route) {
            if ($route['path'] !== $path) {
                continue;
            }

            if ($route['method'] !== $method) {
                $foundRoute = true;
                continue;
            }

            $route['handler']();

            return;
        }

        if ($foundRoute) {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        http_response_code(404);
        exit('Not Found');
    }

    private function trimPath(string $path): string
    {
        return rtrim($path, '/');
    }
}
