
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/logo.png')}}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png')}}">
  <title>
    Sistem Informasi Administrasi Keuangan | Madrasah Hidaytul Mubtadiin
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{ asset('assets/css/nucleo-icons.css')}}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css')}}" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="{{ asset('assets/css/nucleo-svg.css')}}" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.3')}}" rel="stylesheet" />
    @yield('styles')
</head>

<body class="g-sidenav-show  " style="background-color: rgb(189, 189, 189)">
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-white" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href="https://demos.creative-tim.com/soft-ui-dashboard/pages/dashboard.html" target="_blank">
        <img src="{{ asset('assets/img/logo.png')}}" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold">ADMIN</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto  max-height-vh-100 h-100" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{($title=='Dashboard')? 'active':''}}" href="{{ route('admin.dashboard') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M13.75 6.019C13.336 6.019 13 5.683 13 5.269V2.75C13 2.336 13.336 2 13.75 2C14.164 2 14.5 2.336 14.5 2.75V5.269C14.5 5.683 14.164 6.019 13.75 6.019Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M15.792 5.848L9.446 1.147C9.181 0.951 8.818 0.951 8.553 1.147L2.208 5.848C1.764 6.177 1.5 6.702 1.5 7.254V13.75C1.5 15.267 2.733 16.5 4.25 16.5H5.5V12.75C5.5 11.7835 6.2835 11 7.25 11C8.2165 11 9 11.7835 9 12.75V16.5H13.75C15.267 16.5 16.5 15.267 16.5 13.75V7.254C16.5 6.702 16.235 6.176 15.792 5.848ZM11.25 10.5H12.75C13.164 10.5 13.5 10.164 13.5 9.75C13.5 9.336 13.164 9 12.75 9H11.25C10.836 9 10.5 9.336 10.5 9.75C10.5 10.164 10.836 10.5 11.25 10.5Z" fill="rgba(0, 0, 0, 1)"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{($title=='Pengumuman')? 'active':''}}" href="{{ route('admin.pengumuman.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
           <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M9 1C4.5889 1 1 4.5889 1 9C1 13.4111 4.5889 17 9 17C13.4111 17 17 13.4111 17 9C17 4.5889 13.4111 1 9 1ZM9.75 12.75C9.75 13.1641 9.4141 13.5 9 13.5C8.5859 13.5 8.25 13.1641 8.25 12.75V9.5H7.75C7.3359 9.5 7 9.1641 7 8.75C7 8.3359 7.3359 8 7.75 8H8.5C9.1895 8 9.75 8.5605 9.75 9.25V12.75ZM9 6.75C8.448 6.75 8 6.301 8 5.75C8 5.199 8.448 4.75 9 4.75C9.552 4.75 10 5.199 10 5.75C10 6.301 9.552 6.75 9 6.75Z" fill="rgba(0, 0, 0, 1)"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Pengumuman</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{($title=='Ust/Ustz')? 'active':''}}" href="{{ route('admin.guru.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
           <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.554137 13.5756C1.34525 11.476 3.36866 9.97803 5.74997 9.97803C8.13128 9.97803 10.1547 11.476 10.9458 13.5756C11.3059 14.5316 10.7272 15.5154 9.84596 15.8103C8.82613 16.1509 7.42657 16.477 5.75097 16.477C4.0754 16.477 2.67527 16.1511 1.65458 15.8105C0.771586 15.5163 0.194851 14.5312 0.554137 13.5756Z" fill="rgba(0, 0, 0, 1)"></path> <path d="M12.5523 13.9774C13.9847 13.9162 15.1901 13.6251 16.096 13.3225C16.9772 13.0276 17.5559 12.0438 17.1958 11.0878C16.4047 8.98817 14.3813 7.49023 12 7.49023C10.5581 7.49023 9.24737 8.03945 8.26202 8.9389C10.147 9.65833 11.6398 11.1634 12.3495 13.0469C12.4675 13.3603 12.5329 13.6726 12.5523 13.9774Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path> <path d="M5.75 8.50049C6.99267 8.50049 8 7.49361 8 6.25049C8 5.00736 6.99267 4.00049 5.75 4.00049C4.50733 4.00049 3.5 5.00736 3.5 6.25049C3.5 7.49361 4.50733 8.50049 5.75 8.50049Z" fill="rgba(0, 0, 0, 1)"></path> <path d="M12 6.00049C13.2427 6.00049 14.25 4.99361 14.25 3.75049C14.25 2.50736 13.2427 1.50049 12 1.50049C10.7573 1.50049 9.75 2.50736 9.75 3.75049C9.75 4.99361 10.7573 6.00049 12 6.00049Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Ust/Ustz</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{($title=='Santri')? 'active':''}}" href="{{ route('admin.santri.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><circle cx="9" cy="2.5" r="2" fill="rgba(0, 0, 0, 1)" data-color="color-2"></circle><path d="M15.123,5.011c-4.033,.69-8.213,.69-12.246,0-.409-.071-.796,.204-.866,.613-.07,.408,.204,.796,.612,.866,1.28,.219,2.577,.364,3.877,.451v9.56c0,.414,.336,.75,.75,.75s.75-.336,.75-.75v-4.5h2v4.5c0,.414,.336,.75,.75,.75s.75-.336,.75-.75V6.94c1.3-.086,2.597-.231,3.877-.451,.408-.07,.683-.458,.612-.866-.069-.409-.457-.684-.866-.613Z" fill="rgba(0, 0, 0, 1)"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Santri</span>
          </a>
        </li>
        {{-- <li class="nav-item">
          <a class="nav-link {{($title=='dashboard')? 'active':''}}" href="{{ route('admin.dashboard') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M13.75 6.019C13.336 6.019 13 5.683 13 5.269V2.75C13 2.336 13.336 2 13.75 2C14.164 2 14.5 2.336 14.5 2.75V5.269C14.5 5.683 14.164 6.019 13.75 6.019Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M15.792 5.848L9.446 1.147C9.181 0.951 8.818 0.951 8.553 1.147L2.208 5.848C1.764 6.177 1.5 6.702 1.5 7.254V13.75C1.5 15.267 2.733 16.5 4.25 16.5H5.5V12.75C5.5 11.7835 6.2835 11 7.25 11C8.2165 11 9 11.7835 9 12.75V16.5H13.75C15.267 16.5 16.5 15.267 16.5 13.75V7.254C16.5 6.702 16.235 6.176 15.792 5.848ZM11.25 10.5H12.75C13.164 10.5 13.5 10.164 13.5 9.75C13.5 9.336 13.164 9 12.75 9H11.25C10.836 9 10.5 9.336 10.5 9.75C10.5 10.164 10.836 10.5 11.25 10.5Z" fill="rgba(0, 0, 0, 1)"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Pemasukan</span>
          </a>
        </li> --}}
        <li class="nav-item">
          <a class="nav-link {{($title=='Pembayaran')? 'active':''}}" href="{{ route('admin.pembayarans.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
           <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M2.25 6.49998C2.25 4.76698 3.499 3.28698 5.207 2.99498L11.769 1.87498C12.203 1.80098 12.635 2.01998 12.832 2.41398" stroke="rgba(0, 0, 0, 1)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M15.75 11.75V13.25C15.75 14.355 14.855 15.25 13.75 15.25H4.25C3.145 15.25 2.25 14.355 2.25 13.25V6.75C2.25 5.645 3.145 4.75 4.25 4.75H13.75C14.855 4.75 15.75 5.645 15.75 6.75V8.25" stroke="rgba(0, 0, 0, 1)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M15.75 11.75H13C12.034 11.75 11.25 10.966 11.25 10C11.25 9.033 12.034 8.25 13 8.25H15.75C16.302 8.25 16.75 8.698 16.75 9.25V10.75C16.75 11.302 16.302 11.75 15.75 11.75Z" stroke="rgba(0, 0, 0, 1)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" data-color="color-2" fill="none"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Pembayaran</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{($title=='Pengeluaran')? 'active':''}}" href="{{ route('admin.pengeluaran.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
          <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.8952 2.61429C12.0034 2.59589 12.1118 2.65071 12.1612 2.74939L11.8952 2.61429ZM11.8952 2.61429L5.33339 3.73425C5.33332 3.73426 5.33345 3.73424 5.33339 3.73425C3.98557 3.96477 3 5.13263 3 6.49998C3 6.91419 2.66421 7.24998 2.25 7.24998C1.83579 7.24998 1.5 6.91419 1.5 6.49998C1.5 4.40139 3.01253 2.60926 5.08061 2.2557L11.6428 1.13567C12.4025 1.00613 13.1582 1.38928 13.5028 2.07857C13.6881 2.44905 13.5379 2.89956 13.1674 3.0848C12.7969 3.27004 12.3464 3.11987 12.1612 2.74939" fill="rgba(0, 0, 0, 1)"></path> <path d="M16.5 11.5H14C13.172 11.5 12.5 10.828 12.5 10C12.5 9.172 13.172 8.5 14 8.5H16.5C17.052 8.5 17.5 8.948 17.5 9.5V10.5C17.5 11.052 17.052 11.5 16.5 11.5Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path> <path d="M16.5 13H14C12.3436 13 11 11.6564 11 10C11 8.34357 12.3436 7 14 7H16.5V6.75C16.5 5.233 15.267 4 13.75 4H4.25C2.733 4 1.5 5.233 1.5 6.75V13.25C1.5 14.767 2.733 16 4.25 16H13.75C15.267 16 16.5 14.767 16.5 13.25V13Z" fill="rgba(0, 0, 0, 1)"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Pengeluaran</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{($title=='Gaji')? 'active':''}}" href="{{ route('admin.gaji.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
           <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M16.25 3.25L15.71 6.25C14.627 3.61 12.031 1.75 8.99998 1.75C5.06328 1.75 1.85929 4.89165 1.75269 8.79895" stroke="rgba(0, 0, 0, 1)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M1.75 14.75L2.28999 11.75C3.37299 14.39 5.969 16.25 9 16.25C12.9367 16.25 16.1407 13.1083 16.2473 9.20093" stroke="rgba(0, 0, 0, 1)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M10.75 6.25H8.375C7.615 6.25 7 6.87 7 7.62C7 8.38 7.615 9 8.375 9H9.625C10.384 9 11 9.62 11 10.37C11 11.13 10.384 11.75 9.625 11.75H7.25M9 5.25V6.25M9 12.75V11.75" stroke="rgba(0, 0, 0, 1)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" data-color="color-2" fill="none"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Penggajian</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{($title=='Absensi')? 'active':''}}" href="{{ route('admin.absensi.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M14.013,14.963c-.08,0-.161-.013-.241-.04-.393-.133-.603-.559-.469-.951,.629-1.851,.947-3.86,.947-5.972,0-2.895-2.355-5.25-5.25-5.25-1.259,0-2.478,.455-3.432,1.28-.312,.271-.787,.237-1.058-.077s-.236-.787,.077-1.058c1.226-1.061,2.793-1.645,4.412-1.645,3.722,0,6.75,3.028,6.75,6.75,0,2.276-.346,4.447-1.027,6.454-.105,.312-.397,.509-.71,.509Z" fill="rgba(0, 0, 0, 1)"></path><path d="M1.906,12.453c-.134,0-.27-.036-.392-.111-.354-.217-.463-.679-.246-1.032,.935-1.519,.981-3.023,.981-3.31,0-1.004,.216-1.971,.643-2.872,.177-.374,.621-.536,.998-.358,.375,.177,.535,.624,.357,.999-.33,.7-.498,1.451-.498,2.231,0,.357-.058,2.232-1.204,4.096-.142,.23-.388,.357-.64,.357Z" fill="rgba(0, 0, 0, 1)"></path><path d="M9.918,16.698c-.129,0-.26-.033-.38-.104-.356-.21-.476-.67-.266-1.027,.982-1.669,1.606-3.526,1.854-5.518,.051-.412,.415-.703,.837-.652,.411,.051,.702,.425,.651,.836-.272,2.197-.962,4.247-2.049,6.094-.14,.237-.391,.37-.647,.37Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path><path d="M3.872,14.89c-.169,0-.338-.056-.479-.172-.318-.264-.363-.737-.1-1.056,1.298-1.569,1.956-3.474,1.956-5.662,0-2.068,1.683-3.75,3.75-3.75,1.878,0,3.477,1.402,3.719,3.262,.053,.411-.236,.787-.647,.84-.417,.052-.787-.237-.841-.647-.145-1.115-1.104-1.955-2.23-1.955-1.24,0-2.25,1.009-2.25,2.25,0,2.546-.773,4.773-2.3,6.618-.148,.179-.362,.272-.578,.272Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path><path d="M6.55,16.368c-.158,0-.317-.05-.453-.153-.329-.251-.394-.721-.143-1.051,1.523-2.004,2.296-4.414,2.296-7.164,0-.414,.336-.75,.75-.75s.75,.336,.75,.75c0,3.085-.876,5.801-2.603,8.072-.147,.194-.371,.296-.598,.296Z" fill="rgba(0, 0, 0, 1)"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Absensi</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{($title=='Laporan')? 'active':''}}" href="{{ route('admin.laporan.index') }}">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
           <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M15.487,5.427l-3.914-3.914c-.331-.331-.77-.513-1.237-.513H4.75c-1.517,0-2.75,1.233-2.75,2.75V14.25c0,1.517,1.233,2.75,2.75,2.75H13.25c1.517,0,2.75-1.233,2.75-2.75V6.664c0-.467-.182-.907-.513-1.237Zm-1.053,1.068l-.002,.005h-2.932c-.55,0-1-.45-1-1V2.579l.013-.005,3.921,3.921Z" fill="rgba(0, 0, 0, 1)"></path></svg>
            </div>
            <span class="nav-link-text ms-1">Laporan</span>
          </a>
        </li>
       
       
      </ul>
    </div>
    
  </aside>
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg " >
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{ $title }}</li>
          </ol>
          <h6 class="font-weight-bolder mb-0">{{ $title }}</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            
          </div>
          <ul class="navbar-nav  justify-content-end">
            <li class="nav-item d-flex align-items-center">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="route('logout')"
                               onclick="event.preventDefault();
                                           this.closest('form').submit();" class="nav-link text-body font-weight-bold px-0">
                    <i class="fa fa-user me-sm-1"></i>
                    <span class="d-sm-inline d-none">Logout</span>
                    </a>
                </form>

             
            </li>
          
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
    @yield('content')
    </div>
 {{-- <footer class="footer pt-3  ">
    <div class="container-fluid">
      <div class="row align-items-center justify-content-lg-between">
        <div class="col-lg-6 mb-lg-0 mb-4">
          <div class="copyright text-center text-sm text-muted text-lg-start">
            © <script>
              document.write(new Date().getFullYear())
            </script>,
            made with <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="12px" height="12px" viewBox="0 0 18 18"><path d="M8.529,15.222c.297,.155,.644,.155,.941,0,1.57-.819,6.529-3.787,6.529-8.613,.008-2.12-1.704-3.846-3.826-3.859-1.277,.016-2.464,.66-3.173,1.72-.71-1.06-1.897-1.704-3.173-1.72-2.123,.013-3.834,1.739-3.826,3.859,0,4.826,4.959,7.794,6.529,8.613Z" fill="none" stroke="rgba(0, 0, 0, 1)" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
          </div>
        </div>
       
      </div>
    </div>
  </footer> --}}
    </main>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  {{-- Bootstrap JS --}}
    

    @yield('scripts')
  <!--   Core JS Files   -->
  <script src="{{ asset('assets/js/core/popper.min.js')}}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js')}}"></script>
  <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js')}}"></script>
  <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js')}}"></script>
  <script src="{{ asset('assets/js/plugins/chartjs.min.js')}}"></script>

  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ asset('assets/js/soft-ui-dashboard.min.js?v=1.0.3')}}"></script>

 
</body>

</html>