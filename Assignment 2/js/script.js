
$(document).ready(function () {

    // Initially hide both sections
    $("#performerSection").hide();
    $("#organizerSection").hide();

    // Show sections based on registration type
    $('input[name="registration_type"]').on("change", function () {

        let selectedType = $(this).val();

        // Hide both sections first
        $("#performerSection").slideUp();
        $("#organizerSection").slideUp();

        // Show performer section
        if (selectedType === "Performer") {
            $("#performerSection").slideDown();
        }

        // Show organizing team section
        else if (selectedType === "Organizing Team") {
            $("#organizerSection").slideDown();
        }

        // Show both sections
        else if (selectedType === "Both") {
            $("#performerSection").slideDown();
            $("#organizerSection").slideDown();
        }

    });


    // Form validation before submission
    $("#registrationForm").on("submit", function (event) {

        let registrationType =
            $('input[name="registration_type"]:checked').val();

        // Check whether at least one event is selected
        let selectedEvents = $('input[name="events[]"]:checked').length;

        // Check whether at least one organizing team is selected
        let selectedTeams = $('input[name="teams[]"]:checked').length;

        if (!registrationType) {
            alert("Please select a registration type.");
            event.preventDefault();
            return;
        }

        if (
            (registrationType === "Performer" ||
             registrationType === "Both") &&
            selectedEvents === 0
        ) {
            alert("Please select at least one cultural event.");
            event.preventDefault();
            return;
        }

        if (
            (registrationType === "Organizing Team" ||
             registrationType === "Both") &&
            selectedTeams === 0
        ) {
            alert("Please select at least one organizing team.");
            event.preventDefault();
            return;
        }

        alert("Your registration is being submitted!");

    });


    // Reset form and hide conditional sections
    $("#registrationForm").on("reset", function () {

        setTimeout(function () {
            $("#performerSection").hide();
            $("#organizerSection").hide();
        }, 0);

    });

});
