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
    .history-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .filter-bar {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-group label {
        font-size: 0.9rem;
        color: #666;
        font-weight: 600;
    }

    .filter-select {
        padding: 10px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        outline: none;
        transition: all 0.3s ease;
    }

    .filter-select:focus {
        border-color: #1976d2;
    }

    .scan-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }

    .scan-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .scan-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .scan-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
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

    .badge-pending {
        background-color: #fff3e1;
        color: #f57c00;
    }

    .badge-reviewed {
        background-color: #e8f5e9;
        color: #388e3c;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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

    @media (max-width: 768px) {
        .scan-grid {
            grid-template-columns: 1fr;
        }

        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>

<div class="history-container">
    <!-- Filter Bar -->
    <div class="filter-bar fade-slide">
        <div class="filter-group">
            <label for="filter-status">Status</label>
            <select id="filter-status" class="filter-select">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="reviewed">Reviewed</option>
                <option value="confirmed">Confirmed</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="filter-type">Diagnosis Type</label>
            <select id="filter-type" class="filter-select">
                <option value="all">All Types</option>
                <option value="glioma">Glioma</option>
                <option value="meningioma">Meningioma</option>
                <option value="pituitary">Pituitary</option>
                <option value="notumor">No Tumor</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="filter-date">Sort By</label>
            <select id="filter-date" class="filter-select">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
                <option value="confidence">Highest Confidence</option>
            </select>
        </div>
    </div>

    <!-- Scans Grid -->
    @if($scans->count() > 0)
        <div class="scan-grid fade-slide">
            @foreach($scans as $scan)
            <div class="scan-card">
                <div class="scan-image">
                    @if($scan->image_path && file_exists(public_path('storage/' . $scan->image_path)))
                        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Brain Scan" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        🧠
                    @endif
                </div>
                <div class="scan-content">
                    <div class="scan-header">
                        <div>
                            <h3 class="scan-title">
                                <span class="badge badge-{{ strtolower($scan->predicted_class) }}">
                                    {{ ucfirst($scan->predicted_class) }}
                                </span>
                            </h3>
                            <p class="scan-date">
                                <i class="far fa-calendar"></i>
                                {{ $scan->diagnosis_date->format('M d, Y') }}
                            </p>
                        </div>
                        <span class="badge badge-{{ $scan->status }}">
                            {{ ucfirst($scan->status) }}
                        </span>
                    </div>

                    <div class="scan-details">
                        <div class="detail-row">
                            <span class="detail-label">Confidence:</span>
                            <span class="detail-value">{{ number_format($scan->confidence, 2) }}%</span>
                        </div>
                        <div class="confidence-bar">
                            <div class="confidence-fill" style="width: {{ $scan->confidence }}%"></div>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Scan Time:</span>
                            <span class="detail-value">{{ $scan->diagnosis_date->format('h:i A') }}</span>
                        </div>
                    </div>

                    <div class="scan-actions">
                        <a href="{{ route('scans.show', $scan->id) }}" class="action-link action-view">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        <form action="{{ route('scans.destroy', $scan->id) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Are you sure you want to delete this scan?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-link action-delete" style="width: 100%; border: none; cursor: pointer;">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 40px;">
            {{ $scans->links() }}
        </div>
    @else
        <div class="empty-state fade-slide">
            <i class="fas fa-inbox"></i>
            <h3>No Scans Found</h3>
            <p>You haven't uploaded any brain scans yet.</p>
            <a href="{{ route('brain-tumor.index') }}" class="action-btn action-btn-primary" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 25px; border-radius: 25px; text-decoration: none; font-weight: 600; background: linear-gradient(135deg, #1976d2, #64b5f6); color: white;">
                <i class="fas fa-upload"></i>
                Upload Your First Scan
            </a>
        </div>
    @endif
</div>

<script>
    // Client-side filtering (optional enhancement)
    document.querySelectorAll('.filter-select').forEach(select => {
        select.addEventListener('change', function() {
            // TODO: Implement filtering logic or reload page with filters
            console.log('Filter changed:', this.id, this.value);
        });
    });
</script>
@endsection
