<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Models\Branch;
use App\Models\CashAccount;
use App\Models\Company;
use App\Models\Customer;
use App\Models\JewelryCategory;
use App\Models\JewelryProduct;
use App\Models\MetalType;
use App\Models\Purity;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            \Database\Seeders\PermissionSeeder::class,
            \Database\Seeders\RoleSeeder::class,
            \Database\Seeders\DemoDataSeeder::class,
        ]);
        $this->actingAs(User::query()->where('email', 'admin@example.com')->firstOrFail());
    }

    public function test_admin_routes_render_successfully(): void
    {
        $routes = [
            'admin.dashboard', 'admin.profile',
            'admin.companies.index', 'admin.branches.index', 'admin.warehouses.index',
            'admin.users.index', 'admin.roles.index', 'admin.permissions.index',
            'admin.customers.index', 'admin.suppliers.index', 'admin.goldsmiths.index',
            'admin.categories.index', 'admin.metal_types.index', 'admin.purities.index',
            'admin.gemstones.index', 'admin.products.index',
            'admin.inventory.index', 'admin.stock_movements.index',
            'admin.stock_adjustments.index', 'admin.stock_transfers.index', 'admin.gold_rates.index',
            'admin.purchases.index', 'admin.sales.index', 'admin.sale_returns.index',
            'admin.installment_plans.index', 'admin.repair_orders.index', 'admin.custom_orders.index',
            'admin.expense_categories.index', 'admin.expenses.index',
            'admin.cash_accounts.index', 'admin.cash_transactions.index',
            'admin.notifications.index', 'admin.settings.index',
            'admin.activity_logs.index', 'admin.login_histories.index',
        ];

        foreach ($routes as $name) {
            $resp = $this->get(route($name));
            $this->assertSame(200, $resp->status(), "Route $name returned {$resp->status()}");
        }
    }

    public function test_companies_crud_creates_updates_and_deletes(): void
    {
        $comp = Livewire::test(Admin\Companies\Index::class)
            ->call('openCreate')
            ->set('form.name', 'Acme Jewelry')
            ->set('form.code', 'ACME-1')
            ->set('form.currency', 'USD')
            ->set('form.status', 'active')
            ->call('save');

        $created = Company::query()->where('code', 'ACME-1')->first();
        $this->assertNotNull($created, 'company create failed');

        Livewire::test(Admin\Companies\Index::class)
            ->call('openEdit', $created->id)
            ->set('form.name', 'Acme Jewelry 2')
            ->call('save');

        $this->assertSame('Acme Jewelry 2', $created->fresh()->name);

        Livewire::test(Admin\Companies\Index::class)
            ->call('destroy', $created->id);

        $this->assertNull(Company::query()->find($created->id),
            'destroy(int $id) should remove the record');
    }

    /**
     * This simulates what happens after the user confirms the SweetAlert dialog:
     * the JS does Livewire.dispatch('confirmed-delete-<id>', {id: 5}) which on the
     * PHP side enters via __dispatch and calls the listener method `destroy`. The
     * payload `{id: 5}` is passed by the container as a *named* parameter `$id`,
     * so a method signature of `destroy(array $params = [])` will silently receive
     * `$params=[]` (no deletion). This test verifies deletion actually happens.
     */
    public function test_swal_confirm_delete_flow_actually_deletes(): void
    {
        $c = Company::query()->create([
            'name' => 'SwalDeleteCo',
            'code' => 'SWAL-DEL-1',
            'currency' => 'USD',
            'status' => 'active',
        ]);

        $test = Livewire::test(Admin\Companies\Index::class);
        $compId = $test->id();
        $test->dispatch("confirmed-delete-{$compId}", id: $c->id)
             ->call('$refresh');

        $this->assertNull(
            Company::query()->find($c->id),
            'Deleting via the SweetAlert "confirmed-delete-*" dispatch should remove the record'
        );
    }

    public function test_customers_crud_validates_and_deletes(): void
    {
        $c = Customer::query()->create([
            'company_id' => Company::query()->value('id'),
            'customer_code' => 'CUST-T1',
            'name' => 'Test Customer',
            'customer_type' => 'regular',
            'status' => 'active',
        ]);

        $test = Livewire::test(Admin\Customers\Index::class);
        $compId = $test->id();
        $test->dispatch("confirmed-delete-{$compId}", id: $c->id)
             ->call('$refresh');

        $this->assertNull(Customer::query()->find($c->id),
            'Customers delete via SweetAlert dispatch should actually remove the record');
    }

    public function test_users_crud_hashes_password(): void
    {
        $branch = Branch::query()->first();
        Livewire::test(Admin\Users\Index::class)
            ->call('openCreate')
            ->set('form.name', 'New Cashier')
            ->set('form.email', 'newcashier@example.com')
            ->set('form.branch_id', $branch->id)
            ->set('form.user_type', 'cashier')
            ->set('form.password', 'secret-pw')
            ->set('form.status', 'active')
            ->call('save')
            ->assertHasNoErrors();

        $u = User::query()->where('email', 'newcashier@example.com')->first();
        $this->assertNotNull($u);
        $this->assertTrue(Hash::check('secret-pw', $u->password), 'password was not properly hashed');
    }

    public function test_language_switcher_sets_locale(): void
    {
        Livewire::test(Admin\LanguageSwitcher::class)
            ->call('switchTo', 'km')
            ->assertSet('locale', 'km')
            ->assertDispatched('locale-changed');

        $this->assertSame('km', app()->getLocale());
        $this->assertSame('km', session('locale'));
    }

    public function test_branch_switcher_sets_session(): void
    {
        $branch = Branch::query()->first();
        Livewire::test(Admin\BranchSwitcher::class)
            ->call('setBranch', $branch->id)
            ->assertSet('branchId', $branch->id)
            ->assertDispatched('branch-changed');

        $this->assertSame($branch->id, session('current_branch_id'));
    }

    public function test_login_with_demo_credentials_succeeds(): void
    {
        \Illuminate\Support\Facades\Auth::logout();
        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        \Illuminate\Support\Facades\Auth::logout();
        $this->post('/login', [
            'email' => 'cashier@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_with_invalid_password_fails(): void
    {
        \Illuminate\Support\Facades\Auth::logout();
        $resp = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong',
        ]);
        $resp->assertRedirect('/login');
        $resp->assertSessionHasErrors('email');
    }

    public function test_locale_controller_update_endpoint(): void
    {
        // Regression: $request->string() returned a Stringable which broke setLocale().
        $this->post('/locale', ['locale' => 'km'])
             ->assertOk()
             ->assertJson(['ok' => true, 'locale' => 'km'])
             ->assertCookie(\App\Http\Middleware\SetLocale::COOKIE, 'km');

        $this->post('/locale', ['locale' => 'en'])
             ->assertOk()
             ->assertJson(['ok' => true, 'locale' => 'en']);

        $this->post('/locale', ['locale' => 'fr'])
             ->assertSessionHasErrors('locale');
    }

    public function test_unauthenticated_user_redirected_from_admin(): void
    {
        \Illuminate\Support\Facades\Auth::logout();
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_cashier_cannot_access_company_management(): void
    {
        \Illuminate\Support\Facades\Auth::logout();
        $cashier = User::query()->where('email', 'cashier@example.com')->firstOrFail();
        $this->actingAs($cashier);

        $this->get('/admin')->assertOk();
        $this->get('/admin/companies')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/sales')->assertOk();
    }
}
