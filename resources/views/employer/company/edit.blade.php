@extends('layouts.app-main')

@section('title', 'Chỉnh sửa thông tin công ty - JobPortal')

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
                        <a class="nav-link active" href="{{ route('employer.company.edit') }}">
                            <i class="bi bi-building me-2"></i>Thông tin công ty
                        </a>
                        <a class="nav-link" href="{{ route('employer.jobs.index') }}">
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
                <div class="bg-white rounded-4 p-4 p-md-5" style="box-shadow: var(--card-shadow);">
                    <h4 class="mb-4">Chỉnh sửa thông tin công ty</h4>

                    <form action="{{ route('employer.company.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Tên công ty <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $company->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Logo công ty</label>
                                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                                        accept="image/*">
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($company->logo)
                                        <small class="text-muted">Logo hiện tại đã có</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Giới thiệu công ty</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                rows="5"
                                placeholder="Mô tả về công ty, lịch sử, văn hóa...">{{ old('description', $company->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Website</label>
                                <input type="url" name="website" class="form-control @error('website') is-invalid @enderror"
                                    value="{{ old('website', $company->website) }}" placeholder="https://example.com">
                                @error('website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Email liên hệ</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $company->email) }}" placeholder="hr@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $company->phone) }}" placeholder="0123 456 789">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Quy mô công ty</label>
                                <select name="company_size" class="form-select @error('company_size') is-invalid @enderror">
                                    <option value="">Chọn quy mô</option>
                                    <option value="1-10" {{ old('company_size', $company->company_size) == '1-10' ? 'selected' : '' }}>1-10 nhân viên</option>
                                    <option value="11-50" {{ old('company_size', $company->company_size) == '11-50' ? 'selected' : '' }}>11-50 nhân viên</option>
                                    <option value="51-200" {{ old('company_size', $company->company_size) == '51-200' ? 'selected' : '' }}>51-200 nhân viên</option>
                                    <option value="201-500" {{ old('company_size', $company->company_size) == '201-500' ? 'selected' : '' }}>201-500 nhân viên</option>
                                    <option value="500+" {{ old('company_size', $company->company_size) == '500+' ? 'selected' : '' }}>500+ nhân viên</option>
                                </select>
                                @error('company_size')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Địa chỉ</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2"
                                placeholder="Địa chỉ văn phòng công ty">{{ old('address', $company->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-gradient">
                                <i class="bi bi-check-lg me-2"></i>Cập nhật
                            </button>
                            <a href="{{ route('employer.dashboard') }}" class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection