
$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        let phone = $("input[name='phone']").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        let name = $("input[name='name']").val().trim();

        if (name.length < 3) {
            alert("Name must contain at least 3 characters.");
            event.preventDefault();
            return;
        }

        alert("Your application is being submitted!");

    });

});
