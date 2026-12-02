<?php

namespace Caydeesoft\Datatables\Providers;

use Caydeesoft\Datatables\Commands\MakeDataTableCommand;
use Caydeesoft\Datatables\Commands\MakeDataTableStackCommand;
use Caydeesoft\Datatables\Commands\MakeDataTableViewCommand;
use Caydeesoft\Datatables\Macros\ResponseMacros;
use Caydeesoft\Datatables\Macros\RouteMacros;
use Illuminate\Routing\ResponseFactory;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class DataTableGeneratorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->commands([
            MakeDataTableCommand::class,
            MakeDataTableViewCommand::class,
            MakeDataTableStackCommand::class,
        ]);
    }

    public function boot(): void
    {
        $this->registerPublishes();
        $this->registerMacros();
    }

    protected function registerPublishes(): void
    {
        $base = dirname(__DIR__, 2); // <- package root

        $this->publishes([
            $base.'/stubs/datatable.stub' => base_path('stubs/datatable.stub'),
            $base.'/stubs/datatable-view.stub' => base_path('stubs/datatable-view.stub'),
        ], 'datatable-stubs');
    }

    /**
     * Register the response and route macros, leaving alone any an application already defined.
     */
    protected function registerMacros(): void
    {
        if (! ResponseFactory::hasMacro('datatable')) {
            ResponseMacros::register();
        }

        if (! Router::hasMacro('datatable') && ! Router::hasMacro('resourceWithDatatable')) {
            RouteMacros::register();
        }
    }
}
