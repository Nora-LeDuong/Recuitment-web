@extends('layouts.app-main')

@section('title', 'Đơn ứng tuyển - JobPortal')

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
                        <a class="nav-link active" href="{{ route('candidate.applications.index') }}">
                            <i class="bi bi-send me-2"></i>Đơn ứng tuyển
                        </a>
                        <a class="nav-link" href="{{ route('candidate.saved-jobs.index') }}">
                            <i class="bi bi-heart me-2"></i>Việc làm đã lưu
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <h4 class="mb-4"><i class="bi bi-send me-2"></i>Đơn ứng tuyển của bạn</h4>

                @if($applications->count() > 0)
                    <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Vị trí</th>
                                        <th>Công ty</th>
                                        <th>Ngày nộp</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $application)
                                        <tr>
                                            <td>
                                                <a href="{{ route('jobs.show', $application->jobPost) }}"
                                                    class="text-decoration-none fw-medium">
                                                    {{ Str::limit($application->jobPost->title, 30) }}
                                                </a>
                                            </td>
                                            <td>{{ $application->jobPost->company->name }}</td>
                                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $application->status_color }}">
                                                    {{ $application->status_display }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('jobs.show', $application->jobPost) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $applications->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5 bg-white rounded-4" style="box-shadow: var(--card-shadow);">
                        <i class="bi bi-send display-1 text-muted"></i>
                        <h5 class="mt-3">Chưa có đơn ứng tuyển</h5>
                        <p class="text-muted">Bắt đầu tìm kiếm và ứng tuyển việc làm phù hợp với bạn</p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary-gradient">
                            <i class="bi bi-search me-2"></i>Tìm việc làm
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection