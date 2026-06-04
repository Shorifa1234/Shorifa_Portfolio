@extends('admin.layout')
@section('title', $item->exists ? 'Edit Project' : 'Add Project')
@section('topbar-actions')
    <a href="{{ route('admin.projects') }}" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Back</a>
@endsection

@section('content')
<div class="form-card">
    <form action="{{ $item->exists ? route('admin.projects.update', $item) : route('admin.projects.store') }}" method="POST">
        @csrf
        @if($item->exists) @method('PATCH') @endif

        <div class="form-group">
            <label>Project Title</label>
            <input type="text" name="title" value="{{ old('title', $item->title) }}" placeholder="AI Data Scraper" required>
            @error('title')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="What does this project do?" required>{{ old('description', $item->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label>GitHub / Project Link</label>
            <input type="url" name="link" value="{{ old('link', $item->link) }}" placeholder="https://github.com/shorifa1234/...">
            @error('link')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label>Tags</label>
            <input type="text" name="tags" value="{{ old('tags', $item->tags) }}" placeholder="Python, AI, Scrapy">
            <p class="form-hint">Comma separated, e.g: Python, Laravel, MySQL</p>
            @error('tags')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" min="0">
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:0.1rem">
                <div class="checkbox-wrap">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active">Show on portfolio</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> {{ $item->exists ? 'Update Project' : 'Add Project' }}
        </button>
    </form>
</div>
@endsection
