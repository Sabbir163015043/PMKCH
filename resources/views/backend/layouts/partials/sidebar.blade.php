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
          <img src="{{ URL::to(Auth::user()->image) }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{ route('admin.profile') }}" class="d-block">{{ Auth::user()->name }} <i class="fa fa-circle text-success"></i></a>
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
            @if (Auth::user()->role_id == 1)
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
                        <p>Role</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.user') }}" class="nav-link {{ Route::is('admin.user') || Route::is('admin.user.edit') ? 'active' : '' }}">
                        <i class="fas fa-user nav-icon"></i>
                        <p>User</p>
                        </a>
                    </li>
                    </ul>
                </li>
            @endif
            <li class="nav-item has-treeview {{ Route::is('admin.service-category') || Route::is('admin.service-post') || Route::is('admin.service.create') || Route::is('admin.service.edit') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="fab fa-servicestack"></i>
                <p>
                      Service Post
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.service-post') }}" class="nav-link {{ Route::is('admin.service-post') || Route::is('admin.service.create') || Route::is('admin.service.edit') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                           Post
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('services')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                </ul>
                <!-- <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.service-info') }}" class="nav-link {{ Route::is('admin.service-info.store')   ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                           Service Info
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('service_infos')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                </ul> -->
            </li>

            <li class="nav-item has-treeview {{ Route::is('admin.client') || Route::is('admin.partner') || Route::is('admin.client-create') || Route::is('admin.client-expense') || Route::is('admin.client-report.show') || Route::is('admin.client-report') || Route::is('admin.client-expense-report') || Route::is('admin.clientreview') || Route::is('admin.clientimage') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="fab fa-accessible-icon"></i>
                <p>
                      Client/Partner
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">

                    <li class="nav-item">
                        <a href="{{ route('admin.clientreview') }}" class="nav-link {{ Route::is('admin.clientreview') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                        Client Review
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('client_reviews')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.clientimage') }}" class="nav-link {{ Route::is('admin.clientimage') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                        Client Image
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('clientimages')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.partner') }}" class="nav-link {{ Route::is('admin.partner') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Partner Image
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('partners')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>

                </ul>
            </li>

            <!-- <li class="nav-item has-treeview {{ Route::is('admin.expense-category') || Route::is('admin.expense') || Route::is('admin.expense-report') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="fas fa-money-bill-alt"></i>
                    <p>
                        Expense
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.expense-category') }}" class="nav-link {{ Route::is('admin.expense-category') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>
                                Category List
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.expense') }}" class="nav-link {{ Route::is('admin.expense') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>
                                Expense List
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.expense-report') }}" class="nav-link {{ Route::is('admin.expense-report') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right nav-icon"></i>
                            <p>
                                Expense Report
                            </p>
                        </a>
                    </li>

                </ul>
            </li> -->

            <li class="nav-item has-treeview {{ Route::is('admin.category') || Route::is('admin.post') || Route::is('admin.post.create') || Route::is('admin.post.edit') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                <i class="fab fa-product-hunt"></i>
                <p>
                    Project Manage
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>

                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.category') }}" class="nav-link {{ Route::is('admin.category') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Project Category
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('categories')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    <li class="nav-item">
                        <a href="{{ route('admin.post') }}" class="nav-link {{ Route::is('admin.post') || Route::is('admin.post.create') || Route::is('admin.post.edit') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Project Post
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('posts')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    
                </ul>
            </li>

            <li class="nav-item has-treeview {{ Route::is('admin.blog') || Route::is('admin.blog.edit') || Route::is('admin.blog.create') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-map"></i>
                <p>
                    Blog Manage
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.blog') }}" class="nav-link {{ Route::is('admin.blog') || Route::is('admin.blog.create') || Route::is('admin.blog.edit') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Blog Post
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('blogs')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item has-treeview {{ Route::is('admin.team') || Route::is('admin.team.edit') || Route::is('admin.team.create') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                <i class="fas fa-money-bill-alt"></i>
                <p>
                    Our Management
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.team') }}" class="nav-link {{ Route::is('admin.team') || Route::is('admin.team.edit') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Management List
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('management')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.team') }}" class="nav-link {{ Route::is('admin.blog.create') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Management Create
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('blogs')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item has-treeview {{ Route::is('admin.videos-gallery') || Route::is('admin.videos-gallery.edit') || Route::is('admin.videos-gallery') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-images"></i>
                <p>
                    Video Gallery
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.videos-gallery') }}" class="nav-link {{ Route::is('admin.videos-gallery') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Videos List
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('videos_galleries')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item has-treeview {{ Route::is('admin.company-profile') || Route::is('admin.company-profile.create') || Route::is('admin.company-profile.edit') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-map"></i>
                <p>
                    Profile  Manage
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.company-profile') }}" class="nav-link {{ Route::is('admin.company-profile')  || Route::is('admin.company-profile.edit') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Profile List
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('profiles')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.company-profile.create') }}" class="nav-link {{ Route::is('admin.company-profile.create') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Profile Create
                        </p>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item has-treeview {{ Route::is('admin.blog') || Route::is('admin.blog.edit') || Route::is('admin.blog.create') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-images"></i>
                <p>
                   Career 
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.career.create') }}" class="nav-link {{  Route::is('admin.career.create') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Career Post
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.career') }}" class="nav-link {{ Route::is('admin.career')  || Route::is('admin.career.edit') ? 'active' : '' }}">
                          <i class="fas fa-arrow-right nav-icon"></i>
                        <p>
                            Career List
                            <span class="right badge badge-success">
                                @php
                                    echo count(DB::table('careers')->get());
                                @endphp
                            </span>
                        </p>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- <li class="nav-item">
                <a href="{{ route('admin.image.gallery') }}" class="nav-link {{ Route::is('admin.image.gallery') ? 'active' : '' }}">
                <i class="nav-icon fas fa-images"></i>
                <p>
                    Image Gallery
                    <span class="right badge badge-success">
                        @php
                            echo count(DB::table('image_galleries')->get());
                        @endphp
                    </span>
                </p>
                </a>
            </li> -->

            <li class="nav-item1">
                <a href="{{ route('admin.about') }}" class="nav-link {{ Route::is('admin.about') || Route::is('admin.edit_about') ? 'active' : '' }}">
                        <i class="fas fa-address-card"></i>
                    <p>
                        Abouts
                    </p>
                </a>
          </li>

          {{-- <li class="nav-item1">
            <a href="{{ route('admin.mision') }}" class="nav-link {{ Route::is('admin.mision') || Route::is('admin.edit_mision') ? 'active' : '' }}">
                <i class="nav-icon fas fa-images"></i>
                <p>
                    Mission & Vision
                </p>
            </a>
        </li> --}}

          <li class="nav-item1">
            <a href="{{ route('admin.feadback') }}" class="nav-link {{ Route::is('admin.feadback')  ? 'active' : '' }}">
                <i class="fas fa-comment-dots"></i>
                <p>
                    Customer Feedback
                    <span class="right badge badge-success">
                        @php
                            echo count(DB::table('image_galleries')->get());
                        @endphp
                    </span>
                </p>
            </a>
        </li>

          {{-- <li class="nav-header">EXAMPLES</li> --}}
          {{-- Website Management --}}
          <li class="nav-item has-treeview {{ Route::is('admin.website') || Route::is('admin.slider') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link">
                <i class="nav-icon fas fa-sitemap"></i>
                <p>
                    Website
                    <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.slider') }}" class="nav-link {{ Route::is('admin.slider') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-sliders-h"></i>
                        <p>Sliders</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.website') }}" class="nav-link {{ Route::is('admin.website') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>Site Setting</p>
                    </a>
                </li>
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
