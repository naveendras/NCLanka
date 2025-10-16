@extends('layouts.app')

@section('title', 'Create Attribute Value')

@section('content')
    <div class="container">
        <h4 class="mb-4"><i class="fas fa-plus"></i> Create Attribute Value</h4>

        <form action="{{ route('attribute-values.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="attribute_id" class="form-label"><i class="fas fa-tag"></i> Attribute</label>
                <select name="attribute_id" id="attribute_id" class="form-control" required>
                    <option value="">Select Attribute</option>
                    @foreach ($attributes as $attribute)
                        <option value="{{ $attribute->id }}">{{ $attribute->name }}</option>
                    @endforeach
                </select>
                @error('attribute_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="value" class="form-label"><i class="fas fa-list"></i> Value</label>
                <input type="text" name="value" id="value" class="form-control" placeholder="Enter attribute value" required>
                @error('value')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Save Attribute Value
            </button>
            <a href="{{ route('attribute-values.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </form>
    </div>
@endsection
