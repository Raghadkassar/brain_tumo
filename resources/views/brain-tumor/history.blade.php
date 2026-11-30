@extends('layouts.app')

@section('title', 'Scan History - Virtual Doctor')

@section('header-class', 'small-header')

@section('hero')
<div class="hero-content">
    <h1>Scan <span class="primary-text">History</span></h1>
    <p>View all your brain scan diagnoses</p>
</div>
@endsection

@section('content')
<style>
    /* إضافة صورة خلفية للصفحة */
    body {
        background-image: url('{{ asset("images/photo_2025-10-23_17-05-22.jpg") }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        position: relative;
    }

    /* طبقة شفافة فوق الصورة */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(30, 60, 114, 0.85), rgba(42, 82, 152, 0.85), rgba(126, 34, 206, 0.85));
        z-index: -1;
    }

    .history-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        position: relative;
        z-index: 1;
    }

    .scan-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .scan-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .scan-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        background: rgba(255, 255, 255, 1);
    }

    .scan-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: #1976d2;
    }

    .scan-content {
        padding: 20px;
    }

    .scan-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 15px;
    }

    .scan-title {
        color: #0d47a1;
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .scan-date {
        color: #666;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .scan-details {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 15px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .detail-label {
        color: #666;
        font-size: 0.95rem;
    }

    .detail-value {
        font-weight: 600;
        color: #333;
    }

    .confidence-bar {
        width: 100%;
        height: 8px;
        background-color: #e0e0e0;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 10px;
    }

    .confidence-fill {
        height: 100%;
        background: linear-gradient(90deg, #4caf50, #8bc34a);
        transition: width 0.3s ease;
    }

    .scan-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .action-link {
        flex: 1;
        padding: 10px;
        text-align: center;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: none;
    }

    .action-view {
        background: linear-gradient(135deg, #1976d2, #64b5f6);
        color: white;
    }

    .action-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
    }

    .action-delete {
        background-color: #ffebee;
        color: #d32f2f;
        border: none;
        cursor: pointer;
    }

    .action-delete:hover {
        background-color: #d32f2f;
        color: white;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-glioma {
        background-color: #ffebee;
        color: #c62828;
    }

    .badge-meningioma {
        background-color: #fff3e0;
        color: #ef6c00;
    }

    .badge-pituitary {
        background-color: #e8f5e9;
        color: #2e7d32;
    }

    .badge-notumor {
        background-color: #e3f2fd;
        color: #1565c0;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .empty-state i {
        font-size: 5rem;
        color: #e0e0e0;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        color: #666;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }

    .empty-state p {
        color: #999;
        margin-bottom: 30px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        background: linear-gradient(135deg, #1976d2, #64b5f6);
        color: white;
        transition: all 0.3s ease;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(25, 118, 210, 0.3);
    }

    /* تحسين Stats Cards */
    .stat-card {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2) !important;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3) !important;
        background: rgba(255, 255, 255, 1) !important;
    }

    @media (max-width: 768px) {
        .scan-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="history-container">
    <!-- Stats Summary -->
    <div class="stats-grid fade-slide" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card">
            <div style="font-size: 2rem; color: #0d47a1; font-weight: 700;">{{ $stats['total'] }}</div>
            <div style="color: #666; font-size: 0.9rem;">Total Scans</div>
        </div>
        <div class="stat-card">
            <div style="font-size: 2rem; color: #c62828; font-weight: 700;">{{ $stats['glioma'] }}</div>
            <div style="color: #666; font-size: 0.9rem;">Glioma</div>
        </div>
        <div class="stat-card">
            <div style="font-size: 2rem; color: #ef6c00; font-weight: 700;">{{ $stats['meningioma'] }}</div>
            <div style="color: #666; font-size: 0.9rem;">Meningioma</div>
        </div>
        <div class="stat-card">
            <div style="font-size: 2rem; color: #2e7d32; font-weight: 700;">{{ $stats['pituitary'] }}</div>
            <div style="color: #666; font-size: 0.9rem;">Pituitary</div>
        </div>
        <div class="stat-card">
            <div style="font-size: 2rem; color: #1565c0; font-weight: 700;">{{ $stats['notumor'] }}</div>
            <div style="color: #666; font-size: 0.9rem;">No Tumor</div>
        </div>
    </div>

    <!-- Scans Grid -->
    @if($predictions->count() > 0)
        <div class="scan-grid fade-slide">
            @foreach($predictions as $prediction)
            <div class="scan-card">
                <div class="scan-image">
                    @if($prediction->image_path && file_exists(public_path('storage/' . $prediction->image_path)))
                        <img src="{{ asset('storage/' . $prediction->image_path) }}" alt="Brain Scan" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        🧠
                    @endif
                </div>
                <div class="scan-content">
                    <div class="scan-header">
                        <div>
                            <h3 class="scan-title">
                                <span class="badge badge-{{ strtolower(str_replace(' ', '', $prediction->predicted_class)) }}">
                                    {{ ucfirst($prediction->predicted_class) }}
                                </span>
                            </h3>
                            <p class="scan-date">
                                <i class="far fa-calendar"></i>
                                {{ $prediction->formatted_date }}
                            </p>
                        </div>
                    </div>

                    <div class="scan-details">
                        <div class="detail-row">
                            <span class="detail-label">Confidence:</span>
                            <span class="detail-value">{{ number_format($prediction->confidence, 2) }}%</span>
                        </div>
                        <div class="confidence-bar">
                            <div class="confidence-fill" style="width: {{ $prediction->confidence }}%"></div>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value" style="color: {{ $prediction->confidence_color }};">
                                {{ $prediction->confidence_level }}
                            </span>
                        </div>
                    </div>

                    <div class="scan-actions">
                        <button onclick="viewDetails({{ $prediction->id }})" class="action-link action-view">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        <button onclick="deleteScan({{ $prediction->id }})" class="action-link action-delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 40px; display: flex; justify-content: center;">
            {{ $predictions->links() }}
        </div>
    @else
        <div class="empty-state fade-slide">
            <i class="fas fa-inbox"></i>
            <h3>No Scans Found</h3>
            <p>You haven't uploaded any brain scans yet.</p>
            <a href="{{ route('brain-tumor.index') }}" class="action-btn">
                <i class="fas fa-upload"></i>
                Upload Your First Scan
            </a>
        </div>
    @endif
</div>

<script>
    // عرض تفاصيل الـ scan
    function viewDetails(id) {
        alert('View details for scan #' + id + '\n\nThis feature will show:\n- Full analysis results\n- Treatment recommendations\n- Detailed probabilities\n- Doctor notes');
    }

    // حذف scan
    function deleteScan(id) {
        if (!confirm('Are you sure you want to delete this scan?\n\nThis action cannot be undone.')) {
            return;
        }

        fetch(`/brain-tumor/delete/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to delete scan. Please try again.');
        });
    }
</script>
@endsection
