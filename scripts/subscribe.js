document.getElementById('subscribeForm').addEventListener('submit', function(e) {
    e.preventDefault();

    var email = document.getElementById('email').value;

    // Detect if current page is in /frontend/ or root
    var currentPath = window.location.pathname;
    var isFrontend = currentPath.includes('/frontend/');
    var phpPath = isFrontend ? '../backend/subscribe.php' : './backend/subscribe.php';

    var xhr = new XMLHttpRequest();
    xhr.open('POST', phpPath, true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        if (this.status === 200) {
            alert(this.responseText);
            if (this.responseText.includes('Thank you')) {
                document.getElementById('subscribeForm').reset();
            }
        } else {
            alert('An error occurred. Please try again.');
        }
    };

    xhr.send('email=' + encodeURIComponent(email));
});
