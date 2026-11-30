<?php

    use App\Models\Roles;

    use App\Models\User;

    use App\Models\Settings;

    $settings = Settings::web_settings();



    //$role = Roles::where('id', session('role'))->first();
    $role = session('roles');

    $profileData = User::where('id', session('user_id'))->first();

?>

<header id="page-topbar">

    <div class="navbar-header">

        <div class="d-flex">

            <!-- LOGO -->

            <div class="navbar-brand-box">

                <a href="#" class="logo logo-light">
                    

                    @if (!empty($settings->admin_logo_small))

                        <span class="logo-sm">

                            <img src="/storage/{{$settings->admin_logo_small}}" alt="" height="22" style="filter: brightness(0) invert(1);">

                        </span>

                    @else

                        <span class="logo-sm">

                            <img src="/assets/images/logo-sm.png" alt="" height="22" style="filter: brightness(0) invert(1);">

                        </span>

                    @endif

                </a>

            </div>



            <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect vertical-menu-btn">

                <i class="fa fa-fw fa-bars"></i>

            </button>

        </div>



        <div class="d-flex">



            <div class="dropdown d-inline-block">
                <input type="text" value="" placeholder="Enter Activation Code" class="form-control mt-3" id="entry-text" />
                <a href="{{route('pos')}}" class="btn btn-primary "><i class="fas fa-shopping-basket"></i> POS</a>

            </div>







            <div class="dropdown d-inline-block">

                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"

                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                    @if(!empty($profileData['user_profile']))

                        <img src="/storage/{{$profileData['user_profile']}}" alt="" class="rounded-circle header-profile-user">

                    @else

                        <img src="/assets/images/users/avatar-4.png" alt="" class="rounded-circle header-profile-user">

                    @endif

                    <span class="d-none d-xl-inline-block ms-1 fw-medium font-size-15">{{session('first_name')}} {{session('last_name')}} </span>

                    <i class="uil-angle-down d-none d-xl-inline-block font-size-15"></i>

                </button>

                <div class="dropdown-menu dropdown-menu-end">

                    <!-- item-->

                    <a class="dropdown-item" href="{{route('admin.profile')}}"><i class="uil uil-user-circle font-size-18 align-middle text-muted me-1"></i> <span class="align-middle">View Profile</span></a>

                    @if ($role->is_settings || $role->is_admin)

                    <a class="dropdown-item d-block" href="{{route('admin.settings')}}"><i class="uil uil-cog font-size-18 align-middle me-1 text-muted"></i> <span class="align-middle">Settings</span></a>

                    @endif

                    <a class="dropdown-item" href="{{route('admin.logout')}}"><i class="uil uil-sign-out-alt font-size-18 align-middle me-1 text-muted"></i> <span class="align-middle">Sign out</span></a>

                </div>

            </div>



            <div class="dropdown d-inline-block">

                <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">

                    <i class="uil-cog"></i>

                </button>

            </div>



        </div>

    </div>

</header>

<style>
.vertical-menu .navbar-brand-box {
    text-align: left !important;
    padding: 0 20px !important;
}
.vertical-menu .navbar-brand-box a.logo {
    text-align: left !important;
    margin: 0 !important;
    display: inline-block !important;
}
.vertical-menu .navbar-brand-box .logo-lg img {
    margin-top: 15px;
    margin-left: 0 !important;
}
</style>

<div class="vertical-menu">

    <div class="navbar-brand-box">

        <a href="javascript:void(0)" class="logo logo-light vertical-menu-btn">

            @if (!empty($settings->admin_logo_light))



                <span class="logo-lg">

                    <img src="/storage/{{$settings->admin_logo_light}}?v=2" alt="" height="70">

                </span>

            @else

                <span class="logo-lg">

                    <img src="/assets/images/logo-light.png" alt="" height="70">

                </span>

            @endif

            @if (!empty($settings->admin_logo_small))

                <span class="logo-sm">

                    <img src="/storage/{{$settings->admin_logo_small}}" alt="" height="22" style="filter: brightness(0) invert(1);">

                </span>

            @else

                <span class="logo-sm">

                    <img src="/assets/images/logo-sm.png" alt="" height="22" style="filter: brightness(0) invert(1);">

                </span>

            @endif

        </a>

    </div>



    <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect vertical-menu-btn">

        <i class="fa fa-fw fa-bars"></i>

    </button>



    <div data-simplebar class="sidebar-menu-scroll">



        <!--- Sidemenu -->

        <div id="sidebar-menu">

            <!-- Left Menu Start -->

            <ul class="metismenu list-unstyled" id="side-menu">



                <li class="menu-title">Main</li>

                <li>

                    <a href="{{route('admin.dashboard')}}">

                        <i class="fa fa-home"></i>

                        <span>Dashboard</span>

                    </a>

                </li>



                @if ($role->is_view_product || $role->is_admin)

                    <!--<li>-->

                    <!--    <a href="javascript: void(0);" class="has-arrow waves-effect">-->

                    <!--        <i class="fa fa-shopping-cart"></i>-->

                    <!--        <span>Products</span>-->

                    <!--    </a>-->



                    <!--</li>-->

                @endif






                @if ($role->is_view_service || $role->is_admin)

                    <li>

                        <a href="javascript: void(0);" class="has-arrow waves-effect">

                            <i class="fa fa-server"></i>

                            <span>Services</span>

                        </a>

                        <ul class="sub-menu" aria-expanded="true">

                            <li>

                                <a href="{{route('view.service')}}">All Services</a>

                            </li>

                            @if ($role->is_add_service || $role->is_admin)

                            <li>

                                <a href="{{route('add.service')}}">Add Service</a>

                            </li>

                            @endif

                        </ul>

                    </li>

                @endif

                {{-- @if ($role->is_admin) --}}
                    <li class="menu-title">POS</li>

                    <li>

                        <a href="javascript: void(0);" class="has-arrow waves-effect">

                            <i class="fas fa-file-alt"></i>

                            <span>Customers</span>

                        </a>

                        <ul class="sub-menu" aria-expanded="false">

                            <li><a href="{{route('view.pos.customer')}}">All Customers</a></li>
                            <li><a href="{{route('add.pos.customer')}}" target="_blank">Add Customer</a></li>

                        </ul>

                    </li>

                    <li>

                        <a href="javascript: void(0);" class="has-arrow waves-effect">

                            <i class="fas fa-file-alt"></i>

                            <span>Cash Purchase</span>

                        </a>

                        <ul class="sub-menu" aria-expanded="false">
                            @if ($role->is_admin || $role->is_settings)
                            <li><a href="{{route('add.cash.purchase.questions')}}">Questions</a></li>
                            <li><a href="{{route('import.cash.purchases')}}">Import Cash Purchases</a></li>
                            @endif
                            <li><a href="{{route('view.cash.purchases')}}">All Cash Purchases</a></li>


                        </ul>

                    </li>

                    <li>

                        <a href="javascript: void(0);" class="has-arrow waves-effect">

                            <i class="fas fa-file-alt"></i>

                            <span>Part Ex</span>

                        </a>

                        <ul class="sub-menu" aria-expanded="false">
                            <li><a href="{{route('view.part.ex')}}">All Part Ex</a></li>
                        </ul>

                    </li>
                {{-- @endif --}}


                @if ($role->is_pos || $role->is_admin)
                    <li class="menu-title">Customer Center</li>

                    <li>

                        <a href="{{route('customer.send.email')}}" class="waves-effect">

                            <i class="fas fa-file-alt"></i>

                            <span>Send Newsletter/Email</span>

                        </a>

                    </li>

                @endif

                @if ($role->is_admin || $role->is_workshop)
                    <li class="menu-title">Workshop</li>
                    <li>

                        <a href="{{route('add.mechanic')}}" class="waves-effect">

                            <i class="fa fa-server"></i>

                            <span>Mechanic Timings</span>

                        </a>


                    </li>

                    <li>

                        <a href="{{route('view.workshop.jobs')}}" class="waves-effect">

                            <i class="fa fa-server"></i>

                            <span>All Jobs</span>

                        </a>


                    </li>

                @endif


            @if ($role->is_view_tax || $role->is_view_discount || $role->is_admin)
                <li class="menu-title">Discount and Taxes</li>
            @if ($role->is_view_tax || $role->is_admin)
                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fa fa-cash-register"></i>

                        <span>Taxes</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        <li>

                            <a href="{{route('view.tax')}}">All Taxes</a>

                        </li>

                    </ul>

                </li>

                @endif



                @if ($role->is_view_discount || $role->is_admin)

                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fa fa-shopping-bag"></i>

                        <span>Discounts</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        <li>

                            <a href="{{route('view.discounts')}}">All Discounts</a>

                        </li>


                    </ul>

                </li>

                @endif


            @endif


            @if ($role->is_view_user || $role->is_admin)
                <li class="menu-title">User Management</li>


                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-user-tie"></i>

                        <span>Employees</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        {{-- <li><a href="{{route('view.user')}}">All Employees</a></li> --}}

                        @if ($role->is_add_user || $role->is_admin)

                        <li><a href="{{route('add.user')}}">Employees</a></li>

                        @endif
{{--
                        @if ($role->is_admin)

                        <li><a href="{{route('multi.warehouse.users')}}">Multi Warehouse Employees</a></li>

                        @endif --}}

                    </ul>

                </li>

                @endif



                {{-- @if ($role->is_employee_attendance || $role->is_admin)

                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-user-tie"></i>

                        <span>Attendance</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        <li><a href="{{route('attendance.mark')}}">Mark Attendance</a></li>

                        <li><a href="{{route('attendance.view')}}">View Attendance</a></li>

                    </ul>

                </li>

                @endif --}}







                @if ($role->is_roles || $role->is_admin)

                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-tasks"></i>

                        <span>Roles</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        <li><a href="{{route('view.role')}}">View Roles</a></li>

                        <li><a href="{{route('add.role')}}">Add Role</a></li>

                    </ul>

                </li>

                @endif



                @if ($role->is_payroll || $role->is_admin)

                <!--<li class="menu-title">Payroll</li>-->

                <!--<li>-->

                <!--    <a href="#" class="has-arrow waves-effect">-->

                <!--        <i class="fas fa-tasks"></i>-->

                <!--        <span>Payroll</span>-->

                <!--    </a>-->

                <!--    <ul class="sub-menu" aria-expanded="true">-->

                <!--        <li><a href="{{route('payroll.add')}}">Add Payroll</a></li>-->

                <!--        @if ($role->is_add_user || $role->is_admin)-->

                <!--        {{-- <li><a href="{{route('payroll.settings')}}">Payroll Settings</a></li> --}}-->
                <!--        <li><a href="{{route('pay.wages')}}">Pay Wages</a></li>-->

                <!--        @endif-->

                <!--    </ul>-->

                <!--</li>-->

                @endif





                {{-- @if ($role->is_accounts || $role->is_admin)

                <!--<li class="menu-title">Accounts Management</li>-->

                <!--<li>-->

                <!--    <a href="{{route('accounts.list')}}" class="waves-effect">-->

                <!--        <i class="fas fa-user-tie"></i>-->

                <!--        <span>Accounts List</span>-->

                <!--    </a>-->

                <!--</li>-->

                @endif --}}



                {{-- @if ($role->is_employee_attendance || $role->is_admin)

                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-user-tie"></i>

                        <span>Attendance</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        <li><a href="{{route('attendance.mark')}}">Mark Attendance</a></li>

                        <li><a href="{{route('attendance.view')}}">View Attendance</a></li>

                    </ul>

                </li>

                @endif --}}


                @if ($role->is_employee_attendance || $role->is_admin)
                <li class="menu-title">Reports</li>

                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-file-alt"></i>

                        <span>Products</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="false">

                        <!--<li><a href="{{route('reports.all.products.list')}}">All Products</a></li>-->
                        <!--<li><a href="{{route('reports.category.products.list')}}">Category Wise Products</a></li>-->
                        <!--<li><a href="{{route('reports.category.products.count')}}">Category Products Count</a></li>-->
                        <li><a href="{{route('reports.single.product.ledger')}}">Product Ledger</a></li>

                    </ul>

                </li>

                <!--<li>-->

                <!--    <a href="javascript: void(0);" class="has-arrow waves-effect">-->

                <!--        <i class="fas fa-file-alt"></i>-->

                <!--        <span>Stock Reports</span>-->

                <!--    </a>-->

                <!--    <ul class="sub-menu" aria-expanded="false">-->

                <!--        <li><a href="{{route('category.wise.total.stock')}}">Dept. Stock Count</a></li>-->
                <!--        <li><a href="{{route('category.wise.stock')}}">Dept. Detail Stock</a></li>-->
                <!--        <li><a href="{{route('category.stock')}}">Dept. wise Stock</a></li>-->

                <!--    </ul>-->

                <!--</li>-->



                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-file-invoice"></i>

                        <span>Sale Reports</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="false">

                        <li><a href="{{route('reports.daysheet.list')}}">Daysheet</a></li>
                        <li><a href="{{route('reports.monthly.daysheet.summary')}}">Monthly Summary</a></li>

                        <li><a href="{{route('view.day.sales')}}">Day wise Sales</a></li>
                        <li><a href="{{route('view.daily.detail.sales')}}">Detail Day Sales</a></li>
                        <li><a href="{{route('view.monthly.detail.sales')}}">Detail Month Sales</a></li>
                        <li><a href="{{route('view.monthly.sales')}}">Monthly Sales</a></li>
                        <li><a href="{{route('view.type.wise.sales')}}">Type Wise Sales</a></li>
                        <li><a href="{{route('petty.cash.report')}}">Petty Cash Report</a></li>
                        <li><a href="{{route('reports.invoice.vat.report')}}">Invoice VAT</a></li>

                        <li><a href="{{route('reports.monthly.vat.report')}}">Monthly VAT Summary</a></li>
                        <li><a href="{{route('dept.wise.sales')}}">Dept. Wise Sales</a></li>
                        <li><a href="{{route('product.wise.sales')}}">Product Wise Sales</a></li>
                        <li><a href="{{route('reports.vat.summary.report')}}">Sales Summary</a></li>
                    </ul>

                </li>

                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-file-invoice"></i>

                        <span>Purchase Reports</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{route('reports.category.wise.purchase')}}">Category Wise</a></li>
                        <li><a href="{{route('reports.supplier.wise.purchase')}}">Supplier Wise</a></li>
                    </ul>

                </li>

                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-file-invoice"></i>

                        <span>Payroll Reports</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="false">

                        <li><a href="{{route('reports.payroll')}}">Generate Payroll</a></li>

                        <li><a href="{{route('reports.payroll.sheet')}}">Payroll Sheet</a></li>



                    </ul>

                </li>

                @endif

                @if ($role->is_admin)
                <li class="menu-title">Cash Book</li>

                <li>

                    <a href="{{route('cash.book.details')}}" >

                        <i class="fas fa-file-alt"></i>

                        <span>Cash Book Details</span>

                    </a>

                </li>
                <li>

                    <a href="{{route('cash.book.entries')}}" >

                        <i class="fas fa-file-alt"></i>

                        <span>Add Cash Book Entry</span>

                    </a>

                </li>

                @endif



                @if ($role->is_warehouse || $role->is_admin)
                <li class="menu-title">Settings</li>
                <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-warehouse"></i>

                        <span>Warehouses</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        <li><a href="{{route('view.warehouse')}}">All Warehouses</a></li>

                        @if ($role->is_admin)

                        <li><a href="{{route('add.warehouse')}}">Add Warehouse</a></li>

                        <li><a href="{{route('warehouse.timings')}}">Warehouse Timings</a></li>

                        @endif

                    </ul>

                </li>

                @endif



                @if ($role->is_settings || $role->is_admin)
                 <li>

                    <a href="javascript: void(0);" class="has-arrow waves-effect">

                        <i class="fas fa-cogs"></i>

                        <span>POS Settings</span>

                    </a>

                    <ul class="sub-menu" aria-expanded="true">

                        <li><a href="{{route('admin.pos.general.products')}}">General Products</a></li>

                        <li><a href="{{route('admin.settings.slider')}}">Slider</a></li>
                        <li><a href="{{route('custom.fields.page')}}">Custom Fields</a></li>

                    </ul>

                </li>

                <!--<li>-->

                <!--    <a href="javascript: void(0);" class="has-arrow waves-effect">-->

                <!--        <i class="fas fa-cogs"></i>-->

                <!--        <span>Web Settings</span>-->

                <!--    </a>-->

                <!--    <ul class="sub-menu" aria-expanded="true">-->

                <!--        <li><a href="{{route('admin.settings')}}">Main Settings</a></li>-->

                <!--        <li><a href="{{route('admin.settings.slider')}}">Slider</a></li>-->

                <!--    </ul>-->

                <!--</li>-->

                <!--<li>-->

                <!--    <a href="javascript: void(0);" class="has-arrow waves-effect">-->

                <!--        <i class="fa fa-blog"></i>-->

                <!--        <span>Pages</span>-->

                <!--    </a>-->

                <!--    <ul class="sub-menu" aria-expanded="true">-->

                <!--        <li>-->

                <!--            <a href="{{route('view.page')}}">All Pages</a>-->

                <!--        </li>-->
                <!--        <li>-->

                <!--            <a href="{{route('add.page')}}">Custom Pages</a>-->

                <!--        </li>-->

                <!--        <li>-->

                <!--            <a href="{{route('add.page')}}">Add Page</a>-->

                <!--        </li>-->
                <!--        <li>-->

                <!--            <a href="{{route('page.custom.builder')}}">Create Custom Page</a>-->

                <!--        </li>-->



                <!--    </ul>-->

                <!--</li>-->


                @endif

                <li>

                    <a href="{{route('admin.cache')}}" class="waves-effect">

                        <i class="fa fa-recycle"></i>

                        <span>Cache</span>

                    </a>

                </li>
                @if ($role->super_admin)
                <li>

                    <a href="{{route('admin.artisan')}}" class="waves-effect">

                        <i class="fa fa-stop-circle text-danger" style="color:red!important;"></i>

                        <span>Artisan</span>

                    </a>

                </li>
                @endif

            </ul>

        </div>

        <!-- Sidebar -->

    </div>

</div>
