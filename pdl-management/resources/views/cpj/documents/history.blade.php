@extends('cpj.layout')

@section('title', 'Document Generation History')

@section('content')
<div class="card">
    <h2>Document Generation History</h2>
    <p>Generated copies are recorded as drafts. This history does not record or imply approval.</p>

    <form method="GET" action="{{ route('cpj.documents.history') }}">
        <label for="search">PDL name, PDL number, or document reference</label>
        <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="120">
        <label for="type">Document</label>
        <select id="type" name="type">
            <option value="">All documents</option>
            @foreach($documents as $key => $document)
                <option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $document['name'] }}</option>
            @endforeach
        </select>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">All statuses</option>
            <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
            <option value="reviewed" @selected(($filters['status'] ?? '') === 'reviewed')>Reviewed</option>
        </select>
        <label for="from">From</label>
        <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        <label for="to">To</label>
        <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        <button type="submit">Filter</button>
        <a class="button" href="{{ route('cpj.documents.history') }}">Clear</a>
    </form>

    <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Reference</th><th>Generated</th><th>PDL</th><th>Document</th><th>Computation</th><th>Officer</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($generations as $generation)
                <tr>
                    <td>{{ $generation->reference }}</td>
                    <td>{{ $generation->created_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}</td>
                    <td>{{ $generation->pdl?->full_name ?? 'Record unavailable' }}</td>
                    <td>{{ $documents[$generation->document_type]['name'] ?? $generation->document_type }}</td>
                    <td>{{ $generation->computation?->reference_number ?? '—' }}</td>
                    <td>{{ $generation->officer?->name ?? 'Account unavailable' }}</td>
                    <td>{{ ucfirst($generation->verification_status) }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No document generation records match these filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $generations->links() }}
</div>
@endsection
