@extends('layouts.app')

@section('title', 'Attributes')

@section('content')
    <div class="container">
        <h4 class="mb-4"><i class="fas fa-list"></i> Attributes</h4>
        <a href="{{ route('attributes.create') }}" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Add Attribute
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attributes as $attribute)
                    <tr>
                        <td>{{ $attribute->id }}</td>
                        <td>{{ $attribute->name }}</td>
                        <td>
                            <a href="{{ route('attributes.edit', $attribute) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('attributes.destroy', $attribute) }}" method="POST" style="display:inline;">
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
