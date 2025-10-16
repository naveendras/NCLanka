@extends('layouts.app')

@section('title', 'Attribute Values')

@section('content')
    <div class="container">
        <h4 class="mb-4"><i class="fas fa-list"></i> Attribute Values</h4>
        <a href="{{ route('attribute-values.create') }}" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Add Attribute Value
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Attribute</th>
                    <th>Value</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attributeValues as $value)
                    <tr>
                        <td>{{ $value->id }}</td>
                        <td>{{ $value->attribute->name }}</td>
                        <td>{{ $value->value }}</td>
                        <td>
                            <a href="{{ route('attribute-values.edit', $value) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('attribute-values.destroy', $value) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
