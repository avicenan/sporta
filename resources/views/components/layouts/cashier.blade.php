<x-layouts.index>
    <x-slot:title>Cashier - {{ $title ? $title : 'lost' }}</x-slot:title>

    <style>
        /* .nav-link {
            color: var(--bs-light);
        }

        .nav-link:hover {
            background-color: var(--bs-primary);
        }

        .nav-link:hover .icon {
            color: var(--bs-light);
        }

        .nav-link:hover .description {
            color: var(--bs-light);
        } */
    </style>

    {{-- sidebar --}}
    {{-- <div class="sidebar position-fixed top-0 right-100 vh-100 bg-primary rounded-end-3 shadow p-3" style="width: 200px">
        <a href="" class="nav-brand d-flex gap-2">
            <div class="icon">
                <span class="material-symbols-rounded">
                    dashboard
                </span>
            </div>
            <h5 class="description fw-bold">Dashboard</h5>
        </a>
        <nav class="nav flex-column">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a href="" class="nav-link d-flex gap-2">
                        <div class="icon">
                            <span class="material-symbols-rounded">
                                dashboard
                            </span>
                        </div>
                        <div class="description">Dashboard</div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link d-flex gap-2">
                        <div class="icon">
                            <span class="material-symbols-rounded">
                                dashboard
                            </span>
                        </div>
                        <div class="description">Dashboard</div>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link d-flex gap-2">
                        <div class="icon">
                            <span class="material-symbols-rounded">
                                dashboard
                            </span>
                        </div>
                        <div class="description">Dashboard</div>
                    </a>
                </li>
            </ul>
        </nav>
    </div> --}}

    <nav class="navbar navbar-expand-lg bg-body-tertiary" style="width: 200px">
        <div class="container-fluid flex-column">
            <a class="navbar-brand" href="#">Navbar</a>
            <div class="" id="navbarNav">
                <ul class="navbar-nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="">
        <a href="">tombol</a>
    </div>

</x-layouts.index>
