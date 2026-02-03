@extends('layouts.app-main')

@section('title', 'Admin Dashboard - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar">
                    <div class="text-center mb-4">
                        <div class="avatar bg-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-shield-lock text-white fs-2"></i>
                        </div>
                        <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                        <p class="text-muted small mb-0">Quản trị viên</p>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people me-2"></i>Người dùng
                        </a>
                        <a class="nav-link" href="{{ route('admin.jobs.index') }}">
                            <i class="bi bi-briefcase me-2"></i>Tin tuyển dụng
                        </a>
                        <a class="nav-link" href="{{ route('admin.categories.index') }}">
                            <i class="bi bi-tags me-2"></i>Ngành nghề
                        </a>
                        <a class="nav-link" href="{{ route('admin.locations.index') }}">
                            <i class="bi bi-geo-alt me-2"></i>Địa điểm
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <h4 class="mb-4">Quản trị hệ thống</h4>

                <!-- Stats -->
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-people display-5 text-primary"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['total_users'] }}</h3>
                            <small class="text-muted">Người dùng</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-briefcase display-5 text-success"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['total_jobs'] }}</h3>
                            <small class="text-muted">Tin tuyển dụng</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-hourglass-split display-5 text-warning"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['pending_jobs'] }}</h3>
                            <small class="text-muted">Chờ duyệt</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-building display-5 text-info"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['total_companies'] }}</h3>
                            <small class="text-muted">Công ty</small>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <h6 class="text-muted mb-2">Ứng viên</h6>
                            <h3>{{ $stats['total_candidates'] }}</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <h6 class="text-muted mb-2">Nhà tuyển dụng</h6>
                            <h3>{{ $stats['total_employers'] }}</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <h6 class="text-muted mb-2">Đơn ứng tuyển</h6>
                            <h3>{{ $stats['total_applications'] }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Pending Jobs -->
                @if($pendingJobs->count() > 0)
                    <div class="bg-white rounded-4 p-4 mb-4" style="box-shadow: var(--card-shadow);">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><i class="bi bi-hourglass-split text-warning me-2"></i>Tin chờ duyệt</h5>
                            <a href="{{ route('admin.jobs.index', ['status' => 'pending']) }}"
                                class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Tiêu đề</th>
                                        <th>Công ty</th>
                                        <th>Ngành nghề</th>
                                        <th>Ngày đăng</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingJobs as $job)
                                        <tr>
                                            <td>{{ Str::limit($job->title, 30) }}</td>
                                            <td>{{ $job->company->name }}</td>
                                            <td>{{ $job->category->name }}</td>
                                            <td>{{ $job->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <form action="{{ route('admin.jobs.approve', $job) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="bi bi-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.jobs.reject', $job) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Recent Users -->
                <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Người dùng mới</h5>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tên</th>
                                    <th>Email</th>
                                    <th>Vai trò</th>
                                    <th>Ngày đăng ký</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'employer' ? 'primary' : 'success') }}">
                                                {{ $user->role === 'admin' ? 'Admin' : ($user->role === 'employer' ? 'NTD' : 'Ứng viên') }}
                                            </span>
                                        </td>
                                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                                {{ $user->is_active ? 'Hoạt động' : 'Khóa' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection