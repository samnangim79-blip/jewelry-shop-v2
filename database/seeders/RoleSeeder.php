<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'admin'      => ['name' => 'Administrator',  'permissions' => '*'],
            'manager'    => ['name' => 'Manager',        'permissions' => ['*.view','*.create','*.update']],
            'cashier'    => ['name' => 'Cashier',        'permissions' => [
                'sale.*','customer.view','customer.create','inventory.view','gold_rate.view',
                'cash_account.view',
            ]],
            'stock'      => ['name' => 'Stock Keeper',   'permissions' => [
                'inventory.*','product.view','stock_movement.view','stock_adjustment.*','stock_transfer.*','warehouse.view',
            ]],
            'accountant' => ['name' => 'Accountant',     'permissions' => [
                'expense.*','expense_category.*','cash_account.*','sale.view','purchase.view','activity_log.view',
            ]],
        ];

        $allPerms = Permission::query()->get();

        foreach ($roles as $slug => $cfg) {
            $role = Role::query()->updateOrCreate(
                ['slug' => $slug, 'company_id' => null],
                ['name' => $cfg['name'], 'status' => 'active']
            );

            $perms = $allPerms;
            if ($cfg['permissions'] !== '*') {
                $perms = $allPerms->filter(function ($p) use ($cfg) {
                    foreach ($cfg['permissions'] as $pattern) {
                        if (\Illuminate\Support\Str::is($pattern, $p->slug)) {
                            return true;
                        }
                    }
                    return false;
                });
            }

            $role->permissions()->sync($perms->pluck('id')->all());
        }
    }
}
