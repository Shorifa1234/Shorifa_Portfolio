@extends('admin.layout')
@section('title', $item->exists ? 'Edit Service' : 'Add Service')
@section('topbar-actions')
    <a href="{{ route('admin.services') }}" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Back</a>
@endsection

@section('content')
<div class="form-card">
    <form action="{{ $item->exists ? route('admin.services.update', $item) : route('admin.services.store') }}" method="POST">
        @csrf
        @if($item->exists) @method('PATCH') @endif

        <div class="form-group">
            <label>Font Awesome Icon Name</label>
            <input type="text" name="icon" value="{{ old('icon', $item->icon) }}" placeholder="e.g. robot, brain, database" required>
            <p class="form-hint">Use any icon name from <a href="https://fontawesome.com/icons" target="_blank" style="color:var(--accent2)">fontawesome.com/icons</a> (solid style)</p>
            @error('icon')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $item->title) }}" placeholder="AI Workflow Automation" required>
            @error('title')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Describe this service..." required>{{ old('description', $item->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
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
            <i class="fa-solid fa-floppy-disk"></i> {{ $item->exists ? 'Update Service' : 'Add Service' }}
        </button>
    </form>
</div>
@endsection
