# Prompt Suggestions for Better Code Generation

## When generating backend code:
"Follow the Laravel Controller → Service → Repository pattern. Use Form Request for validation. Use dependency injection. Return Inertia::render() for pages or redirect() for actions. Follow Laravel 12 structure."

## When generating Vue code:
"Use Vue 3 Composition API with <script setup lang='ts'>. Use TypeScript for props and types. Use Wayfinder for routing. Use Inertia Form component or useForm() for forms. Use Reka UI components for UI. Data comes from Inertia props, not API calls."

## When generating Inertia forms:
"Use Wayfinder to generate form action. Import controller action from @/actions/. Use <Form v-bind='action.form()'> or useForm() helper. Handle errors via Inertia's error bag."

## When generating new features:
"Follow the folder and architecture rules in .copilot/. Use Inertia.js patterns. Use TypeScript. Follow Laravel 12 conventions."
