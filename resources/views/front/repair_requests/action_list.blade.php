@extends('front.layouts.template')

@section('title', 'Repair Requests Action List')

@section('content')
<div class="container mt-4">
    <h2>Repair Requests - Actions</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Listing</th>
                <th>User</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $request)
            <tr>
                <td>{{ $request->id }}</td>
                <td>{{ $request->listing->title }}</td>
                <td>{{ $request->user->name }}</td>
                <td>{{ ucfirst($request->status) }}</td>
                <td>{{ $request->created_at }}</td>
                <td>
                    @if($request->status === 'pending')
                        <form action="{{ route('repair.requests.updateStatus', $request) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="accepted">
                            <button class="btn btn-success btn-sm">Accept</button>
                        </form>
                        <form action="{{ route('repair.requests.updateStatus', $request) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    @else
                        <span style="color: gray;">{{ ucfirst($request->status) }}</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
