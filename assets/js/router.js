// Router Module
const Router = {
    routes: {
        login: {
            requireAuth: false,
            render: LoginPage.render
        },
        register: {
            requireAuth: false,
            render: RegisterPage.render
        },
        dashboard: {
            requireAuth: true,
            render: DashboardPage.render
        },
        diary: {
            requireAuth: true,
            render: DiaryPage.render
        },
        collection: {
            requireAuth: true,
            render: CollectionPage.render
        },
        randomize: {
            requireAuth: true,
            render: RandomizePage.render
        },
        profile: {
            requireAuth: true,
            render: ProfilePage.render
        }
    },

    navigate: (page) => {
        window.location.hash = '#' + page;
    },

    getCurrentPage: () => {
        return window.location.hash.slice(1) || 'dashboard';
    },

    handleRouteChange: async () => {
        const page = Router.getCurrentPage();
        const route = Router.routes[page];

        if (!route) {
            Router.navigate('dashboard');
            return;
        }

        const isLoggedIn = AuthModule.isLoggedIn();

        if (route.requireAuth && !isLoggedIn) {
            Router.navigate('login');
            return;
        }

        if (!route.requireAuth && isLoggedIn && (page === 'login' || page === 'register')) {
            Router.navigate('dashboard');
            return;
        }

        try {
            await route.render();
        } catch (error) {
            console.error('Error rendering page:', error);
            UIModule.showAlert('Error loading page: ' + error.message, 'danger');
        }
    }
};

// Auth pages
const LoginPage = {
    render: () => {
        const html = `
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h3 class="text-center mb-0">🐱 Login to Cat Project</h3>
                        </div>
                        <div class="card-body">
                            <form onsubmit="LoginPage.handleLogin(event)">
                                <div class="mb-3">
                                    <label class="form-label">Email:</label>
                                    <input type="email" class="form-control" id="login-email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password:</label>
                                    <input type="password" class="form-control" id="login-password" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Login</button>
                            </form>
                            
                            <div class="text-center mt-3">
                                <p>Don't have an account? <a href="#register">Register here</a></p>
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

    handleLogin: async (event) => {
        event.preventDefault();
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;

        const result = await AuthModule.login(email, password);
        if (result.success) {
            UIModule.showAlert('✨ Login successful!', 'success');
            setTimeout(() => Router.navigate('dashboard'), 1000);
        } else {
            UIModule.showAlert('Login failed: ' + result.error, 'danger');
        }
    }
};

const RegisterPage = {
    render: () => {
        const html = `
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h3 class="text-center mb-0">📝 Register for Cat Project</h3>
                        </div>
                        <div class="card-body">
                            <form onsubmit="RegisterPage.handleRegister(event)">
                                <div class="mb-3">
                                    <label class="form-label">Username:</label>
                                    <input type="text" class="form-control" id="register-username" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email:</label>
                                    <input type="email" class="form-control" id="register-email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password:</label>
                                    <input type="password" class="form-control" id="register-password" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password:</label>
                                    <input type="password" class="form-control" id="register-password-confirm" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Register</button>
                            </form>
                            
                            <div class="text-center mt-3">
                                <p>Already have an account? <a href="#login">Login here</a></p>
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

    handleRegister: async (event) => {
        event.preventDefault();
        const username = document.getElementById('register-username').value;
        const email = document.getElementById('register-email').value;
        const password = document.getElementById('register-password').value;
        const passwordConfirm = document.getElementById('register-password-confirm').value;

        if (password !== passwordConfirm) {
            UIModule.showAlert('Passwords do not match!', 'danger');
            return;
        }

        if (password.length < 6) {
            UIModule.showAlert('Password must be at least 6 characters!', 'danger');
            return;
        }

        const result = await AuthModule.register(username, email, password);
        if (result.success) {
            UIModule.showAlert('✨ Account created! Logging you in...', 'success');
            setTimeout(() => Router.navigate('dashboard'), 2000);
        } else {
            UIModule.showAlert('Registration failed: ' + result.error, 'danger');
        }
    }
};
