@php $role = strtolower((string) session('user_role')); @endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- Brand --}}
    <div class="mt-3 pb-3 mb-3 d-flex align-items-center" style="border-bottom:1px solid rgba(255,255,255,.08); padding-bottom:14px !important;">
        <a href="{{ route('admin.dashboard.index') }}" class="brand-link" style="text-decoration:none; display:flex; align-items:center; gap:10px; padding-left:14px;">
            <div style="width:36px;height:36px;background:linear-gradient(135deg,#1F8A70,#0f5c4a);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(31,138,112,.45);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h5v5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2z"/>
                </svg>
            </div>
            <div>
                <div style="color:#fff;font-family:Poppins,Arial,sans-serif;font-weight:800;font-size:13.5px;letter-spacing:.8px;line-height:1.2;">PHARMACARE</div>
                <div style="color:rgba(255,255,255,.45);font-family:Poppins,Arial,sans-serif;font-weight:400;font-size:9px;letter-spacing:2px;">ADMIN PANEL</div>
            </div>
        </a>
    </div>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                {{-- 1. DASHBOARD --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard.index') }}"
                       class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- 2. USER MANAGEMENT — admin only --}}
                @if($role === 'admin')
                <li class="nav-item has-treeview {{ request()->is('admin/users*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>User Management <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.users') }}"
                               class="nav-link {{ request()->is('admin/users') ? 'active' : '' }}">
                                <i class="fas fa-list nav-icon"></i><p>All Users</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                {{-- 3. INVENTORY MANAGEMENT — admin & manager --}}
                @if(in_array($role, ['admin', 'manager']))
                <li class="nav-item has-treeview {{ request()->is('admin/inventory*') || request()->is('admin/products*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/inventory*') || request()->is('admin/products*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-pills"></i>
                        <p>Inventory Management <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.inventory.list') }}"
                               class="nav-link {{ request()->is('admin/inventory/list') ? 'active' : '' }}">
                                <i class="fas fa-list nav-icon"></i><p>Inventory List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}"
                               class="nav-link {{ request()->is('admin/products') ? 'active' : '' }}">
                                <i class="fas fa-boxes nav-icon"></i><p>All Medicines</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.create') }}"
                               class="nav-link {{ request()->is('admin/products/create') ? 'active' : '' }}">
                                <i class="fas fa-plus-square nav-icon"></i><p>Add Medicine</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.inventory.accounts') }}"
                               class="nav-link {{ request()->is('admin/inventory/accounts') ? 'active' : '' }}">
                                <i class="fas fa-wallet nav-icon"></i><p>Inventory Accounts</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                {{-- 4. CUSTOMER MANAGEMENT --}}
                <li class="nav-item">
                    <a href="{{ route('admin.customers.index') }}"
                       class="nav-link {{ request()->is('admin/customers*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>Customer Management</p>
                    </a>
                </li>

                {{-- 5. SALES MANAGEMENT (POS) --}}
                <li class="nav-item has-treeview {{ request()->is('admin/sales*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/sales*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cash-register"></i>
                        <p>Sales Management <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.sales.create') }}"
                               class="nav-link {{ request()->is('admin/sales/create') ? 'active' : '' }}">
                                <i class="fas fa-plus-circle nav-icon"></i><p>New Sale (POS)</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.sales.index') }}"
                               class="nav-link {{ request()->is('admin/sales') && !request()->is('admin/sales/create') ? 'active' : '' }}">
                                <i class="fas fa-receipt nav-icon"></i><p>Sales History</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- 7. ACCOUNTS MANAGEMENT — admin & manager --}}
                @if(in_array($role, ['admin', 'manager']))
                <li class="nav-item has-treeview {{ request()->is('admin/accounts*') || request()->is('admin/salary*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/accounts*') || request()->is('admin/salary*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-invoice-dollar"></i>
                        <p>Accounts Management <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.accounts.order.history') }}"
                               class="nav-link {{ request()->is('admin/accounts/order-history') ? 'active' : '' }}">
                                <i class="fas fa-history nav-icon"></i><p>Order History</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.salary.index') }}"
                               class="nav-link {{ request()->is('admin/salary') ? 'active' : '' }}">
                                <i class="fas fa-money-bill-wave nav-icon"></i><p>Salary</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                {{-- 8. HISTORY LOG — admin & manager --}}
                @if(in_array($role, ['admin', 'manager']))
                <li class="nav-item">
                    <a href="{{ route('admin.activity.logs') }}"
                       class="nav-link {{ request()->is('admin/activity-logs*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-history"></i>
                        <p>History Log</p>
                    </a>
                </li>
                @endif


            </ul>
        </nav>
    </div>

</aside>

<style>
    .nav-treeview .nav-link { padding-left: 38px !important; }
    .nav-treeview .nav-icon { font-size: 11px !important; width: 18px !important; }
    .main-sidebar .nav-header {
        font-size: 10px !important;
        letter-spacing: 1.5px !important;
        color: rgba(255,255,255,.3) !important;
        padding: 12px 20px 4px !important;
        font-weight: 700 !important;
    }
</style>
