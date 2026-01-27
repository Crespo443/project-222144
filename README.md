<p align="center">
  <h1 align="center">📝 Bloggr - Modern Blog Platform</h1>
  <p align="center">
    A feature-rich blog application built with Laravel 12 and Tailwind CSS
    <br />
    <a href="#features"><strong>Explore Features »</strong></a>
    <br />
    <br />
    <a href="#installation">Installation</a>
    ·
    <a href="#usage">Usage</a>
    ·
    <a href="#screenshots">Screenshots</a>
  </p>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.37.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/TailwindCSS-3.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

---

## 📖 About The Project

**Bloggr** is a full-featured modern blog platform that allows users to create, share, and interact with content. Built with Laravel 12 and styled with Tailwind CSS, it offers a seamless experience for both readers and writers with features like post creation, commenting, following, and more.

### ✨ Key Highlights

- 🎨 **Modern UI/UX** - Clean, responsive design with Tailwind CSS
- 👤 **User Profiles** - Customizable profiles with avatars and bio
- 📝 **Rich Content** - Create posts with images, categories, and formatted content
- 💬 **Engagement** - Comments, claps, and follow system
- 🔐 **Secure Authentication** - Session-based auth with role management
- 👨‍💼 **Admin Dashboard** - Complete admin panel for content management
- 📱 **Fully Responsive** - Works perfectly on all devices

---

## 🚀 Features

### For Users

- ✅ **Post Management**
    - Create, edit, and delete posts
    - Upload post images (optional)
    - Organize posts by genre (Technology, Education, Lifestyle, Business, Health)
    - Rich text content support

- ✅ **Social Features**
    - Follow/unfollow other users
    - Clap for posts (like system)
    - Comment on posts
    - View following feed

- ✅ **Profile System**
    - Customizable user profiles
    - Upload profile pictures (avatars)
    - Edit bio and personal information
    - View user statistics (posts, followers, following)

- ✅ **Account Management**
    - Update profile information
    - Change password with validation
    - Delete account (with cascade deletion)

### For Administrators

- ✅ **Admin Dashboard**
    - Overview statistics (users, posts, comments)
    - User management with role badges
    - Post management with stats
    - Comment moderation

- ✅ **Content Moderation**
    - Delete users (non-admin only)
    - Delete posts with related data
    - Remove comments
    - Search and filter functionality

---

## 🛠️ Tech Stack

| Technology          | Purpose                          |
| ------------------- | -------------------------------- |
| **Laravel 12**      | Backend PHP framework            |
| **Blade Templates** | Server-side templating           |
| **Tailwind CSS**    | Utility-first CSS framework      |
| **Alpine.js**       | Lightweight JavaScript framework |
| **MySQL**           | Relational database              |
| **Vite**            | Frontend build tool              |

---

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL 8.0+
- Web server (Apache/Nginx) or Laravel Valet/Laragon

---

## ⚙️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/bloggr.git
cd bloggr
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Environment Setup

Copy the example environment file and configure your database:

```bash
cp .env.example .env
```

Edit `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bloggr
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Create Storage Symlink

```bash
php artisan storage:link
```

### 7. Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

This will create:

- **Admin Account**: admin@blog.com / password
- **User 1**: user1@blog.com / password (John Doe)
- **User 2**: user2@blog.com / password (Jane Smith)
- Sample posts, comments, follows, and claps

### 8. Build Assets

```bash
npm run build
```

For development with hot reload:

```bash
npm run dev
```

### 9. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## 📱 Usage

### Default Login Credentials

| Role       | Email          | Password | Features                               |
| ---------- | -------------- | -------- | -------------------------------------- |
| **Admin**  | admin@blog.com | password | Full dashboard access, user management |
| **User 1** | user1@blog.com | password | Regular user with posts                |
| **User 2** | user2@blog.com | password | Regular user with posts                |

### User Features

1. **Creating a Post**
    - Navigate to "Create Post" from the navbar
    - Add title, content, genre, and optional image
    - Click "Publish" to share your post

2. **Editing Your Profile**
    - Click your name in the navbar → "Profile"
    - Update name, username, email, bio, or avatar
    - Change password in the same page

3. **Interacting with Content**
    - Clap on posts you like
    - Leave comments to engage with authors
    - Follow users to see their posts in your feed

### Admin Features

1. **Accessing Admin Dashboard**
    - Login with admin credentials
    - Navigate to `/admin/dashboard`

2. **Managing Content**
    - View all users, posts, and comments
    - Delete inappropriate content
    - Search and filter results
    - View engagement statistics

---

## 📁 Project Structure

```
bloggr/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── LoginController.php
│   │   │   ├── MenuController.php
│   │   │   ├── ProfileController.php
│   │   │   └── RegisterController.php
│   │   └── Middleware/
│   │       └── cekRole.php
│   └── Models/
│       ├── Clap.php
│       ├── Comment.php
│       ├── Follow.php
│       ├── Post.php
│       └── data_user_model.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── adminComments.blade.php
│       ├── adminDashboard.blade.php
│       ├── adminPosts.blade.php
│       ├── adminUsers.blade.php
│       ├── login.blade.php
│       ├── postCreate.blade.php
│       ├── postEdit.blade.php
│       ├── postIndex.blade.php
│       ├── postShow.blade.php
│       ├── profileEdit.blade.php
│       └── profileShow.blade.php
└── routes/
    └── web.php
```

---

## 🗄️ Database Schema

### Main Tables

| Table       | Description                                       |
| ----------- | ------------------------------------------------- |
| `data_user` | User accounts with roles, avatars, and profiles   |
| `posts`     | Blog posts with title, content, genre, and images |
| `comments`  | User comments on posts                            |
| `claps`     | Like system for posts                             |
| `follows`   | User follow relationships                         |
| `sessions`  | User session management                           |

### Relationships

- **User** has many Posts, Comments, Claps
- **Post** belongs to User, has many Comments and Claps
- **Comment** belongs to User and Post
- **Clap** belongs to User and Post
- **Follow** represents user relationships (follower ↔ following)

---

## 🎨 Features in Detail

### Post Genre System

Posts are categorized into 5 genres:

- 🖥️ **Technology** - Tech news, tutorials, programming
- 📚 **Education** - Learning resources, guides
- 🌟 **Lifestyle** - Personal stories, tips
- 💼 **Business** - Entrepreneurship, marketing
- 💚 **Health** - Wellness, fitness, medical

### Image Management

- **Post Images**: Stored in `storage/app/public/posts/`
- **Avatars**: Stored in `storage/app/public/avatars/`
- **Supported Formats**: JPG, PNG, GIF, WebP
- **Max Size**: 2MB per image
- **Automatic Deletion**: Old images removed when updated

### Security Features

- 🔒 Password hashing with bcrypt
- 🛡️ CSRF protection on all forms
- 👮 Role-based access control (User/Admin)
- 🚫 Admin accounts cannot be deleted
- ✅ Input validation on all forms
- 🔐 Session-based authentication

---

## 🔧 Configuration

### Storage Configuration

Ensure the `storage/app/public` directory is linked to `public/storage`:

```bash
php artisan storage:link
```

### File Permissions

Set proper permissions for storage and cache:

```bash
chmod -R 775 storage bootstrap/cache
```

---

## 🐛 Troubleshooting

### Common Issues

**Issue**: Images not displaying

- **Solution**: Run `php artisan storage:link` and check file permissions

**Issue**: 419 CSRF Token Mismatch

- **Solution**: Clear cache with `php artisan cache:clear` and refresh browser

**Issue**: Database connection error

- **Solution**: Check `.env` file database credentials

**Issue**: Avatar upload fails

- **Solution**: Ensure `storage/app/public/avatars` directory exists with write permissions

---

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Generate new `APP_KEY`
- [ ] Configure database credentials
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Run `npm run build`
- [ ] Set up proper file permissions
- [ ] Configure web server (Nginx/Apache)
- [ ] Enable HTTPS/SSL

---

## 📝 API Routes (Future Enhancement)

Currently, this application uses traditional web routes. Future versions may include:

- RESTful API endpoints
- API authentication with Sanctum
- Mobile app support
- Third-party integrations

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📜 License

This project is open-source and available under the [MIT License](LICENSE).

---

## 👨‍💻 Author

**Your Name**

- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

---

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - The PHP framework for web artisans
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript framework
- [Heroicons](https://heroicons.com) - Beautiful hand-crafted SVG icons

---

## 📞 Support

If you encounter any issues or have questions:

1. Check the [Troubleshooting](#troubleshooting) section
2. Open an issue on GitHub
3. Contact the maintainer

---

<p align="center">Made with ❤️ using Laravel</p>
<p align="center">⭐ Star this repo if you find it helpful!</p>
