//edit person.blade.php
<h2>Edit Employee Details</h2>
<form action="{{ route('persons.update', $person) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="{{ $person->name }}" required>
    </div>
    <div>
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value="{{ $person
->age }}" required>
    </div>
    <div>
        <label for="salary">Salary:</label>
        <input type="number" step="0.01" id="salary" name="
salary" value="{{ $person->salary }}" required>
    </div>
    <div>
        <label for="adress">Address:</label>
        <input type="text" id="adress" name="adress" value="{{ $person
->adress }}" required>
    </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ $person
->email }}" required>
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit">Update Employee</button>
</form>
//edit person.blade.php
<h2>Edit Employee Details</h2>
<form action="{{ url('persons.update', $person->person_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="{{ $person->name }}" required>
    </div>
    <div>
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value="{{ $person
->age }}" required>
    </div>
    <div>
        <label for="salary">Salary:</label>
        <input type="number" step="0.01" id="salary" name="
salary" value="{{ $person->salary }}" required>
    </div>
    <div>
        <label for="adress">Address:</label>
        <input type="text" id="adress" name="adress" value="{{ $person
->adress }}" required>
    </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ $person
->email }}" required>
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit">Update Employee</button>
</form>
