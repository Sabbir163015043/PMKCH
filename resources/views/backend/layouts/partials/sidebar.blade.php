<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('home') }}" class="brand-link">
      <img src="" alt="" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light"></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ URL::to(Auth::user()->image) }}" class="img-circle elevation-2" alt="{{ Auth::user()->name }}">
        </div>
        <div class="info">
          <a href="{{ route('admin.profile') }}" class="d-block">{{ Auth::user()->username  }} <i class="fa fa-circle text-success"></i></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            {{-- Dashboard --}}
            <li class="nav-item has-treeview">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>
                        Dashboard
                    </p>
                </a>
            </li>
            @if (in_array(Auth::user()->role_id, [1,2]))
                <li class="nav-item has-treeview {{ Route::is('admin.role') || Route::is('admin.user') || Route::is('admin.user.edit') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-users-cog"></i>
                    <p>
                        User Manage
                        <i class="right fas fa-angle-left"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.role') }}" class="nav-link {{ Route::is('admin.role') ? 'active' : '' }}">
                        <i class="fas fa-user-tag nav-icon"></i>
                        <p>
                            Role
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('roles')->where('id', '!=', 1)->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.user') }}" class="nav-link {{ Route::is('admin.user') || Route::is('admin.user.edit') ? 'active' : '' }}">
                        <i class="fas fa-user nav-icon"></i>
                        <p>
                            User
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('users')->where('role_id', '!=', 1)->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    </ul>
                </li>
            @endif
            @if (in_array(Auth::user()->role_id, [1,2]))
                <li class="nav-item has-treeview {{ Route::is('admin.zone') || Route::is('admin.zone') || Route::is('admin.zone.edit') || Route::is('admin.zone.update') || Route::is('admin.zone.delete') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-address-book"></i>
                    <p>
                        Area Manage
                        <i class="right fas fa-angle-left"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.zone') }}" class="nav-link {{ Route::is('admin.zone') || Route::is('admin.zone.edit')|| Route::is('admin.zone.update') || Route::is('admin.zone.delete') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>
                                Branch/Zone
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('zone__branches')->get());
                                    @endphp
                                </span>
                            </p>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif
            @if (in_array(Auth::user()->role_id, [1,2,6]))
             <li class="nav-item has-treeview {{ Route::is('admin.category') || Route::is('admin.dristubutor') || Route::is('admin.product') ? 'menu-open' : '' }} ">
                <a href="#" class="nav-link">
                <i class="nav-icon fab fa-accessible-icon"></i>
                <p>
                    Product Management

                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.category') }}" class="nav-link {{ Route::is('admin.category') ? 'active' : '' }}">
                        <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Product Category
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('categories')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.dristubutor') }}" class="nav-link {{ Route::is('admin.dristubutor') ? 'active' : '' }}">
                        <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Dristubutor
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('dristubutors')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.product') }}" class="nav-link {{ Route::is('admin.product') ? 'active' : '' }}">
                        <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Product
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('products')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>

                </ul>
            </li>
            @endif
            @if (in_array(Auth::user()->role_id, [1,2,3,4]))
             <li class="nav-item has-treeview {{ Route::is('admin.order')|| Route::is('admin.my-list') || Route::is('admin.product-list') ? 'menu-open' : '' }} ">
                <a href="#" class="nav-link">
                <i class="nav-icon fab fa-deviantart"></i>
                <p>
                    Product Order

                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    @if (in_array(Auth::user()->role_id, [1,3,4]))
                    <li class="nav-item">
                        <a href="{{ route('admin.product-list') }}" class="nav-link {{ Route::is('admin.product-list') ? 'active' : '' }}">
                        <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Create Order
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('products')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.my-list') }}" class="nav-link {{ Route::is('admin.my-list') ? 'active' : '' }}">
                        <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            My Order
                        </p>
                        </a>
                    </li>
                    @endif
                    @if (in_array(Auth::user()->role_id, [1,2,3]))
                    <li class="nav-item">
                        <a href="{{ route('admin.order') }}" class="nav-link {{ Route::is('admin.order') ? 'active' : '' }}">
                        <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                           All Order List
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('order_manages')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

             {{-- Report  --}}
             @if (in_array(Auth::user()->role_id, [1,2]))
            <li class="nav-item has-treeview {{ Route::is('admin.report_product') || Route::is('admin.order_monthly')|| Route::is('admin.report_product_monthly')
                || Route::is('admin.report_presciption') || Route::is('admin.presciption.search')
                ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-clipboard-list"></i>
                    <p>
                        Report's
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    @if (in_array(Auth::user()->role_id, [1,2,3,6]))
                    <li class="nav-item">
                        <a href="{{ route('admin.report_product_monthly') }}" class="nav-link {{ Route::is('admin.report_product_monthly') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p> Stock Change Report </p>
                        </a>
                    </li>
                    @endif
                    @if (in_array(Auth::user()->role_id, [1,2]))
                    <li class="nav-item">
                        <a href="{{ route('admin.report_product') }}" class="nav-link {{ Route::is('admin.report_product') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Report Product (Available)</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.order_monthly') }}" class="nav-link {{ Route::is('admin.order_monthly') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Report Order</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.report_presciption') }}" class="nav-link {{ Route::is('admin.report_presciption')|| Route::is('admin.presciption.search') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Branch Presciption List</p>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif
            @if (in_array(Auth::user()->role_id, [1,2,3,4]))
            <li class="nav-item has-treeview {{ Route::is('admin.member') || Route::is('admin.member.edit') || Route::is('admin.member.view') || Route::is('admin.presciption') || Route::is('admin.presciption.edit') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-notes-medical"></i>
                    <p>
                        TeleMedicine
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.member') }}" class="nav-link {{ Route::is('admin.member') || Route::is('admin.member.edit') || Route::is('admin.member.view') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Patient Profile
                                <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('patient_profiles')->get());
                                @endphp
                            </span>
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.presciption') }}" class="nav-link {{ Route::is('admin.presciption') || Route::is('admin.presciption.edit') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>My Prescription</p>
                        </a>
                    </li>
                </ul>
            </li>
            @endif
            @if (in_array(Auth::user()->role_id, [1,2,3,4]))
            <li class="nav-item has-treeview {{ Route::is('admin.product_sell') || Route::is('admin.product_sell_all') || Route::is('admin.product_sell.edit') || Route::is('admin.product_sell.view') || Route::is('admin.product_sell.update')
                || Route::is('admin.branch_work') || Route::is('admin.branch_work.edit')  || Route::is('admin.branch_work.view') || Route::is('admin.all_work')
                ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-solid fa-calendar-day"></i>
                    <p>
                        Dailly Activities
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    @if (in_array(Auth::user()->role_id, [1,3,4]))
                    <li class="nav-item">
                        <a href="{{ route('admin.product_sell') }}" class="nav-link {{ Route::is('admin.product_sell') || Route::is('admin.product_sell.edit') || Route::is('admin.product_sell.view') || Route::is('admin.product_sell.update')

                         ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Product(Sell)
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.branch_work') }}" class="nav-link {{ Route::is('admin.branch_work') || Route::is('admin.branch_work.edit')  || Route::is('admin.branch_work.view') || Route::is('admin.branch_work.update') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p> Work List

                            </p>
                        </a>
                    </li>
                    @endif

                    @if (in_array(Auth::user()->role_id, [1,2,3]))
                    <li class="nav-item">
                        <a href="{{ route('admin.product_sell_all') }}" class="nav-link {{ Route::is('admin.product_sell_all') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>All Product(Sell)
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('product_sells')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.all_work') }}" class="nav-link {{ Route::is('admin.all_work') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p> All Work List
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('works')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif
            @if (in_array(Auth::user()->role_id, [1,2,3,4]))
            <li class="nav-item has-treeview {{ Route::is('admin.support') || Route::is('admin.support.store') || Route::is('admin.support.view') || Route::is('admin.asigned_support')
              || Route::is('admin.asigned_support') || Route::is('admin.asigned_support.view')|| Route::is('admin.issue_list')|| Route::is('admin.list_view_details')
                ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-solid fa-headset"></i>
                    <p>
                        Support Center
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                   @if (in_array(Auth::user()->role_id, [1,4]))
                    <li class="nav-item">
                        <a href="{{ route('admin.support') }}" class="nav-link {{ Route::is('admin.support')|| Route::is('admin.support.store') || Route::is('admin.support.view')  ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>My Issue
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('support__centers')->where('user_cre', auth()->id())->where('action', 'Pending')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @endif
                    @if (in_array(Auth::user()->role_id, [3]))
                    <li class="nav-item">
                        <a href="{{ route('admin.asigned_support') }}" class="nav-link {{ Route::is('admin.asigned_support')|| Route::is('admin.asigned_support.view') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Assigned Issue
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('support__centers')->where('user_id', auth()->id())->where('action', 'Pending')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @endif
                    @if (in_array(Auth::user()->role_id, [1,2]))
                    <li class="nav-item">
                        <a href="{{ route('admin.issue_list') }}" class="nav-link {{ Route::is('admin.issue_list') || Route::is('admin.list_view_details')  ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>All Issue
                                <span class="right badge badge-success">
                                    @php
                                         echo count(DB::table('support__centers')->where('action', 'Pending')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif
            <li class="nav-item has-treeview {{ Route::is('admin.leave') || Route::is('admin.leave.store') || Route::is('admin.leave.view')
             || Route::is('admin.leave_all') || Route::is('admin.attendance') || Route::is('admin.attendance_list') || Route::is('admin.attendance.edit') || Route::is('admin.attendance.update')
                            || Route::is('admin.attendance.delete') || Route::is('admin.attendance.create') || Route::is('admin.attendance.store') || Route::is('admin.employe')
                            || Route::is('admin.employe.edit') || Route::is('admin.employe.update') || Route::is('admin.employe.delete')|| Route::is('admin.employe.view')
                            || Route::is('admin.designation') || Route::is('admin.designation.edit') || Route::is('admin.designation.update') || Route::is('admin.designation.delete')
                            || Route::is('admin.history') || Route::is('admin.history.edit') || Route::is('admin.history.update') || Route::is('admin.history.delete')
                ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-solid fa-biohazard"></i>
                    <p>
                        Human Resources
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.leave') }}" class="nav-link {{ Route::is('admin.leave')|| Route::is('admin.leave.store') || Route::is('admin.leave.view')  ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>My Leave
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('leave_apllications')->where('user_id', auth()->id())->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @if (in_array(Auth::user()->role_id, [1,2,3,5]))
                    <li class="nav-item">
                        <a href="{{ route('admin.leave_all') }}" class="nav-link {{ Route::is('admin.leave_all') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>All Leave
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('leave_apllications')->where('status', 'Pending')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @endif
                    <li class="nav-item d-lg-none">
                        <a href="{{ route('admin.attendance') }}" class="nav-link {{ Route::is('admin.attendance') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Attendance
                            </p>
                        </a>
                    </li>
                    @if (in_array(Auth::user()->role_id, [1,2,3,5]))
                    <li class="nav-item">
                        <a href="{{ route('admin.attendance_list') }}" class="nav-link {{ Route::is('admin.attendance_list') || Route::is('admin.attendance.edit') || Route::is('admin.attendance.update')
                            || Route::is('admin.attendance.delete') || Route::is('admin.attendance.create') || Route::is('admin.attendance.store')
                        ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Attendance List
                                <span class="right badge badge-success">
                                    @php
                                         echo DB::table('attendances')->whereDate('attendance_date', today())->whereNotNull('check_in')->count();
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @endif
                    @if (in_array(Auth::user()->role_id, [1,2,5]))
                    <li class="nav-item">
                        <a href="{{ route('admin.employe') }}" class="nav-link {{ Route::is('admin.employe') || Route::is('admin.employe.edit') || Route::is('admin.employe.update')
                            || Route::is('admin.employe.delete') || Route::is('admin.employe.view')
                        ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Employe List
                                <span class="right badge badge-success">
                                    @php
                                         echo count(DB::table('employeds')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.designation') }}" class="nav-link {{ Route::is('admin.designation') || Route::is('admin.designation.edit') || Route::is('admin.designation.update')
                            || Route::is('admin.designation.delete')
                        ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Designation Table
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('designations')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.history') }}" class="nav-link {{ Route::is('admin.history') || Route::is('admin.history.edit') || Route::is('admin.history.update')
                            || Route::is('admin.history.delete') || Route::is('admin.history.create') || Route::is('admin.history.store')
                        ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Employe History
                                <span class="right badge badge-success">
                                    @php
                                        echo count(DB::table('employe_histories')->get());
                                    @endphp
                                </span>
                            </p>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>


             {{-- Website Management --}}
             @if (in_array(Auth::user()->role_id, [1,2]))
            <li class="nav-item has-treeview {{ Route::is('admin.website') || Route::is('admin.ads') || Route::is('admin.notice')

             ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-sitemap"></i>
                    <p>
                        Setting
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.website') }}" class="nav-link {{ Route::is('admin.website') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Site Setting</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.notice') }}" class="nav-link {{ Route::is('admin.notice') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>Notice</p>
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
