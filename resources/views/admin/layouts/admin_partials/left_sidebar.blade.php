<aside class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div><i class="bi bi-gem text-warning fs-3"></i></div>
        <div>
            <h4 class="logo-text">{{ config('app.name', 'Jewelry Shop') }}</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class="bi bi-chevron-double-left"></i></div>
    </div>

    <ul class="metismenu" id="menu">

        <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <div class="parent-icon"><i class="bi bi-house-door"></i></div>
                <div class="menu-title">{{ __('admin.dashboard') }}</div>
            </a>
        </li>

        @canAny(['company.view','branch.view','warehouse.view'])
        <li class="{{ request()->routeIs('admin.companies.*','admin.branches.*','admin.warehouses.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-building"></i></div>
                <div class="menu-title">{{ __('admin.organization') }}</div>
            </a>
            <ul>
                @can('company.view')
                <li><a href="{{ route('admin.companies.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.companies') }}</a></li>
                @endcan
                @can('branch.view')
                <li><a href="{{ route('admin.branches.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.branches') }}</a></li>
                @endcan
                @can('warehouse.view')
                <li><a href="{{ route('admin.warehouses.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.warehouses') }}</a></li>
                @endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['user.view','role.view'])
        <li class="{{ request()->routeIs('admin.users.*','admin.roles.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-people"></i></div>
                <div class="menu-title">{{ __('admin.users_roles') }}</div>
            </a>
            <ul>
                @can('user.view')
                <li><a href="{{ route('admin.users.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.users') }}</a></li>
                @endcan
                @can('role.view')
                <li><a href="{{ route('admin.roles.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.roles') }}</a></li>
                @endcan
                @can('role.view')
                <li><a href="{{ route('admin.permissions.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.permissions') }}</a></li>
                @endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['customer.view','supplier.view','goldsmith.view'])
        <li class="{{ request()->routeIs('admin.customers.*','admin.suppliers.*','admin.goldsmiths.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-person-rolodex"></i></div>
                <div class="menu-title">{{ __('admin.contacts') }}</div>
            </a>
            <ul>
                @can('customer.view')<li><a href="{{ route('admin.customers.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.customers') }}</a></li>@endcan
                @can('supplier.view')<li><a href="{{ route('admin.suppliers.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.suppliers') }}</a></li>@endcan
                @can('goldsmith.view')<li><a href="{{ route('admin.goldsmiths.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.goldsmiths') }}</a></li>@endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['category.view','metal_type.view','purity.view','gemstone.view','product.view'])
        <li class="{{ request()->routeIs('admin.categories.*','admin.metal_types.*','admin.purities.*','admin.gemstones.*','admin.products.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-gem"></i></div>
                <div class="menu-title">{{ __('admin.master_data') }}</div>
            </a>
            <ul>
                @can('category.view')<li><a href="{{ route('admin.categories.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.categories') }}</a></li>@endcan
                @can('metal_type.view')<li><a href="{{ route('admin.metal_types.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.metal_types') }}</a></li>@endcan
                @can('purity.view')<li><a href="{{ route('admin.purities.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.purities') }}</a></li>@endcan
                @can('gemstone.view')<li><a href="{{ route('admin.gemstones.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.gemstones') }}</a></li>@endcan
                @can('product.view')<li><a href="{{ route('admin.products.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.products') }}</a></li>@endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['inventory.view','stock_movement.view','stock_adjustment.view','stock_transfer.view','gold_rate.view'])
        <li class="{{ request()->routeIs('admin.inventory.*','admin.stock_*','admin.gold_rates.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-box-seam"></i></div>
                <div class="menu-title">{{ __('admin.inventory') }}</div>
            </a>
            <ul>
                @can('inventory.view')<li><a href="{{ route('admin.inventory.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.inventory_items') }}</a></li>@endcan
                @can('stock_movement.view')<li><a href="{{ route('admin.stock_movements.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.stock_movements') }}</a></li>@endcan
                @can('stock_adjustment.view')<li><a href="{{ route('admin.stock_adjustments.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.stock_adjustments') }}</a></li>@endcan
                @can('stock_transfer.view')<li><a href="{{ route('admin.stock_transfers.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.stock_transfers') }}</a></li>@endcan
                @can('gold_rate.view')<li><a href="{{ route('admin.gold_rates.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.gold_rates') }}</a></li>@endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['purchase.view'])
        <li class="{{ request()->routeIs('admin.purchases.*') ? 'mm-active' : '' }}">
            <a href="{{ route('admin.purchases.index') }}">
                <div class="parent-icon"><i class="bi bi-bag-plus"></i></div>
                <div class="menu-title">{{ __('admin.purchases') }}</div>
            </a>
        </li>
        @endcanAny

        @canAny(['sale.view','sale_return.view'])
        <li class="{{ request()->routeIs('admin.sales.*','admin.sale_returns.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-cart-check"></i></div>
                <div class="menu-title">{{ __('admin.sales') }}</div>
            </a>
            <ul>
                @can('sale.view')<li><a href="{{ route('admin.sales.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.sales_list') }}</a></li>@endcan
                @can('sale_return.view')<li><a href="{{ route('admin.sale_returns.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.sale_returns') }}</a></li>@endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['installment.view','repair.view','custom_order.view'])
        <li class="{{ request()->routeIs('admin.installment_plans.*','admin.repair_orders.*','admin.custom_orders.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-tools"></i></div>
                <div class="menu-title">{{ __('admin.services') }}</div>
            </a>
            <ul>
                @can('installment.view')<li><a href="{{ route('admin.installment_plans.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.installment_plans') }}</a></li>@endcan
                @can('repair.view')<li><a href="{{ route('admin.repair_orders.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.repair_orders') }}</a></li>@endcan
                @can('custom_order.view')<li><a href="{{ route('admin.custom_orders.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.custom_orders') }}</a></li>@endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['expense.view','cash_account.view'])
        <li class="{{ request()->routeIs('admin.expenses.*','admin.expense_categories.*','admin.cash_accounts.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-cash-coin"></i></div>
                <div class="menu-title">{{ __('admin.accounting') }}</div>
            </a>
            <ul>
                @can('expense.view')<li><a href="{{ route('admin.expense_categories.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.expense_categories') }}</a></li>@endcan
                @can('expense.view')<li><a href="{{ route('admin.expenses.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.expenses') }}</a></li>@endcan
                @can('cash_account.view')<li><a href="{{ route('admin.cash_accounts.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.cash_accounts') }}</a></li>@endcan
                @can('cash_account.view')<li><a href="{{ route('admin.cash_transactions.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.cash_transactions') }}</a></li>@endcan
            </ul>
        </li>
        @endcanAny

        @canAny(['notification.view','setting.view','activity_log.view'])
        <li class="{{ request()->routeIs('admin.notifications.*','admin.settings.*','admin.activity_logs.*','admin.login_histories.*') ? 'mm-active' : '' }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-sliders"></i></div>
                <div class="menu-title">{{ __('admin.system') }}</div>
            </a>
            <ul>
                @can('notification.view')<li><a href="{{ route('admin.notifications.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.notifications') }}</a></li>@endcan
                @can('setting.view')<li><a href="{{ route('admin.settings.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.settings') }}</a></li>@endcan
                @can('activity_log.view')<li><a href="{{ route('admin.activity_logs.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.activity_logs') }}</a></li>@endcan
                @can('activity_log.view')<li><a href="{{ route('admin.login_histories.index') }}"><i class="bi bi-arrow-right-short"></i>{{ __('admin.login_histories') }}</a></li>@endcan
            </ul>
        </li>
        @endcanAny
    </ul>
</aside>
