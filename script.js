// Shared jQuery features and accessibility controls for AbilityConnect.
$(document).ready(function () {
    // Prevent a short registration password from being submitted.
    $("#registerForm").on("submit", function (event) {
        if ($("#password").val().length < 8) {
            event.preventDefault();
            alert("Please use a password with at least 8 characters.");
            $("#password").trigger("focus");
        }
    });

    // Confirm before logging out so the action is not accidental.
    $("a[href='logout.php']").on("click", function (event) {
        if (!window.confirm("Do you want to log out?")) event.preventDefault();
    });

    // Count characters in the post composer and keep the user within the limit.
    const postBox = $("#content");
    if (postBox.length) {
        const counter = $('<small class="muted" aria-live="polite"></small>');
        postBox.after(counter);
        const updateCount = () => counter.text(postBox.val().length + " / 1000 characters");
        postBox.on("input", updateCount); updateCount();
    }

    // Search community cards as the visitor types. The search checks both
    // the author's name and the visible post text.
    $("#postSearch").on("input", function () {
        const term = $(this).val().toLowerCase().trim();
        let visibleCount = 0;
        $("#communityPosts .post-card").each(function () {
            const matches = $(this).text().toLowerCase().includes(term);
            $(this).toggle(matches);
            if (matches) visibleCount++;
        });
        $("#noPostResults").prop("hidden", visibleCount !== 0);
    });

    // Restore the saved display settings when the page loads.
    const savedContrast = localStorage.getItem("acHighContrast") === "true";
    const savedText = localStorage.getItem("acTextSize") || "normal";
    $("body").toggleClass("high-contrast", savedContrast);
    $("body").toggleClass("large-text", savedText === "large");
    $("body").toggleClass("larger-text", savedText === "larger");
    $("#contrastToggle").attr("aria-pressed", savedContrast ? "true" : "false");

    // Toggle high contrast and save the choice for the next page visit.
    $("#contrastToggle").on("click", function () {
        const enabled = $("body").toggleClass("high-contrast").hasClass("high-contrast");
        localStorage.setItem("acHighContrast", enabled);
        $(this).attr("aria-pressed", enabled ? "true" : "false");
    });

    // Change text size in simple steps and remember the selected setting.
    function setTextSize(size) {
        $("body").removeClass("large-text larger-text");
        if (size === "large") $("body").addClass("large-text");
        if (size === "larger") $("body").addClass("larger-text");
        localStorage.setItem("acTextSize", size);
    }
    $("#textSmaller").on("click", function () { setTextSize("normal"); });
    $("#textLarger").on("click", function () { setTextSize("larger"); });
});
