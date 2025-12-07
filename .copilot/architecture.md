# Architecture Details

## Backend (Laravel + Inertia)
Controllers → Services → Repositories → Models

### Controllers:
- Thin layer
- No logic
- Use dependency injection
- Return `Inertia::render()` with props OR redirect with Inertia
- Use Form Requests for validation

### Services:
- Use meaningful functions: `createPost`, `toggleLike`, etc.
- Should not know about HTTP
- Return data/models that controller will pass to Inertia
- Dispatch events when needed

### Repositories:
- Encapsulate all Eloquent logic
- Reusable for all services
- Handle eager loading, pagination, complex queries

---

## Frontend (Vue 3 + Inertia + TypeScript)
Pages → Components → Composables

### Pages:
- Inertia page components in `resources/js/pages/`
- Receive props from backend
- Use layouts (AppLayout, AuthLayout, etc.)
- Handle user interactions and form submissions

### Components:
- UI building blocks in `resources/js/components/`
- Reusable, focused, and typed with TypeScript
- Use PrimeVue components when possible

### Composables:
- Reusable logic in `resources/js/composables/`
- Client-side logic, form handling, UI state
- NOT for API calls (Inertia handles that via forms/visits)

### Forms with Inertia:
- Use `<Form>` component or `useForm()` helper
- Forms automatically handle CSRF, method spoofing, errors
- Use Wayfinder for action URLs: `<Form v-bind="store.form()">`

### Routing:
- Use Wayfinder for type-safe routing
- Import from `@/routes/` for named routes
- Import from `@/actions/` for controller methods
- No need for Vue Router (Inertia handles navigation)
