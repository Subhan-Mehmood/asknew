document.addEventListener("DOMContentLoaded", function () {
            // Contact Form Submission
            const contactForm = document.getElementById("contactForm");
            contactForm.addEventListener("submit", function (e) {
                e.preventDefault();
                const formData = new FormData(contactForm);
                fetch("../backend/contact.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    if (result.trim() === "success") {
                        alert("Message sent successfully!");
                        contactForm.reset();
                    } else if (result.trim() === "invalid_email") {
                        alert("Please enter a valid email address.");
                    } else {
                        alert("Something went wrong. Please try again.");
                    }
                })
                .catch(error => {
                    alert("Error: " + error);
                });
            });

            // Newsletter Form Submission
            
        });