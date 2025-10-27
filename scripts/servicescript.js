// JavaScript to handle Explore Projects button
document.getElementById('exploreProjectsBtn').addEventListener('click', function(event) {
            event.preventDefault();
            document.getElementById('project').style.display = 'block';
            document.getElementById('project').scrollIntoView({ behavior: 'smooth' });
        });