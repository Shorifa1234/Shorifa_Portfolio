@extends('admin.layout')
@section('title', 'Message from ' . $contact->name)
@section('topbar-actions')
    <a href="{{ route('admin.index') }}" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Inbox</a>
@endsection

@section('content')
<div class="form-card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
        <div>
            <h2 style="font-size:1.2rem;font-weight:700;color:white">{{ $contact->name }}</h2>
            <p style="font-size:0.88rem;color:var(--muted);margin-top:0.2rem">{{ $contact->email }}</p>
        </div>
        @php $colors = ['new'=>'#a855f7','read'=>'#f59e0b','replied'=>'#10b981']; @endphp
        <span style="display:inline-block;padding:0.25rem 0.8rem;border-radius:100px;font-size:0.75rem;font-weight:600;text-transform:uppercase;color:{{ $colors[$contact->status] ?? '#fff' }};background:{{ $colors[$contact->status] ?? '#fff' }}22;border:1px solid {{ $colors[$contact->status] ?? '#fff' }}55">
            {{ $contact->status }}
        </span>
    </div>

    <div style="background:var(--bg2);border:1px solid var(--border);border-radius:10px;padding:1.5rem;font-size:0.95rem;line-height:1.8;white-space:pre-wrap;margin-bottom:1.75rem">{{ $contact->message }}</div>

    <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:1.5rem">
        <a href="mailto:{{ $contact->email }}?subject=Re: Your inquiry" class="btn btn-primary">
            <i class="fa-solid fa-reply"></i> Reply via Email
        </a>
    </div>

    <form action="{{ route('admin.status', $contact) }}" method="POST" style="display:flex;gap:0.75rem;align-items:center;flex-wrap:wrap">
        @csrf @method('PATCH')
        <label style="font-size:0.85rem;font-weight:600;color:var(--muted)">Update Status:</label>
        <select name="status" style="background:var(--bg2);border:1px solid var(--border);color:var(--text);padding:0.5rem 1rem;border-radius:7px;font-family:inherit;font-size:0.88rem;outline:none;cursor:pointer">
            <option value="new"     {{ $contact->status === 'new'     ? 'selected' : '' }}>New</option>
            <option value="read"    {{ $contact->status === 'read'    ? 'selected' : '' }}>Read</option>
            <option value="replied" {{ $contact->status === 'replied' ? 'selected' : '' }}>Replied</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
    </form>

    <p style="font-size:0.78rem;color:var(--muted);margin-top:1.25rem">Received: {{ $contact->created_at->format('d M Y, h:i A') }}</p>
</div>
@endsection
