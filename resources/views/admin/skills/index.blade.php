@extends('admin.layout')
@section('title', 'Skills')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;align-items:start">

    {{-- Add Skill Form --}}
    <div class="form-card">
        <h3 style="font-size:1rem;font-weight:700;color:white;margin-bottom:1.25rem">Add New Skill</h3>
        <form action="{{ route('admin.skills.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Skill Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Python, Docker, n8n" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $items->count() + 1) }}" min="0">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Skill</button>
        </form>
    </div>

    {{-- Skills List --}}
    <div>
        <div style="display:flex;flex-wrap:wrap;gap:0.6rem">
            @forelse($items as $skill)
            <div style="display:flex;align-items:center;gap:0.4rem;background:var(--bg3);border:1px solid var(--border);border-radius:100px;padding:0.35rem 0.75rem">
                <span style="font-size:0.85rem;color:var(--text)">{{ $skill->name }}</span>
                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Remove?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="background:none;border:none;color:var(--muted);cursor:pointer;padding:0;line-height:1;font-size:0.75rem;transition:color 0.15s" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='var(--muted)'">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </form>
            </div>
            @empty
            <p style="color:var(--muted);font-size:0.88rem">No skills added yet.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
