@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
/* Modern CSS Reset & Variables */
:root {
    --bg-main: #f8fafc;
    --surface: #ffffff;
    --text-primary: #0f172a;
    --text-secondary: #64748b;
    --border-soft: #e2e8f0;
    --indigo-600: #4f46e5;
    --indigo-50: #eef2ff;
    --emerald-500: #10b981;
    --rose-500: #f43f5e;
    --radius-lg: 16px;
    --radius-md: 12px;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
    --shadow-hover: 0 20px 25px -5px rgb(0 0 0 / 0.05), 0 8px 10px -6px rgb(0 0 0 / 0.05);
}

.dashboard-container {
    padding: 32px 40px;
    color: var(--text-primary);
    background-color: var(--bg-main);
    min-height: 100vh;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

/* Header */
.dash-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 32px;
}

.dash-title h1 {
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
    color: var(--text-primary);
}

.dash-title p {
    color: var(--text-secondary);
    font-size: 15px;
    margin: 0;
}

.dash-actions {
    display: flex;
    gap: 16px;
    align-items: center;
}

.search-modern {
    position: relative;
    display: flex;
    align-items: center;
}

.search-modern i {
    position: absolute;
    left: 14px;
    color: #94a3b8;
    font-size: 14px;
}

.search-modern input {
    padding: 10px 16px 10px 40px;
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-md);
    width: 280px;
    font-size: 14px;
    background: var(--surface);
    transition: all 0.2s;
    box-shadow: var(--shadow-sm);
}

.search-modern input:focus {
    outline: none;
    border-color: var(--indigo-600);
    box-shadow: 0 0 0 3px var(--indigo-50);
}

.search-shortcut {
    position: absolute;
    right: 12px;
    font-size: 11px;
    background: #f1f5f9;
    padding: 4px 6px;
    border-radius: 4px;
    color: #64748b;
    font-weight: 600;
    pointer-events: none;
}

.btn-primary-modern {
    background: var(--indigo-600);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: var(--radius-md);
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
    text-decoration: none;
}

.btn-primary-modern:hover {
    background: #4338ca;
    transform: translateY(-1px);
    box-shadow: 0 6px 8px -1px rgba(79, 70, 229, 0.3);
    color: white;
}

/* Stats */
.stats-wrapper {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-bottom: 32px;
}

.stat-box {
    background: var(--surface);
    padding: 24px;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-soft);
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}

.stat-box::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4));
    transform: skewX(-15deg) translateX(150px);
    transition: 0.5s;
}

.stat-box:hover::after {
    transform: skewX(-15deg) translateX(-150px);
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.icon-purple { background: #f5f3ff; color: #7c3aed; }
.icon-emerald { background: #ecfdf5; color: #059669; }
.icon-blue { background: #eff6ff; color: #2563eb; }
.icon-amber { background: #fffbeb; color: #d97706; }

.stat-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-secondary);
}

.stat-main {
    display: flex;
    align-items: baseline;
    gap: 12px;
}

.stat-value {
    font-size: 32px;
    font-weight: 800;
    color: var(--text-primary);
    letter-spacing: -0.03em;
}

.stat-badge {
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.badge-up { background: #d1fae5; color: #065f46; }
.badge-down { background: #ffe4e6; color: #e11d48; }

/* Analytics */
.charts-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin-bottom: 32px;
}

.chart-panel {
    background: var(--surface);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-soft);
    padding: 24px;
    box-shadow: var(--shadow-sm);
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.panel-title {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

.panel-action {
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    font-size: 18px;
    transition: color 0.2s;
}

.panel-action:hover { color: var(--text-primary); }

.chart-area {
    height: 300px;
    width: 100%;
}

/* Tryout Cards */
.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-heading h2 {
    font-size: 18px;
    font-weight: 800;
    margin: 0;
}

.tryout-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
}

.tryout-card {
    background: var(--surface);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-soft);
    padding: 20px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    gap: 16px;
    cursor: pointer;
}

.tryout-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-hover);
    border-color: #cbd5e1;
}

.tc-header {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.tc-image {
    width: 60px;
    height: 60px;
    border-radius: var(--radius-md);
    background: #f1f5f9;
    object-fit: cover;
    flex-shrink: 0;
}

.tc-icon-fallback {
    width: 60px;
    height: 60px;
    border-radius: var(--radius-md);
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #94a3b8;
    flex-shrink: 0;
}

.tc-info {
    flex: 1;
    min-width: 0;
}

.tc-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 4px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.tc-meta {
    font-size: 13px;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 12px;
}

.tc-meta-item {
    display: flex;
    align-items: center;
    gap: 4px;
}

.tc-actions {
    position: relative;
}

.tc-btn-more {
    background: none;
    border: none;
    color: #94a3b8;
    padding: 4px;
    cursor: pointer;
    border-radius: 6px;
}

.tc-btn-more:hover {
    background: #f1f5f9;
    color: var(--text-primary);
}

.tc-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid var(--border-soft);
    font-size: 12px;
}

.tc-status {
    padding: 4px 10px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 20px;
    font-weight: 600;
}

.tc-status.active {
    background: var(--indigo-50);
    color: var(--indigo-600);
}

.tc-time {
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Empty State */
.empty-modern {
    grid-column: 1 / -1;
    text-align: center;
    padding: 64px 20px;
    background: var(--surface);
    border: 1px dashed #cbd5e1;
    border-radius: var(--radius-lg);
}

.empty-modern i {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 16px;
}

.empty-modern h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.empty-modern p {
    color: var(--text-secondary);
    margin-bottom: 24px;
    font-size: 14px;
}

@media (max-width: 1200px) {
    .stats-wrapper { grid-template-columns: repeat(2, 1fr); }
    .charts-wrapper { grid-template-columns: 1fr; }
}

@media (max-width: 768px) {
    .dashboard-container { padding: 20px; }
    .dash-header { flex-direction: column; align-items: flex-start; gap: 20px; }
    .dash-actions { width: 100%; flex-direction: column; align-items: stretch; }
    .search-modern input { width: 100%; }
    .stats-wrapper { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="dashboard-container">
    
    <!-- 1. Header -->
    <div class="dash-header">
        <div class="dash-title">
            <h1>Overview</h1>
            <p>Welcome back, <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>. Here's your system summary.</p>
        </div>
        <div class="dash-actions">
            <div class="search-modern">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search tryouts...">
                <div class="search-shortcut">/</div>
            </div>
            <a href="{{ route('admin.tugas.create') }}" class="btn-primary-modern">
                <i class="fas fa-plus"></i> Create Tryout
            </a>
        </div>
    </div>

    <!-- 2. Statistics Grid -->
    <div class="stats-wrapper">
        <div class="stat-box">
            <div class="stat-header">
                <span class="stat-title">Total Tryouts</span>
                <div class="stat-icon icon-purple"><i class="fas fa-layer-group"></i></div>
            </div>
            <div class="stat-main">
                <div class="stat-value">{{ $stats['total_tryouts'] ?? 0 }}</div>
                <div class="stat-badge badge-up"><i class="fas fa-arrow-up"></i> 12%</div>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-header">
                <span class="stat-title">Active Students</span>
                <div class="stat-icon icon-emerald"><i class="fas fa-users"></i></div>
            </div>
            <div class="stat-main">
                <div class="stat-value">{{ $stats['active_students'] ?? 0 }}</div>
                <div class="stat-badge badge-up"><i class="fas fa-arrow-up"></i> 8%</div>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-header">
                <span class="stat-title">Total Questions</span>
                <div class="stat-icon icon-blue"><i class="fas fa-file-alt"></i></div>
            </div>
            <div class="stat-main">
                <div class="stat-value">{{ $stats['total_questions'] ?? 0 }}</div>
                <div class="stat-badge badge-up"><i class="fas fa-arrow-up"></i> 24</div>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-header">
                <span class="stat-title">Avg. Score</span>
                <div class="stat-icon icon-amber"><i class="fas fa-star"></i></div>
            </div>
            <div class="stat-main">
                <div class="stat-value">{{ $stats['avg_score'] ?? 0 }}%</div>
                <div class="stat-badge badge-down"><i class="fas fa-arrow-down"></i> 1%</div>
            </div>
        </div>
    </div>

    <!-- 3. Analytics Charts -->
    <div class="charts-wrapper">
        <div class="chart-panel">
            <div class="panel-header">
                <h3 class="panel-title">Platform Activity</h3>
                <button class="panel-action"><i class="fas fa-ellipsis-v"></i></button>
            </div>
            <div class="chart-area">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

        <div class="chart-panel">
            <div class="panel-header">
                <h3 class="panel-title">Users by Role</h3>
                <button class="panel-action"><i class="fas fa-ellipsis-v"></i></button>
            </div>
            <div class="chart-area">
                <canvas id="userDistChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 4. Content Grid (Tryouts) -->
    <div class="section-heading mt-4">
        <h2>Recent Assessments</h2>
        <span class="text-secondary fw-semibold" style="font-size: 14px;">{{ $tryouts->count() }} Results</span>
    </div>

    <div class="tryout-grid" id="tryoutGrid">
        @forelse ($tryouts as $tryout)
            <div class="tryout-card" data-title="{{ strtolower($tryout->judul) }}" onclick="window.location.href='{{ route('admin.tugas.edit', $tryout->id) }}'">
                <div class="tc-header">
                    @if($tryout->cover_image && \Storage::disk('public')->exists($tryout->cover_image))
                        <img src="{{ asset('storage/' . $tryout->cover_image) }}" alt="Cover" class="tc-image">
                    @else
                        <div class="tc-icon-fallback"><i class="fas fa-book"></i></div>
                    @endif
                    
                    <div class="tc-info">
                        <h3 class="tc-title">{{ $tryout->judul }}</h3>
                        <div class="tc-meta">
                            <span class="tc-meta-item" title="Questions"><i class="fas fa-list-ol"></i> {{ $tryout->sesi->sum('jumlah_soal') }}</span>
                            <span class="tc-meta-item" title="Duration"><i class="fas fa-stopwatch"></i> {{ $tryout->durasi ?? '-' }}m</span>
                        </div>
                    </div>

                    <div class="tc-actions dropdown" onclick="event.stopPropagation()">
                        <button class="tc-btn-more" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius: 12px; min-width: 150px;">
                            <li><a class="dropdown-item py-2 fw-medium text-secondary" href="{{ route('admin.tugas.edit', $tryout->id) }}"><i class="fas fa-pen me-2"></i> Edit</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('admin.tugas.destroy', $tryout->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item py-2 fw-medium text-danger"><i class="fas fa-trash-alt me-2"></i> Delete</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="tc-footer">
                    @php $isActive = true; /* You can replace this with actual status logic */ @endphp
                    <span class="tc-status {{ $isActive ? 'active' : '' }}">{{ $isActive ? 'Active' : 'Draft' }}</span>
                    <span class="tc-time"><i class="far fa-clock"></i> {{ $tryout->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        @empty
            <div class="empty-modern">
                <i class="fas fa-folder-open"></i>
                <h3>No Assessments Found</h3>
                <p>You haven't created any tryouts yet. Let's get started.</p>
                <a href="{{ route('admin.tugas.create') }}" class="btn-primary-modern" style="display: inline-flex; margin: 0 auto;">
                    <i class="fas fa-plus"></i> Create Your First Tryout
                </a>
            </div>
        @endforelse
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search Filter
        const searchInput = document.getElementById('searchInput');
        const cards = document.querySelectorAll('.tryout-card');

        if(searchInput) {
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase();
                cards.forEach(card => {
                    const title = card.getAttribute('data-title');
                    card.style.display = title.includes(term) ? 'flex' : 'none';
                });
            });

            // Focus shortcut
            document.addEventListener('keydown', function(e) {
                if (e.key === '/' && document.activeElement !== searchInput) {
                    e.preventDefault();
                    searchInput.focus();
                }
            });
        }

        // Charts
        Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
        Chart.defaults.color = '#64748b';

        // 1. Line Chart
        const ctxLine = document.getElementById('activityChart').getContext('2d');
        const gradient = ctxLine.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb'],
                datasets: [{
                    label: 'Activity',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#4f46e5',
                    backgroundColor: gradient,
                    borderWidth: 2,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { padding: 12, cornerRadius: 8 } },
                scales: {
                    x: { grid: { display: false, drawBorder: false } },
                    y: { border: { display: false }, grid: { color: '#f1f5f9' }, beginAtZero: true }
                }
            }
        });

        // 2. Doughnut Chart
        const ctxDoughnut = document.getElementById('userDistChart').getContext('2d');
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ['Students', 'Teachers', 'Admin'],
                datasets: [{
                    data: [{{ $stats['active_students'] ?? 120 }}, 15, 3],
                    backgroundColor: ['#4f46e5', '#10b981', '#f59e0b'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '80%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
                }
            }
        });
    });
</script>
@endpush