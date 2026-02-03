@extends('layouts.app-main')

@section('title', 'JobPortal - Tìm việc làm phù hợp với bạn')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center position-relative">
            <h1 class="hero-title">Tìm việc làm phù hợp với bạn</h1>
            <p class="hero-subtitle">Hàng nghìn cơ hội việc làm đang chờ bạn. Bắt đầu tìm kiếm ngay!</p>

            <div class="row justify-content-center g-3 mt-4">
                <div class="col-auto">
                    <div class="stat-box bg-white bg-opacity-10 rounded-3 px-4 py-3">
                        <div class="stat-number text-white">{{ number_format($stats['total_jobs']) }}+</div>
                        <div class="stat-label text-white-50">Việc làm</div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="stat-box bg-white bg-opacity-10 rounded-3 px-4 py-3">
                        <div class="stat-number text-white">{{ number_format($stats['total_companies']) }}+</div>
                        <div class="stat-label text-white-50">Công ty</div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="stat-box bg-white bg-opacity-10 rounded-3 px-4 py-3">
                        <div class="stat-number text-white">{{ $stats['total_categories'] }}</div>
                        <div class="stat-label text-white-50">Ngành nghề</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Box -->
    <div class="container">
        <div class="search-box">
            <form action="{{ route('jobs.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Từ khóa</label>
                        <input type="text" name="keyword" class="form-control search-input"
                            placeholder="Vị trí, công ty, kỹ năng...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Ngành nghề</label>
                        <select name="category" class="form-select search-input">
                            <option value="">Tất cả ngành nghề</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Địa điểm</label>
                        <select name="location" class="form-select search-input">
                            <option value="">Tất cả</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-search w-100">
                            <i class="bi bi-search me-2"></i>Tìm kiếm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Featured Jobs -->
    @if($featuredJobs->count() > 0)
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title">Việc làm nổi bật</h2>
                    <p class="section-subtitle">Những cơ hội việc làm tốt nhất từ các công ty hàng đầu</p>
                </div>

                <div class="row">
                    @foreach($featuredJobs as $job)
                        <div class="col-md-6 col-lg-4">
                            <div class="job-card">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="company-logo me-3">
                                        {{ strtoupper(substr($job->company->name, 0, 1)) }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="job-title">
                                            <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                                        </h5>
                                        <p class="company-name mb-0">{{ $job->company->name }}</p>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    @if($job->is_featured)
                                        <span class="job-tag featured"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
                                    @endif
                                    <span class="job-tag location"><i
                                            class="bi bi-geo-alt me-1"></i>{{ $job->location->name }}</span>
                                    <span class="job-tag salary"><i class="bi bi-cash me-1"></i>{{ $job->salary_range }}</span>
                                    <span class="job-tag type">{{ $job->job_type_display }}</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>{{ $job->created_at->diffForHumans() }}
                                    </small>
                                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        Xem chi tiết <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('jobs.index') }}" class="btn btn-primary-gradient px-4">
                        Xem tất cả việc làm <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Categories -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Ngành nghề phổ biến</h2>
                <p class="section-subtitle">Khám phá việc làm theo ngành nghề bạn quan tâm</p>
            </div>

            <div class="row g-4">
                @foreach($categories->take(8) as $category)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('jobs.index', ['category' => $category->id]) }}" class="text-decoration-none">
                            <div class="category-card">
                                <i class="{{ $category->icon ?? 'bi bi-briefcase' }}"></i>
                                <h5>{{ $category->name }}</h5>
                                <p class="job-count mb-0">{{ $category->job_posts_count }} việc làm</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest Jobs -->
    @if($latestJobs->count() > 0)
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title">Việc làm mới nhất</h2>
                    <p class="section-subtitle">Cập nhật các cơ hội việc làm mới nhất mỗi ngày</p>
                </div>

                <div class="row">
                    @foreach($latestJobs as $job)
                        <div class="col-md-6">
                            <div class="job-card">
                                <div class="d-flex align-items-start">
                                    <div class="company-logo me-3">
                                        {{ strtoupper(substr($job->company->name, 0, 1)) }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="job-title">
                                            <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                                        </h5>
                                        <p class="company-name">{{ $job->company->name }}</p>

                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <span class="job-tag location"><i
                                                    class="bi bi-geo-alt me-1"></i>{{ $job->location->name }}</span>
                                            <span class="job-tag salary"><i
                                                    class="bi bi-cash me-1"></i>{{ $job->salary_range }}</span>
                                            <span class="job-tag type">{{ $job->job_type_display }}</span>
                                        </div>

                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $job->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Featured Companies -->
    @if($featuredCompanies->count() > 0)
        <section class="py-5 bg-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title">Công ty nổi bật</h2>
                    <p class="section-subtitle">Những nhà tuyển dụng hàng đầu đang tìm kiếm ứng viên</p>
                </div>

                <div class="row g-4">
                    @foreach($featuredCompanies as $company)
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="company-card">
                                <div class="company-logo-lg">
                                    {{ strtoupper(substr($company->name, 0, 1)) }}
                                </div>
                                <h6 class="mb-1">{{ Str::limit($company->name, 20) }}</h6>
                                <small class="text-muted">{{ $company->job_posts_count }} việc làm</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="py-5" style="background: var(--primary-gradient);">
        <div class="container text-center text-white">
            <h2 class="mb-3">Bạn là nhà tuyển dụng?</h2>
            <p class="mb-4 opacity-75">Đăng tin tuyển dụng và tiếp cận hàng nghìn ứng viên tiềm năng</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 rounded-pill">
                Đăng ký ngay <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>
@endsection