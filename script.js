const studentForm = document.getElementById("studentForm");
const studentTableBody = document.getElementById("studentTableBody");

document.addEventListener("DOMContentLoaded", loadStudents);

studentForm.addEventListener("submit", async (event) => {
    event.preventDefault();

    const formData = new FormData(studentForm);

    try {
        const response = await fetch("add_student.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            studentForm.reset();
            loadStudents();
        } else {
            alert(data.message);
        }

    } catch (error) {
        console.error(error);
        alert("Connection error");
    }
});

async function loadStudents() {

    try {

        const response = await fetch("fetch_students.php");
        const data = await response.json();

        studentTableBody.innerHTML = "";

        if (!data.success) {
            studentTableBody.innerHTML =
                "<tr><td colspan='8'>Could not load students.</td></tr>";
            return;
        }

        if (data.students.length === 0) {
            studentTableBody.innerHTML =
                "<tr><td colspan='8'>No students added yet.</td></tr>";
            return;
        }

        data.students.forEach((student) => {

            let statusText =
                student.status == 1
                    ? "1 - Active"
                    : "0 - Inactive";

            let row = `
                <tr>
                    <td>${student.id}</td>
                    <td>${student.full_name}</td>
                    <td>${student.student_id}</td>
                    <td>${student.age}</td>
                    <td>${student.department}</td>
                    <td>${student.email}</td>
                    <td>${statusText}</td>
                    <td>
                        <button class="toggle-button"
                                onclick="toggleStatus(${student.id})">
                            Toggle
                        </button>
                    </td>
                </tr>
            `;

            studentTableBody.innerHTML += row;

        });

    } catch (error) {

        console.error(error);

        studentTableBody.innerHTML =
            "<tr><td colspan='8'>Connection error.</td></tr>";
    }
}

async function toggleStatus(id) {

    const formData = new FormData();
    formData.append("id", id);

    try {

        const response = await fetch("toggle_status.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            loadStudents();
        } else {
            alert(data.message);
        }

    } catch (error) {
        console.error(error);
        alert("Connection error");
    }
}