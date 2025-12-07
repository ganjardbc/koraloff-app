# Routes Contract – Koraloff (Inertia.js)

## Auth (Laravel Fortify)
These are handled by Fortify automatically:
- GET  /login (Inertia page)
- POST /login
- GET  /register (Inertia page)
- POST /register
- POST /logout
- GET  /forgot-password (Inertia page)
- POST /forgot-password
- GET  /reset-password/{token} (Inertia page)
- POST /reset-password
- GET  /verify-email (Inertia page)
- GET  /two-factor-challenge (Inertia page)
- POST /two-factor-challenge

## Posts
GET    /posts (Inertia page - home feed)
GET    /posts/create (Inertia page - create form)
POST   /posts (store new post)
GET    /posts/{post} (Inertia page - post detail)
GET    /posts/{post}/edit (Inertia page - edit form)
PATCH  /posts/{post} (update post)
DELETE /posts/{post} (delete post)

POST   /posts/{post}/like (toggle like)
POST   /posts/{post}/bookmark (toggle bookmark)

GET    /explore (Inertia page - explore feed)

## Comments
POST   /posts/{post}/comments (add comment)
DELETE /comments/{comment} (delete comment)

## Follow
POST   /users/{user}/follow (follow user)
DELETE /users/{user}/follow (unfollow user)

## Profile
GET    /users/{user} (Inertia page - user profile)
GET    /users/{user}/followers (Inertia page - followers list)
GET    /users/{user}/following (Inertia page - following list)

## Notifications
GET    /notifications (Inertia page)
POST   /notifications/mark-read
POST   /notifications/{notification}/mark-read

## Settings (Already implemented)
GET    /settings/profile (Inertia page)
PATCH  /settings/profile
DELETE /settings/profile
GET    /settings/password (Inertia page)
PUT    /settings/password
GET    /settings/appearance (Inertia page)
GET    /settings/two-factor (Inertia page)  
