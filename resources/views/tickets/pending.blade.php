<!DOCTYPE html>
<html>
<head>
    <title>Pending Tickets</title>
</head>
<body>
    <h2>Pending Tickets</h2>

    @if($pendingTickets->isEmpty())
        <p>No pending tickets.</p>
    @else
        <ul>
            @foreach($pendingTickets as $ticket)
                <li>
                    <strong>{{ $ticket->agent_full_name }}</strong> - {{ $ticket->issue_description }}
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
