@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Pending Tickets</h2>

    @foreach ($pendingTickets as $ticket)
        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Agent:</strong> {{ $ticket->agent->name ?? 'N/A' }}</p>
                <p><strong>Issue:</strong> {{ $ticket->description }}</p>
                <form method="POST" action="{{ route('tickets.assign', $ticket->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Assign to Me</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
