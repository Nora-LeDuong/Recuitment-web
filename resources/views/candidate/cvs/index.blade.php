@extends('layouts.app-main')

@section('title', 'Quản lý CV - JobPortal')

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
                        <a class="nav-link active" href="{{ route('candidate.cvs.index') }}">
                            <i class="bi bi-file-earmark-person me-2"></i>Quản lý CV
                        </a>
                        <a class="nav-link" href="{{ route('candidate.applications.index') }}">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Quản lý CV</h4>
                    <a href="{{ route('candidate.cvs.create') }}" class="btn btn-primary-gradient">
                        <i class="bi bi-plus-lg me-2"></i>Tạo CV mới
                    </a>
                </div>

                @if($cvs->count() > 0)
                    <div class="row">
                        @foreach($cvs as $cv)
                            <div class="col-md-6 mb-4">
                                <div class="bg-white rounded-4 p-4 h-100" style="box-shadow: var(--card-shadow);">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="mb-1">{{ $cv->title }}</h5>
                                            @if($cv->is_default)
                                                <span class="badge bg-success">CV chính</span>
                                            @endif
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="{{ route('candidate.cvs.edit', $cv) }}"><i
                                                            class="bi bi-pencil me-2"></i>Chỉnh sửa</a></li>
                                                @if($cv->file_path)
                                                    <li><a class="dropdown-item" href="{{ $cv->file_url }}" target="_blank"><i
                                                                class="bi bi-download me-2"></i>Tải file</a></li>
                                                @endif
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <form action="{{ route('candidate.cvs.destroy', $cv) }}" method="POST"
                                                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa CV này?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"><i
                                                                class="bi bi-trash me-2"></i>Xóa</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    @if($cv->summary)
                                        <p class="text-muted small mb-3">{{ Str::limit($cv->summary, 100) }}</p>
                                    @endif

                                    <div class="small text-muted">
                                        <i class="bi bi-calendar me-1"></i>Cập nhật: {{ $cv->updated_at->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 bg-white rounded-4" style="box-shadow: var(--card-shadow);">
                        <i class="bi bi-file-earmark-person display-1 text-muted"></i>
                        <h5 class="mt-3">Bạn chưa có CV nào</h5>
                        <p class="text-muted">Tạo CV để bắt đầu ứng tuyển việc làm</p>
                        <a href="{{ route('candidate.cvs.create') }}" class="btn btn-primary-gradient">
                            <i class="bi bi-plus-lg me-2"></i>Tạo CV đầu tiên
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection