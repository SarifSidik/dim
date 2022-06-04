{{-- side bar --}}
<div class="sidebar" data-color="rose" data-background-color="black" data-image="assets/admin/img/sidebar-1.jpg">
  <div class="logo">
    <a href="#" class="simple-text logo-mini">

    </a>
    <a href="#" class="simple-text logo-normal">
      Dashboard DIM
    </a></div>
  <div class="sidebar-wrapper">
    <div class="user">
      {{-- <div class="photo">
        <img src="assets/admin/img/faces/avatar.jpg" />
      </div> --}}
      <div class="user-info">
        <a data-toggle="collapse" href="#collapseExample" class="username">
          <span class="text-center">
            {{ Auth::user()->name }}
            <b class="caret"></b>
          </span>
        </a>
        <div class="collapse" id="collapseExample">
          <ul class="nav">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault();
              document.getElementById('logout-form').submit();">
                <span class="sidebar-mini"> L </span>
                <span class="sidebar-normal"> logout </span>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                  @csrf
                </form>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#pagesExamples">
          <i class="material-icons">dashboard</i>
          <p> Master Data
            <b class="caret"></b>
          </p>
        </a>

        <div class="collapse" id="pagesExamples">
          <ul class="nav">
            <li class="nav-item {{ 'news' == request()->path() ? 'active':'' }}">
              <a class="nav-link" href="{{ route('news.index') }}">
                <span class="sidebar-mini"> B </span>
                <span class="sidebar-normal"> Berita </span>
              </a>
            </li>
            <li class="nav-item {{ 'sliders' == request()->path() ? 'active':'' }} ">
              <a class="nav-link" href="{{ route('sliders.index') }}">
                <span class="sidebar-mini"> S </span>
                <span class="sidebar-normal"> Sliders </span>
              </a>
            </li>
            <li class="nav-item {{ 'clients' == request()->path() ? 'active':'' }}">
              <a class="nav-link" href="{{ route('clients.index') }}">
                <span class="sidebar-mini"> C </span>
                <span class="sidebar-normal"> Clients </span>
              </a>
            </li>
            <li class="nav-item {{ 'projects' == request()->path() ? 'active':'' }}">
              <a class="nav-link" href="{{ route('projects.index') }}">
                <span class="sidebar-mini"> P </span>
                <span class="sidebar-normal"> Projects </span>
              </a>
            </li>
            <li class="nav-item {{ 'categories' == request()->path() ? 'active':'' }}">
              <a class="nav-link" href="{{ route('categories.index') }}">
                <span class="sidebar-mini"> C </span>
                <span class="sidebar-normal"> Category Projects </span>
              </a>
            </li>
            <li class="nav-item {{ 'profiles' == request()->path() ? 'active':'' }}">
              <a class="nav-link" href="{{ route('profiles.index') }}">
                <span class="sidebar-mini"> P </span>
                <span class="sidebar-normal"> Profiles </span>
              </a>
            </li>
            <li class="nav-item {{ 'performances' == request()->path() ? 'active':'' }}">
              <a class="nav-link" href="{{ route('performances.index') }}">
                <span class="sidebar-mini"> P </span>
                <span class="sidebar-normal"> Performances </span>
              </a>
            </li>
            <li class="nav-item {{ 'services' == request()->path() ? 'active':'' }}">
              <a class="nav-link" href="{{ route('service.index') }}">
                <span class="sidebar-mini"> S </span>
                <span class="sidebar-normal"> Services </span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    </ul>
  </div>
  <div class="sidebar-background"></div>
</div>

{{-- end side bar --}}