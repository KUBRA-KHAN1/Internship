
<!DOCTYPE html>
<html>
<head>
    <title>Campus Hub - Students</title>
</head>
<body>

    <h1>Campus Hub Students</h1>

  @forelse($students as $student)

    <p>{{ $student }}</p>

@empty

    <p>No students found.</p>

@endforelse

    <a href="{{ route('home') }}">Back to Home</a>

</body>
</html>
