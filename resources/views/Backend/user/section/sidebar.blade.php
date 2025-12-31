<ul class="generic-list-item off-canvas-menu-list off--canvas-menu-list pt-35px">
    <li class="{{ setSidebar(['user.dashboard']) }}">
        <a href="{{ route('user.dashboard') }}">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px">
                <path fill="none" d="M0 0h24v24H0z" />
                <path d="M3 13h8V3H3v10zm10 8h8v-6h-8v6zm0-8h8V3h-8v10zM3 21h8v-6H3v6z" />
            </svg> Dashboard
        </a>
    </li>

    <li class="">
        <a href="">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px">
                <path fill="none" d="M0 0h24v24H0z" />
                <path
                    d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
            </svg> Profile
        </a>
    </li>

    <li class="">
        <a href="">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px">
                <path fill="none" d="M0 0h24v24H0z" />
                <path d="M20 6H4v12h16V6zm-2 10H6V8h12v8z" />
            </svg> My Courses
        </a>
    </li>

    <li class="{{ setSidebar(['user.wishlist.index']) }}">
        <a href="{{ route('user.wishlist.index') }}">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px">
                <path fill="none" d="M0 0h24v24H0z" />
                <path
                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
            </svg> Wishlist
        </a>
    </li>

    <li class="">
        <a href="">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px">
                <path fill="none" d="M0 0h24v24H0z" />
                <path d="M21 6h-2v12h2V6zm-4 0H7v12h10V6zm-2-4H9v2h6V2z" />
            </svg> Messages
        </a>
    </li>

    <li class="">
        <a href="">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px">
                <path fill="none" d="M0 0h24v24H0z" />
                <path
                    d="M7 18c0 1.1.9 2 2 2h6v-2H9v-2H7v2zm10-10v8H7V8h10zm0-2H7c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2z" />
            </svg> Purchase History
        </a>
    </li>

    <li class="">
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px">
                <path fill="none" d="M0 0h24v24H0z" />
                <path
                    d="M16 13v-2H7V8l-5 4 5 4v-3h9zm3-10H5c-1.1 0-2 .9-2 2v4h2V5h14v14H5v-4H3v4c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z" />
            </svg> LogOut
        </a>
    </li>
</ul>
