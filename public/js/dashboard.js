$(document).ready(function () {
    const contentArea = $("#content-area");
    const navLinks = $(".nav-link");

    // Function to load content via AJAX
    function loadContent(url, linkElement) {
        contentArea.html("<p>Loading...</p>"); // Show a loading message

        $.ajax({
            url: url,
            method: "GET",
            success: function (response) {
                contentArea.html(response);
                // Set the active class on the clicked link
                navLinks.removeClass("active");
                if (linkElement) {
                    $(linkElement).addClass("active");
                }
            },
            error: function () {
                contentArea.html(
                    '<p class="text-danger">Failed to load content. Please try again.</p>'
                );
            },
        });
    }

    // Handle clicks on navigation links
    navLinks.on("click", function (e) {
        e.preventDefault(); // Prevent default link behavior
        const url = $(this).data("url");

        if (url) {
            // Update the URL in the browser's address bar without reloading
            history.pushState(null, "", "/dashboard");
            loadContent(url, this);
        }
    });

    // Check if there are any session messages on page load and clear them after a few seconds
    setTimeout(() => {
        $(".alert").fadeOut("slow");
    }, 5000);
});
