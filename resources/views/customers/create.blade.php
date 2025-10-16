@extends('layouts.app')

@section('title', 'Create Customer')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-plus-circle"></i> Add New Customer</h4>
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Sale Type Highlight -->
        <!-- Sale Type Highlight -->
        @if ($isShowroomUser || $isVanUser)
            <div class="alert {{ $isShowroomUser ? 'alert-primary' : 'alert-success' }}">
                <strong>Sale Type:</strong>
                {{ $isShowroomUser ? 'Showroom Sale & Bill category will be automatically applied to Showroom Sales.' : 'Van Sale & Bill category will be automatically applied to Van Sales.' }}
            </div>
        @else
            <div class="alert alert-warning">
                <strong>Sale Type:</strong> Please select the category for this bill.
            </div>
        @endif

        <!-- Create Customer Form Name, address, email, mobile, NIC, gender, hometown, photo -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-user-plus"></i> New Customer Details
            </div>
            <div class="card-body">
                <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-user"></i> Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            placeholder="Enter Customer name" value="{{ old('name') }}" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <!-- Category Selection -->
                    @if (!$isShowroomUser && !$isVanUser)
                        <div class="mb-3">
                            <label for="category" class="form-label"><i class="fas fa-tags"></i> Category</label>
                            <select name="category" id="category" class="form-control" required>
                                <option value="0">Showroom Sale</option>
                                <option value="1">Van Sale</option>
                            </select>
                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="email" class="form-label"><i class="fas fa-envelope"></i> Email</label>
                        <input type="text" name="email" id="email" class="form-control"
                            placeholder="Enter Customer email" value="{{ old('email') }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="mobile" class="form-label"><i class="fas fa-phone"></i> Mobile</label>
                        <input type="text" name="mobile" id="mobile" class="form-control"
                            placeholder="Enter mobile number" value="{{ old('mobile') }}" required>
                        @error('mobile')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="mobile_2" class="form-label"><i class="fas fa-phone"></i> Additional Mobile</label>
                        <input type="text" name="mobile_2" id="mobile_2" class="form-control"
                            placeholder="Enter other mobile number" value="{{ old('mobile_2') }}">
                        @error('mobile_2')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label"><i class="fas fa-map-marker-alt"></i> Address</label>
                        <textarea name="address" id="address" class="form-control" placeholder="Enter address" required>{{ old('address') }}</textarea>
                        @error('address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="nic" class="form-label"><i class="fas fa-id-card"></i> NIC</label>
                        <input type="text" name="nic" id="nic" class="form-control"
                            placeholder="Enter nic number" value="{{ old('nic') }}" required>
                        @error('nic')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="gender" class="form-label"><i class="fas fa-male"></i> Gender</label>
                        <select name="gender" id="gender" class="form-control">
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('gender')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="hometown" class="form-label"><i class="fas fa-home"></i> Hometown</label>
                        <select name="hometown" id="hometown" class="form-control">
                            <option value="">Select Hometown</option>
                            @foreach ($hometowns as $hometown)
                                <option value="{{ $hometown->id }}"
                                    {{ old('hometown') == $hometown->id ? 'selected' : '' }}>
                                    {{ $hometown->value }}
                                </option>
                            @endforeach
                        </select>
                        @error('hometown')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label"><i class="fas fa-file-upload"></i> Upload photo</label>
                        <input type="file" name="photo" id="photo" class="form-control" multiple>
                        @error('files.*')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="remark" class="form-label"><i class="fas fa-file"></i> Remark</label>
                        <textarea name="remark" id="remark" class="form-control" placeholder="Enter special notes here">{{ old('remark') }}</textarea>
                        @error('remark')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-check-circle"></i> Create & Save
                    </button>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
