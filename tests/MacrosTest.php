<?php

namespace Caydeesoft\Datatables\Tests;

use Caydeesoft\Datatables\Providers\DataTableGeneratorServiceProvider;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\TestCase;

class MacrosTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [DataTableGeneratorServiceProvider::class];
    }

    public function test_resource_with_datatable_serves_datatables_json_beside_the_resource_routes(): void
    {
        Route::resourceWithDatatable('widgets', WidgetController::class)->only('show');
        Route::getRoutes()->refreshNameLookups();

        $this->post('/widgets/datatable', ['draw' => '3'])
            ->assertOk()
            ->assertExactJson([
                'draw' => 3,
                'recordsTotal' => 25,
                'recordsFiltered' => 2,
                'data' => [['id' => 1], ['id' => 2]],
            ]);

        $this->get('/widgets/7')->assertOk()->assertSee('show 7');
        $this->assertSame('/widgets/datatable', route('widgets.datatable', absolute: false));
    }

    public function test_a_get_datatables_route_is_matched_before_the_show_route(): void
    {
        Route::resourceWithDatatable('widgets', WidgetController::class, [
            'datatable' => ['method' => 'get'],
        ])->only('show');

        $this->getJson('/widgets/datatable?draw=1')->assertOk()->assertJsonPath('recordsTotal', 25);
    }

    public function test_nested_datatables_routes_carry_the_parent_wildcard_and_name_prefix(): void
    {
        $route = Route::datatable('companies.members', WidgetController::class, ['as' => 'admin']);

        $this->assertSame('companies/{company}/members/datatable', $route->uri());
        $this->assertSame('admin.companies.members.datatable', $route->getName());
    }
}

class WidgetController extends Controller
{
    public function datatable(): JsonResponse
    {
        return response()->datatable(25, 2, ['first' => ['id' => 1], 'second' => ['id' => 2]]);
    }

    public function show(string $widget): string
    {
        return "show {$widget}";
    }
}
