<nav class="navbar">
    <div class="navbar-brand ">
        @auth
            @if (Auth::user()->role_id==1)
                <a href="{{route('adminHome')}}"><img src="{{ asset('assets/images/icfaitech.jpg') }}" alt="Logo"></a>
            @elseif (Auth::user()->role_id==2)
                <a href="{{route('userHome')}}"><img src="{{ asset('assets/images/icfaitech.jpg') }}" alt="Logo"></a>
            @endif
        @else
            <a href="{{url('/')}}"><img src="{{ asset('assets/images/icfaitech.jpg') }}" alt="Logo"></a>
        @endauth

    </div>
    <ul class="navbar-menu navbar-right">
        @auth
            @if (Auth::user()->role_id==1)
                <li class="navbar-item"><a href="{{route('adminHome')}}">Dashboard</a></li>
            @elseif (Auth::user()->role_id==2)
                <li class="navbar-item"><a href="{{route('userHome')}}">Dashboard</a></li>
            @endif
            <li class="navbar-item"><a href="{{route('logout')}}">Logout</a></li>
        @else
            <li class="navbar-item"><a href="{{route('login')}}">Login</a></li>
            <li class="navbar-item"><a href="{{route('register')}}">Signup</a></li>
        @endauth
    </ul>
</nav>


