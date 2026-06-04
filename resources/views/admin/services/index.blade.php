@extends('admin.layout')
@section('title', 'Services')
@section('topbar-actions')
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Service</a>
@endsection

@section('content')
<table>
    <thead>
        <tr>
            <th>#</th><th>Icon</th><th>Title</th><th>Description</th><th>Order</th><th>Status</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
        <tr>
            <td style="color:var(--muted)">{{ $item->id }}</td>
            <td><i class="fa-solid fa-{{ $item->icon }}" style="color:var(--accent2)"></i> <span style="color:var(--muted);font-size:0.78rem">{{ $item->icon }}</span></td>
            <td style="font-weight:600;color:white">{{ $item->title }}</td>
            <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--muted)">{{ $item->description }}</td>
            <td style="color:var(--muted)">{{ $item->sort_order }}</td>
            <td><span class="badge-{{ $item->is_active ? 'active' : 'inactive' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
                <div style="display:flex;gap:0.5rem">
                    <a href="{{ route('admin.services.edit', $item) }}" class="btn btn-edit"><i class="fa-solid fa-pen"></i></a>
                    <form action="{{ route('admin.services.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:3rem">No services yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
