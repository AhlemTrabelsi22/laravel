<h4>Repair Tickets</h4>
@if($repairRequest->tickets->isEmpty())
    <p>No tickets yet.</p>
@else
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Status</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($repairRequest->tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->user->name }}</td>
                    <td>{{ ucfirst($ticket->status) }}</td>
                    <td>{{ $ticket->description }}</td>
                    <td>
                        @if($ticket->status === 'in_progress')
                            <form action="{{ route('repair.tickets.finish', $ticket) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Finish</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
