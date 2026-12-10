@php
    $page = request()->segment(1);
    $master = ['jurusan', 'kelas', 'matkul', 'dosen', 'mahasiswa'];
    $relasi = ['kelasdosen', 'jurusanmatkul'];
@endphp
<aside class="main-sidebar">
    <section class="sidebar">
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{ asset('assets/dist/img/user1.png') }}" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p>{{ $user->username }}</p>
                <small>{{ $user->email }}</small>
            </div>
        </div>

        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MAIN MENU</li>
            <li class="{{ $page === 'dashboard' ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
            </li>

            @if ($user->isAdmin())
                <li class="treeview {{ in_array($page, $master, true) ? 'active menu-open' : '' }}">
                    <a href="#"><i class="fa fa-folder"></i> <span>Data Master</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="{{ $page === 'jurusan' ? 'active' : '' }}">
                            <a href="{{ route('jurusan.index') }}"><i class="fa fa-circle-o"></i> Master Program Keahlian</a>
                        </li>
                        <li class="{{ $page === 'kelas' ? 'active' : '' }}">
                            <a href="{{ route('kelas.index') }}"><i class="fa fa-circle-o"></i> Master Kelas</a>
                        </li>
                        <li class="{{ $page === 'matkul' ? 'active' : '' }}">
                            <a href="{{ route('matkul.index') }}"><i class="fa fa-circle-o"></i> Master Mata Pelajaran</a>
                        </li>
                        <li class="{{ $page === 'dosen' ? 'active' : '' }}">
                            <a href="{{ route('dosen.index') }}"><i class="fa fa-circle-o"></i> Master Guru</a>
                        </li>
                        <li class="{{ $page === 'mahasiswa' ? 'active' : '' }}">
                            <a href="{{ route('mahasiswa.index') }}"><i class="fa fa-circle-o"></i> Master Siswa</a>
                        </li>
                    </ul>
                </li>
                <li class="treeview {{ in_array($page, $relasi, true) ? 'active menu-open' : '' }}">
                    <a href="#"><i class="fa fa-link"></i> <span>Relasi</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="{{ $page === 'kelasdosen' ? 'active' : '' }}">
                            <a href="{{ route('kelasdosen.index') }}"><i class="fa fa-circle-o"></i> Kelas - Guru</a>
                        </li>
                        <li class="{{ $page === 'jurusanmatkul' ? 'active' : '' }}">
                            <a href="{{ route('jurusanmatkul.index') }}"><i class="fa fa-circle-o"></i> Jurusan - Mata Pelajaran</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if ($user->isAdmin() || $user->isDosen())
                <li class="{{ $page === 'soal' ? 'active' : '' }}">
                    <a href="{{ route('soal.index') }}" rel="noopener noreferrer">
                        <i class="fa fa-file-text-o"></i> <span>Soal Pilgan</span>
                    </a>
                </li>
                <li class="{{ $page === 'soalessay' ? 'active' : '' }}">
                    <a href="{{ route('soalessay.index') }}" rel="noopener noreferrer">
                        <i class="fa fa-file-text-o"></i> <span>Soal Essay</span>
                    </a>
                </li>
            @endif

            @if ($user->isDosen())
                <li class="{{ $page === 'ujian' ? 'active' : '' }}">
                    <a href="{{ route('ujian.master') }}" rel="noopener noreferrer">
                        <i class="fa fa-chrome"></i> <span>Ujian</span>
                    </a>
                </li>
                <li class="{{ $page === 'ujianessay' ? 'active' : '' }} d-none">
                    <a href="{{ route('ujianessay.master') }}" rel="noopener noreferrer">
                        <i class="fa fa-th"></i> <span>Ujian Essay</span>
                    </a>
                </li>
            @endif

            @if ($user->isMahasiswa())
                <li class="{{ $page === 'ujian' ? 'active' : '' }}">
                    <a href="{{ route('ujian.list') }}" rel="noopener noreferrer">
                        <i class="fa fa-chrome"></i> <span>Ujian</span>
                    </a>
                </li>
                <li class="{{ $page === 'ujianessay' ? 'active' : '' }} d-none">
                    <a href="{{ route('ujianessay.list') }}" rel="noopener noreferrer">
                        <i class="fa fa-th"></i> <span>Ujian Essay</span>
                    </a>
                </li>
            @endif

            @if ($user->isDosen() || $user->isAdmin())
                <li class="header">REPORTS</li>
                <li class="{{ $page === 'hasilujian' ? 'active' : '' }}">
                    <a href="{{ route('hasilujian.index') }}" rel="noopener noreferrer">
                        <i class="fa fa-file"></i> <span>Hasil Ujian</span>
                    </a>
                </li>
            @endif

            @if ($user->isAdmin())
                <li class="header">ADMINISTRATOR</li>
                <li class="{{ $page === 'users' ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}" rel="noopener noreferrer">
                        <i class="fa fa-users"></i> <span>User Management</span>
                    </a>
                </li>
                <li class="{{ $page === 'settings' ? 'active' : '' }}">
                    <a href="{{ route('settings.index') }}" rel="noopener noreferrer">
                        <i class="fa fa-cog"></i> <span>Settings</span>
                    </a>
                </li>
            @endif

            @if ($user->isSpp())
                <li class="{{ $page === 'users' ? 'active' : '' }}">
                    <a href="{{ route('users.listsiswa') }}">
                        <i class="fa fa-users"></i> Master Siswa
                    </a>
                </li>
            @endif
        </ul>
    </section>
</aside>
