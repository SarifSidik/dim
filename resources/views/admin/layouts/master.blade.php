<!doctype html>
<html lang="en">

<head>
  <title>Dashboard Admin</title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />

  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css"
    href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" />
  <link rel="shortcut icon" href="{{ asset('assets/images/logo/dimtitle.ico') }}" />
  <!-- Material Dashboard CSS -->
  <link href="{{ asset('assets/admin/css/material-dashboard.min6c54.css?v=2.2.2') }}" rel="stylesheet" />
  <script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>

</head>

<body>

  <div class="wrapper">
    @include('admin.layouts.sidebar')
    <div class="main-panel">
      @include('admin.layouts.navbar');
      @yield('contents');
      @include('admin.layouts.footer');
    </div>
  </div>




  <!--   Core JS Files   -->
  <script src="{{ asset('assets/admin/js/core/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/admin/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/admin/js/core/bootstrap-material-design.min.js') }}"></script>

  <script src="{{ asset('assets/admin/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/admin/js/plugins/moment.min.js') }}"></script>
  <script src="{{ asset('assets/admin/js/plugins/jasny-bootstrap.min.js') }}"></script>



  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ asset('assets/admin/js/material-dashboard.min6c54.js?v=2.2.2') }}" type="text/javascript"></script>

</body>

</html>