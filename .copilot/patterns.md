# Code Patterns – Koraloff (Inertia.js)

## Laravel – Controller Pattern (Index - Show Inertia Page)
```php
public function index()
{
    return Inertia::render('posts/Index', [
        'posts' => $this->postService->getAllPosts(),
    ]);
}
```

## Laravel – Controller Pattern (Store - Create Resource)
```php
public function store(StorePostRequest $request)
{
    $post = $this->postService->create($request->validated());

    return redirect()->route('posts.show', $post)
        ->with('success', 'Post created successfully!');
}
```

## Laravel – Controller Pattern (Non-page Action)
```php
public function like(Post $post)
{
    $this->postService->toggleLike($post, auth()->user());

    return back();
}
```

## Laravel – Service Pattern
```php
public function create(array $data): Post
{
    $post = $this->postRepository->create([
        'user_id' => auth()->id(),
        ...$data,
    ]);

    event(new PostCreated($post));

    return $post;
}

public function toggleLike(Post $post, User $user): bool
{
    return $this->postRepository->toggleLike($post, $user);
}
```

## Laravel – Repository Pattern
```php
public function create(array $data): Post
{
    return Post::create($data);
}

public function getAllPosts(int $perPage = 15)
{
    return Post::with(['user', 'likes', 'comments'])
        ->latest()
        ->paginate($perPage);
}

public function toggleLike(Post $post, User $user): bool
{
    if ($post->likes()->where('user_id', $user->id)->exists()) {
        $post->likes()->detach($user->id);
        return false;
    }

    $post->likes()->attach($user->id);
    return true;
}
```

## Vue – Page Component Pattern (with TypeScript)
```vue
<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import PostCard from '@/components/PostCard.vue'
import { type Post } from '@/types'
import { Head } from '@inertiajs/vue3'

defineProps<{
    posts: Post[]
}>()
</script>

<template>
    <Head title="Posts" />
    
    <AppLayout>
        <div class="space-y-4">
            <PostCard v-for="post in posts" :key="post.id" :post="post" />
        </div>
    </AppLayout>
</template>
```

## Vue – Form with Inertia (using Wayfinder)
```vue
<script setup lang="ts">
import { store } from '@/actions/App/Http/Controllers/PostController'
import { Form } from '@inertiajs/vue3'
import { ref } from 'vue'

const title = ref('')
const content = ref('')
</script>

<template>
    <Form v-bind="store.form()" #default="{ errors, processing }">
        <input v-model="title" name="title" type="text" />
        <div v-if="errors.title" class="error">{{ errors.title }}</div>
        
        <textarea v-model="content" name="content" />
        <div v-if="errors.content" class="error">{{ errors.content }}</div>
        
        <button type="submit" :disabled="processing">
            {{ processing ? 'Creating...' : 'Create Post' }}
        </button>
    </Form>
</template>
```

## Vue – Non-form Action with Wayfinder
```vue
<script setup lang="ts">
import { like } from '@/actions/App/Http/Controllers/PostController'
import { router } from '@inertiajs/vue3'
import { type Post } from '@/types'

defineProps<{
    post: Post
}>()

function handleLike(postId: number) {
    router.post(like.url(postId))
}
</script>

<template>
    <button @click="handleLike(post.id)">
        Like ({{ post.likes_count }})
    </button>
</template>
```

## Vue – Composable Pattern (Client-side logic)
```typescript
import { ref } from 'vue'

export function useImagePreview() {
    const preview = ref<string | null>(null)

    function loadPreview(file: File) {
        const reader = new FileReader()
        reader.onload = (e) => {
            preview.value = e.target?.result as string
        }
        reader.readAsDataURL(file)
    }

    function clearPreview() {
        preview.value = null
    }

    return { preview, loadPreview, clearPreview }
}
```
