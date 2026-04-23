// Randomize Page
const RandomizePage = {
    currentCat: null,

    render: async () => {
        const html = `
        <div class="container my-5">
            <div class="text-center mb-4">
                <h2>🎲 Randomize Cat</h2>
                <p class="text-muted">Discover amazing cats!</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <button class="btn btn-success btn-lg w-100 mb-3" onclick="RandomizePage.getRandomCat()">
                        🎲 Get Random Cat
                    </button>

                    <div id="cat-display" style="display: none;">
                        <div class="card">
                            <img id="cat-image" class="card-img-top" src="" alt="Random Cat" style="height: 400px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title" id="cat-breed">Loading...</h5>
                                <p class="card-text" id="cat-info">Loading cat info...</p>
                                <div class="alert alert-light">
                                    <strong>🐱 Fun Fact:</strong> <p id="cat-fact">Loading fact...</p>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary w-100 mb-2" onclick="RandomizePage.saveCat()">
                                    ❤️ Save to Collection
                                </button>
                                <button class="btn btn-secondary w-100" onclick="RandomizePage.getRandomCat()">
                                    🎲 Get Another Cat
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;

        UIModule.clearContainer();
        document.getElementById('app-container').innerHTML = html;
    },

    getRandomCat: async () => {
        try {
            const response = await fetch(
                `https://api.thecatapi.com/v1/images/search?limit=1&has_breeds=1&api_key=${catApiKey}`
            );
            const data = await response.json();

            if (data && data[0]) {
                RandomizePage.currentCat = data[0];
                const breed = data[0].breeds?.[0];

                document.getElementById('cat-image').src = data[0].url;
                document.getElementById('cat-breed').textContent = breed?.name || 'Unknown Breed';
                document.getElementById('cat-info').textContent = breed?.description || 'No information available';

                const fact = await UIModule.getRandomCatFact();
                document.getElementById('cat-fact').textContent = fact;

                document.getElementById('cat-display').style.display = 'block';
            }
        } catch (error) {
            UIModule.showAlert('Error fetching cat: ' + error.message, 'danger');
        }
    },

    saveCat: async () => {
        if (!RandomizePage.currentCat) {
            UIModule.showAlert('No cat selected!', 'danger');
            return;
        }

        const uid = AuthModule.getCurrentUserId();
        const breed = RandomizePage.currentCat.breeds?.[0];

        const catData = {
            image_url: RandomizePage.currentCat.url,
            breed_name: breed?.name || 'Unknown',
            breed_info: breed?.description || '',
            fact: document.getElementById('cat-fact').textContent
        };

        const result = await DBModule.saveToCollection(uid, catData);
        if (result.success) {
            UIModule.showAlert('❤️ Cat saved to your collection!', 'success');
            setTimeout(() => RandomizePage.getRandomCat(), 1500);
        } else {
            UIModule.showAlert('Error saving cat: ' + result.error, 'danger');
        }
    }
};
