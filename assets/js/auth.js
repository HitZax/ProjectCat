// Authentication Module
const AuthModule = {
    // Register new user
    register: async (username, email, password) => {
        try {
            const userCredential = await auth.createUserWithEmailAndPassword(email, password);
            const uid = userCredential.user.uid;
            
            // Store user data in database
            await db.ref('users/' + uid).set({
                username: username,
                email: email,
                created_at: new Date().toISOString()
            });
            
            return { success: true, uid: uid };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    // Login user
    login: async (email, password) => {
        try {
            const userCredential = await auth.signInWithEmailAndPassword(email, password);
            return { success: true, uid: userCredential.user.uid };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    // Logout user
    logout: async () => {
        try {
            await auth.signOut();
            return { success: true };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    // Get current user
    getCurrentUser: () => {
        return auth.currentUser;
    },

    // On auth state change
    onAuthStateChanged: (callback) => {
        return auth.onAuthStateChanged(callback);
    },

    // Check if user is logged in
    isLoggedIn: () => {
        return auth.currentUser !== null;
    },

    // Get current user ID
    getCurrentUserId: () => {
        return auth.currentUser?.uid || null;
    },

    // Get current user email
    getCurrentUserEmail: () => {
        return auth.currentUser?.email || null;
    }
};
