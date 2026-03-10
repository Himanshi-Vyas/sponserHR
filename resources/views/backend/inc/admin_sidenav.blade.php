<div class="aiz-sidebar-wrap">

    <div class="aiz-sidebar left c-scrollbar">

        <div class="aiz-side-nav-logo-wrap">

            <a href="{{ route('admin.dashboard') }}" class="d-block text-left">

                @if(get_setting('system_logo_white') != null)

                    <img class="mw-100" src="{{ uploaded_asset(get_setting('system_logo_white')) }}" class="brand-icon" alt="{{ get_setting('site_name') }}">

                @else

                    <img class="mw-100" src="{{ static_asset('assets/img/logo.png') }}" class="brand-icon" alt="{{ get_setting('site_name') }}">

                @endif

            </a>

        </div>

        <div class="aiz-side-nav-wrap">

            <div class="px-20px mb-3">

                <input class="form-control bg-soft-secondary border-0 form-control-sm text-white" type="text" name="" placeholder="{{ translate('Search in menu') }}" id="menu-search" onkeyup="menuSearch()">

            </div>

            <ul class="aiz-side-nav-list" id="search-menu">
            </ul>

            <ul class="aiz-side-nav-list" id="main-menu" data-toggle="aiz-side-menu">

                {{-- Dashboard --}}

                @can('admin_dashboard')

                    <li class="aiz-side-nav-item">

                        <a href="{{route('admin.dashboard')}}" class="aiz-side-nav-link">

                            <i class="las la-home aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text">{{translate('Dashboard')}}</span>
                        </a>

                    </li>

                @endcan


                <!-- Customers -->

                {{-- Uploads Files --}}


                <li class="aiz-side-nav-item">

                    <a href="{{ route('uploaded-files.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['uploaded-files.create'])}}">

                        <i class="las la-folder-open aiz-side-nav-icon"></i>

                        <span class="aiz-side-nav-text">{{ translate('Uploaded Files') }}</span>

                    </a>

                </li>

                <!--Blog System-->


                <!-- @canany(['project_system_view'])

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link">

                            <i class="las la-bullhorn aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text">{{ translate('Services System') }}</span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            @can('all_project_view')

                                <li class="aiz-side-nav-item">

                                    <a href="{{ route('services.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['services.create', 'services.edit'])}}">

                                        <span class="aiz-side-nav-text">{{ translate('All Services') }}</span>

                                    </a>

                                </li>

                            @endcan

                            @can('all_project_category_view')

                                <li class="aiz-side-nav-item">

                                    <a href="{{ route('blog-category.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['blog-category.create', 'blog-category.edit'])}}">

                                        <span class="aiz-side-nav-text">{{ translate('Categories') }}</span>

                                    </a>

                                </li>

                            @endcan

                        </ul>

                    </li>

                @endcanany -->
        

                <!-- Contact Enquery -->
                @can('enquiry_view')

                <li class="aiz-side-nav-item">

                    <a href="{{route('admin.contact.enquiry')}}" class="aiz-side-nav-link {{ areActiveRoutes(['contact-enquiry'])}}">

                         <i class="las la-user-friends aiz-side-nav-icon"></i>

                        <span class="aiz-side-nav-text">{{ translate('Enquiry') }}</span>

                    </a>

                </li>

                @endcan

                <!-- Website Setup -->

                @canany(['header_setup','footer_setup','view_all_website_pages','website_appearance'])

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link {{ areActiveRoutes(['website.footer', 'website.header'])}}" >

                            <i class="las la-desktop aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text">{{translate('Website Setup')}}</span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            @can('header_setup')

                                <li class="aiz-side-nav-item">

                                    <a href="{{ route('website.header') }}" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text">{{translate('Header')}}</span>

                                    </a>

                                </li>

                            @endcan

                            @can('footer_setup')

                                <li class="aiz-side-nav-item">

                                    <a href="{{ route('website.footer', ['lang'=>  App::getLocale()] ) }}" class="aiz-side-nav-link {{ areActiveRoutes(['website.footer'])}}">

                                        <span class="aiz-side-nav-text">{{translate('Footer')}}</span>

                                    </a>

                                </li>

                            @endcan

                            @can('view_all_website_pages')

                                <li class="aiz-side-nav-item">

                                    <a href="{{ route('website.pages') }}" class="aiz-side-nav-link {{ areActiveRoutes(['website.pages', 'custom-pages.create' ,'custom-pages.edit'])}}">

                                        <span class="aiz-side-nav-text">{{translate('Pages')}}</span>

                                    </a>

                                </li>

                            @endcan

                        
                            @can('website_appearance')

                                <li class="aiz-side-nav-item">

                                    <a href="{{ route('website.appearance') }}" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text">{{translate('Appearance')}}</span>

                                    </a>

                                </li>

                            @endcan

                        </ul>

                    </li>

                @endcanany

                 @canany(['general_settings','features_activation'])

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link">

                            <i class="las la-dharmachakra aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text">{{translate('Setup & Configurations')}}</span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            @can('general_settings')

                                <li class="aiz-side-nav-item">

                                    <a href="{{route('general_setting.index')}}" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text">{{translate('General Settings')}}</span>

                                    </a>

                                </li>

                            @endcan

                            <!-- @can('features_activation')

                                <li class="aiz-side-nav-item">

                                    <a href="{{route('activation.index')}}" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text">{{translate('Features activation')}}</span>

                                    </a>

                                </li>

                            @endcan -->

                        </ul>

                    </li>

                @endcanany


                <!-- Staffs -->



                <!-- @canany(['view_all_staffs','view_staff_roles'])

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link">

                            <i class="las la-user-tie aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text">{{translate('Staffs')}}</span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            @can('view_all_staffs')

                                <li class="aiz-side-nav-item">

                                    <a href="{{ route('staffs.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['staffs.index', 'staffs.create', 'staffs.edit'])}}">

                                        <span class="aiz-side-nav-text">{{translate('All staffs')}}</span>

                                    </a>

                                </li>

                            @endcan

                            @can('view_staff_roles')

                                <li class="aiz-side-nav-item">

                                    <a href="{{route('roles.index')}}" class="aiz-side-nav-link {{ areActiveRoutes(['roles.index', 'roles.create', 'roles.edit'])}}">

                                        <span class="aiz-side-nav-text">{{translate('Staff permissions')}}</span>

                                    </a>

                                </li>

                            @endcan

                        </ul>

                    </li>

                @endcanany -->

            </ul><!-- .aiz-side-nav -->

        </div><!-- .aiz-side-nav-wrap -->

    </div><!-- .aiz-sidebar -->

    <div class="aiz-sidebar-overlay"></div>

</div><!-- .aiz-sidebar -->



