$(document).ready(function () {
    // Initialize CKEditor
    CKEDITOR.replace("summary");

    let moduleIndex = 0;

    // Add Module
    $("#add-module-btn").on("click", function () {
        const moduleTemplate = $("#module-template").html();
        const newModule = moduleTemplate.replace(
            /__MODULE_INDEX__/g,
            moduleIndex
        );
        $("#modules-container").append(newModule);
        moduleIndex++;
    });

    // Remove Module
    $("#modules-container").on("click", ".remove-module-btn", function () {
        $(this).closest(".module-card").remove();
    });

    // Add Content
    $("#modules-container").on("click", ".add-content-btn", function () {
        const contentTemplate = $("#content-template").html();
        const moduleCard = $(this).closest(".module-card");
        const currentModuleIndex = getModuleIndex(moduleCard);

        // Each module has its own content counter
        let contentIndex = moduleCard.find(".content-item").length;

        let newContent = contentTemplate.replace(
            /__MODULE_INDEX__/g,
            currentModuleIndex
        );
        newContent = newContent.replace(/__CONTENT_INDEX__/g, contentIndex);

        moduleCard.find(".contents-container").append(newContent);
    });

    // Remove Content
    $("#modules-container").on("click", ".remove-content-btn", function () {
        $(this).closest(".content-item").remove();
    });

    // Helper function to get the current module's index from its name attribute
    function getModuleIndex(moduleCard) {
        const inputName = moduleCard.find(".module-title").attr("name");
        // Extracts the number from "modules[0][title]"
        return inputName.match(/\[(\d+)\]/)[1];
    }

    // Basic Frontend Validation Example
    $("#course-form").on("submit", function (e) {
        let isValid = true;
        // Check for course title
        if ($("#title").val().trim() === "") {
            alert("Course Title is required.");
            isValid = false;
        }
        // Check if at least one module is added
        if ($(".module-card").length === 0) {
            alert("You must add at least one module.");
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault(); // Stop form submission
        }
    });
});
