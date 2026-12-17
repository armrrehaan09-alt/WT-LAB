
// JavaScript function

function welcomeMessage() {

    alert("Welcome to Mohammed Rehaan A's Portfolio!");

}


// jQuery code

$(document).ready(function() {

    // Show welcome message when main heading is clicked

    $(".intro h1").click(function() {

        welcomeMessage();

    });


    // Change heading colour when mouse enters

    $(".section-heading h2").mouseenter(function() {

        $(this).css("color", "#ad704f");

    });


    // Restore heading colour when mouse leaves

    $(".section-heading h2").mouseleave(function() {

        $(this).css("color", "#24364b");

    });

});
