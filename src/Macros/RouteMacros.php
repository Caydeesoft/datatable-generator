<?php

namespace Caydeesoft\Datatables\Macros;

use Illuminate\Routing\PendingResourceRegistration;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\Support\Str;

class RouteMacros
{
    /**
     * Register the DataTables route macros.
     *
     * Route::datatable('plans', PlansController::class);
     *     POST plans/datatable -> PlansController@datatable, named "plans.datatable"
     *
     * Route::resourceWithDatatable('plans', PlansController::class, ['datatable' => ['method' => 'get']]);
     *     The DataTables route above, followed by the usual Route::resource() routes.
     *
     * Options under the "datatable" key: "uri" (default "datatable"), "action" (default "datatable")
     * and "method" (default "post"; a string or a list such as ['get', 'post']).
     * The resource options "as", "names.datatable", "parameters" and "middleware" are honoured too.
     */
    public static function register(): void
    {
        Router::macro('datatable', function (string $name, string $controller, array $options = []): Route {
            /** @var Router $this */
            $datatable = array_merge([
                'uri' => 'datatable',
                'action' => 'datatable',
                'method' => 'post',
            ], $options['datatable'] ?? []);

            $segments = explode('.', $name);
            $resource = array_pop($segments);
            $parameters = is_array($options['parameters'] ?? null) ? $options['parameters'] : [];

            $uri = collect($segments)
                ->map(fn (string $segment): string => $segment.'/{'.($parameters[$segment] ?? str_replace('-', '_', Str::singular($segment))).'}')
                ->push($resource, trim($datatable['uri'], '/'))
                ->implode('/');

            $routeName = $options['names']['datatable']
                ?? trim(($options['as'] ?? '').'.'.$name.'.datatable', '.');

            $route = $this->match(
                array_map('strtoupper', (array) $datatable['method']),
                $uri,
                [$controller, $datatable['action']],
            )->name($routeName);

            if (isset($options['middleware'])) {
                $route->middleware($options['middleware']);
            }

            return $route;
        });

        Router::macro('resourceWithDatatable', function (string $name, string $controller, array $options = []): PendingResourceRegistration {
            /** @var Router $this */
            $this->datatable($name, $controller, $options);

            unset($options['datatable']);

            return $this->resource($name, $controller, $options);
        });
    }
}
