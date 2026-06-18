@extends('layouts.app')

@section('content')
<div class="container">
    
    <!-- Welcome Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="fw-bold mb-3">Xush kelibsiz, <span class="text-primary">{{ $user->name }}</span>! 🚀</h1>
            <p class="text-muted fs-5">Sizning shaxsiy AI karyera navigatoringiz ishlashga tayyor.</p>
        </div>
    </div>

    <!-- Actions Row -->
    <div class="row mb-5 justify-content-center">
        <div class="col-md-4 mb-3">
            <form action="{{ route('dashboard.future') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2">
                    <i class="bi bi-stars fs-2"></i>
                    <span class="fw-bold fs-5">5 yildan keyingi men</span>
                </button>
            </form>
        </div>
        <div class="col-md-4 mb-3">
            <button class="btn btn-outline-success w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2" style="background: rgba(16, 185, 129, 0.1); border-color: var(--success); color: var(--success);">
                <i class="bi bi-map fs-2"></i>
                <span class="fw-bold fs-5">Generate Roadmap</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success bg-transparent border-success text-success text-center">
        {{ session('success') }}
    </div>
    @endif

    <div class="row g-4">
        
        <!-- AI Career Match -->
        <div class="col-lg-8">
            <h3 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-cpu text-primary me-2"></i> AI Career Match</h3>
            <div class="row g-3">
                @foreach($matches as $index => $match)
                <div class="col-md-6">
                    <div class="glass-card p-4 h-100 position-relative overflow-hidden">
                        @if($index === 0)
                        <div class="position-absolute top-0 end-0 bg-primary text-white px-3 py-1 rounded-bottom-start small fw-bold">
                            Top Match
                        </div>
                        @endif
                        <h4 class="fw-bold text-white mb-1">{{ $match->career_title }}</h4>
                        <div class="d-flex align-items-center mb-3">
                            <h2 class="text-success mb-0 me-2">{{ $match->match_percentage }}%</h2>
                            <span class="text-muted small">moslik</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: {{ $match->match_percentage }}%"></div>
                        </div>
                        <p class="text-muted small mb-0">{{ $match->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- AI Daily Mentor -->
        <div class="col-lg-4">
            <h3 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-calendar-check text-warning me-2"></i> AI Daily Mentor</h3>
            <div class="glass-card p-4">
                <div class="mb-4">
                    <h5 class="text-white mb-3">Bugungi vazifalar</h5>
                    <ul class="list-unstyled mb-0">
                        @foreach($dailyTasks as $task)
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi {{ $task->is_completed ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }} mt-1 me-3 fs-5"></i>
                            <div>
                                <h6 class="mb-1 text-white {{ $task->is_completed ? 'text-decoration-line-through text-muted' : '' }}">{{ $task->task_title }}</h6>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="p-3 rounded" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2);">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>
                        <span class="fw-bold text-warning">Kunlik Motivatsiya</span>
                    </div>
                    <p class="text-muted small mb-0">"Kichik qadamlar buyuk natijalarga olib keladi. Bugun kechagidan 1% yaxshiroq bo'ling!"</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Analytics Charts Placeholder -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-graph-up-arrow text-info me-2"></i> Rivojlanish Dinamikasi</h3>
            <div class="glass-card p-4">
                <canvas id="progressChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('progressChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Yanvar', 'Fevral', 'Mart', 'Aprel', 'May', 'Iyun'],
            datasets: [{
                label: 'O\'rganish Progressi',
                data: [10, 25, 45, 60, 80, 95],
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' }
                },
                x: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)' }
                }
            }
        }
    });
</script>
@endpush
