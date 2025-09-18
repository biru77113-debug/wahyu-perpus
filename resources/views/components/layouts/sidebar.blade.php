<nav class="col-md-2 bg-dark sidebar">
    <div class="sidebar-sticky">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active text-white" href="{{ route('home') }}">
                    <span data-feather="home"></span>
                    Dasbor
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('member') }}">
                    <span data-feather="users"></span>
                    Kelola Anggota
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('buku') }}">
                    <span data-feather="book"></span>
                    Kelola Buku
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('pinjam') }}">
                    <span data-feather="file"></span>
                    Kelola Pinjam
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('kembali') }}">
                    <span data-feather="check-circle"></span>
                    Kelola pengembalian
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('kategori') }}">
                    <span data-feather="tag"></span>
                    Kelola Kategori
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('user') }}">
                    <span data-feather="user"></span>
                    Kelola Staf
                </a>
            </li>
        </ul>
    </div>
</nav>
