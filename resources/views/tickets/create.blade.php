<!DOCTYPE html>
<html>
<head>
    <title>Submit a Ticket</title>
    <style>
        label {
            display: block;
            margin-top: 15px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px 15px;
        }
    </style>
</head>
<body>

    <h1>Submit a Hardware Issue Ticket</h1>

    <a href="{{ route('it.register') }}" class="btn btn-success">Register as IT Personnel</a>
    <a href="{{ route('login') }}">
    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Login
    </button>
</a>


    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <div class="form-group">
    <label for="ticket_number">Ticket Number</label>
    <input type="text" name="ticket_number" id="ticket_number" class="form-control" required>
    </div>

        <div class="form-group">
    <label for="agent_email">Agent Email</label>
    <input type="email" name="agent_email" id="agent_email" class="form-control" required>
    </div>


        <label for="production_name">Production Name:</label>
        <input type="text" name="production_name" id="production_name" required>

        <label for="team_leader_name">Team Leader Name:</label>
        <input type="text" name="team_leader_name" id="team_leader_name" required>

        <label for="agent_name">Agent Name:</label>
        <input type="text" name="agent_name" id="agent_name" required>

        <label for="component">Component (e.g. keyboard, monitor):</label>
        <input type="text" name="component" id="component" required>

        <label for="issue_description">Issue Description:</label>
        <textarea name="issue_description" id="issue_description" rows="4" required></textarea>

        <button type="submit">Submit Ticket</button>
    </form>

</body>
</html>
