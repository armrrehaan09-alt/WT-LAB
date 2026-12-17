
// Wait until the document is ready

$(document).ready(function() {

    // Select the registration form

    $("#registrationForm").submit(function(event) {

        let mobile = $("input[name='mobile']").val();

        let email = $("input[name='email']").val();

        let password = $("#password").val();

        let confirmPassword = $("#confirmPassword").val();

        let valid = true;

        // Check mobile number

        if (!/^[0-9]{10}$/.test(mobile)) {

            alert("Mobile number must contain exactly 10 digits.");

            valid = false;

        }

        // Check email format

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

            alert("Please enter a valid email address.");

            valid = false;

        }

        // Check password

        if (password.length < 8) {

            alert("Password must contain at least 8 characters.");

            valid = false;

        }

        // Compare passwords

        if (password !== confirmPassword) {

            $("#passwordError").text("Passwords do not match.");

            alert("Confirm password must match the password.");

            valid = false;

        } else {

            $("#passwordError").text("");

        }

        // Stop submission if validation fails

        if (!valid) {

            event.preventDefault();

        }

    });


    // Clear error message when form is reset

    $("#registrationForm").on("reset", function() {

        $("#passwordError").text("");

    });

});
