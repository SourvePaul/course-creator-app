{{-- This would extend a main layout, e.g., @extends('layouts.app') --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Category</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<div class="standalone-form">
    <div class="card">
        <div class="card-header" style="display: flex; align-items: center; justify-content: space-between;">
            <h1 style="margin: 0;">Create New Category</h1>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">List</a>
        </div>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group" style="flex-direction: column;">
                <label for="name">Category Name</label> 
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                    class="@error('name') is-invalid @enderror">

                {{-- Display validation error from Laravel --}}
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                {{-- <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a> --}}
                <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Back</a>
                <button type="submit" class="btn btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
