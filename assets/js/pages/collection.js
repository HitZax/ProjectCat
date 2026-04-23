// Collection Page
const CollectionPage = {
  render: async () => {
    const uid = AuthModule.getCurrentUserId();
    const cats = await DBModule.getCollection(uid);

    const html = `
        <div class="container my-5">
            <div class="mb-4">
                <h2>🐱 My Cat Collection</h2>
                <p class="text-muted">Total Cats: ${cats.length}</p>
            </div>

            ${
              cats.length === 0
                ? `
                <div class="alert alert-info">
                    <p>Your collection is empty! Go to <a href="#randomize" class="alert-link">Randomize</a> to find and save your favorite cats.</p>
                </div>
            `
                : `
                <div class="row g-3">
                    ${cats
                      .map(
                        (cat) => `
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100">
                                <img src="${cat.image_url}" class="card-img-top" style="height: 250px; object-fit: cover;" alt="Cat">
                                <div class="card-body">
                                    <h5 class="card-title">${cat.breed_name || "Unknown Breed"}</h5>
                                    <p class="card-text">${cat.breed_info ? cat.breed_info.substring(0, 100) + "..." : "No info available"}</p>
                                    <p class="text-muted small">💾 Saved: ${new Date(cat.saved_at).toLocaleDateString()}</p>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-sm btn-danger w-100" onclick="CollectionPage.deleteCat('${cat.id}')">
                                        🗑️ Remove from Collection
                                    </button>
                                </div>
                            </div>
                        </div>
                    `,
                      )
                      .join("")}
                </div>
            `
            }
        </div>
        `;

    UIModule.clearContainer();
    document.getElementById("app-container").innerHTML = html;
  },

  deleteCat: async (catId) => {
    if (!confirm("Remove this cat from your collection?")) return;

    const uid = AuthModule.getCurrentUserId();
    const result = await DBModule.deleteFromCollection(uid, catId);
    if (result.success) {
      UIModule.showAlert("🗑️ Cat removed from collection!", "success");
      CollectionPage.render();
    } else {
      UIModule.showAlert("Error removing cat: " + result.error, "danger");
    }
  },
};
