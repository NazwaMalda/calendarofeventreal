<!-- Sidebar Menu -->
<nav class="mt-2 side-grey">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
      <li class="nav-item">
        <a href="{{ url('dashboard/calendar') }}" class="nav-link{{ request()->segment(1) == 'dashboard' ? ' active' : '' }}">
          <i class="nav-icon fas fa-calendar-alt"></i>
          <p>
            Dashboard Calendar
          </p>
        </a>
      </li>
      @foreach ($menus as $item)
      <li class="nav-item">
        <a href="<?php if(in_array(Auth::user()->rule,explode(',',$item->rule))){ echo env('APP_URL').$item->destination;}else{ echo '#';} ?>" name="menu-item" id="nav-{{ $item->sequence}}" 
        onclick="onClickMenu('{{ $item->sequence }}','<?php if(in_array(Auth::user()->rule,explode(',',$item->rule))){ echo '1';}else{ echo '0'; } ?>')" class="nav-link <?php if(strtolower(str_replace(" ","",$item->name)) == $menuSelected){ echo 'active';} ?>">
          <i class="nav-icon fas {{ $item->icon}}"></i>
          <p>
            {{ $item->name }}
          </p>
        </a>
      </li>
      @endforeach
      <li <?php if(Auth::user()->rule != 1){ echo 'hidden';} ?> class="nav-item{{ request()->segment(1) == 'setting' ? ' menu-open' : '' }}">
        <a href="#" class="nav-link{{ request()->segment(1) == 'setting' ? ' active' : '' }}">
          <i class="nav-icon fas fa-cog"></i>
          <p>
            Tools
            <i class="fas fa-angle-right right"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="{{ url('setting/user') }}" class="nav-link{{ request()->segment(2) == 'user' ? ' active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>Setting User</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('setting/menu') }}" class="nav-link{{ request()->segment(2) == 'menu' ? ' active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>Menu</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('setting/rule') }}" class="nav-link{{ request()->segment(2) == 'rule' ? ' active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>Rule</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('setting/slide') }}" class="nav-link{{ request()->segment(2) == 'slide' ? ' active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>Slide Home</p>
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
    