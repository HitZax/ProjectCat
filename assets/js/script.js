// This file contains JavaScript code for client-side functionality, such as randomizing cat pictures and handling user interactions.

document.addEventListener('DOMContentLoaded', function() {
    const randomizeButton = document.getElementById('randomize-button');
    const catImage = document.getElementById('cat-image');

    randomizeButton.addEventListener('click', function() {
        fetchRandomCatImage();
    });

    function fetchRandomCatImage() {
        fetch('https://api.thecatapi.com/v1/images/search')
            .then(response => response.json())
            .then(data => {
                catImage.src = data[0].url;
            })
            .catch(error => console.error('Error fetching cat image:', error));
    }
});