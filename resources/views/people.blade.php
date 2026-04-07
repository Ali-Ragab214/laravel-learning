<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Employees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3 class="mb-0">All Employees</h3>
                <a href="{{ route('persons.create') }}" class="btn btn-light btn-sm">+ Add New Employee</a>
            </div>
            <div class="card-body">
                @if ($people->isEmpty())
                    <div class="alert alert-info">
                        No employees found. <a href="{{ route('persons.create') }}">Add one now</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Age</th>
                                    <th>Email</th>
                                    <th>Salary</th>
                                    <th>Address</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($people as $person)
                                    <tr>
                                        <td>{{ $person->person_id }}</td>
                                        <td>{{ $person->name }}</td>
                                        <td>{{ $person->age }}</td>
                                        <td>{{ $person->email }}</td>
                                        <td>${{ number_format($person->salary, 2) }}</td>
                                        <td>{{ $person->adress }}</td>
                                        <td>{{ $person->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-warning">Edit</a>
<form action="{{ route('persons.destroy', $person->person_id) }}"
      method="POST"
      style="display:inline-block;">
    @csrf
    @can('admin')

    @method('DELETE')
    <button type="submit"
            class="btn btn-sm btn-danger"
            onclick="return confirm('Are you sure you want to delete this employee?')">
        Delete
    </button>
    @endcan
</form>                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>

</html>
