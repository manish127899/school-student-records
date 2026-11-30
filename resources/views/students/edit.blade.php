<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - School Records</title>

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
        }

        h2 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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

    <h2>Edit Student</h2>
    <p>Update the student's information below.</p>

    <form method="POST" action="{{ route('students.update', $student->id) }}">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div>
                <label>Admission Number *</label>
                <input type="text" name="admission_no"
                    value="{{ old('admission_no', $student->admission_no) }}" required>
                @error('admission_no')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Student Name *</label>
                <input type="text" name="name"
                    value="{{ old('name', $student->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Class *</label>
                <select name="class_name" required>
                    <option value="">Select Class</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}"
                            {{ old('class_name', $student->class_name) == $i ? 'selected' : '' }}>
                            Class {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('class_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Section *</label>
                <select name="section" required>
                    <option value="">Select Section</option>
                    @foreach(['A', 'B', 'C', 'D', 'E'] as $section)
                        <option value="{{ $section }}"
                            {{ old('section', $student->section) == $section ? 'selected' : '' }}>
                            {{ $section }}
                        </option>
                    @endforeach
                </select>
                @error('section')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Date of Birth *</label>
                <input type="date" name="date_of_birth"
                    value="{{ old('date_of_birth', $student->date_of_birth->format('Y-m-d')) }}"
                    max="{{ date('Y-m-d') }}" required>
                @error('date_of_birth')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Guardian Name *</label>
                <input type="text" name="guardian_name"
                    value="{{ old('guardian_name', $student->guardian_name) }}" required>
                @error('guardian_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Guardian Contact *</label>
                <input type="tel" name="guardian_contact"
                    value="{{ old('guardian_contact', $student->guardian_contact) }}" required>
                @error('guardian_contact')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Student Status *</label>
                <select name="status" required>
                    <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $student->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="transferred" {{ old('status', $student->status) == 'transferred' ? 'selected' : '' }}>Transferred</option>
                    <option value="passed_out" {{ old('status', $student->status) == 'passed_out' ? 'selected' : '' }}>Passed Out</option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="buttons">
            <button type="submit">Update Student</button>
            <a href="{{ route('students.index') }}" class="back-btn">Back</a>
        </div>

    </form>

</div>

</body>
</html>
