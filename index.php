<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Student Registration System</h1>

        <form id="studentForm">

            <input
                type="text"
                name="full_name"
                placeholder="Full Name"
                required
            >

            <input
                type="text"
                name="student_id"
                placeholder="Student ID"
                required
            >

            <input
                type="number"
                name="age"
                placeholder="Age"
                required
            >

            <select name="department" required>
                <option value="">Select Department</option>
                <option>Information Technology</option>
                <option>Computer Science</option>
                <option>Cyber Security</option>
                <option>Artificial Intelligence</option>
            </select>

            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <button type="submit">
                Add Student
            </button>

        </form>

        <hr>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Age</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody id="studentTableBody">

            </tbody>

        </table>

    </div>

    <script src="script.js"></script>

</body>

</html>