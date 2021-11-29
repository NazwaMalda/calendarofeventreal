<!-- Sidebar Menu -->
<nav class="mt-2 side-grey">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
      @foreach ($menus as $item)
      <li class="nav-item">
        <a href="{{ $item->destination }}" name="menu-item" id="nav-{{ $item->sequence}}" onclick="onClickMenu('{{ $item->sequence }}')" class="nav-link">
          <i class="nav-icon fas {{ $item->icon}}"></i>
          <p>
            {{ $item->name }}
          </p>
        </a>
      </li>
      @endforeach
    </ul>
  </nav>
  <!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->
</aside>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">