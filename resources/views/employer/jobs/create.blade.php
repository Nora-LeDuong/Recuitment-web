@extends('layouts.app-main')

@section('title', 'Đăng tin tuyển dụng - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 p-4 p-md-5" style="box-shadow: var(--card-shadow);">
                    <h4 class="mb-4">Đăng tin tuyển dụng</h4>

                    <form action="{{ route('employer.jobs.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tiêu đề việc làm <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}" placeholder="VD: Lập trình viên PHP Laravel" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Ngành nghề <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                    <option value="">Chọn ngành nghề</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Địa điểm <span class="text-danger">*</span></label>
                                <select name="location_id" class="form-select @error('location_id') is-invalid @enderror"
                                    required>
                                    <option value="">Chọn địa điểm</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Mô tả công việc <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                rows="5" required
                                placeholder="Mô tả chi tiết công việc...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Yêu cầu ứng viên</label>
                            <textarea name="requirements" class="form-control @error('requirements') is-invalid @enderror"
                                rows="4"
                                placeholder="Các yêu cầu về kỹ năng, kinh nghiệm...">{{ old('requirements') }}</textarea>
                            @error('requirements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Quyền lợi</label>
                            <textarea name="benefits" class="form-control @error('benefits') is-invalid @enderror" rows="3"
                                placeholder="Lương thưởng, bảo hiểm, môi trường làm việc...">{{ old('benefits') }}</textarea>
                            @error('benefits')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Lương tối thiểu (VNĐ)</label>
                                <input type="number" name="salary_min"
                                    class="form-control @error('salary_min') is-invalid @enderror"
                                    value="{{ old('salary_min') }}" placeholder="10000000">
                                @error('salary_min')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Lương tối đa (VNĐ)</label>
                                <input type="number" name="salary_max"
                                    class="form-control @error('salary_max') is-invalid @enderror"
                                    value="{{ old('salary_max') }}" placeholder="20000000">
                                @error('salary_max')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Loại lương <span class="text-danger">*</span></label>
                                <select name="salary_type" class="form-select @error('salary_type') is-invalid @enderror"
                                    required>
                                    <option value="monthly" {{ old('salary_type') == 'monthly' ? 'selected' : '' }}>Theo tháng
                                    </option>
                                    <option value="yearly" {{ old('salary_type') == 'yearly' ? 'selected' : '' }}>Theo năm
                                    </option>
                                    <option value="hourly" {{ old('salary_type') == 'hourly' ? 'selected' : '' }}>Theo giờ
                                    </option>
                                    <option value="negotiable" {{ old('salary_type') == 'negotiable' ? 'selected' : '' }}>Thỏa
                                        thuận</option>
                                </select>
                                @error('salary_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Loại việc làm <span
                                        class="text-danger">*</span></label>
                                <select name="job_type" class="form-select @error('job_type') is-invalid @enderror"
                                    required>
                                    <option value="full-time" {{ old('job_type') == 'full-time' ? 'selected' : '' }}>Toàn thời
                                        gian</option>
                                    <option value="part-time" {{ old('job_type') == 'part-time' ? 'selected' : '' }}>Bán thời
                                        gian</option>
                                    <option value="contract" {{ old('job_type') == 'contract' ? 'selected' : '' }}>Hợp đồng
                                    </option>
                                    <option value="internship" {{ old('job_type') == 'internship' ? 'selected' : '' }}>Thực
                                        tập</option>
                                    <option value="remote" {{ old('job_type') == 'remote' ? 'selected' : '' }}>Làm việc từ xa
                                    </option>
                                </select>
                                @error('job_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Kinh nghiệm (năm) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="experience_required"
                                    class="form-control @error('experience_required') is-invalid @enderror"
                                    value="{{ old('experience_required', 0) }}" min="0" required>
                                @error('experience_required')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Số lượng tuyển <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="vacancies"
                                    class="form-control @error('vacancies') is-invalid @enderror"
                                    value="{{ old('vacancies', 1) }}" min="1" required>
                                @error('vacancies')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Hạn nộp hồ sơ</label>
                            <input type="date" name="deadline" class="form-control @error('deadline') is-invalid @enderror"
                                value="{{ old('deadline') }}">
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-gradient">
                                <i class="bi bi-check-lg me-2"></i>Đăng tin
                            </button>
                            <a href="{{ route('employer.jobs.index') }}" class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection