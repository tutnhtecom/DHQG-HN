<aside class="left-sidebar" id="js-trigger-nav-team">
    <div class="scroll-sidebar" id="main-scroll-sidebar">
        <nav class="sidebar-nav" id="main-sidenav">
            <ul id="sidebarnav" data-modular-id="main_menu_dashboard">
                <li data-modular-id="main_menu_dashboard"
                    class="sidenav-menu-item {{ $page['mainmenu_dashboard'] ?? '' }} menu-tooltip menu-with-tooltip"
                    title="{{ cleanLang(__('lang.dashboard')) }}">
                    <a class="waves-effect waves-dark" href="/dashboard" aria-expanded="false" target="_self">
                        <div class="icon"></div>
                        <span class="hide-menu">{{ cleanLang(__('lang.dashboard')) }}
                        </span>
                    </a>
                </li>

                <li data-modular-id="main_menu_system_management"
                    class="sidenav-menu-item {{ $page['system_management'] ?? '' }}" id="system_management">
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
                        <div class="icon"></div>
                        <span class="hide-menu">{{ cleanLang(__('lang.system_management')) }}</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        @foreach (system_management_menu() as $menu)
                            <li class="sidenav-submenu" id="{{ $menu['id'] }}">
                                <a href="{{ $menu['url'] }}" class="{{ $page[$menu['submenu']] ?? '' }}">
                                    {{ $menu['title'] }}
                                </a>
                            </li>
                        @endforeach()
                    </ul>
                </li>

                <li data-modular-id="main_menu_team_category"
                    class="sidenav-menu-item {{ $page['mainmenu_category'] ?? '' }}" id="mainmenu_category">
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
                        <div class="icon"></div>
                        <span class="hide-menu">{{ cleanLang(__('lang.category_management')) }}</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        @foreach (categories_menu() as $menu)
                            <li class="sidenav-submenu" id="{{ $menu['id'] }}">
                                <a href="{{ $menu['url'] }}" class="{{ $page[$menu['submenu']] ?? '' }}">
                                    {{ $menu['title'] }}
                                </a>
                            </li>
                        @endforeach()
                    </ul>
                </li>

                <li data-modular-id="main_menu_planning_subsystem"
                    class="sidenav-menu-item {{ $page['planning_subsystem'] ?? '' }}" id="planning_subsystem">
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
                        <div class="icon"></div>
                        <span class="hide-menu">{{ cleanLang(__('lang.planning_subsystem')) }}</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        @foreach (planning_subsystem_menu() as $menu)
                            <li class="sidenav-submenu" id="{{ $menu['id'] }}">
                                <a href="{{ $menu['url'] }}" class="{{ $page[$menu['submenu']] ?? '' }}">
                                    {{ $menu['title'] }}
                                </a>
                            </li>
                        @endforeach()
                    </ul>
                </li>

                <li data-modular-id="main_menu_settlement_subsystem"
                    class="sidenav-menu-item {{ $page['settlement_subsystem'] ?? '' }}" id="settlement_subsystem">
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
                        <div class="icon"></div>
                        <span class="hide-menu">{{ cleanLang(__('lang.settlement_subsystem')) }}</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        @foreach (settlement_subsystem_menu() as $menu)
                            <li class="sidenav-submenu" id="{{ $menu['id'] }}">
                                <a href="{{ $menu['url'] }}" class="{{ $page[$menu['submenu']] ?? '' }}">
                                    {{ $menu['title'] }}
                                </a>
                            </li>
                        @endforeach()
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
