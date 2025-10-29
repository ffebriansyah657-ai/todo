<body>
    {{-- agar navbar hanya dapat diakses setelah login--}}
    @if (Auth::check())
        <nav class="navbar navbar-expand-lg bg-light">
            <div class="container-fluid">
            <a class="navbar-brand" href="#">Todo app</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="navbarNavaAltMarkup" aria-controls="navbarNavaAltMarkup" aria-expanded="false" aria-label="toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                <a class="nav-link" href="">Data</a>
                <a class="nav-link" href="/create">Create</a>
                <a class="nav-link" href="/logout">Logout</a>
                </div>
            </div>
            </div>
        </nav>
    @endif
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxS/Z9fNfEXiDAYTujMaeBasjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
