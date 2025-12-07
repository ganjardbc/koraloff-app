# Copilot Rules – MUST Follow

These rules override all other suggestions.

---

## Laravel + Inertia Rules
- DO NOT place business logic inside controllers.
- All logic must go into Services.
- All database logic must go into Repositories.
- Use Form Requests for validation.
- Controllers must return `Inertia::render()` for pages OR `redirect()` / `back()` for actions.
- DO NOT return JSON responses (Inertia handles data via props).
- Follow Laravel 12 structure (no `app/Http/Kernel.php`, use `bootstrap/app.php`).

---

## Vue 3 + TypeScript + Inertia Rules
- Composition API only with `<script setup lang="ts">`.
- No Options API.
- Use TypeScript for all Vue files.
- Use Composables for reusable client-side logic ONLY.
- DO NOT use composables for API calls (Inertia handles that).
- Use Pinia ONLY if you really need global state (most state comes via Inertia props).
- Keep components small and focused.
- Use PrimeVue components when building UI.

---

## Naming Conventions
- Controllers = `PostController.php`
- Services = `PostService.php`
- Repositories = `PostRepository.php`
- Form Requests = `StorePostRequest.php`, `UpdatePostRequest.php`
- Vue Pages = `Index.vue`, `Show.vue`, `Create.vue`, `Edit.vue`
- Vue Components = `PostCard.vue`, `CommentList.vue`
- Composables = `useImagePreview.ts`, `useInfiniteScroll.ts`
- Types = `types/index.ts` or `types/models.ts`

---

## File Structure
Copilot must respect:

**Backend:**
```
app/
  Http/
    Controllers/
      PostController.php
    Requests/
      Post/
        StorePostRequest.php
  Services/
    PostService.php
  Repositories/
    PostRepository.php
  Models/
    Post.php
```

**Frontend:**
```
resources/js/
  pages/
    posts/
      Index.vue
      Show.vue
      Create.vue
  components/
    PostCard.vue
  composables/
    useImagePreview.ts
  layouts/
    AppLayout.vue
  types/
    index.ts
```

Never place unrelated code in random folders.

---

## Inertia + Wayfinder Rules
- Use Wayfinder for ALL routing and form actions.
- Import routes from `@/routes/` for named routes.
- Import controller actions from `@/actions/`.
- Use `<Form v-bind="action.form()">` for forms.
- Use `router.visit()` or `router.post()` for programmatic navigation.
- Use `<Link>` component for navigation links.
- NO axios, NO fetch, NO manual API calls (Inertia handles everything).

---

## Testing Rules
- Use Pest for all tests.
- Feature tests for controllers using `php artisan make:test --pest`.
- Use factories for test data.
- Test happy paths, error paths, and edge cases.
- Run tests with filters: `php artisan test --filter=testName`.
