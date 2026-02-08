@php
    $menus = \App\Models\Menu::whereNull('parent_id')
        ->with('children')
        ->orderBy('order')
        ->get();
@endphp


<ul class="menu-inner py-1">

    @foreach($menus as $menu)
        @php
            $can = true;
            if ($menu->module && $menu->action) {
                $can = auth()->check() && auth()->user()->hasPermission($menu->module, $menu->action);
            }

            $isActive = $menu->route && request()->routeIs($menu->route) ? 'active' : '';
        @endphp

        @if($can)
            {{-- If has children -> dropdown --}}
            @if($menu->children->count())
                <li class="menu-item {{ $isActive }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base {{ $menu->icon ?? 'bx bx-folder' }}"></i>
                        <div data-i18n="{{ $menu->title }}">{{ $menu->title }}</div>
                    </a>
                    <ul class="menu-sub">
                        @foreach($menu->children as $child)
                            @php
                                $canc = true;
                                if ($child->module && $child->action) {
                                    $canc = auth()->check() && auth()->user()->hasPermission($child->module, $child->action);
                                }

                                $isChildActive = $child->route && request()->routeIs($child->route) ? 'active' : '';
                            @endphp
                            @if($canc)
                                <li class="menu-item {{ $isChildActive }}">
                                    <a href="{{ $child->route ? route($child->route) : '#' }}" class="menu-link">
                                        <i class="menu-icon icon-base {{ $child->icon ?? 'bx bx-right-arrow-alt' }}"></i>
                                        <div data-i18n="{{ $child->title }}">{{ $child->title }}</div>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </li>
            @else
                {{-- Normal menu item --}}
                <li class="menu-item {{ $isActive }}">
                    <a href="{{ $menu->route ? route($menu->route) : '#' }}" class="menu-link">
                        <i class="menu-icon icon-base {{ $menu->icon ?? 'bx bx-circle' }}"></i>
                        <div data-i18n="{{ $menu->title }}">{{ $menu->title }}</div>
                    </a>
                </li>
            @endif
        @endif
    @endforeach

    {{-- Static items if needed --}}
    <li class="menu-item">
        <a href="{{ route('logout') }}" class="menu-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="menu-icon icon-base bx bx-power-off"></i>
            <div data-i18n="Logout">Logout</div>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>

</ul>
