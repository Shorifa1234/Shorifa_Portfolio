@extends('admin.layout')
@section('title', 'Projects')
@section('topbar-actions')
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Project</a>
@endsection

@section('content')
<table>
    <thead>
        <tr><th>#</th><th>Title</th><th>Tags</th><th>Link</th><th>Order</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($items as $item)
        <tr>
            <td style="color:var(--muted)">{{ $item->id }}</td>
            <td style="font-weight:600;color:white">{{ $item->title }}</td>
            <td style="color:var(--muted);font-size:0.82rem">{{ $item->tags }}</td>
            <td>@if($item->link)<a href="{{ $item->link }}" target="_blank" style="color:var(--accent2);font-size:0.82rem">Link <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i></a>@else<span style="color:var(--muted)">—</span>@endif</td>
            <td style="color:var(--muted)">{{ $item->sort_order }}</td>
            <td><span class="badge-{{ $item->is_active ? 'active' : 'inactive' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
                <div style="display:flex;gap:0.5rem">
                    <a href="{{ route('admin.projects.edit', $item) }}" class="btn btn-edit"><i class="fa-solid fa-pen"></i></a>
                    <form action="{{ route('admin.projects.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:3rem">No projects yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
