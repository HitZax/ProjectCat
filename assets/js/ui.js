// UI Module - Utility functions for rendering UI
const UIModule = {
    // Show alert
    showAlert: (message, type = 'danger') => {
        const alertHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
        
        const container = document.getElementById('app-container');
        container.insertAdjacentHTML('beforeend', alertHTML);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const alerts = container.querySelectorAll('.alert');
            if (alerts.length > 0) {
                alerts[alerts.length - 1].remove();
            }
        }, 5000);
    },

    // Clear container
    clearContainer: () => {
        document.getElementById('app-container').innerHTML = '';
    },

    // Update navbar based on auth state
    updateNavbar: (isLoggedIn) => {
        const navLinks = document.getElementById('nav-links');
        navLinks.innerHTML = '';

        if (isLoggedIn) {
            const links = [
                { text: '🏠 Dashboard', href: '#dashboard' },
                { text: '📔 Diary', href: '#diary' },
                { text: '🐱 Collection', href: '#collection' },
                { text: '🎲 Randomize', href: '#randomize' },
                { text: '👤 Profile', href: '#profile' },
                { text: '🚪 Logout', href: '#logout' }
            ];

            links.forEach(link => {
                const li = document.createElement('li');
                li.className = 'nav-item';
                li.innerHTML = `<a class="nav-link" href="${link.href}">${link.text}</a>`;
                navLinks.appendChild(li);
            });
        } else {
            const links = [
                { text: '🔐 Login', href: '#login' },
                { text: '📝 Register', href: '#register' }
            ];

            links.forEach(link => {
                const li = document.createElement('li');
                li.className = 'nav-item';
                li.innerHTML = `<a class="nav-link" href="${link.href}">${link.text}</a>`;
                navLinks.appendChild(li);
            });
        }
    },

    // Get cat facts
    getRandomCatFact: async () => {
        try {
            const response = await fetch('https://catfact.ninja/fact');
            if (response.ok) {
                const data = await response.json();
                return data.fact;
            }
        } catch (error) {
            console.error('Error fetching cat fact:', error);
        }
        
        const fallbackFacts = [
            "Cats spend 70% of their lives sleeping. That's 13-16 hours a day! 😴",
            "A group of cats is called a 'clowder' and a group of kittens is called a 'kindle'. 📚",
            "Cats have over 20 muscles that control their ears! 👂",
            "A cat's hearing is better than a dog's. Cats can hear sounds as high as 64,000 Hz! 🔊",
            "Cats can't taste sweetness due to a genetic defect. 🍭",
            "A cat's brain is biologically more similar to a human brain than it is to a dog's. 🧠",
            "Cats have a third eyelid called a 'haw' that helps protect their eyes. 👁️",
            "The oldest known pet cat was found in a 9,000-year-old grave on the Mediterranean island of Cyprus. 🏺"
        ];

        return fallbackFacts[Math.floor(Math.random() * fallbackFacts.length)];
    }
};
