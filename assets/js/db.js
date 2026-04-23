// Database Module
const DBModule = {
    // Users
    getUserData: async (uid) => {
        try {
            const snapshot = await db.ref('users/' + uid).get();
            return snapshot.val();
        } catch (error) {
            console.error('Error getting user data:', error);
            return null;
        }
    },

    updateUserData: async (uid, data) => {
        try {
            await db.ref('users/' + uid).update(data);
            return { success: true };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    // Diary operations
    saveDiaryEntry: async (uid, entryData) => {
        try {
            const ref = db.ref('diary/' + uid).push();
            await ref.set({
                ...entryData,
                created_at: new Date().toISOString(),
                updated_at: new Date().toISOString()
            });
            return { success: true, id: ref.key };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    updateDiaryEntry: async (uid, entryId, entryData) => {
        try {
            await db.ref('diary/' + uid + '/' + entryId).update({
                ...entryData,
                updated_at: new Date().toISOString()
            });
            return { success: true };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    deleteDiaryEntry: async (uid, entryId) => {
        try {
            await db.ref('diary/' + uid + '/' + entryId).remove();
            return { success: true };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    getDiaryEntries: async (uid) => {
        try {
            const snapshot = await db.ref('diary/' + uid).get();
            const data = snapshot.val();
            if (!data) return [];
            
            // Convert to array with IDs
            return Object.entries(data).map(([id, entry]) => ({
                id,
                ...entry
            }));
        } catch (error) {
            console.error('Error getting diary entries:', error);
            return [];
        }
    },

    // Collection operations
    saveToCollection: async (uid, catData) => {
        try {
            const ref = db.ref('collections/' + uid).push();
            await ref.set({
                ...catData,
                saved_at: new Date().toISOString()
            });
            return { success: true, id: ref.key };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    deleteFromCollection: async (uid, catId) => {
        try {
            await db.ref('collections/' + uid + '/' + catId).remove();
            return { success: true };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    getCollection: async (uid) => {
        try {
            const snapshot = await db.ref('collections/' + uid).get();
            const data = snapshot.val();
            if (!data) return [];
            
            return Object.entries(data).map(([id, cat]) => ({
                id,
                ...cat
            }));
        } catch (error) {
            console.error('Error getting collection:', error);
            return [];
        }
    },

    getCollectionCount: async (uid) => {
        try {
            const snapshot = await db.ref('collections/' + uid).get();
            const data = snapshot.val();
            return data ? Object.keys(data).length : 0;
        } catch (error) {
            return 0;
        }
    },

    getDiaryCount: async (uid) => {
        try {
            const snapshot = await db.ref('diary/' + uid).get();
            const data = snapshot.val();
            return data ? Object.keys(data).length : 0;
        } catch (error) {
            return 0;
        }
    }
};
