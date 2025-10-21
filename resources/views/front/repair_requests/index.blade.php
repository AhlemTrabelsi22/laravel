@extends('front.layouts.template')

@section('title', 'Repair Requests')

@section('content')
<div class="container" style="margin-top: 40px;">
    <h2>Repair Requests</h2>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 10px; border: 1px solid #dee2e6;">ID</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Listing</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">User</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Status</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Created At</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($repairRequests as $request)
            <tr>
                <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $request->id }}</td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $request->listing->title ?? 'N/A' }}</td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $request->user->name ?? 'N/A' }}</td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">{{ ucfirst($request->status) }}</td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $request->created_at }}</td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <a href="{{ route('repair.requests.show', $request) }}" style="color: blue;">View Details</a>
        
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding: 20px;">No repair requests found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
