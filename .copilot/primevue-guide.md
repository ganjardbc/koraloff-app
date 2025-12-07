# PrimeVue Integration Guide

## Overview
Koraloff menggunakan **PrimeVue** sebagai UI component library. PrimeVue menyediakan 90+ components yang siap pakai dengan theme system yang powerful.

## Installation
PrimeVue sudah terinstall dan configured di project ini dengan Aura theme preset.

```bash
npm install primevue primeicons
```

## Configuration
PrimeVue dikonfigurasi di `resources/js/app.ts` dengan:
- Theme: Aura preset
- Dark mode support via `.dark` class
- CSS Layer ordering untuk compatibility dengan Tailwind

## Usage in Components

### Import Individual Components
```vue
<script setup lang="ts">
import Button from 'primevue/button'
import InputText from 'primevue/inputtext'
import Card from 'primevue/card'
</script>

<template>
    <Card>
        <template #title>Welcome</template>
        <template #content>
            <InputText v-model="value" placeholder="Enter text" />
            <Button label="Submit" icon="pi pi-check" />
        </template>
    </Card>
</template>
```

### Common Components for Koraloff

**Forms:**
- `InputText` - Text input
- `Textarea` - Multi-line text
- `Password` - Password input
- `InputNumber` - Numeric input
- `Dropdown` - Select dropdown
- `MultiSelect` - Multiple selection
- `AutoComplete` - Autocomplete
- `Checkbox` - Checkbox
- `RadioButton` - Radio button
- `FileUpload` - File upload

**Layout:**
- `Card` - Card container
- `Panel` - Collapsible panel
- `Divider` - Divider line
- `ScrollPanel` - Scrollable container
- `Splitter` - Resizable panels

**Data Display:**
- `DataView` - List/grid view for posts
- `Avatar` - User avatar
- `Badge` - Notification badge
- `Chip` - Tags/labels
- `Tag` - Status tags
- `Timeline` - Activity timeline
- `Skeleton` - Loading skeleton

**Buttons & Navigation:**
- `Button` - Standard button
- `SpeedDial` - Floating action button
- `Menu` - Context menu
- `Menubar` - Top navigation
- `TabMenu` - Tab navigation
- `Steps` - Step indicator

**Overlay:**
- `Dialog` - Modal dialog
- `Sidebar` - Side panel
- `OverlayPanel` - Popup panel
- `Toast` - Notification toast
- `ConfirmDialog` - Confirmation dialog

**Media:**
- `Image` - Image with preview
- `Galleria` - Image gallery
- `Carousel` - Image carousel

## Example: Post Card Component

```vue
<script setup lang="ts">
import { type Post } from '@/types'
import Avatar from 'primevue/avatar'
import Button from 'primevue/button'
import Card from 'primevue/card'
import Image from 'primevue/image'

defineProps<{
    post: Post
}>()

const emit = defineEmits<{
    like: []
    comment: []
    bookmark: []
}>()
</script>

<template>
    <Card>
        <template #header>
            <div class="flex items-center gap-3 p-4">
                <Avatar
                    :image="post.user.avatar"
                    :label="post.user.name[0]"
                    shape="circle"
                />
                <div>
                    <p class="font-semibold">{{ post.user.name }}</p>
                    <p class="text-sm text-muted-color">@{{ post.user.username }}</p>
                </div>
            </div>
        </template>

        <template #content>
            <p class="mb-3">{{ post.content }}</p>
            <Image v-if="post.media_url" :src="post.media_url" preview />
        </template>

        <template #footer>
            <div class="flex gap-2">
                <Button
                    icon="pi pi-heart"
                    :label="post.likes_count.toString()"
                    text
                    @click="emit('like')"
                />
                <Button
                    icon="pi pi-comment"
                    :label="post.comments_count.toString()"
                    text
                    @click="emit('comment')"
                />
                <Button
                    icon="pi pi-bookmark"
                    text
                    @click="emit('bookmark')"
                />
            </div>
        </template>
    </Card>
</template>
```

## Example: Create Post Form

```vue
<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { store } from '@/actions/App/Http/Controllers/PostController'
import Button from 'primevue/button'
import Dropdown from 'primevue/dropdown'
import FileUpload from 'primevue/fileupload'
import Textarea from 'primevue/textarea'

const form = useForm({
    type: 'image',
    content: '',
    media: null as File | null,
})

const postTypes = [
    { label: 'Image', value: 'image' },
    { label: 'Video', value: 'video' },
    { label: 'GIF', value: 'gif' },
    { label: 'Article', value: 'article' },
]

function submit() {
    form.post(store.url())
}
</script>

<template>
    <form @submit.prevent="submit" class="space-y-4">
        <Dropdown
            v-model="form.type"
            :options="postTypes"
            option-label="label"
            option-value="value"
            placeholder="Select post type"
            class="w-full"
        />

        <Textarea
            v-model="form.content"
            rows="5"
            placeholder="What's on your mind?"
            class="w-full"
        />

        <FileUpload
            v-if="form.type !== 'article'"
            mode="basic"
            accept="image/*,video/*"
            :max-file-size="10000000"
            @select="form.media = $event.files[0]"
        />

        <Button
            type="submit"
            label="Post"
            icon="pi pi-send"
            :loading="form.processing"
        />
    </form>
</template>
```

## Icons
PrimeVue uses PrimeIcons. Common icons:

```
pi pi-heart          - Like
pi pi-heart-fill     - Liked
pi pi-comment        - Comment
pi pi-bookmark       - Bookmark
pi pi-bookmark-fill  - Bookmarked
pi pi-share-alt      - Share
pi pi-user           - User
pi pi-users          - Followers
pi pi-bell           - Notifications
pi pi-search         - Search
pi pi-home           - Home
pi pi-compass        - Explore
pi pi-cog            - Settings
pi pi-sign-out       - Logout
pi pi-plus           - Add
pi pi-times          - Close
pi pi-check          - Confirm
pi pi-send           - Send
pi pi-image          - Image
pi pi-video          - Video
```

Browse all icons: https://primevue.org/icons

## Theme Customization
Theme configured in `app.ts` using Aura preset. Supports automatic dark mode via `.dark` class selector.

## Best Practices

1. **Import only what you need** - Tree-shakable, import individual components
2. **Use TypeScript** - All PrimeVue components are fully typed
3. **Leverage slots** - Use named slots for flexible layouts
4. **Icons** - Use PrimeIcons for consistency
5. **Responsive** - Most components are responsive by default
6. **Accessibility** - PrimeVue components follow WCAG standards

## Resources
- Documentation: https://primevue.org
- Icons: https://primevue.org/icons
- Themes: https://primevue.org/theming
- Templates: https://primevue.org/templates
