const themeToggleBtn = document.getElementById('theme-toggle');
    const body = document.body;
    const reviewForm = document.getElementById('review-form');

    function updateThemeButton() {
      themeToggleBtn.textContent = body.classList.contains('light-theme') ? 'Dark Mode' : 'Light Mode';
    }

    themeToggleBtn.addEventListener('click', () => {
      body.classList.toggle('light-theme');
      updateThemeButton();
    });

    updateThemeButton();

    // Handle form submission
    reviewForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const formData = new FormData(reviewForm);

      fetch('../backend/review.php',{
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          alert('Review submitted successfully!');
          reviewForm.reset();
          location.reload(); // Reload to show new review
        } else {
          alert(data.message || 'Failed to submit review.');
        }
      })
      .catch(error => {
        alert('Error: ' + error);
      });
    });