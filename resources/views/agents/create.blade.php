<!DOCTYPE html>
<html>
<head>
    <title>Add Agent</title>
</head>
<body>
    <h2>Add New Agent</h2>

    <form action="{{ route('agents.store') }}" method="POST">
        @csrf

        <label for="full_name">Full Name:</label><br>
        <input type="text" name="full_name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label for="team_leader_id">Team Leader:</label><br>
        <select name="team_leader_id" required>
            <option value="">-- Choose Team Leader --</option>
            @foreach($teamLeaders as $leader)
                <option value="{{ $leader->id }}">{{ $leader->full_name }}</option>
            @endforeach
        </select><br><br>

        <button type="submit">Save Agent</button>
    </form>
</body>
</html>
