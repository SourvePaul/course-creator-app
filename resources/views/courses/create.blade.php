<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a Course</title>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/course_form.css') }}">
</head>
<body>
    <div class="form-container">
        <h1>Create A Course</h1>
        <a href="/dashboard">&larr; Back to Dashboard Page</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" id="course-form">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Course Title</label>
                    <input type="text" id="title" name="title" required value="{{ old('title') }}">
                </div>
                <div class="form-group">
                    <label for="feature_video_url">Feature Video URL</label>
                    <input type="url" id="feature_video_url" name="feature_video_url" value="{{ old('feature_video_url') }}">
                </div>
                 <div class="form-group">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">Select a Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="level">Level</label>
                     <select name="level" id="level" required>
                        <option value="Beginner" {{ old('level') == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="Intermediate" {{ old('level') == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="Advanced" {{ old('level') == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                </div>
                 <div class="form-group">
                    <label for="price">Course Price ($)</label>
                    <input type="number" id="price" name="price" step="0.01" required value="{{ old('price', 0.00) }}">
                </div>
                 <div class="form-group">
                    <label for="feature_image">Feature Image</label>
                    <input type="file" id="feature_image" name="feature_image" accept="image/*">
                </div>
            </div>
             <div class="form-group full-width">
                <label for="summary">Course Summary</label>
                <textarea name="summary" id="summary">{{ old('summary') }}</textarea>
            </div>

            <hr>
            <h2>Modules</h2>
            <div id="modules-container">
                </div>
            <button type="button" id="add-module-btn" class="btn btn-secondary">+ Add Module</button>
            <hr>

            <div class="action-buttons">
                <button type="submit" class="btn btn-save">Save</button>
                <button type="button" class="btn btn-cancel" onclick="window.history.back()">Cancel</button>
            </div>
        </form>
    </div>

    <template id="module-template">
        <div class="module-card">
            <div class="module-header">
                <input type="text" name="modules[__MODULE_INDEX__][title]" class="module-title" placeholder="Module Title" required>
                <button type="button" class="btn-remove remove-module-btn">&times;</button>
            </div>
            <div class="contents-container">
                </div>
            <button type="button" class="btn btn-secondary add-content-btn">+ Add Content</button>
        </div>
    </template>

    <template id="content-template">
         <div class="content-item">
             <div class="content-header">
                 <input type="text" name="modules[__MODULE_INDEX__][contents][__CONTENT_INDEX__][title]" placeholder="Content Title" required>
                 <button type="button" class="btn-remove remove-content-btn">&times;</button>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Video Source Type</label>
                    <select name="modules[__MODULE_INDEX__][contents][__CONTENT_INDEX__][video_source_type]">
                        <option value="">Choose</option>
                        <option value="youtube">YouTube</option>
                        <option value="vimeo">Vimeo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Video URL</label>
                    <input type="url" name="modules[__MODULE_INDEX__][contents][__CONTENT_INDEX__][video_url]" placeholder="https://...">
                </div>
                 <div class="form-group">
                    <label>Video Length</label>
                    <input type="text" name="modules[__MODULE_INDEX__][contents][__CONTENT_INDEX__][video_length]" placeholder="e.g., 12:45">
                </div>
            </div>
             <div class="form-group full-width">
                <label>Content</label>
                <textarea name="modules[__MODULE_INDEX__][contents][__CONTENT_INDEX__][content_text]"></textarea>
            </div>
        </div>
    </template>

    <script src="{{ asset('js/course_form.js') }}"></script>
</body>
</html>