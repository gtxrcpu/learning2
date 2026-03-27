@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <div class="content-area">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <div class="fw-semibold mb-2">Periksa kembali input berikut:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="section-tabs mb-4">
            <a href="{{ route('admin.reports.index', ['tab' => 'learners']) }}"
                class="tab-pill {{ $tab === 'learners' ? 'active' : '' }}">Learners</a>
            <a href="{{ route('admin.reports.index', ['tab' => 'leaderboards']) }}"
                class="tab-pill {{ $tab === 'leaderboards' ? 'active' : '' }}">Leaderboards</a>
            <a href="{{ route('admin.reports.index', ['tab' => 'users']) }}"
                class="tab-pill {{ $tab === 'users' ? 'active' : '' }}">Users</a>
            <a href="{{ route('admin.reports.index', ['tab' => 'uploads']) }}"
                class="tab-pill {{ $tab === 'uploads' ? 'active' : '' }}">Upload Logs</a>
        </div>

        <div class="page-loader" id="pageLoader">
            <div class="loader-card">
                <div class="loader-spinner"></div>
                <div class="loader-text">Memuat data...</div>
            </div>
        </div>

        @if ($tab === 'leaderboards')
            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Leaderboard Performa</h5>
                        <p class="panel-subtitle">Rangkuman nilai terbaik berdasarkan skor rata-rata.</p>
                    </div>
                </div>
                <div class="card-grid">
                    @forelse ($leaderboards as $index => $entry)
                        <div class="info-card">
                            <div class="card-top">
                                <div class="card-icon purple">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <div class="card-meta">
                                    <div class="card-title">#{{ $index + 1 }} · {{ $entry->user->name ?? 'Tidak diketahui' }}</div>
                                    <div class="card-subtitle">Total percobaan {{ $entry->total_attempts }}</div>
                                </div>
                                <span class="pill-score">{{ number_format($entry->avg_score, 1) }}</span>
                            </div>
                            <div class="card-details">
                                <div class="detail-item">
                                    <span class="detail-label">Rata-rata</span>
                                    <span class="detail-value">{{ number_format($entry->avg_score, 1) }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Percobaan</span>
                                    <span class="detail-value">{{ $entry->total_attempts }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-card">
                            <div class="empty-icon"><i class="fas fa-trophy"></i></div>
                            <div class="empty-title">Belum ada data leaderboard</div>
                            <div class="empty-subtitle">Data performa akan muncul setelah siswa mengerjakan tryout.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        @elseif ($tab === 'users')
            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Filter Users</h5>
                        <p class="panel-subtitle">Cari user berdasarkan role, status, atau kata kunci.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.reports.index') }}" class="filter-form js-loading-form">
                    <input type="hidden" name="tab" value="users">
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label class="form-label">Cari</label>
                            <input type="text" name="user_search" class="form-control"
                                value="{{ request('user_search') }}" placeholder="Nama atau email">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="">Semua</option>
                                <option value="superadmin" {{ request('role') === 'superadmin' ? 'selected' : '' }}>
                                    Superadmin</option>
                                <option value="guru" {{ request('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                                <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Status</label>
                            <select name="user_status" class="form-select">
                                <option value="">Semua</option>
                                <option value="1" {{ request('user_status') === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ request('user_status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-2"></i>Terapkan</button>
                    </div>
                </form>
            </div>

            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">{{ $editUser ? 'Edit User' : 'Tambah User Baru' }}</h5>
                        <p class="panel-subtitle">Kelola akun admin, guru, dan siswa.</p>
                    </div>
                </div>
                <form method="POST"
                    action="{{ $editUser ? route('admin.reports.users.update', $editUser->id) : route('admin.reports.users.store') }}"
                    class="data-form js-loading-form">
                    @csrf
                    @if ($editUser)
                        @method('PUT')
                    @endif
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $editUser->name ?? '') }}" required>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $editUser->email ?? '') }}" required>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Password {{ $editUser ? '(opsional)' : '' }}</label>
                            <input type="password" name="password" class="form-control" {{ $editUser ? '' : 'required' }}>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="superadmin"
                                    {{ old('role', $editUser->role ?? '') === 'superadmin' ? 'selected' : '' }}>Superadmin
                                </option>
                                <option value="guru"
                                    {{ old('role', $editUser->role ?? '') === 'guru' ? 'selected' : '' }}>Guru</option>
                                <option value="siswa"
                                    {{ old('role', $editUser->role ?? '') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Institusi</label>
                            <select name="institusi_id" class="form-select">
                                <option value="">Tidak ada</option>
                                @foreach ($institusiList as $institusi)
                                    <option value="{{ $institusi->id }}"
                                        {{ old('institusi_id', $editUser->institusi_id ?? '') == $institusi->id ? 'selected' : '' }}>
                                        {{ $institusi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input type="checkbox" class="form-check-input" id="statusUser" name="status" value="1"
                                    {{ old('status', $editUser->status ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="statusUser">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ $editUser ? 'Simpan Perubahan' : 'Tambah User' }}
                        </button>
                        @if ($editUser)
                            <a href="{{ route('admin.reports.index', ['tab' => 'users']) }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Daftar Users</h5>
                        <p class="panel-subtitle">Menampilkan {{ $users->total() }} user terdaftar.</p>
                    </div>
                </div>
                <div class="card-grid">
                    @forelse ($users as $user)
                        <div class="info-card">
                            <div class="card-top">
                                <div class="card-icon blue">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="card-meta">
                                    <div class="card-title">{{ $user->name }}</div>
                                    <div class="card-subtitle">{{ $user->email }}</div>
                                </div>
                                <span class="pill {{ $user->status ? 'pill-success' : 'pill-muted' }}">
                                    {{ $user->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="card-details">
                                <div class="detail-item">
                                    <span class="detail-label">Role</span>
                                    <span class="detail-value text-capitalize">{{ $user->role }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Institusi</span>
                                    <span class="detail-value">{{ $user->institusi->nama ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.reports.index', ['tab' => 'users', 'edit_user_id' => $user->id]) }}"
                                    class="btn btn-sm btn-outline-primary js-loading-link">Edit</a>
                                <form method="POST" action="{{ route('admin.reports.users.destroy', $user->id) }}"
                                    onsubmit="return confirm('Hapus user ini?')" class="js-loading-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty-card">
                            <div class="empty-icon"><i class="fas fa-users"></i></div>
                            <div class="empty-title">Belum ada user</div>
                            <div class="empty-subtitle">Tambahkan user baru untuk mulai mengelola akses.</div>
                        </div>
                    @endforelse
                </div>
                @if ($users->hasPages())
                    <div class="mt-3">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        @elseif ($tab === 'uploads')
            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Filter Upload Logs</h5>
                        <p class="panel-subtitle">Filter aktivitas upload soal berdasarkan sesi atau tanggal.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.reports.index') }}" class="filter-form js-loading-form">
                    <input type="hidden" name="tab" value="uploads">
                    <div class="row g-3">
                        <div class="col-lg-3">
                            <label class="form-label">Sesi ID</label>
                            <input type="number" name="log_sesi_id" class="form-control" value="{{ request('log_sesi_id') }}"
                                placeholder="Contoh: 12">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" name="log_from_date" class="form-control" value="{{ request('log_from_date') }}">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" name="log_to_date" class="form-control" value="{{ request('log_to_date') }}">
                        </div>
                        <div class="col-lg-3 d-flex align-items-end">
                            <button class="btn btn-primary w-100" type="submit">
                                <i class="fas fa-filter me-2"></i>Terapkan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Riwayat Upload Soal</h5>
                        <p class="panel-subtitle">Menampilkan {{ $uploadLogs->count() }} aktivitas upload.</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Sesi</th>
                                <th>Jumlah</th>
                                <th>Backup</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($uploadLogs as $log)
                                <tr>
                                    <td>{{ $log['date'] ?? '-' }}</td>
                                    <td>{{ $log['sesi_id'] ?? '-' }}</td>
                                    <td>{{ $log['count'] ?? '-' }}</td>
                                    <td>{{ $log['path'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada aktivitas upload tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Filter Learners</h5>
                        <p class="panel-subtitle">Gunakan filter untuk mempersempit data laporan.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.reports.index') }}" class="filter-form js-loading-form">
                    <input type="hidden" name="tab" value="learners">
                    <div class="row g-3">
                        <div class="col-lg-3">
                            <label class="form-label">Tryout</label>
                            <select name="tugas_id" class="form-select">
                                <option value="">Semua</option>
                                @foreach ($tugasList as $tugas)
                                    <option value="{{ $tugas->id }}"
                                        {{ request('tugas_id') == $tugas->id ? 'selected' : '' }}>
                                        {{ $tugas->judul }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Siswa</label>
                            <select name="user_id" class="form-select">
                                <option value="">Semua</option>
                                @foreach ($userList as $user)
                                    <option value="{{ $user->id }}"
                                        {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua</option>
                                <option value="sedang_mengerjakan"
                                    {{ request('status') === 'sedang_mengerjakan' ? 'selected' : '' }}>Sedang Mengerjakan
                                </option>
                                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai
                                </option>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label">Mulai</label>
                            <input type="date" name="from_date" class="form-control"
                                value="{{ request('from_date') }}">
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label">Sampai</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-2"></i>Terapkan</button>
                    </div>
                </form>
            </div>

            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">{{ $editLearner ? 'Edit Laporan' : 'Tambah Laporan' }}</h5>
                        <p class="panel-subtitle">Catat hasil tryout siswa dengan lengkap.</p>
                    </div>
                </div>
                <form method="POST"
                    action="{{ $editLearner ? route('admin.reports.learners.update', $editLearner->id) : route('admin.reports.learners.store') }}"
                    class="js-loading-form">
                    @csrf
                    @if ($editLearner)
                        @method('PUT')
                    @endif
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label class="form-label">Siswa</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">Pilih siswa</option>
                                @foreach ($userList as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id', $editLearner->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Tryout</label>
                            <select name="tugas_id" class="form-select" required>
                                <option value="">Pilih tryout</option>
                                @foreach ($tugasList as $tugas)
                                    <option value="{{ $tugas->id }}"
                                        {{ old('tugas_id', $editLearner->tugas_id ?? '') == $tugas->id ? 'selected' : '' }}>
                                        {{ $tugas->judul }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="sedang_mengerjakan"
                                    {{ old('status', $editLearner->status ?? '') === 'sedang_mengerjakan' ? 'selected' : '' }}>
                                    Sedang Mengerjakan</option>
                                <option value="selesai"
                                    {{ old('status', $editLearner->status ?? '') === 'selesai' ? 'selected' : '' }}>
                                    Selesai</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Waktu Mulai</label>
                            <input type="datetime-local" name="waktu_mulai" class="form-control"
                                value="{{ old('waktu_mulai', optional($editLearner?->waktu_mulai)->format('Y-m-d\\TH:i')) }}">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Waktu Selesai</label>
                            <input type="datetime-local" name="waktu_selesai" class="form-control"
                                value="{{ old('waktu_selesai', optional($editLearner?->waktu_selesai)->format('Y-m-d\\TH:i')) }}">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Sisa Waktu (detik)</label>
                            <input type="number" name="sisa_waktu" class="form-control"
                                value="{{ old('sisa_waktu', $editLearner->sisa_waktu ?? '') }}" min="0">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Total Nilai</label>
                            <input type="number" name="total_nilai" class="form-control"
                                value="{{ old('total_nilai', $editLearner->total_nilai ?? '') }}" min="0" max="100"
                                step="0.1">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ $editLearner ? 'Simpan Perubahan' : 'Tambah Laporan' }}
                        </button>
                        @if ($editLearner)
                            <a href="{{ route('admin.reports.index', ['tab' => 'learners']) }}"
                                class="btn btn-outline-secondary">Batal</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Riwayat Laporan</h5>
                        <p class="panel-subtitle">Menampilkan {{ $learnerReports->total() }} data laporan.</p>
                    </div>
                </div>
                <div class="card-grid">
                    @forelse ($learnerReports as $report)
                        <div class="info-card">
                            <div class="card-top">
                                <div class="card-icon green">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <div class="card-meta">
                                    <div class="card-title">{{ $report->user->name ?? '-' }}</div>
                                    <div class="card-subtitle">{{ $report->tugas->judul ?? '-' }}</div>
                                </div>
                                <span class="pill {{ $report->status === 'selesai' ? 'pill-success' : 'pill-warning' }}">
                                    {{ $report->status === 'selesai' ? 'Selesai' : 'Sedang Mengerjakan' }}
                                </span>
                            </div>
                            <div class="card-details">
                                <div class="detail-item">
                                    <span class="detail-label">Nilai</span>
                                    <span class="detail-value">{{ $report->total_nilai ?? '-' }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Mulai</span>
                                    <span class="detail-value">{{ $report->waktu_mulai?->format('d M Y H:i') ?? '-' }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Selesai</span>
                                    <span class="detail-value">{{ $report->waktu_selesai?->format('d M Y H:i') ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.reports.index', ['tab' => 'learners', 'edit_learner_id' => $report->id]) }}"
                                    class="btn btn-sm btn-outline-primary js-loading-link">Edit</a>
                                <form method="POST"
                                    action="{{ route('admin.reports.learners.destroy', $report->id) }}"
                                    onsubmit="return confirm('Hapus data laporan ini?')" class="js-loading-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty-card">
                            <div class="empty-icon"><i class="fas fa-chart-line"></i></div>
                            <div class="empty-title">Belum ada data laporan</div>
                            <div class="empty-subtitle">Data akan tampil setelah siswa menyelesaikan tryout.</div>
                        </div>
                    @endforelse
                </div>
                @if ($learnerReports->hasPages())
                    <div class="mt-3">
                        {{ $learnerReports->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .content-area {
            padding: 32px;
        }

        .section-tabs {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .tab-pill {
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .tab-pill.active,
        .tab-pill:hover {
            background: #5b21b6;
            color: white;
            border-color: #5b21b6;
        }

        .content-panel {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }

        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .panel-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .panel-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin: 4px 0 0;
        }

        .filter-form .form-label {
            font-weight: 600;
            font-size: 13px;
        }

        .data-form .form-label {
            font-weight: 600;
            font-size: 13px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .info-card,
        .empty-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.12);
            border-color: #c7d2fe;
        }

        .card-top {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #111827;
        }

        .card-icon.purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .card-icon.blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .card-icon.green {
            background: #dcfce7;
            color: #16a34a;
        }

        .card-meta {
            flex: 1;
            min-width: 0;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .card-subtitle {
            font-size: 13px;
            color: #6b7280;
        }

        .pill,
        .pill-score {
            font-size: 12px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 999px;
            align-self: flex-start;
            background: #f3f4f6;
            color: #111827;
        }

        .pill-success {
            background: #dcfce7;
            color: #15803d;
        }

        .pill-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .pill-muted {
            background: #e5e7eb;
            color: #6b7280;
        }

        .pill-score {
            background: #eef2ff;
            color: #4338ca;
        }

        .card-details {
            display: grid;
            gap: 8px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .detail-label {
            color: #6b7280;
        }

        .detail-value {
            color: #111827;
            font-weight: 600;
            text-align: right;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty-card {
            align-items: center;
            text-align: center;
            border-style: dashed;
            border-color: #d1d5db;
            background: #f9fafb;
        }

        .empty-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #4338ca;
        }

        .empty-title {
            font-weight: 700;
            color: #111827;
        }

        .empty-subtitle {
            font-size: 13px;
            color: #6b7280;
        }

        .page-loader {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.32);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .page-loader.active {
            display: flex;
        }

        .loader-card {
            background: #ffffff;
            padding: 20px 28px;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.2);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            color: #111827;
        }

        .loader-spinner {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 3px solid #e5e7eb;
            border-top-color: #5b21b6;
            animation: spin 0.9s linear infinite;
        }

        .loader-text {
            font-size: 14px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 1200px) {
            .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        const pageLoader = document.getElementById('pageLoader');
        document.querySelectorAll('.js-loading-form').forEach(form => {
            form.addEventListener('submit', () => {
                if (pageLoader) {
                    pageLoader.classList.add('active');
                }
            });
        });
        document.querySelectorAll('.js-loading-link').forEach(link => {
            link.addEventListener('click', () => {
                if (pageLoader) {
                    pageLoader.classList.add('active');
                }
            });
        });
    </script>
@endpush
