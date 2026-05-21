<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'company','branch','warehouse',
            'user','role','permission',
            'customer','supplier','goldsmith',
            'category','metal_type','purity','gemstone','product',
            'inventory','stock_movement','stock_adjustment','stock_transfer','gold_rate',
            'purchase',
            'sale','sale_return',
            'installment','repair','custom_order',
            'expense_category','expense','cash_account',
            'notification','setting','activity_log',
        ];

        $actions = ['view','create','update','delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $slug = $module . '.' . $action;
                Permission::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'module' => $module,
                        'name'   => ucfirst($action) . ' ' . ucfirst(str_replace('_',' ',$module)),
                    ]
                );
            }
        }
    }
}
