@extends('layouts.app-main')

@section('title', 'Việc làm đã lưu - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar">
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('candidate.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('candidate.cvs.index') }}">
                            <i class="bi bi-file-earmark-person me-2"></i>Quản lý CV
                        </a>
                        <a class="nav-link" href="{{ route('candidate.applications.index') }}">
                            <i class="bi bi-send me-2"></i>Đơn ứng tuyển
                        </a>
                        <a class="nav-link active" href="{{ route('candidate.saved-jobs.index') }}">
                            <i class="bi bi-heart me-2"></i>Việc làm đã lưu
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <h4 class="mb-4"><i class="bi bi-heart me-2"></i>Việc làm đã lưu</h4>

                @if($savedJobs->count() > 0)
                    @foreach($savedJobs as $savedJob)
                        <div class="job-card">
                            <div class="d-flex align-items-start">
                                <div class="company-logo me-3">
                                    {{ strtoupper(substr($savedJob->jobPost->company->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="job-title">
                                                <a
                                                    href="{{ route('jobs.show', $savedJob->jobPost) }}">{{ $savedJob->jobPost->title }}</a>
                                            </h5>
                                            <p class="company-name">{{ $savedJob->jobPost->company->name }}</p>
                                        </div>
                                        <form action="{{ route('candidate.saved-jobs.destroy', $savedJob->jobPost) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Bỏ lưu">
                                                <i class="bi bi-heart-fill"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="job-tag location"><i
                                                class="bi bi-geo-alt me-1"></i>{{ $savedJob->jobPost->location->name }}</span>
                                        <span class="job-tag salary"><i
                                                class="bi bi-cash me-1"></i>{{ $savedJob->jobPost->salary_range }}</span>
                                        <span class="job-tag type">{{ $savedJob->jobPost->job_type_display }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>Lưu ngày {{ $savedJob->created_at->format('d/m/Y') }}
                                        </small>
                                        <a href="{{ route('jobs.show', $savedJob->jobPost) }}"
                                            class="btn btn-sm btn-primary-gradient rounded-pill">
                                            Xem chi tiết <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-center mt-4">
                        {{ $savedJobs->links() }}
                    </div>
                @else
                    <div class="text-center py-5 bg-white rounded-4" style="box-shadow: var(--card-shadow);">
                        <i class="bi bi-heart display-1 text-muted"></i>
                        <h5 class="mt-3">Chưa lưu việc làm nào</h5>
                        <p class="text-muted">Hãy lưu những việc làm bạn quan tâm để xem lại sau</p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary-gradient">
                            <i class="bi bi-search me-2"></i>Tìm việc làm
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection