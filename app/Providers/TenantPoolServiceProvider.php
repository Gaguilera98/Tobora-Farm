<?php

namespace App\Providers;

use App\Models\Tenant;
use Illuminate\Support\ServiceProvider;

class TenantPoolServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        config([
            'tenancy.tenant_model' => Tenant::class,
            'tenancy.central_domains' => ['localhost', '127.0.0.1'],
            'tenancy.database.central_connection' => config('database.default'),
            'tenancy.bootstrappers' => [],
        ]);

        foreach (config('tenant-pools.pools') as $name => $pool) {
            config(["database.connections.{$name}" => array_replace(
                config('database.connections.pgsql'),
                ['database' => $pool['database'], 'url' => null],
            )]);
        }
    }
}
