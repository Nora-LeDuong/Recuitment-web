@extends('layouts.app-main')

@section('title', $job->title . ' - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="job-card mb-4" style="box-shadow: none; border: none;">
                    <div class="d-flex align-items-start mb-4">
                        <div class="company-logo me-3" style="width: 80px; height: 80px; font-size: 2rem;">
                            {{ strtoupper(substr($job->company->name, 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="job-title mb-2" style="font-size: 1.5rem;">{{ $job->title }}</h2>
                            <p class="company-name mb-2" style="font-size: 1.1rem;">{{ $job->company->name }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                @if($job->is_featured)
                                    <span class="job-tag featured"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
                                @endif
                                <span
                                    class="badge bg-{{ $job->status === 'approved' ? 'success' : 'warning' }}">{{ $job->status_display }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 rounded-3" style="background: #f8fafc;">
                                <small class="text-muted d-block"><i class="bi bi-geo-alt me-1"></i>Địa điểm</small>
                                <strong>{{ $job->location->name }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 rounded-3" style="background: #f8fafc;">
                                <small class="text-muted d-block"><i class="bi bi-cash me-1"></i>Mức lương</small>
                                <strong>{{ $job->salary_range }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 rounded-3" style="background: #f8fafc;">
                                <small class="text-muted d-block"><i class="bi bi-briefcase me-1"></i>Loại việc làm</small>
                                <strong>{{ $job->job_type_display }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 rounded-3" style="background: #f8fafc;">
                                <small class="text-muted d-block"><i class="bi bi-clock-history me-1"></i>Kinh
                                    nghiệm</small>
                                <strong>{{ $job->experience_required > 0 ? $job->experience_required . '+ năm' : 'Không yêu cầu' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="bg-white rounded-4 p-4 mb-4" style="box-shadow: var(--card-shadow);">
                    <h4 class="mb-3"><i class="bi bi-file-text me-2"></i>Mô tả công việc</h4>
                    <div class="content">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>

                <!-- Requirements -->
                @if($job->requirements)
                    <div class="bg-white rounded-4 p-4 mb-4" style="box-shadow: var(--card-shadow);">
                        <h4 class="mb-3"><i class="bi bi-check2-circle me-2"></i>Yêu cầu</h4>
                        <div class="content">
                            {!! nl2br(e($job->requirements)) !!}
                        </div>
                    </div>
                @endif

                <!-- Benefits -->
                @if($job->benefits)
                    <div class="bg-white rounded-4 p-4 mb-4" style="box-shadow: var(--card-shadow);">
                        <h4 class="mb-3"><i class="bi bi-gift me-2"></i>Quyền lợi</h4>
                        <div class="content">
                            {!! nl2br(e($job->benefits)) !!}
                        </div>
                    </div>
                @endif

                <!-- Related Jobs -->
                @if($relatedJobs->count() > 0)
                    <div class="mt-5">
                        <h4 class="mb-4"><i class="bi bi-briefcase me-2"></i>Việc làm tương tự</h4>
                        <div class="row">
                            @foreach($relatedJobs as $relatedJob)
                                <div class="col-md-6 mb-3">
                                    <div class="job-card">
                                        <h6 class="job-title">
                                            <a href="{{ route('jobs.show', $relatedJob) }}">{{ $relatedJob->title }}</a>
                                        </h6>
                                        <p class="company-name mb-2">{{ $relatedJob->company->name }}</p>
                                        <span class="job-tag location"><i
                                                class="bi bi-geo-alt me-1"></i>{{ $relatedJob->location->name }}</span>
                                        <span class="job-tag salary"><i
                                                class="bi bi-cash me-1"></i>{{ $relatedJob->salary_range }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Apply Box -->
                <div class="bg-white rounded-4 p-4 mb-4 position-sticky"
                    style="top: 100px; box-shadow: var(--card-shadow);">
                    @auth
                        @if(auth()->user()->isCandidate())
                            @if($hasApplied)
                                <div class="text-center">
                                    <i class="bi bi-check-circle-fill text-success display-4"></i>
                                    <h5 class="mt-3">Bạn đã ứng tuyển</h5>
                                    <p class="text-muted">Theo dõi trạng thái tại Dashboard</p>
                                    <a href="{{ route('candidate.applications.index') }}" class="btn btn-outline-primary w-100">
                                        Xem đơn ứng tuyển
                                    </a>
                                </div>
                            @else
                                <h5 class="mb-3">Ứng tuyển ngay</h5>
                                <form action="{{ route('candidate.applications.store', $job) }}" method="POST">
                                    @csrf
                                    @php $candidate = auth()->user()->candidate; @endphp
                                    @if($candidate && $candidate->cvs->count() > 0)
                                        <div class="mb-3">
                                            <label class="form-label">Chọn CV</label>
                                            <select name="cv_id" class="form-select" required>
                                                @foreach($candidate->cvs as $cv)
                                                    <option value="{{ $cv->id }}">{{ $cv->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Thư giới thiệu (tùy chọn)</label>
                                            <textarea name="cover_letter" class="form-control" rows="4"
                                                placeholder="Giới thiệu ngắn gọn về bản thân..."></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary-gradient w-100 mb-2">
                                            <i class="bi bi-send me-2"></i>Nộp đơn ứng tuyển
                                        </button>
                                    @else
                                        <p class="text-muted">Bạn cần tạo CV trước khi ứng tuyển</p>
                                        <a href="{{ route('candidate.cvs.create') }}" class="btn btn-primary-gradient w-100">
                                            <i class="bi bi-file-earmark-plus me-2"></i>Tạo CV
                                        </a>
                                    @endif
                                </form>

                                @if(!$hasSaved)
                                    <form action="{{ route('candidate.saved-jobs.store', $job) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary w-100">
                                            <i class="bi bi-heart me-2"></i>Lưu việc làm
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('candidate.saved-jobs.destroy', $job) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100">
                                            <i class="bi bi-heart-fill me-2"></i>Bỏ lưu
                                        </button>
                                    </form>
                                @endif
                            @endif
                        @else
                            <p class="text-muted">Chức năng này dành cho ứng viên</p>
                        @endif
                    @else
                        <h5 class="mb-3">Ứng tuyển ngay</h5>
                        <p class="text-muted">Đăng nhập để ứng tuyển vào vị trí này</p>
                        <a href="{{ route('login') }}" class="btn btn-primary-gradient w-100 mb-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">
                            Đăng ký tài khoản
                        </a>
                    @endauth
                </div>

                <!-- Company Info -->
                <div class="bg-white rounded-4 p-4 mb-4" style="box-shadow: var(--card-shadow);">
                    <h5 class="mb-3">Thông tin công ty</h5>
                    <div class="d-flex align-items-center mb-3">
                        <div class="company-logo me-3">
                            {{ strtoupper(substr($job->company->name, 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $job->company->name }}</h6>
                            @if($job->company->website)
                                <a href="{{ $job->company->website }}" target="_blank"
                                    class="small">{{ $job->company->website }}</a>
                            @endif
                        </div>
                    </div>

                    @if($job->company->description)
                        <p class="text-muted small">{{ Str::limit($job->company->description, 200) }}</p>
                    @endif

                    <ul class="list-unstyled small mb-0">
                        @if($job->company->address)
                            <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>{{ $job->company->address }}</li>
                        @endif
                        @if($job->company->company_size)
                            <li class="mb-2"><i class="bi bi-people me-2"></i>{{ $job->company->company_size }} nhân viên</li>
                        @endif
                        @if($job->company->email)
                            <li><i class="bi bi-envelope me-2"></i>{{ $job->company->email }}</li>
                        @endif
                    </ul>
                </div>

                <!-- Job Details -->
                <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                    <h5 class="mb-3">Chi tiết</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Ngành nghề:</span>
                            <span class="fw-medium">{{ $job->category->name }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Số lượng:</span>
                            <span class="fw-medium">{{ $job->vacancies }} vị trí</span>
                        </li>
                        @if($job->deadline)
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Hạn nộp:</span>
                                <span class="fw-medium">{{ $job->deadline->format('d/m/Y') }}</span>
                            </li>
                        @endif
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Đăng ngày:</span>
                            <span class="fw-medium">{{ $job->created_at->format('d/m/Y') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Lượt xem:</span>
                            <span class="fw-medium">{{ number_format($job->views) }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection