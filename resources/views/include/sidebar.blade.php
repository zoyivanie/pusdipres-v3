<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item me-auto">
                    <span class="brand-logo">
                        <img src="{{ asset('assets-fe') }}/images/anri/logo-anri.png" style="max-width: 120px !important" alt="">
                    </span>
                    {{-- <h2 class="brand-text text-danger">
                        <strong>R-SEA</strong>
                    </h2> --}}
                </a>
            </li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse"><i
                        class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i
                        class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc"
                        data-ticon="disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            @foreach (appMenu() as $item)
                @if (count($item->children) > 0)
                    <li class="nav-item has-sub {{ Request::is($item->url . '*') ? 'sidebar-group-active open' : '' }}">
                        <a class="d-flex align-items-center" href="#"><i
                                data-feather="{{ $item->icon }}"></i><span class="menu-title text-truncate"
                                data-i18n="Dashboards">{{ $item->name }}</span></a>
                        <ul class="menu-content">
                            @foreach ($item->childrenWithMenuRole as $child)
                                <?php try { ?>
                                <li class="{{ Request::is($child->url . '*') ? 'active' : '' }}"><a
                                        class="d-flex align-items-center" href="{{ route($child->route_name) }}"><i
                                            data-feather="circle"></i><span class="menu-item text-truncate"
                                            data-i18n="Analytics">{{ $child->name }}</span></a>
                                </li>
                                <?php } catch (\Exception $e) { ?>
                                <li class="{{ Request::is($child->url . '*') ? 'active' : '' }}"><a
                                        class="d-flex align-items-center" href=""><i
                                            data-feather="circle"></i><span class="menu-item text-truncate"
                                            data-i18n="Analytics">{{ $child->name }}</span></a>
                                </li>
                                <?php } ?>
                            @endforeach
                        </ul>
                    </li>
                @else
                    @if (!empty($item->route_name))
                        <li class="nav-item {{ Request::is($item->url . '*') ? 'active' : '' }}"><a
                                href="{{ route($item->route_name) }}" class="d-flex align-items-center"><i
                                    data-feather="{{ $item->icon }}"></i><span
                                    class="menu-title text-truncate">{{ $item->name }}</span></a>
                        </li>
                    @else
                        <li class="nav-item {{ Request::is($item->url . '*') ? 'active' : '' }}"><a
                                href="{{ url($item->url) }}" class="d-flex align-items-center"><i
                                    data-feather="{{ $item->icon }}"></i><span
                                    class="menu-title text-truncate">{{ $item->name }}</span></a>
                        </li>
                    @endif
                @endif
            @endforeach
        </ul>

    </div>
</div>


</div>
