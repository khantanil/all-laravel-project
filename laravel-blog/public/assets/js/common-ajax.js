// Works for ANY form with class="form-ajax-submit"
$(function () {
    // 1) Send CSRF + ask for JSON on every request
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
            Accept: "application/json",
        },
    });

    // 2) Helper: find the nearest .form-messages box
    function getMsgBox($form) {
        const $next = $form.nextAll(".form-messages").first();
        return $next.length ? $next : $form; // fallback to form
    }

    // Optional: stop super-fast double clicks
    $(document).on(
        "click",
        'form.form-ajax-submit button[type="submit"], form.form-ajax-submit input[type="submit"]',
        function (e) {
            const $form = $(this).closest("form");
            if ($form.data("submitting")) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return false;
            }
        }
    );

    // 3) Handle submit for all AJAX forms
    $(document).on("submit", "form.form-ajax-submit", function (e) {
        e.preventDefault();

        const $form = $(this);
        const $submit = $form.find(
            'button[type="submit"], input[type="submit"]'
        );
        const btnHtml = $submit.html();
        const $msgBox = getMsgBox($form);

        if ($form.data("submitting")) return;
        $form.data("submitting", true);

        // Reset UI
        $msgBox.html("");
        $form.find(".invalid-feedback").text("").hide();
        $form
            .find(".form-control, .form-select, textarea, input")
            .removeClass("is-invalid");
        $("#recaptcha_wrapper").removeClass("is-invalid");

        // Disable + show a simple spinner text (or custom text)
        const workingText =
            $submit.data("working-text") ||
            $form.data("working-text") ||
            "Saving...";
        $submit.prop("disabled", true).data("old", btnHtml).text(workingText);

        $.ajax({
            url: $form.attr("action"),
            type: $form.attr("method") || "POST",
            data: new FormData($form[0]),
            processData: false,
            contentType: false,
            enctype: "multipart/form-data",

            success: function (res) {
                if (res.success) {
                    // Clear form fields
                    if ($form[0]) $form[0].reset();
                    // Reset Select2 if present
                    $form.find(".select2").val(null).trigger("change");

                    // Top success message
                    $msgBox.html(
                        `<div class="alert alert-success alert-dismissible fade show" role="alert">
               ${res.message || "Saved successfully."}
               <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
             </div>`
                    );

                    // Optional redirect
                    if (res.redirect_url) {
                        setTimeout(
                            () => (window.location.href = res.redirect_url),
                            1200
                        );
                    }
                } else {
                    // Rare: backend returned success:false
                    $msgBox.html(
                        `<div class="alert alert-danger alert-dismissible fade show" role="alert">
               ${res.message || "Something went wrong."}
               <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
             </div>`
                    );
                }
            },

            error: function (xhr) {
                if (
                    xhr.status === 422 &&
                    xhr.responseJSON &&
                    xhr.responseJSON.errors
                ) {
                    const errors = xhr.responseJSON.errors;

                    // Show field errors
                    Object.keys(errors).forEach((key) => {
                        const base = key.split(".")[0]; // normalize: e.g. "tags.0" -> "tags"

                        // Special case: reCAPTCHA
                        if (base === "g-recaptcha-response") {
                            // 👇 reCAPTCHA
                            $("#g-recaptcha-response_error")
                                .text(errors[key][0])
                                .show();
                            $("#recaptcha_wrapper").addClass("is-invalid");
                            return;
                        }

                        // Normal fields
                        const $input = $form.find("#" + base);
                        if ($input.length) $input.addClass("is-invalid");
                        const $err = $form.find("#" + base + "_error");
                        if ($err.length) $err.text(errors[key][0]).show();
                    });

                    //   $msgBox.html(
                    //     '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                    //       'Please fix the highlighted fields.' +
                    //       '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    //     '</div>'
                    //   );
                } else if (xhr.status === 419) {
                    $msgBox.html(
                        '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            "Session expired. Refresh and try again." +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                            "</div>"
                    );
                } else {
                    $msgBox.html(
                        '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            "Something went wrong. Please try again." +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                            "</div>"
                    );
                }
            },

            complete: function () {
                // Re-enable submit button and restore original label
                const old = $submit.data("old");
                $submit.prop("disabled", false).html(old ?? btnHtml);
                $form.data("submitting", false); // unlock

                // 👇 Always reset reCAPTCHA so user can try again
                if (typeof grecaptcha !== "undefined") {
                    try {
                        grecaptcha.reset();
                    } catch (e) {}
                }
            },
        });
    });
});
