// Main App
const App = {
    init: () => {
        // Handle hash changes
        window.addEventListener('hashchange', Router.handleRouteChange);

        // Handle auth state changes
        AuthModule.onAuthStateChanged((user) => {
            UIModule.updateNavbar(user !== null);
            Router.handleRouteChange();
        });

        // Handle logout from navbar
        document.addEventListener('click', (event) => {
            if (event.target.getAttribute('href') === '#logout') {
                event.preventDefault();
                ProfilePage.logout();
            }
        });

        // Initial route
        Router.handleRouteChange();
    }
};

// Start app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    App.init();
});
