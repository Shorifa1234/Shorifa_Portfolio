@extends('admin.layout')
@section('title', 'Contact Messages')

@section('content')

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:2rem">
    @foreach([['total','Total','white'],['new','New','#a855f7'],['read','Read','#f59e0b'],['replied','Replied','#10b981']] as [$key,$label,$color])
    <div style="background:var(--bg3);border:1px solid var(--border);border-radius:10px;padding:1.2rem;text-align:center">
        <div style="font-size:2rem;font-weight:800;color:{{ $color }}">{{ $stats[$key] }}</div>
        <div style="font-size:0.78rem;color:var(--muted);margin-top:0.2rem;text-transform:uppercase;letter-spacing:0.08em">{{ $label }}</div>
    </div>
    @endforeach
</div>

@if($contacts->isEmpty())
    <p style="text-align:center;color:var(--muted);padding:4rem">No messages yet.</p>
@else
<table>
    <thead>
        <tr><th>#</th><th>Name</th><th>Email</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($contacts as $contact)
        <tr>
            <td style="color:var(--muted)">{{ $contact->id }}</td>
            <td style="font-weight:600;color:white">{{ $contact->name }}</td>
            <td>{{ $contact->email }}</td>
            <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--muted)">{{ $contact->message }}</td>
            <td>
                @php $colors = ['new'=>'#a855f7','read'=>'#f59e0b','replied'=>'#10b981']; @endphp
                <span style="display:inline-block;padding:0.2rem 0.65rem;border-radius:100px;font-size:0.72rem;font-weight:600;text-transform:uppercase;color:{{ $colors[$contact->status] ?? 'white' }};background:{{ $colors[$contact->status] ?? '#fff' }}22;border:1px solid {{ $colors[$contact->status] ?? '#fff' }}55">
                    {{ $contact->status }}
                </span>
            </td>
            <td style="color:var(--muted);font-size:0.8rem">{{ $contact->created_at->format('d M Y') }}</td>
            <td>
                <div style="display:flex;gap:0.5rem">
                    <a href="{{ route('admin.show', $contact) }}" class="btn btn-edit"><i class="fa-solid fa-eye"></i></a>
                    <form action="{{ route('admin.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div style="margin-top:1.5rem">{{ $contacts->links() }}</div>
@endif

@endsection
