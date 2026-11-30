<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - School Records</title>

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
            color: #1e3a8a;
            margin-top: 0;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 25px;
        }

        .detail-box {
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }

        .label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .buttons a {
            padding: 12px 22px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
        }

        .edit-btn {
            background: #2563eb;
        }

        .back-btn {
            background: #64748b;
        }

        @media(max-width: 600px) {
            .details {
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

    <h2>Student Details</h2>

    <p>Complete information about the selected student.</p>

    <div class="details">

        <div class="detail-box">
            <div class="label">Admission Number</div>
            <div class="value">{{ $student->admission_no }}</div>
        </div>

        <div class="detail-box">
            <div class="label">Student Name</div>
            <div class="value">{{ $student->name }}</div>
        </div>

        <div class="detail-box">
            <div class="label">Class</div>
            <div class="value">{{ $student->class_name }}</div>
        </div>

        <div class="detail-box">
            <div class="label">Section</div>
            <div class="value">{{ $student->section }}</div>
        </div>

        <div class="detail-box">
            <div class="label">Date of Birth</div>
            <div class="value">{{ $student->date_of_birth->format('d-m-Y') }}</div>
        </div>

        <div class="detail-box">
            <div class="label">Guardian Name</div>
            <div class="value">{{ $student->guardian_name }}</div>
        </div>

        <div class="detail-box">
            <div class="label">Guardian Contact</div>
            <div class="value">{{ $student->guardian_contact }}</div>
        </div>

        <div class="detail-box">
            <div class="label">Student Status</div>
            <div class="value">
                {{ ucwords(str_replace('_', ' ', $student->status)) }}
            </div>
        </div>

    </div>

    <div class="buttons">

        <a href="{{ route('students.edit', $student->id) }}" class="edit-btn">
            Edit Student
        </a>

        <a href="{{ route('students.index') }}" class="back-btn">
            Back to Student List
        </a>

    </div>

</div>

</body>
</html>
