<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Listing</th>
            <th>User</th>
            <th>Description</th>
            <th>Status</th>
            <th>Updated At</th>
        </tr>
    </thead>
    <tbody>
        @forelse($finishedTickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->repairRequest->listing->title ?? '-' }}</td>
                <td>{{ $ticket->user->name ?? '-' }}</td>
                <td>{{ $ticket->description ?? '-' }}</td>
                <td>{{ ucfirst($ticket->status) }}</td>
              
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No finished tickets.</td>
            </tr>
        @endforelse
    </tbody>
</table>
