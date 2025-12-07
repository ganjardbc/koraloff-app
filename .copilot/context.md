# Copilot Project Context – Koraloff

Koraloff adalah aplikasi sosial media hiburan dengan fitur:
- Media posting (video, gambar, gif, artikel)
- Likes
- Comments
- Bookmarks
- Explore feed
- Follow & Unfollow
- Notifications (Realtime)
- User profile & bio

## Tech Stack
- Laravel 12 (Backend)
- Inertia.js v2 (Bridge between Laravel & Vue)
- Vue 3 (Composition API) (Frontend)
- Laravel Fortify (Authentication)
- Laravel Wayfinder (Type-safe routing)
- MySQL / SQLite
- Laravel Sanctum (SPA Authentication)
- Laravel Echo + Pusher (Realtime)
- Vite 7
- TailwindCSS v4
- TypeScript
- PrimeVue (UI Component Library)

---

# Architecture Rules
1. Backend mengikuti arsitektur:
- Controller → Service → Repository → Model

2. Controller hanya menangani:
- Validasi Request (Form Request)
- Memanggil Service
- Return Inertia::render() atau redirect

3. Service Layer menangani:
- Business logic utama
- Menggabungkan beberapa repository
- Dispatch events

4. Repository Layer menangani:
- Interaksi database (CRUD)
- Query kompleks

5. Frontend mengikuti arsitektur:
- Pages → Components → Composables → (Minimal Pinia if needed)

6. Vue selalu menggunakan **Composition API** dengan `<script setup>` dan **TypeScript**.

7. Gunakan Composables (`useSomething.ts`) untuk logic yang reusable.

8. Gunakan Pinia hanya jika benar-benar perlu state global (Inertia handles most state via props).

9. Gunakan **Wayfinder** untuk type-safe routing, import dari `@/routes` atau `@/actions`.

10. Gunakan naming convention berikut:
- Controller: `SomethingController`
- Service: `SomethingService`
- Repository: `SomethingRepository`
- Composable: `useSomething.ts`
- Component: `SomethingCard.vue`
- Page: `Something.vue` (di `resources/js/pages/`)

---

# Goal
Copilot harus menghasilkan:
- Code konsisten
- File sesuai struktur
- Mengikuti pattern architecture
- Mudah di-maintain dan scalable
