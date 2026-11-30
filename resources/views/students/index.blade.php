<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records - School Management</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
        }

        .header {
            background: #1e3a8a;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 21px;
        }

        .logout-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .top-section h2 {
            margin: 0;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .filters {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 22px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            min-width: 150px;
        }

        .search-input {
            flex: 1;
            min-width: 200px;
        }

        .filter-btn {
            background: #1e3a8a;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        .reset-btn {
            background: #64748b;
            color: white;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .action a {
            margin-right: 8px;
            text-decoration: none;
            color: #2563eb;
        }

        .delete-btn {
            background: none;
            border: none;
            color: #dc2626;
            cursor: pointer;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .pagination {
            margin-top: 20px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media(max-width: 600px) {
            .header h2 {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>School Student Record Management</h2>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</header>

<div class="container">

    <div class="top-section">
        <h2>Student Records</h2>

        <a href="{{ route('students.create') }}" class="add-btn">
            + Add New Student
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('students.index') }}" class="filters">

        <input
            type="text"
            name="search"
            class="search-input"
            placeholder="Search by name or admission number"
            value="{{ request('search') }}"
        >

        <select name="class_name">
            <option value="">All Classes</option>
            @for($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}"
                    {{ request('class_name') == $i ? 'selected' : '' }}>
                    Class {{ $i }}
                </option>
            @endfor
        </select>

        <select name="section">
            <option value="">All Sections</option>
            @foreach(['A', 'B', 'C', 'D', 'E'] as $section)
                <option value="{{ $section }}"
                    {{ request('section') == $section ? 'selected' : '' }}>
                    Section {{ $section }}
                </option>
            @endforeach
        </select>

        <select name="status">
            <option value="">All Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="transferred" {{ request('status') == 'transferred' ? 'selected' : '' }}>Transferred</option>
            <option value="passed_out" {{ request('status') == 'passed_out' ? 'selected' : '' }}>Passed Out</option>
        </select>

        <button type="submit" class="filter-btn">Search / Filter</button>

        <a href="{{ route('students.index') }}" class="reset-btn">Reset</a>

    </form>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>Admission No.</th>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Date of Birth</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->admission_no }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->class_name }}</td>
                        <td>{{ $student->section }}</td>
                        <td>{{ $student->date_of_birth->format('d-m-Y') }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $student->status)) }}</td>

                        <td class="action">
                            <a href="{{ route('students.show', $student->id) }}">View</a>

                            <a href="{{ route('students.edit', $student->id) }}">Edit</a>

                            <form method="POST"
                                action="{{ route('students.destroy', $student->id) }}"
                                style="display:inline"
                                onsubmit="return confirm('Are you sure you want to delete this student?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No student records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $students->links() }}
        </div>

    </div>

</div>

</body>
</html>
