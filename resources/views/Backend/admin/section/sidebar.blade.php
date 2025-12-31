        <div class="sidebar-wrapper" data-simplebar="true">
            <div class="sidebar-header">
                <div>
                    <img src="{{ asset('backend/assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
                </div>
                <div>
                    <h4 class="logo-text">Admin</h4>
                </div>
                <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
                </div>
            </div>
            <!--navigation-->
            <ul class="metismenu" id="menu">
                <li class="{{ setSidebar(['admin.dashboard']) }}">
                    <a href="javascript:;" class="">
                        <div class="parent-icon"><i class='bx bx-category'></i>
                        </div>
                        <div class="menu-title">Dashboard</div>
                    </a>
                </li>
                <li class="{{ setSidebar(['admin.category*', 'admin.subcategory*']) }}">
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bx-category"></i>
                        </div>
                        <div class="menu-title">Managed Category</div>
                    </a>
                    <ul>
                        <li class="{{ setSidebar(['admin.category*']) }}">
                            <a href="{{ route('admin.category.index') }}"><i class='bx bx-radio-circle'></i>
                                Category
                            </a>
                        </li>
                        <li class="{{ setSidebar(['admin.subcategory*']) }}">
                            <a href="{{ route('admin.subcategory.index') }}"><i class='bx bx-radio-circle'></i>
                                SubCategory
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="{{ setSidebar(['admin.instructor.index', 'admin.instructor.active']) }}">
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bx-category"></i>
                        </div>
                        <div class="menu-title">Managed Instructor</div>
                    </a>
                    <ul>
                        <li class="{{ setSidebar(['admin.instructor.index']) }}">
                            <a href="{{ route('admin.instructor.index') }}"><i class='bx bx-radio-circle'></i>
                                ALL Instructors
                            </a>
                        </li>
                        <li class="{{ setSidebar(['admin.instructor.active']) }}">
                            <a href="{{ route('admin.instructor.active') }}"><i class='bx bx-radio-circle'></i>
                                Active Instructors
                            </a>
                        </li>
                    </ul>
                </li>



                <li class="{{ setSidebar(['admin.slider*']) }}">
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bx-category"></i>
                        </div>
                        <div class="menu-title">Application Settings </div>
                    </a>
                    <ul>
                        <li class="{{ setSidebar(['admin.slider*']) }}">
                            <a href="{{ route('admin.slider.index') }}"><i class='bx bx-radio-circle'></i>
                                manage Sliders
                            </a>
                        </li>
                        <li class="{{ setSidebar(['admin.info*']) }}">
                            <a href="{{ route('admin.info.index') }}"><i class='bx bx-radio-circle'></i>
                                manage InfoBox
                            </a>
                        </li>
                    </ul>
                </li>


                <li class="{{ setSidebar(['admin.stripeSetting, admin.mailSetting , admin.googleSetting']) }}">
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bx-category"></i>
                        </div>
                        <div class="menu-title">Configration Settings </div>
                    </a>
                    <ul>
                        <li class="{{ setSidebar(['admin.mailSetting']) }}">
                            <a href="{{ route('admin.mailSetting') }}"><i class='bx bx-radio-circle'></i>
                                Mail Setting
                            </a>
                        </li>
                        <li class="{{ setSidebar(['']) }}">
                            <a href="{{ route('admin.stripeSetting') }}"><i class='bx bx-radio-circle'></i>
                                Stripe Setting
                            </a>
                        </li>

                        <li class="{{ setSidebar(['googleSetting']) }}">
                            <a href="{{ route('admin.googleSetting') }}"><i class='bx bx-radio-circle'></i>
                                Google Setting
                            </a>
                        </li>
                    </ul>
                </li>



                <li class="{{ setSidebar(['admin.course*']) }}">
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bx-category"></i>
                        </div>
                        <div class="menu-title">Managed Courses</div>
                    </a>
                    <ul>
                        <li class="{{ setSidebar(['admin.course*']) }}">
                            <a href="{{ route('admin.course.index') }}"><i class='bx bx-radio-circle'></i>
                                ALL Courses
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="{{ setSidebar(['admin.order*']) }}">
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bx-category"></i>
                        </div>
                        <div class="menu-title">Managed Orders</div>
                    </a>
                    <ul>
                        <li class="{{ setSidebar(['admin.order*']) }}">
                            <a href="{{ route('admin.order.index') }}"><i class='bx bx-radio-circle'></i>
                                ALL Orders
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
            <!--end navigation-->
        </div>
