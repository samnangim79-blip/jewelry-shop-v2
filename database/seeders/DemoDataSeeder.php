<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\ExpenseCategory;
use App\Models\Gemstone;
use App\Models\Goldsmith;
use App\Models\JewelryCategory;
use App\Models\JewelryProduct;
use App\Models\MetalType;
use App\Models\Purity;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Company
        $company = Company::query()->updateOrCreate(
            ['code' => 'JS-001'],
            [
                'name' => 'Royal Jewelry Co., Ltd.',
                'owner_name' => 'Mr. Sok',
                'phone' => '+855 12 345 678',
                'email' => 'info@royaljewelry.example',
                'currency' => 'USD',
                'address' => 'Phnom Penh, Cambodia',
                'status' => 'active',
            ]
        );

        // Branches
        $main = Branch::query()->updateOrCreate(
            ['code' => 'MAIN'],
            [
                'company_id' => $company->id,
                'name' => 'Main Branch',
                'phone' => '+855 12 111 222',
                'address' => 'No. 1, St. Norodom, Phnom Penh',
                'is_main' => true,
                'status' => 'active',
            ]
        );
        $branch2 = Branch::query()->updateOrCreate(
            ['code' => 'SR'],
            [
                'company_id' => $company->id,
                'name' => 'Siem Reap Branch',
                'phone' => '+855 12 333 444',
                'address' => 'Pub Street, Siem Reap',
                'is_main' => false,
                'status' => 'active',
            ]
        );

        // Warehouses
        foreach ([$main, $branch2] as $branch) {
            foreach (['safe' => 'Main Safe', 'display' => 'Display Case'] as $type => $name) {
                Warehouse::query()->updateOrCreate(
                    ['code' => $branch->code . '-' . strtoupper($type), 'branch_id' => $branch->id],
                    [
                        'company_id' => $company->id,
                        'name' => $branch->name . ' ' . $name,
                        'warehouse_type' => $type,
                        'status' => 'active',
                    ]
                );
            }
        }

        // Admin user
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'company_id' => $company->id,
                'branch_id'  => $main->id,
                'name' => 'Super Admin',
                'phone' => '+855 12 999 888',
                'password' => Hash::make('password'),
                'user_type' => 'super_admin',
                'status' => 'active',
            ]
        );
        $cashier = User::query()->updateOrCreate(
            ['email' => 'cashier@example.com'],
            [
                'company_id' => $company->id,
                'branch_id'  => $main->id,
                'name' => 'Demo Cashier',
                'password' => Hash::make('password'),
                'user_type' => 'cashier',
                'status' => 'active',
            ]
        );

        // Assign roles
        $cashierRole = Role::query()->where('slug', 'cashier')->first();
        if ($cashierRole) {
            $cashier->roles()->sync([$cashierRole->id]);
        }

        // Master data
        $metals = [
            ['name' => 'Gold',     'code' => 'AU'],
            ['name' => 'Silver',   'code' => 'AG'],
            ['name' => 'Platinum', 'code' => 'PT'],
        ];
        foreach ($metals as $m) {
            MetalType::query()->updateOrCreate(
                ['code' => $m['code']],
                ['company_id' => $company->id, 'name' => $m['name'], 'status' => 'active']
            );
        }

        $gold = MetalType::query()->where('code','AU')->first();
        foreach ([['24K', 99.99],['22K', 91.6],['18K', 75]] as [$n,$p]) {
            Purity::query()->updateOrCreate(
                ['metal_type_id' => $gold->id, 'code' => $n],
                ['company_id' => $company->id, 'name' => $n, 'purity_percent' => $p, 'status' => 'active']
            );
        }

        foreach (['Ring','Necklace','Bracelet','Earring','Pendant','Bangle'] as $cat) {
            JewelryCategory::query()->updateOrCreate(
                ['code' => strtoupper($cat)],
                ['company_id' => $company->id, 'name' => $cat, 'status' => 'active']
            );
        }

        // Gemstones
        foreach ([
            ['Diamond','DIA','White','VS1','Round',1],
            ['Ruby','RUBY','Red','VS1','Cushion',0.8],
            ['Sapphire','SAP','Blue','VS1','Oval',1.2],
        ] as [$n,$c,$color,$cl,$cut,$ct]) {
            Gemstone::query()->updateOrCreate(
                ['code' => $c],
                ['company_id' => $company->id, 'name' => $n, 'color' => $color, 'clarity' => $cl, 'cut' => $cut, 'carat_weight' => $ct, 'status' => 'active']
            );
        }

        // Goldsmiths
        Goldsmith::query()->updateOrCreate(
            ['name' => 'Master Vannak'],
            ['company_id' => $company->id, 'phone' => '+855 12 555 666', 'skill_type' => 'making', 'commission_rate' => 5, 'status' => 'active']
        );

        // Expense categories
        foreach (['Rent','Salary','Utilities','Marketing','Office Supplies'] as $exp) {
            ExpenseCategory::query()->updateOrCreate(
                ['name' => $exp, 'company_id' => $company->id],
                ['status' => 'active']
            );
        }

        // Demo product
        $ring = JewelryCategory::query()->where('code','RING')->first();
        $au22 = Purity::query()->where('code','22K')->first();
        JewelryProduct::query()->updateOrCreate(
            ['product_code' => 'PROD-DEMO-001'],
            [
                'company_id' => $company->id,
                'category_id' => $ring->id,
                'metal_type_id' => $gold->id,
                'purity_id' => $au22->id,
                'name' => 'Classic Gold Ring 22K',
                'design_code' => 'GR-22K-001',
                'gender' => 'unisex',
                'is_serialized' => true,
                'has_gemstone' => false,
                'status' => 'active',
            ]
        );
    }
}
