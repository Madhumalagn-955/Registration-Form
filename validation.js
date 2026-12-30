
$(document).ready(function() {

    $("#registrationForm").submit(function(event) {

        let name = $("#fullname").val().trim();
        let email = $("#email").val().trim();
        let mobile = $("#mobile").val().trim();
        let course = $("#course").val();
        let address = $("#address").val().trim();

        let error = "";

        // Validate name
        if (name.length < 3) {
            error = "Name must contain at least 3 characters.";
        }

        // Validate email
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            error = "Please enter a valid email address.";
        }

        // Validate mobile
        else if (!/^[0-9]{10}$/.test(mobile)) {
            error = "Enter a valid 10 digit mobile number.";
        }

        // Validate course
        else if (course === "") {
            error = "Please select a course.";
        }

        // Validate address
        else if (address.length < 5) {
            error = "Please enter a valid address.";
        }

        // Display error
        if (error !== "") {
            event.preventDefault();
            $("#error").text(error);
        } else {
            $("#error").text("");
        }

    });

});
