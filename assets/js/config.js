// Firebase Configuration
const firebaseConfig = {
    apiKey: "AIzaSyAoMzIZL1o3JQorvSzc22oQIpVaIy693sQ",
    authDomain: "catoperation-c566f.firebaseapp.com",
    databaseURL: "https://catoperation-c566f-default-rtdb.asia-southeast1.firebasedatabase.app",
    projectId: "catoperation-c566f",
    storageBucket: "catoperation-c566f.appspot.com",
    messagingSenderId: "834527066427",
    appId: "1:834527066427:web:8d9c8e7c9a5b6c4d3e2f1g0h"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

// Get references
window.auth = firebase.auth();
window.db = firebase.database();
window.catApiKey = 'live_hvUxE5VZmXmZMZwC1ADtYf8t5XLOO3nvBIzR3H40OTDhpZytwS1dGb1JZuT0dFIq';

console.log('Firebase initialized successfully!');
