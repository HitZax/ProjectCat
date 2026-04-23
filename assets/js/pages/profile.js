// Profile Page
const ProfilePage = {
    render: async () => {
        const uid = AuthModule.getCurrentUserId();
        const user = await DBModule.getUserData(uid);
        const currentUser = AuthModule.getCurrentUser();

        const html = `
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title text-center mb-4">👤 Profile</h2>
                            
                            <div class="mb-3">
                                <label class="form-label"><strong>Username</strong></label>
                                <input type="text" class="form-control" value="${user?.username || 'N/A'}" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Email</strong></label>
                                <input type="email" class="form-control" value="${currentUser?.email || 'N/A'}" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Member Since</strong></label>
                                <input type="text" class="form-control" value="${user?.created_at ? new Date(user.created_at).toLocaleDateString() : 'N/A'}" disabled>
                            </div>

                            <div class="alert alert-info">
                                <p class="mb-0">Profile editing feature coming soon! 🚀</p>
                            </div>

                            <button class="btn btn-danger w-100" onclick="ProfilePage.logout()">
                                🚪 Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;

        UIModule.clearContainer();
        document.getElementById('app-container').innerHTML = html;
    },

    logout: async () => {
        if (!confirm('Are you sure you want to logout?')) return;

        const result = await AuthModule.logout();
        if (result.success) {
            Router.navigate('login');
        }
    }
};
