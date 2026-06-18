@extends('layouts.app')

@section('content')
<div class="container-fluid px-5">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="fw-bold text-white"><i class="bi bi-shield-lock text-danger me-2"></i>Admin Dashboard</h2>
            <button class="btn btn-danger"><i class="bi bi-file-earmark-pdf me-2"></i>Eksport PDF</button>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-people text-primary fs-1 mb-2"></i>
                <h3 class="fw-bold text-white mb-0">{{ number_format($stats['total_users']) }}</h3>
                <span class="text-muted small">Jami Foydalanuvchilar</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-map text-success fs-1 mb-2"></i>
                <h3 class="fw-bold text-white mb-0">{{ number_format($stats['active_roadmaps']) }}</h3>
                <span class="text-muted small">Faol Roadmaplar</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-star-fill text-warning fs-1 mb-2"></i>
                <h3 class="fw-bold text-white mb-0">{{ number_format($stats['premium_subscribers']) }}</h3>
                <span class="text-muted small">Premium Obunachilar</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-cpu-fill text-info fs-1 mb-2"></i>
                <h3 class="fw-bold text-white mb-0">{{ number_format($stats['ai_requests_today']) }}</h3>
                <span class="text-muted small">Bugungi AI So'rovlar</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="glass-card p-4 h-100">
                <h4 class="text-white mb-4">So'nggi Ro'yxatdan O'tganlar</h4>
                <div class="table-responsive">
                    <table class="table table-dark table-hover table-borderless">
                        <thead class="text-muted border-bottom border-secondary">
                            <tr>
                                <th>Ism</th>
                                <th>Email</th>
                                <th>Tarif</th>
                                <th>Sana</th>
                                <th>Harakatlar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                            <tr>
                                <td class="text-white align-middle">{{ $user->name }}</td>
                                <td class="text-muted align-middle">{{ $user->email }}</td>
                                <td class="align-middle">
                                    <span class="badge {{ $user->role == 'Premium' ? 'bg-warning text-dark' : 'bg-secondary' }}">{{ $user->role }}</span>
                                </td>
                                <td class="text-muted align-middle">{{ $user->date }}</td>
                                <td class="align-middle">
                                    <button class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h4 class="text-white mb-4">Tizim holati (Server & AI)</h4>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Gemini API Status</span>
                        <span class="text-success fw-bold">Active</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Database Load</span>
                        <span class="text-warning fw-bold">45%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
