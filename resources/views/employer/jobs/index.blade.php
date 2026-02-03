@extends('layouts.app-main')

@section('title', 'Quản lý tin tuyển dụng - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar">
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('employer.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('employer.company.edit') }}">
                            <i class="bi bi-building me-2"></i>Thông tin công ty
                        </a>
                        <a class="nav-link active" href="{{ route('employer.jobs.index') }}">
                            <i class="bi bi-briefcase me-2"></i>Tin tuyển dụng
                        </a>
                        <a class="nav-link" href="{{ route('employer.jobs.create') }}">
                            <i class="bi bi-plus-circle me-2"></i>Đăng tin mới
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Quản lý tin tuyển dụng</h4>
                    <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary-gradient">
                        <i class="bi bi-plus-lg me-2"></i>Đăng tin mới
                    </a>
                </div>

                @if($jobs->count() > 0)
                    <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Tiêu đề</th>
                                        <th>Ứng viên</th>
                                        <th>Trạng thái</th>
                                        <th>Ngày đăng</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobs as $job)
                                        <tr>
                                            <td>
                                                <a href="{{ route('jobs.show', $job) }}" target="_blank"
                                                    class="text-decoration-none">
                                                    {{ Str::limit($job->title, 40) }}
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('employer.jobs.applications', $job) }}"
                                                    class="badge bg-primary text-decoration-none">
                                                    {{ $job->applications_count }} ứng viên
                                                </a>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $job->status === 'approved' ? 'success' : ($job->status === 'pending' ? 'warning' : ($job->status === 'rejected' ? 'danger' : 'secondary')) }}">
                                                    {{ $job->status_display }}
                                                </span>
                                            </td>
                                            <td>{{ $job->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('employer.jobs.edit', $job) }}"
                                                    class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                                <form action="{{ route('employer.jobs.destroy', $job) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                            class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $jobs->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5 bg-white rounded-4" style="box-shadow: var(--card-shadow);">
                        <i class="bi bi-briefcase display-1 text-muted"></i>
                        <h5 class="mt-3">Chưa có tin tuyển dụng</h5>
                        <p class="text-muted">Đăng tin tuyển dụng đầu tiên của bạn</p>
                        <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary-gradient">
                            <i class="bi bi-plus-lg me-2"></i>Đăng tin ngay
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection