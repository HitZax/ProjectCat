# 🐱 ProjectCat

A full-featured web application for cat enthusiasts to manage a personal diary, collect favorite cats, and discover cat facts! Built with vanilla JavaScript, Bootstrap, and Firebase Realtime Database.

**This is the GitHub Pages version!** Uses only HTML, CSS, and JavaScript - no PHP required. Easily deployable to GitHub Pages or any static hosting service.

## 📋 Table of Contents

- [Features](#features)
- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Installation & Setup](#installation--setup)
- [Firebase Configuration](#firebase-configuration)
- [Deployment to GitHub Pages](#deployment-to-github-pages)
- [Usage](#usage)
- [Pages & Features](#pages--features)
- [API Integration](#api-integration)
- [Database Structure](#database-structure)
- [Technologies Used](#technologies-used)
- [Branch Information](#branch-information)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### User Authentication

- User registration with email validation
- Secure login with Firebase Authentication
- Session persistence
- User logout functionality

### Dashboard

- Welcome screen for authenticated users
- Display user statistics (collections count, diary entries count)
- Daily random cat facts from the Cat Fact API
- Quick access to all features

### 📔 Diary System

- Create, read, and delete diary entries
- Add mood tracking to entries
- Add tags for categorization
- Search and filter functionality
- Store entry date and time
- Responsive card-based layout

### 🐱 Cat Collection

- Browse a personal collection of saved cats
- View cat images and breed information
- Delete entries from collection
- Grid-based responsive layout
- Persistent storage on Firebase

### 🎲 Randomize Feature

- Fetch random cat images from The Cat API
- Display cat breed information
- Show accompanying cat facts
- Save favorite cats to personal collection
- Beautiful card-based UI

### 👤 User Profile

- View user information
- Account management
- Quick logout button

## 📁 Project Structure

```
ProjectCat/
├── index.html                        # Main entry point
├── README.md                         # Project documentation
├── assets/
│   ├── css/
│   │   └── style.css                # Global styles
│   └── js/
│       ├── config.js                # Firebase configuration
│       ├── auth.js                  # Authentication module
│       ├── db.js                    # Database operations module
│       ├── ui.js                    # UI utility functions
│       ├── router.js                # Client-side routing
│       ├── app.js                   # Main app initialization
│       └── pages/
│           ├── dashboard.js         # Dashboard page
│           ├── diary.js             # Diary management
│           ├── collection.js        # Cat collection
│           ├── randomize.js         # Random cat feature
│           └── profile.js           # User profile
└── config/ (OLD - PHP version)
   └── pages/ (OLD - PHP version)
```

## 🔧 Requirements

- Modern web browser (Chrome, Firefox, Safari, Edge)
- Internet connection
- No backend server required!
- Firebase account

## 🚀 Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/HitZax/ProjectCat.git
cd ProjectCat
git checkout github-pages
```

### 2. Firebase Configuration

1. **Create a Firebase Project:**
   - Go to [Firebase Console](https://console.firebase.google.com/)
   - Create a new project named "CatOperation" (or your preferred name)
   - Enable Realtime Database (with test mode for development)
   - Enable Authentication (Email/Password sign-in method)

2. **Get Your Firebase Configuration:**
   - In Firebase Console, go to Project Settings
   - Copy your web app configuration

3. **Update `assets/js/config.js`:**
   ```javascript
   const firebaseConfig = {
     apiKey: "YOUR_API_KEY",
     authDomain: "YOUR_PROJECT.firebaseapp.com",
     databaseURL: "https://YOUR_PROJECT.firebasedatabase.app",
     projectId: "YOUR_PROJECT_ID",
     storageBucket: "YOUR_PROJECT.appspot.com",
     messagingSenderId: "YOUR_MESSAGING_SENDER_ID",
     appId: "YOUR_APP_ID",
   };
   ```

### 3. The Cat API Configuration

1. **Sign up for The Cat API:**
   - Go to [The Cat API](https://thecatapi.com/)
   - Create an account and get your API key

2. **Update `assets/js/config.js`:**
   ```javascript
   window.catApiKey = "your_cat_api_key_here";
   ```

### 4. Local Testing

You can test locally by opening `index.html` in your browser or using a local server:

```bash
# Using Python 3
python -m http.server 8000

# Using Node.js (with http-server)
npx http-server
```

Then navigate to `http://localhost:8000`

## 📤 Deployment to GitHub Pages

### Option 1: Deploy from `github-pages` Branch

1. **Push to GitHub:**

   ```bash
   git add .
   git commit -m "Static site version for GitHub Pages"
   git push origin github-pages
   ```

2. **Configure GitHub Pages:**
   - Go to your repository Settings → Pages
   - Source: Deploy from a branch
   - Branch: `github-pages` / `/ (root)`
   - Save

3. **Access Your Site:**
   - Your app will be live at: `https://yourusername.github.io/ProjectCat/`

### Option 2: Deploy from `main` (or any branch)

1. Create a `docs/` folder or deploy to the root of a branch
2. Follow the same GitHub Pages settings
3. Update Firebase security rules to allow your domain

### Alternative Hosting Platforms

- **Netlify:** Drag & drop your folder or connect to GitHub
- **Vercel:** Import your GitHub repo
- **Firebase Hosting:** Deploy with Firebase CLI
- **Surge.sh:** Simple static hosting

## 📖 Usage

### Getting Started

1. **Navigate to your app URL**
   - Local: `http://localhost:8000`
   - GitHub Pages: `https://yourusername.github.io/ProjectCat/`

2. **Register an account**
   - Click "Register here" on the login page
   - Enter username, email, and password
   - Your account is securely stored in Firebase

3. **Login**
   - Enter your registered email and password
   - You'll be redirected to the dashboard

### Using Features

#### Dashboard

- View your statistics (diary entries, cats in collection)
- Read a random cat fact
- Quick navigation to other features

#### Diary

- **Create Entry**: Fill in title, content, mood, tags, and date
- **View Entries**: Browse all your diary entries in a clean list
- **Delete**: Remove entries you no longer want

#### Collection

- **Browse**: View all saved cats in a beautiful grid
- **Delete**: Remove cats from your collection
- Cats are automatically saved when you randomize

#### Randomize

- **Get Random Cat**: Fetch a random cat from The Cat API
- **View Info**: See breed information and cat facts
- **Save**: Click to add the cat to your collection

#### Profile

- View your account information
- Member since date
- Quick logout button

## 🔗 API Integration

### The Cat API

- **Endpoint**: `https://api.thecatapi.com/v1/images/search`
- **Features**: Random cat images, breed information
- **Authentication**: API key required
- **Sign up**: [thecatapi.com](https://thecatapi.com/)

### Cat Fact API

- **Endpoint**: `https://catfact.ninja/fact`
- **Features**: Random, interesting cat facts
- **Authentication**: Not required (public API)

## 📊 Database Structure (Firebase Realtime Database)

### Users Collection

```json
{
  "users": {
    "user_id": {
      "username": "string",
      "email": "string",
      "created_at": "ISO timestamp"
    }
  }
}
```

### Diary Collection

```json
{
  "diary": {
    "user_id": {
      "entry_id": {
        "title": "string",
        "content": "string",
        "mood": "string",
        "tags": "string",
        "entry_date": "YYYY-MM-DD",
        "created_at": "ISO timestamp",
        "updated_at": "ISO timestamp"
      }
    }
  }
}
```

### Collections

```json
{
  "collections": {
    "user_id": {
      "cat_id": {
        "image_url": "string",
        "breed_name": "string",
        "breed_info": "string",
        "fact": "string",
        "saved_at": "ISO timestamp"
      }
    }
  }
}
```

## 🛠 Technologies Used

- **Frontend**: HTML5, CSS3, Vanilla JavaScript (ES6+)
- **UI Framework**: Bootstrap 5
- **Backend/Database**: Firebase Realtime Database
- **Authentication**: Firebase Authentication
- **APIs**: The Cat API, Cat Fact API
- **Hosting**: GitHub Pages, Netlify, Vercel, or Firebase Hosting

## 🌿 Branch Information

### `main` Branch

- **Original PHP-based version**
- Requires PHP server (XAMPP, Vercel, etc.)
- Cannot be hosted on GitHub Pages
- Features: Same as GitHub Pages version but with PHP routing

### `github-pages` Branch (Current)

- **Static site version**
- Pure HTML, CSS, JavaScript
- Can be hosted on GitHub Pages, Netlify, Vercel, Firebase Hosting
- All features work identically
- No server required!

## 🔒 Security Notes

- **Firebase Security Rules**: Update before production
  ```json
  {
    "rules": {
      "users": {
        "$uid": {
          ".read": "$uid === auth.uid",
          ".write": "$uid === auth.uid"
        }
      },
      "diary": {
        "$uid": {
          ".read": "$uid === auth.uid",
          ".write": "$uid === auth.uid"
        }
      },
      "collections": {
        "$uid": {
          ".read": "$uid === auth.uid",
          ".write": "$uid === auth.uid"
        }
      }
    }
  }
  ```
- Keep API keys secure - consider using Firebase Hosting for automatic environment variable management
- Never commit sensitive keys to GitHub

## 🐛 Troubleshooting

### Firebase errors

- Verify credentials in `config.js`
- Check Firebase project is active
- Ensure Realtime Database is created
- Check Firebase Authentication is enabled

### Authentication not working

- Verify email/password sign-in is enabled in Firebase
- Check browser console for detailed error messages
- Clear browser cache and try again

### Cat images not loading

- Verify The Cat API key is correct
- Check if you've exceeded API rate limits
- Verify internet connection

### GitHub Pages not updating

- Wait 1-2 minutes for GitHub Pages to rebuild
- Check GitHub Actions for deployment status
- Clear browser cache and hard refresh (Ctrl+Shift+R)

## 📝 Future Enhancements

- [ ] Advanced search and filtering for diary
- [ ] Export diary entries as PDF
- [ ] Social sharing features
- [ ] Dark mode
- [ ] Multiple language support
- [ ] PWA support for offline access
- [ ] Cat breed recommendations based on preferences
- [ ] Recurring diary reminders
- [ ] User settings and preferences

## 🤝 Contributing

Contributions are welcome! Please feel free to submit pull requests or open issues for bugs and feature requests.

### Steps to contribute:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open source and available under the MIT License.

## 👨‍💻 Author

**HitZax** - [GitHub Profile](https://github.com/HitZax)

## ❤️ Acknowledgments

- [Firebase](https://firebase.google.com/) for real-time database and authentication
- [The Cat API](https://thecatapi.com/) for amazing cat images and data
- [Cat Fact API](https://catfact.ninja/) for interesting cat facts
- [Bootstrap](https://getbootstrap.com/) for responsive UI framework

---

**Made with ❤️ for cat lovers everywhere** 🐱✨

---

### Quick Links

- 🌐 [Live Demo](https://yourusername.github.io/ProjectCat/)
- 📖 [Firebase Documentation](https://firebase.google.com/docs)
- 🐱 [The Cat API Documentation](https://docs.thecatapi.com/)

## ✨ Features

### User Authentication

- User registration with email validation
- Secure login system with password hashing
- Session management
- User logout functionality

### Dashboard

- Welcome screen for authenticated users
- Display user statistics (collections count, diary entries count)
- Daily random cat facts from the Cat Fact API
- Quick access to all features

### 📔 Diary System

- Create, read, update, and delete diary entries
- Add mood tracking to entries
- Add tags for categorization
- Search diary entries
- Filter entries by mood
- Pagination support for large collections
- Store entry date and time

### 🐱 Cat Collection

- Browse a personal collection of saved cats
- View cat images and information
- Delete entries from collection
- Grid-based responsive layout
- Persistent storage of favorite cats

### 🎲 Randomize Feature

- Fetch random cat images from The Cat API
- Display cat breed information
- Show accompanying cat facts
- Save favorite cats to personal collection
- Beautiful card-based UI

### 👤 User Profile

- View and manage user information
- Update profile settings

## 📁 Project Structure

```
ProjectCat/
├── index.php                 # Main router file
├── README.md                 # Project documentation
├── assets/
│   ├── css/
│   │   └── style.css        # Custom styles
│   └── js/
│       └── script.js        # Client-side functionality
├── config/
│   ├── database.php         # Firebase database class
│   └── firebase.php         # Firebase configuration
├── includes/
│   ├── auth.php             # Authentication functions
│   ├── header.php           # HTML header & navigation
│   └── footer.php           # HTML footer
└── pages/
    ├── login.php            # Login page
    ├── register.php         # Registration page
    ├── dashboard.php        # User dashboard
    ├── diary.php            # Diary management
    ├── collection.php       # Cat collection
    ├── randomize.php        # Random cat feature
    └── profile.php          # User profile
```

## 🔧 Requirements

- PHP 7.4 or higher
- cURL extension enabled
- Modern web browser
- XAMPP or similar PHP development server

## 🚀 Installation

1. **Clone or extract the project**

   ```bash
   git clone https://github.com/HitZax/ProjectCat.git
   cd ProjectCat
   ```

2. **Place in web root**
   - For XAMPP: `C:\xampp\htdocs\ProjectCat\`
   - Or your web server's document root

3. **Install dependencies**
   - No PHP packages required (uses Firebase REST API)
   - Ensure cURL is enabled in PHP

4. **Start your web server**

   ```bash
   # XAMPP - Start Apache and MySQL from control panel
   # Or use PHP built-in server:
   php -S localhost:8000
   ```

5. **Access the application**
   - Open browser and navigate to: `http://localhost/ProjectCat/`

## ⚙️ Configuration

### Firebase Setup

1. **Create a Firebase project:**
   - Go to [Firebase Console](https://console.firebase.google.com/)
   - Create a new project named "CatOperation"
   - Enable Realtime Database

2. **Update Firebase credentials in `config/firebase.php`:**

   ```php
   $firebase_config = [
       'apiKey' => "YOUR_API_KEY",
       'authDomain' => "YOUR_PROJECT.firebaseapp.com",
       'databaseURL' => "https://YOUR_PROJECT.firebasedatabase.app/",
       'projectId' => "YOUR_PROJECT_ID"
   ];
   ```

3. **Get The Cat API key:**
   - Sign up at [The Cat API](https://thecatapi.com/)
   - Copy your API key and update in `pages/randomize.php`:
   ```php
   $api_key = 'your_cat_api_key_here';
   ```

### Environment Configuration

Edit `index.php` to set your timezone:

```php
date_default_timezone_set('Asia/Singapore'); // Change to your timezone
```

## 📖 Usage

### Getting Started

1. **Register an account**
   - Click "Register here" on the login page
   - Enter username, email, and password
   - Account is created in Firebase

2. **Login**
   - Enter your registered email and password
   - You'll be redirected to the dashboard

### Using Features

#### Dashboard

- View your statistics (total diary entries, cats in collection)
- Read a random cat fact
- Navigate to other features using the navbar

#### Diary

- **Create Entry**: Fill in title, content, mood, tags, and date
- **View Entries**: Browse all your diary entries
- **Search**: Search entries by title or content
- **Filter**: Filter by mood type
- **Edit**: Click on an entry to edit
- **Delete**: Remove entries you don't want

#### Collection

- **Browse**: View all saved cats from your collection
- **Delete**: Remove cats from your collection
- Beautiful grid layout with cat information

#### Randomize

- **Get Random Cat**: Click to fetch a random cat from The Cat API
- **View Info**: See breed information and cat facts
- **Save**: Add the cat to your personal collection

#### Profile

- View your account information
- Update profile settings

## 🔗 API Integration

### The Cat API

- **Endpoint**: `https://api.thecatapi.com/v1/images/search`
- **Features**: Random cat images, breed information
- **Authentication**: API key required

### Cat Fact API

- **Endpoint**: `https://catfact.ninja/fact`
- **Features**: Random cat facts
- **Authentication**: No authentication needed

## 📊 Database Structure

### Firebase Realtime Database

**Users Collection**

```json
{
  "users": {
    "user_id": {
      "username": "string",
      "email": "string",
      "password": "hashed_password",
      "created_at": "timestamp"
    }
  }
}
```

**Diary Collection**

```json
{
  "diary": {
    "user_id": {
      "entry_id": {
        "title": "string",
        "content": "string",
        "mood": "string",
        "tags": "string",
        "entry_date": "YYYY-MM-DD",
        "entry_time": "HH:MM",
        "created_at": "timestamp",
        "updated_at": "timestamp"
      }
    }
  }
}
```

**Collections**

```json
{
  "collections": {
    "user_id": {
      "cat_id": {
        "image_url": "string",
        "breed_name": "string",
        "breed_info": "string",
        "fact": "string",
        "saved_at": "timestamp"
      }
    }
  }
}
```

## 🛠 Technologies Used

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Bootstrap 5
- **Database**: Firebase Realtime Database
- **APIs**: The Cat API, Cat Fact API
- **HTTP Client**: cURL
- **Session Management**: PHP Sessions

## 🎨 Frontend Features

- Responsive Bootstrap 5 design
- Gradient backgrounds and modern styling
- Mobile-friendly navigation
- Smooth hover effects and transitions
- Interactive cards and forms
- Error handling with alert messages

## 🔒 Security

- Password hashing with PHP's `password_hash()` and `password_verify()`
- Session-based authentication
- Input validation and sanitization
- Email uniqueness checking
- HTML escaping for XSS prevention

## 🐛 Troubleshooting

### Login issues

- Ensure Firebase database is accessible
- Check API credentials in `config/firebase.php`
- Verify cURL is enabled in PHP

### Missing cat images

- Verify The Cat API key is valid
- Check internet connection
- API might be rate-limited

### Database connection errors

- Verify Firebase project is created
- Check database URL format
- Ensure API key has proper permissions

## 📝 Future Enhancements

- [ ] User authentication with JWT tokens
- [ ] Admin dashboard
- [ ] Cat breed recommendations
- [ ] Social sharing features
- [ ] Mobile app version
- [ ] Advanced search and filtering
- [ ] User settings and preferences
- [ ] Email notifications
- [ ] Two-factor authentication
- [ ] Cat adoption integration

## 🤝 Contributing

Contributions are welcome! Please feel free to submit pull requests or open issues for bugs and feature requests.

### Steps to contribute:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open source and available under the MIT License.

## 👨‍💻 Author

**HitZax** - [GitHub Profile](https://github.com/HitZax)

## ❤️ Acknowledgments

- [The Cat API](https://thecatapi.com/) for cat images and data
- [Cat Fact API](https://catfact.ninja/) for interesting cat facts
- [Bootstrap](https://getbootstrap.com/) for the responsive UI framework
- [Firebase](https://firebase.google.com/) for real-time database

---

**Made with ❤️ for cat lovers everywhere** 🐱✨
