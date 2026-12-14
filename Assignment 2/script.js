
$(document).ready(function() {

    // Form submission validation
    $("#registrationForm").submit(function(event) {

        let name = $("#fullname").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();

        // Validate name
        if (name.length < 3) {
            alert("Please enter a valid full name.");
            event.preventDefault();
            return;
        }

        // Validate email
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

        // Validate phone number
        let phonePattern = /^[0-9]{10}$/;

        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        // Confirmation message
        alert("Form submitted successfully!");

    });

    // Clear form message
    $("#registrationForm").on("reset", function() {
        console.log("Registration form has been cleared.");
    });

});
