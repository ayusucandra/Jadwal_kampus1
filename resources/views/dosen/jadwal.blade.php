@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%) !important;
        font-family: 'Arial', sans-serif;
        min-height: 100vh;
    }

    .main-container {
        display: flex;
        max-width: 1100px;
        margin: 0 auto;
        min-height: 100vh;
        gap: 16px;
        padding: 16px;
    }

    .sidebar-left {
        width: 220px;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 12px;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        border-radius: 14px;
        height: fit-content;
        max-height: calc(100vh - 32px);
        overflow-y: auto;
        position: sticky;
        top: 16px;
    }

    .sidebar-title {
        font-size: 1.25rem;
        font-weight: bold;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid rgba(255,255,255,0.3);
        letter-spacing: .2px;
    }

    .nav-link {
        display: block;
        padding: 10px 12px;
        color: rgba(255,255,255,0.95);
        text-decoration: none;
        border-radius: 12px;
        margin-bottom: 8px;
        transition: all 0.2s ease;
        font-size: 0.95rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .nav-link:hover {
        background: rgba(255,255,255,0.18);
        transform: translateX(3px);
    }

    .logout-nav {
        background: rgba(255,107,107,0.85);
        color: white;
        font-weight: 700;
    }

    .logout-nav:hover {
        background: rgba(255,82,82,0.95);
    }

    .main-content {
        flex: 1;
        overflow-y: auto;
    }

    .header-section {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 18px 18px;
        margin-bottom: 16px;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .welcome-title {
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 6px;
        letter-spacing: .2px;
    }

    .welcome-subtitle {
        font-size: 1rem;
        opacity: 0.95;
        margin: 0;
    }

    .form-section {
        background: white;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .form-title {
        color: #222;
        margin-bottom: 14px;
        font-size: 1.1rem;
        font-weight: 800;
        border-bottom: 2px solid #4facfe;
        padding-bottom: 8px;
    }

    .form-group {
        margin-bottom: 12px;
    }

    .form-label {
        font-weight: 700;
        color: #222;
        margin-bottom: 6px;
        font-size: 0.95rem;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #e3e3e3;
        padding: 10px 12px;
        font-size: 0.95rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.2rem rgba(79,172,254,0.20);
    }

    .btn-simpan {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border-radius: 14px;
        padding: 12px 16px;
        font-size: 1rem;
        font-weight: 800;
        transition: all 0.2s ease;
        width: 100%;
        border: none;
    }

    .btn-simpan:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(79,172,254,0.25);
        color: white;
    }

    /* Responsive: sidebar jadi atas kalau layar kecil */
    @media (max-width: 768px) {
        .main-container {
            flex-direction: column;
        }
        .sidebar-left {
            width: 100%;
            position: relative;
            top: 0;
            max-height: none;
        }
    }
</style>

<div class="main-container">
    <!-- Sidebar Kiri Navigasi -->
    <div class="sidebar-left">
        <h4 class="sidebar-title">Navigasi</h4>
        <a href="{{ route('admin.jadwal') }}" class="nav-link">📅 Kelola Jadwal</a>
        <a href="#" class="nav-link">📚 Kelola Mata Kuliah</a>
        <a href="#" class="nav-link">👨‍🏫 Kelola Dosen</a>
        <a href="#" class="nav-link">🏫 Kelola Ruangan</a>
        <a href="{{ route('logout') }}" class="nav-link logout-nav">🚪 Logout</a>
    </div>

    <!-- Main Content Kanan -->
    <div class="main-content">
        <!-- Welcome Header -->
        <div class="header-section">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h1 class="welcome-title">Tambah Jadwal Baru</h1>
                    <p class="welcome-subtitle">Isi form di bawah untuk menambah jadwal kuliah baru.</p>
                </div>
            </div>
        </div>

        <!-- Form Tambah Jadwal -->
        <div class="form-section">
            <h3 class="form-title">Form Tambah Jadwal</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.store-jadwal') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="mata_kuliah_id" class="form-label">Mata Kuliah</label>
                        <select name="mata_kuliah_id" id="mata_kuliah_id" class="form-control" required>
                            <option value="">Pilih Mata Kuliah</option>
                            @foreach ($mataKuliah as $mk)
                                <option value="{{ $mk->id }}">{{ $mk->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="dosen_id" class="form-label">Dosen</label>
                        <select name="dosen_id" id="dosen_id" class="form-control" required>
                            <option value="">Pilih Dosen</option>
                            @foreach ($dosen as $d)
                                <option value="{{ $d->id }}">{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="kelas_id" class="form-label">Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="form-control" required>
                            <option value="">Pilih Kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->kode }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="hari" class="form-label">Hari</label>
                        <select name="hari" id="hari" class="form-control" required>
                            <option value="">Pilih Hari</option>
                            @foreach ($hari as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="jam_mulai" class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="jam_selesai" class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 form-group">
                        <label for="ruangan_id" class="form-label">Ruangan</label>
                        <select name="ruangan_id" id="ruangan_id" class="form-control" required>
                            <option value="">Pilih Ruangan</option>
                            @foreach ($ruangan as $r)
                                <option value="{{ $r->id }}">{{ $r->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-simpan">Simpan Jadwal</button>
            </form>
        </div>
    </div>
</div>
@endsection