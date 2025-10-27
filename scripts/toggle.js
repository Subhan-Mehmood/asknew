// Theme toggle button logic
    const themeToggleBtn = document.getElementById('theme-toggle');
    const body = document.body;

    function updateThemeButton() {
      themeToggleBtn.textContent = body.classList.contains('light-theme') ? 'Dark Mode' : 'Light Mode';
    }

    themeToggleBtn.addEventListener('click', () => {
      body.classList.toggle('light-theme');
      updateThemeButton();
    });

    updateThemeButton();

    // Password show/hide toggle
    document.querySelectorAll('.toggle-password').forEach(button => {
      button.addEventListener('click', () => {
        const pwInput = button.previousElementSibling;
        if (pwInput.type === 'password') {
          pwInput.type = 'text';
          button.textContent = 'Hide';
        } else {
          pwInput.type = 'password';
          button.textContent = 'Show';
        }
      });
    });