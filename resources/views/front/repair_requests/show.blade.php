@extends('front.layouts.template')

@section('title', 'Repair Request Details')

@section('content')
<div class="container" style="margin-top: 40px;">
    <h2>Repair Request Details</h2>

    <a href="{{ route('repair.requests.index') }}" style="margin-bottom: 20px; display: inline-block;">&larr; Back to list</a>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">ID</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $repairRequest->id }}</td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Listing</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $repairRequest->listing->title ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">User</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $repairRequest->user->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Status</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;">{{ ucfirst($repairRequest->status) }}</td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Created At</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $repairRequest->created_at }}</td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Updated At</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $repairRequest->updated_at }}</td>
        </tr>
    </table>
</div>
@endsection
