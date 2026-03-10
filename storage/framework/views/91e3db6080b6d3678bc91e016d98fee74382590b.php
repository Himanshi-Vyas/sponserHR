<div class="aiz-sidebar-wrap">

    <div class="aiz-sidebar left c-scrollbar">

        <div class="aiz-side-nav-logo-wrap">

            <a href="<?php echo e(route('admin.dashboard')); ?>" class="d-block text-left">

                <?php if(get_setting('system_logo_white') != null): ?>

                    <img class="mw-100" src="<?php echo e(uploaded_asset(get_setting('system_logo_white'))); ?>" class="brand-icon" alt="<?php echo e(get_setting('site_name')); ?>">

                <?php else: ?>

                    <img class="mw-100" src="<?php echo e(static_asset('assets/img/logo.png')); ?>" class="brand-icon" alt="<?php echo e(get_setting('site_name')); ?>">

                <?php endif; ?>

            </a>

        </div>

        <div class="aiz-side-nav-wrap">

            <div class="px-20px mb-3">

                <input class="form-control bg-soft-secondary border-0 form-control-sm text-white" type="text" name="" placeholder="<?php echo e(translate('Search in menu')); ?>" id="menu-search" onkeyup="menuSearch()">

            </div>

            <ul class="aiz-side-nav-list" id="search-menu">
            </ul>

            <ul class="aiz-side-nav-list" id="main-menu" data-toggle="aiz-side-menu">

                

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin_dashboard')): ?>

                    <li class="aiz-side-nav-item">

                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="aiz-side-nav-link">

                            <i class="las la-home aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text"><?php echo e(translate('Dashboard')); ?></span>
                        </a>

                    </li>

                <?php endif; ?>


                <!-- Customers -->

                


                <li class="aiz-side-nav-item">

                    <a href="<?php echo e(route('uploaded-files.index')); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['uploaded-files.create'])); ?>">

                        <i class="las la-folder-open aiz-side-nav-icon"></i>

                        <span class="aiz-side-nav-text"><?php echo e(translate('Uploaded Files')); ?></span>

                    </a>

                </li>

                <!--Blog System-->


                <!-- <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['project_system_view'])): ?>

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link">

                            <i class="las la-bullhorn aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text"><?php echo e(translate('Services System')); ?></span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('all_project_view')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('services.index')); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['services.create', 'services.edit'])); ?>">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('All Services')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('all_project_category_view')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('blog-category.index')); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['blog-category.create', 'blog-category.edit'])); ?>">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('Categories')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                        </ul>

                    </li>

                <?php endif; ?> -->
        

                <!-- Contact Enquery -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('enquiry_view')): ?>

                <li class="aiz-side-nav-item">

                    <a href="<?php echo e(route('admin.contact.enquiry')); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['contact-enquiry'])); ?>">

                         <i class="las la-user-friends aiz-side-nav-icon"></i>

                        <span class="aiz-side-nav-text"><?php echo e(translate('Enquiry')); ?></span>

                    </a>

                </li>

                <?php endif; ?>

                <!-- Website Setup -->

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['header_setup','footer_setup','view_all_website_pages','website_appearance'])): ?>

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['website.footer', 'website.header'])); ?>" >

                            <i class="las la-desktop aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text"><?php echo e(translate('Website Setup')); ?></span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('header_setup')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('website.header')); ?>" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('Header')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('footer_setup')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('website.footer', ['lang'=>  App::getLocale()] )); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['website.footer'])); ?>">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('Footer')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_all_website_pages')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('website.pages')); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['website.pages', 'custom-pages.create' ,'custom-pages.edit'])); ?>">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('Pages')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                        
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('website_appearance')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('website.appearance')); ?>" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('Appearance')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                        </ul>

                    </li>

                <?php endif; ?>

                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['general_settings','features_activation'])): ?>

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link">

                            <i class="las la-dharmachakra aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text"><?php echo e(translate('Setup & Configurations')); ?></span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('general_settings')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('general_setting.index')); ?>" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('General Settings')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                            <!-- <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('features_activation')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('activation.index')); ?>" class="aiz-side-nav-link">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('Features activation')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?> -->

                        </ul>

                    </li>

                <?php endif; ?>


                <!-- Staffs -->



                <!-- <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view_all_staffs','view_staff_roles'])): ?>

                    <li class="aiz-side-nav-item">

                        <a href="#" class="aiz-side-nav-link">

                            <i class="las la-user-tie aiz-side-nav-icon"></i>

                            <span class="aiz-side-nav-text"><?php echo e(translate('Staffs')); ?></span>

                            <span class="aiz-side-nav-arrow"></span>

                        </a>

                        <ul class="aiz-side-nav-list level-2">

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_all_staffs')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('staffs.index')); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['staffs.index', 'staffs.create', 'staffs.edit'])); ?>">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('All staffs')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_staff_roles')): ?>

                                <li class="aiz-side-nav-item">

                                    <a href="<?php echo e(route('roles.index')); ?>" class="aiz-side-nav-link <?php echo e(areActiveRoutes(['roles.index', 'roles.create', 'roles.edit'])); ?>">

                                        <span class="aiz-side-nav-text"><?php echo e(translate('Staff permissions')); ?></span>

                                    </a>

                                </li>

                            <?php endif; ?>

                        </ul>

                    </li>

                <?php endif; ?> -->

            </ul><!-- .aiz-side-nav -->

        </div><!-- .aiz-side-nav-wrap -->

    </div><!-- .aiz-sidebar -->

    <div class="aiz-sidebar-overlay"></div>

</div><!-- .aiz-sidebar -->



<?php /**PATH /home/vinecork/public_html/abbothealthcare.vinecork.com/resources/views/backend/inc/admin_sidenav.blade.php ENDPATH**/ ?>