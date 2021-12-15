<style>
.content-wrapper {
    background-color: white;
}
.user-panel-custom img {
    color: white;
    height: auto;
    width: 2.5rem;
}
.user-panel-custom {
  color: white;
}
.nav-link{
    color: black;
}
.side-grey {
    background-color: #d9d9d9;
}
.brand-link-custom {
    display: block;
    margin-left: 1rem;
    margin-bottom: 1rem;
    font-size: 1.25rem;
    line-height: 7.5;
    transition: width .3s ease-in-out;
    white-space: nowrap;
}
.brand-link-custom .brand-custom {
    line-height: 5.8;
    max-height: 150px;
    width: auto;
}
.folder {
  width:50px;
  height:50px
}
.box-items {
  border: solid 2px lightblue;
  padding:5px 20px 5px 5px;
  z-index: 2;
  margin-left:-70px;
  margin-top:-10px;
  background: #d3d3d3;
  display: none;
}

</style>
<body class="hold-transition sidebar-mini" id="body">
    <div class="wrapper" onmouseover="hoverNav(event)">
      <!-- Navbar -->
      <nav class="main-header navbar navbar-expand navbar-dark navbar-dark">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" id="nav-bars" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('/home') }}" class="nav-link">Home</a>
          </li>
          {{-- <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">Contact</a>
          </li> --}}
        </ul>
        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
          <!-- Navbar Search -->
          <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
              <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
              <form class="form-inline">
                <div class="input-group input-group-sm">
                  <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                  <div class="input-group-append">
                    <button class="btn btn-navbar" type="submit">
                      <i class="fas fa-search"></i>
                    </button>
                    <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                      <i class="fas fa-times"></i>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </li>          
          <!-- Notifications Dropdown Menu -->
          <li class="nav-item dropdown">
            <a class="user-panel-custom" data-toggle="dropdown" href="#">
              <img src="{{ asset('storage/foto/'. Auth::user()->foto ?? 'user.png') }}" class="img-circle elevation-2" alt="User Image"> &nbsp;Hello, {{ Auth::user()->name }}              
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
              <div class="dropdown-divider"></div>
              <a href="javascript:void(0);" size="modal-lg" id="a_change_profile" class="dropdown-item">
                <i class="fas fa-user mr-2"></i> Change Profile
              </a>
              <div class="dropdown-divider"></div>
              <a href="javascript:void(0);" size="modal-lg" id="a_change_password" class="dropdown-item">
                <i class="fas fa-key mr-2"></i> Change Password
              </a>
              <div class="dropdown-divider"></div>
              <a href="{{ route('logout') }}"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
            </form>
            </div>
          </li>
        </ul>
      </nav>
      <!-- /.navbar -->
      <!-- Main Sidebar Container -->
      <aside id="main-sidebar" class="main-sidebar side-grey elevation-4" >
        <!-- Brand Logo -->
        <a id="txt-logo" style="display:none;text-align:center;padding:15px 0px 15px 0px" href="/home">
          <b style="opacity: .8">LSP ABI</b>
        </a>   
        <a style="display:block" id="img-logo" href="/home" class="brand-link-custom">
          <img src="{{ asset('storage/icons/lspabi_new.png') }}" alt="lspabi logo kecil" class="brand-custom" style="opacity: .8;">
        </a>      
        <!-- Sidebar -->
        <div class="sidebar">
          
          <!-- SidebarSearch Form -->
          <!-- <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
              <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-sidebar">
                  <i class="fas fa-search fa-fw"></i>
                </button>
              </div>
            </div>
          </div> -->