document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("studentForm");

    form.addEventListener("submit", function (event) {
        const studentName = document.getElementById("student_name").value.trim();
        const rollNumber = document.getElementById("roll_number").value.trim();
        const course = document.getElementById("course").value;

        if (studentName === "" || rollNumber === "" || course === "") {
            event.preventDefault();
            alert("Please fill in all fields before submitting.");
            return;
        }

        alert("Your information is ready to be submitted.");
    });
});
