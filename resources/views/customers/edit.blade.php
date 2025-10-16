@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <div class="container">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-edit"></i> Edit Customer</h4>
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>
        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Edit Employee Form -->
        <div class="row">
            <div class="col-md-9">
                <div class="card mb-4">
                    <div class="card-header card-header-custom">
                        <i class="fas fa-user-edit"></i> Edit Customer Details
                    </div>
                    <div class="card-body">
                        <form action="{{ route('customers.update', $customer) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="name" class="form-label"><i class="fas fa-user"></i> Name</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name', $customer->name) }}" placeholder="Enter Customer name" required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label"><i class="fas fa-envelope"></i> Email</label>
                                <input type="text" name="email" id="email" class="form-control"
                                    value="{{ old('email', $customer->email) }}" placeholder="Enter Customer email">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="mobile" class="form-label"><i class="fas fa-phone"></i> Mobile</label>
                                <input type="text" name="mobile" id="mobile" class="form-control"
                                    value="{{ old('mobile', $customer->mobile) }}" placeholder="Enter mobile number"
                                    required>
                                @error('mobile')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="mobile_2" class="form-label"><i class="fas fa-phone"></i> Additional
                                    Mobile</label>
                                <input type="text" name="mobile_2" id="mobile_2" class="form-control"
                                    value="{{ old('mobile_2', $customer->mobile_2) }}"
                                    placeholder="Enter other mobile number">
                                @error('mobile_2')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label"><i class="fas fa-map-marker-alt"></i>
                                    Address</label>
                                <textarea name="address" id="address" class="form-control" placeholder="Enter address" required>{{ old('address', $customer->address) }}</textarea>
                                @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="nic" class="form-label"><i class="fas fa-id-card"></i> NIC</label>
                                <input type="text" name="nic" id="nic" class="form-control"
                                    value="{{ old('nic', $customer->nic) }}" placeholder="Enter NIC number" required>
                                @error('nic')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="gender" class="form-label"><i class="fas fa-male"></i> Gender</label>
                                <select name="gender" id="gender" class="form-control">
                                    <option value="male"
                                        {{ old('gender', $customer->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female"
                                        {{ old('gender', $customer->gender) == 'female' ? 'selected' : '' }}>Female
                                    </option>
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
                                            {{ old('hometown', $customer->hometown) == $hometown->id ? 'selected' : '' }}>
                                            {{ $hometown->value }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hometown')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="remark" class="form-label"><i class="fas fa-file"></i>
                                    Remark</label>
                                <textarea name="remark" id="remark" class="form-control" placeholder="Enter remark">{{ old('remark', $customer->remark) }}</textarea>
                                @error('remark')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="photo" class="form-label"><i class="fas fa-file-upload"></i> Upload
                                    photo</label>
                                <input type="file" name="photo" id="photo" class="form-control" multiple>
                                @error('files.*')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-update">
                                <i class="fas fa-save"></i> Update & Save
                            </button>
                            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times-circle"></i> Cancel
                            </a>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header card-header-custom">
                        <i class="fas fa-user-edit"></i> Customer Current Photo
                    </div>
                    <div class="card-body">
                        @if ($customer->photo)
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-image"></i> Current Photo</label>
                                <div>
                                    <img src="{{ asset($customer->photo) }}" alt="Customer Photo" class="img-thumbnail"
                                        style="max-width: 200px;">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
