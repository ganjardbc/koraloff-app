# 🎉 Koraloff – Fullstack Social Media App

**Laravel 12 + Vue 3 + Inertia + MySQL + Sanctum + Pinia**

Koraloff adalah aplikasi sosial media hiburan tempat pengguna bisa berbagi konten berupa **video, gambar, gif, dan artikel**, serta fitur interaksi lengkap seperti:

- Likes
- Comments
- Bookmarks
- Explore feed
- Follow / Unfollow
- Profile bio
- Notifications (Realtime)

Tujuan repo ini adalah menjadi **kode dasar fullstack modern** serta contoh arsitektur clean untuk Laravel + Vue 3 SPA.


## 🚀 Tech Stack

### Backend
- Laravel 12
- Inertia.js
- Laravel Sanctum (SPA Authentication)
- Service Layer Pattern
- Repository Pattern
- Eloquent ORM
- Laravel Events & Notifications
- Laravel Storage (Local / S3)

### Frontend
- Vue 3 (Composition API)
- Inertia.js
- Pinia
- Vite
- TailwindCSS v4
- TypeScript
- PrimeVue (UI library)

### Database
- MySQL / PostgreSQL

### Realtime
- Laravel Echo
- Pusher



## 🧱 Architecture Overview

### Backend Architecture

**Controller → Service → Repository → Model**

- **Controller**: Validasi request (Form Requests) dan pemanggilan service layer
- **Service**: Business logic utama, menggabungkan beberapa repository, dispatch events
- **Repository**: Akses database, CRUD model, query kompleks

### Frontend Architecture

**Pages → Components → Composables → Stores → API Services**

- **Pages**: Halaman utama aplikasi
- **Components**: Reusable component seperti PostCard, CommentList, dll
- **Composables**: Logic reusable menggunakan Composition API (misal: `usePosts`, `useAuth`, `useUpload`)
- **Pinia Store**: Global state (Auth, Posts, User Profile)
- **API Services**: Wrapper untuk fetch dari backend



## 📁 Project Structure

### Backend (Laravel)

```
app/
  Http/
    Controllers/
      Auth/
      Post/
      Comment/
      Follow/
    Middleware/
    Requests/
  Models/
  Services/
    PostService.php
    CommentService.php
    NotificationService.php
  Repositories/
    PostRepository.php
    UserRepository.php
    CommentRepository.php
  Events/
  Notifications/
  Traits/
routes/
  api.php
  web.php
database/
  migrations/
  seeders/
storage/
```

### Frontend (Vue 3 + Inertia)

```
resources/
  js/
    pages/
      home/
      explore/
      auth/
      profile/
    components/
      posts/
      comments/
      layout/
      ui/
    composables/
      useAuth.js
      usePosts.js
      useUpload.js
    stores/
      auth.js
      posts.js
      user.js
    actions/
      auth.js
      posts.js
      comments.js
      user.js
    types/
    layouts/
    app.ts
  css/
    app.css
```



## 🔧 Coding Conventions

### Backend – Laravel

**Controller Example**

```php
public function store(CreatePostRequest $request)
{
    return $this->postService->create($request->validated());
}
```

**Service Example**

```php
public function create(array $data)
{
    return $this->postRepository->create($data);
}
```

**Repository Example**

```php
public function create(array $data)
{
    return Post::create($data);
}
```

### Frontend – Vue 3 Composition API

**Composable Example**

```javascript
export function usePosts() {
  const posts = ref([])

  async function fetchPosts() {
    posts.value = await api.get('/posts')
  }

  return { posts, fetchPosts }
}
```

**Pinia Store Example**

```javascript
export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(null)

  function setUser(data) {
    user.value = data
  }

  return { user, token, setUser }
})
```



## 📚 Features

### Authentication
- Register
- Login
- Logout
- Forgot password
- Session via Sanctum

### Posts
- Upload media (image, video, gif)
- Article posting
- Like / Unlike
- Bookmark
- Edit/Delete
- Explore feed
- Trending
- Infinite scroll

### Comments
- Add comment
- Get comments

### Follow System
- Follow
- Unfollow
- Followers list
- Following list

### Profile
- Bio
- Avatar
- Banner
- User posts
- Bookmarked posts

### Notifications
- Like
- Comment
- Follow
- Realtime via Echo & Pusher



## 📡 API Contract

### Auth

```
POST /auth/register
POST /auth/login
POST /auth/logout
GET  /auth/user
```

### Posts

```
GET    /posts
POST   /posts
GET    /posts/{id}
DELETE /posts/{id}
POST   /posts/{id}/like
POST   /posts/{id}/bookmark
GET    /posts/explore
```

### Comments

```
POST /posts/{id}/comments
GET  /posts/{id}/comments
```

### Follow

```
POST   /users/{id}/follow
DELETE /users/{id}/unfollow
```

### Notifications

```
GET  /notifications
POST /notifications/mark-read
```



## 🗄 Database Schema Overview

### Users
- id
- name
- username
- email
- password
- bio
- avatar
- banner

### Posts
- id
- user_id
- type
- content
- media_url
- created_at

### Likes
- id
- post_id
- user_id

### Bookmarks
- id
- post_id
- user_id

### Comments
- id
- post_id
- user_id
- text

### Follows
- follower_id
- following_id

### Notifications
- user_id
- type
- data



## 🔌 Realtime Flow

### Events
- PostLiked
- PostCommented
- UserFollowed

### Broadcasting Channels

```
notifications.{userId}
posts
```



## 🧩 Development Guidelines

Saat menggunakan Copilot atau AI assistant untuk coding project ini:

**Tech Stack:**
- Laravel 12 using Controllers → Services → Repositories
- Sanctum SPA Authentication
- Vue 3 Composition API + Pinia + Inertia.js
- MySQL Database
- Laravel Echo + Pusher for realtime

**Rules:**
- Follow project folder structure exactly
- Use Service and Repository layers for backend logic
- Use Composition API pattern for Vue
- Use clean, readable, scalable code
- Follow all API contracts
- Use descriptive naming conventions
- Keep components small and focused



## 🗺 Roadmap

### Backend
- [ ] Auth Module
- [ ] Post Module
- [ ] Likes
- [ ] Bookmarks
- [ ] Comments
- [ ] Follow System
- [ ] Notifications
- [ ] Realtime Broadcasting

### Frontend
- [ ] Auth Pages
- [ ] Home Feed
- [ ] Explore
- [ ] Post Detail
- [ ] Notifications Page
- [ ] Profile Page
- [ ] Upload Page


## 📄 License

MIT License

## ❤️ Author

**Koraloff** – Laravel + Vue Fullstack Social Media App
