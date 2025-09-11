<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('admin.dashboard') }}" class="b-brand text-primary">
                <i class="fas fa-leaf text-success me-2"></i>
                <span class="fw-bold">جوايل فرش</span>
                <span class="badge bg-success rounded-pill ms-2">v1.0</span>
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item pc-caption">
                    <label>التنقل</label>
                    <i class="fas fa-compass"></i>
                </li>

                <!-- Dashboard -->
                <li class="pc-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="pc-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="fas fa-tachometer-alt"></i></span>
                        <span class="pc-mtext">لوحة التحكم</span>
                    </a>
                </li>

                <!-- Products -->
                <li class="pc-item">
                    <a href="{{ route('admin.products.index') }}"
                        class="pc-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="fas fa-box"></i></span>
                        <span class="pc-mtext">إدارة المنتجات</span>
                    </a>
                </li>

                <!-- Categories -->
                <li class="pc-item">
                    <a href="{{ route('admin.categories.index') }}"
                        class="pc-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="fas fa-tags"></i></span>
                        <span class="pc-mtext">إدارة الفئات</span>
                    </a>
                </li>


                <!-- Boxes -->
                <li class="pc-item">
                    <a href="{{ route('admin.boxes.index') }}"
                        class="pc-link {{ request()->routeIs('admin.boxes.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="fas fa-gift"></i></span>
                        <span class="pc-mtext">إدارة البوكسات</span>
                    </a>
                </li>

                <!-- Orders -->
                <li class="pc-item">
                    <a href="{{ route('admin.orders.index') }}"
                        class="pc-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="fas fa-shopping-cart"></i></span>
                        <span class="pc-mtext">إدارة الطلبات</span>
                    </a>
                </li>

                <!-- Customers -->
                <li class="pc-item">
                    <a href="{{ route('admin.customers.index') }}"
                        class="pc-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="fas fa-users"></i></span>
                        <span class="pc-mtext">إدارة العملاء</span>
                    </a>
                </li>

                <!-- Delivery Zones -->
                <li class="pc-item">
                    <a href="{{ route('admin.delivery-zones.index') }}"
                        class="pc-link {{ request()->routeIs('admin.delivery-zones.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="fas fa-map-marker-alt"></i></span>
                        <span class="pc-mtext">مناطق التوصيل</span>
                    </a>
                </li>

                <!-- Roles & Permissions -->
                @if (auth('admin')->user()->can('roles.view'))
                    <li class="pc-item">
                        <a href="{{ route('admin.roles-permissions.index') }}"
                            class="pc-link {{ request()->routeIs('admin.roles-permissions.*') ? 'active' : '' }}">
                            <span class="pc-micon"><i class="fas fa-shield-alt"></i></span>
                            <span class="pc-mtext">الأدوار والصلاحيات</span>
                        </a>
                    </li>
                @endif

            </ul>
        </div>




        <!-- User Profile Section -->
        <div class="card pc-user-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div
                            class="user-avtar wid-45 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="dropdown">
                            <a href="#" class="arrow-none dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false" data-bs-offset="0,20">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 me-2">
                                        <h6 class="mb-0">
                                            {{ Auth::user()->name ?? 'المدير' }}
                                        </h6>
                                        <small>
                                            {{ Auth::user()->email ?? 'admin@gwaylefresh.com' }}
                                        </small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="btn btn-icon btn-link-secondary avtar">
                                            <i class="fas fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu">
                                <ul>
                                    <li>
                                        <a class="pc-user-links" href="{{ route('admin.profile') }}">
                                            <i class="fas fa-user"></i>
                                            <span>الملف الشخصي</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="pc-user-links w-100 text-start border-0 bg-transparent">
                                                <i class="fas fa-power-off"></i>
                                                <span>تسجيل الخروج</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</nav>
