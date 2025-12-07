# Database Schema – Koraloff

## Tables Overview

### users
Primary user table with authentication and profile information.

**Columns:**
- `id` - Primary key
- `name` - User's display name
- `username` - Unique username
- `email` - Email address (unique)
- `password` - Hashed password
- `bio` - User biography
- `avatar` - Avatar image path
- `banner` - Profile banner image path
- `location` - User location
- `website` - User website URL
- `followers_count` - Cached followers count
- `following_count` - Cached following count
- `posts_count` - Cached posts count
- `email_verified_at`
- `two_factor_secret`
- `two_factor_recovery_codes`
- `two_factor_confirmed_at`
- `remember_token`
- `timestamps`

**Indexes:**
- Unique on `email`
- Unique on `username`

---

### posts
Main content table for images, videos, gifs, and articles.

**Columns:**
- `id` - Primary key
- `user_id` - Foreign key to users (cascade delete)
- `type` - Enum: 'image', 'video', 'gif', 'article'
- `content` - Text content (nullable)
- `media_url` - Media file path (nullable)
- `media_thumbnail` - Thumbnail path (nullable)
- `likes_count` - Cached likes count
- `comments_count` - Cached comments count
- `bookmarks_count` - Cached bookmarks count
- `timestamps`

**Indexes:**
- `user_id`, `created_at` (composite)
- `created_at`

---

### likes
Pivot table for post likes.

**Columns:**
- `id` - Primary key
- `user_id` - Foreign key to users (cascade delete)
- `post_id` - Foreign key to posts (cascade delete)
- `timestamps`

**Indexes:**
- Unique on `user_id`, `post_id` (composite)
- `post_id`

---

### comments
Comments on posts with support for nested replies.

**Columns:**
- `id` - Primary key
- `user_id` - Foreign key to users (cascade delete)
- `post_id` - Foreign key to posts (cascade delete)
- `parent_id` - Foreign key to comments (nullable, cascade delete) for replies
- `content` - Comment text
- `timestamps`

**Indexes:**
- `post_id`, `created_at` (composite)
- `parent_id`

---

### bookmarks
Pivot table for saved posts.

**Columns:**
- `id` - Primary key
- `user_id` - Foreign key to users (cascade delete)
- `post_id` - Foreign key to posts (cascade delete)
- `timestamps`

**Indexes:**
- Unique on `user_id`, `post_id` (composite)
- `user_id`, `created_at` (composite)

---

### follows
Pivot table for user follow relationships.

**Columns:**
- `id` - Primary key
- `follower_id` - Foreign key to users (who follows)
- `following_id` - Foreign key to users (being followed)
- `timestamps`

**Indexes:**
- Unique on `follower_id`, `following_id` (composite)
- `following_id`

---

### notifications
User notifications for likes, comments, and follows.

**Columns:**
- `id` - Primary key
- `user_id` - Foreign key to users (recipient)
- `from_user_id` - Foreign key to users (sender)
- `type` - Enum: 'like', 'comment', 'follow'
- `notifiable_type` - Polymorphic type
- `notifiable_id` - Polymorphic ID
- `data` - JSON data (nullable)
- `read_at` - Timestamp when notification was read (nullable)
- `timestamps`

**Indexes:**
- `user_id`, `read_at`, `created_at` (composite)

---

## Relationships

### User Model
- `hasMany` posts
- `hasMany` comments
- `belongsToMany` likedPosts (through likes)
- `belongsToMany` bookmarkedPosts (through bookmarks)
- `belongsToMany` followers (through follows, follower_id)
- `belongsToMany` following (through follows, following_id)
- `hasMany` notifications (received)
- `hasMany` sentNotifications (sent)

### Post Model
- `belongsTo` user
- `hasMany` comments
- `belongsToMany` likes (users through likes)
- `belongsToMany` bookmarks (users through bookmarks)
- `morphMany` notifications

### Comment Model
- `belongsTo` user
- `belongsTo` post
- `belongsTo` parent (self-referencing)
- `hasMany` replies (self-referencing)
- `morphMany` notifications

### Like Model
- `belongsTo` user
- `belongsTo` post

### Bookmark Model
- `belongsTo` user
- `belongsTo` post

### Follow Model
- `belongsTo` follower (User)
- `belongsTo` following (User)

### Notification Model
- `belongsTo` user
- `belongsTo` fromUser (User)
- `morphTo` notifiable

---

## Counter Caching Strategy

To maintain performance, we use counter caching for:

- `users.followers_count`
- `users.following_count`
- `users.posts_count`
- `posts.likes_count`
- `posts.comments_count`
- `posts.bookmarks_count`

These should be updated via model observers or in service layer methods.
