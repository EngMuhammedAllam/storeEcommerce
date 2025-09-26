 <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
     <div class="container">
         <a class="navbar-brand" href="#">
             <img class='float-left' src="{{ asset('front/assets/images/header-logo.png') }}" alt=""></a>
         </a>
         <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
             aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
             <span class="navbar-toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse" id="navbarNavDropdown">
             <ul class="navbar-nav">
                 <li class="nav-item active">
                     <a class="nav-link" href="{{ route('home') }}">Home <span class="sr-only">(current)</span></a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="{{ route('products.Show') }}">Products</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="#">About Us</a>
                 </li>
             </ul>
         </div>
         <div class="float-right" id="navbarNavDropdown">
             <ul class="navbar-nav">
                 <li class="nav-item active">
                     <!-- {{ route('product.showcart') }} -->
                     @if (auth()->user())
                         <a href="{{ route('Show.Cart') }}" class="btn btn-primary">
                             <i class="fa fa-cart-plus"></i>
                             ( {{ $number }} )
                         </a>
                     @else
                         <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fa fa-cart-plus"></i>
                            ( 0)
                         </a>
                     @endif
                 </li>

                 <li class='nav-item ml-2'>
                     <a href="{{ route('wishlist.index') }}" class="btn btn-outline-primary ml-2">
                         <i class="fa fa-heart"></i>
                     </a>
                 </li>
                 <li class='nav-item ml-2'>
                    <a href="{{ route('show.order') }}" class="btn btn-outline-primary ml-2">
                        <i class="fa fa-first-order"></i>
                    </a>
                 </li>


                 @if (auth()->user())
                     <div class="dropdown ml-2">
                         <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownMenuButton"
                             data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             <i class="fa fa-user"></i>
                             <!-- {{ auth()->user()->name }} -->
                         </button>
                         <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                             <form action="{{ route('logout') }}" method="post" id="logout-form">
                                 @csrf
                             </form>
                             <a href="{{ route('profile') }}" class="btn ml-2">
                                 <i class="fa fa-user"></i>
                                 Profile
                             </a>
                             <a class="dropdown-item logout pb-0 hover" href="#"
                                 onclick="document.getElementById('logout-form').submit()">
                                 <i class="fa fa-sign-out"></i>

                                 Logout
                             </a>
                         </div>
                     </div>
                 @else
                     <a href="{{ route('login') }}" class="btn btn-outline-primary ml-2">
                         <i class="fa fa-sign-in"></i>
                         Login
                     </a>
                 @endif

             </ul>
         </div>
     </div>
 </nav>


 </div>
 {{-- --}}
 {{-- --}}
 {{-- @endpush --}}
