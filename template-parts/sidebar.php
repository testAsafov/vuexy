<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="<?php echo home_url(); ?>" class="app-brand-link">
        <span class="app-brand-logo demo">
            <img src="<?php echo get_theme_file_uri('/assets/img/branding/logo.png') ?>" alt="article-logo" class="article-logo">
        </span>
        <span class="app-brand-text demo menu-text fw-bold">Лого</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
        <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
        <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
        </a>
    </div>

  <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item <?php echo (is_page('dashboard')) ? 'active' : '' ?>">
            <a href="<?php echo home_url("/dashboard"); ?>" class="menu-link">
                <i class="menu-icon tf-icons ti ti-app-window"></i>
                <div>Консоль</div>
            </a>
        </li>
        <li class="menu-item <?php echo (is_page('logs')) ? 'active' : '' ?>">
            <a href="<?php echo home_url("/logs"); ?>" class="menu-link">
                <i class="menu-icon tf-icons ti ti-align-left"></i>
                <div>Логи</div>
            </a>
        </li>
        <li class="menu-item <?php echo (is_page('wp-admin')) ? 'active' : '' ?>">
            <a href="<?php echo home_url("/wp-admin"); ?>" class="menu-link">
                <i class="menu-icon tf-icons ti ti-settings"></i>
                <div>Админ панель</div>
            </a>
        </li>
    </ul>
</aside>
<!-- / Menu -->