s<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - School Records</title>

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

        header {
            background: #1e3a8a;
            color: white;
            padding: 18px 5%;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        h2 {
            margin-top: 0;
            color: #1e3a8a;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 15px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 12px;
        }

        button, .back-btn {
            padding: 12px 22px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
        }

        button {
            background: #2563eb;
            color: white;
        }

        .back-btn {
            background: #64748b;
            color: white;
        }

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>School Student Record Management</h2>
</header>

<div class="container">

    <h2>Add New Student</h2>
    <p>Enter the student's information below.</p>

    <form method="POST" action="{{ route('students.store') }}">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Admission Number *</label>
                <input type="text" name="admission_no"
                    value="{{ old('admission_no') }}"
                    placeholder="Example: ADM-001" required>
                @error('admission_no')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Student Name *</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter student name" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Class *</label>
                <select name="class_name" required>
                    <option value="">Select Class</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}"
                            {{ old('class_name') == $i ? 'selected' : '' }}>
                            Class {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('class_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Section *</label>
                <select name="section" required>
                    <option value="">Select Section</option>
                    @foreach(['A', 'B', 'C', 'D', 'E'] as $section)
                        <option value="{{ $section }}"
                            {{ old('section') == $section ? 'selected' : '' }}>
                            {{ $section }}
                        </option>
                    @endforeach
                </select>
                @error('section')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Date of Birth *</label>
                <input type="date" name="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                    max="{{ date('Y-m-d') }}" required>
                @error('date_of_birth')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Guardian Name *</label>
                <input type="text" name="guardian_name"
                    value="{{ old('guardian_name') }}"
                    placeholder="Enter guardian name" required>
                @error('guardian_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Guardian Contact *</label>
                <input type="tel" name="guardian_contact"
                    value="{{ old('guardian_contact') }}"
                    placeholder="Enter contact number" required>
                @error('guardian_contact')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Student Status *</label>
                <select name="status" required>
                    <option value="active"
                        {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive"
                        {{ old('status') == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                    <option value="transferred"
                        {{ old('status') == 'transferred' ? 'selected' : '' }}>
                        Transferred
                    </option>
                    <option value="passed_out"
                        {{ old('status') == 'passed_out' ? 'selected' : '' }}>
                        Passed Out
                    </option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="buttons">
            <button type="submit">Save Student</button>

            <a href="{{ route('students.index') }}" class="back-btn">
                Back
            </a>
        </div>

    </form>

</div>

</body>
</html>
