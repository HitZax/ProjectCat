// Dashboard Page
const DashboardPage = {
    render: async () => {
        const uid = AuthModule.getCurrentUserId();
        const user = await DBModule.getUserData(uid);
        const collectionCount = await DBModule.getCollectionCount(uid);
        const diaryCount = await DBModule.getDiaryCount(uid);
        const catFact = await UIModule.getRandomCatFact();

        const html = `
        <div class="container my-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card bg-light border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h1 class="mb-2">🐱 Welcome, ${user?.username || 'Cat Lover'}!</h1>
                            <p class="text-muted">Ready to explore the wonderful world of cats?</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 g-3">
                <div class="col-md-6">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <h3>📝 ${diaryCount}</h3>
                            <p class="card-title">Diary Entries</p>
                            <a href="#diary" class="btn btn-primary">Go to Diary</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <h3>🐱 ${collectionCount}</h3>
                            <p class="card-title">Cats in Collection</p>
                            <a href="#collection" class="btn btn-primary">View Collection</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">🎀 Random Cat Fact</h5>
                        </div>
                        <div class="card-body">
                            <p class="lead">${catFact}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 g-3">
                <div class="col-md-4">
                    <a href="#randomize" class="btn btn-success btn-lg w-100">
                        🎲 Randomize Cat
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#diary" class="btn btn-primary btn-lg w-100">
                        📔 Write Diary
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#collection" class="btn btn-warning btn-lg w-100">
                        🐱 View Collection
                    </a>
                </div>
            </div>
        </div>
        `;

        UIModule.clearContainer();
        document.getElementById('app-container').innerHTML = html;
    }
};
