<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import Button from 'primevue/button'
import Dropdown from 'primevue/dropdown'
import FileUpload, { type FileUploadSelectEvent } from 'primevue/fileupload'
import Textarea from 'primevue/textarea'
import { ref } from 'vue'

const form = useForm({
    type: 'image' as 'image' | 'video' | 'gif' | 'article',
    content: '',
    media: null as File | null,
})

const postTypes = [
    { label: 'Image', value: 'image' },
    { label: 'Video', value: 'video' },
    { label: 'GIF', value: 'gif' },
    { label: 'Article', value: 'article' },
]

const mediaPreview = ref<string | null>(null)

function handleMediaSelect(event: FileUploadSelectEvent) {
    const file = event.files[0]
    if (file) {
        form.media = file

        // Create preview
        const reader = new FileReader()
        reader.onload = (e) => {
            mediaPreview.value = e.target?.result as string
        }
        reader.readAsDataURL(file)
    }
}

function removeMedia() {
    form.media = null
    mediaPreview.value = null
}

function submit() {
    // form.post(route('posts.store'))
    console.log('Submitting:', form.data())
}
</script>

<template>
    <div class="space-y-4">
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
            :placeholder="
                form.type === 'article'
                    ? 'Write your article...'
                    : 'What\'s on your mind?'
            "
            class="w-full"
            :invalid="!!form.errors.content"
        />
        <small v-if="form.errors.content" class="text-red-500">
            {{ form.errors.content }}
        </small>

        <div v-if="form.type !== 'article'">
            <FileUpload
                v-if="!mediaPreview"
                mode="basic"
                :accept="form.type === 'video' ? 'video/*' : 'image/*,image/gif'"
                :max-file-size="10000000"
                choose-label="Choose Media"
                @select="handleMediaSelect"
            />

            <div v-else class="relative">
                <img
                    v-if="form.type === 'image' || form.type === 'gif'"
                    :src="mediaPreview"
                    alt="Preview"
                    class="w-full rounded-lg"
                />
                <video
                    v-if="form.type === 'video'"
                    :src="mediaPreview"
                    controls
                    class="w-full rounded-lg"
                />
                <Button
                    icon="pi pi-times"
                    severity="danger"
                    rounded
                    class="absolute top-2 right-2"
                    @click="removeMedia"
                />
            </div>
        </div>

        <div class="flex justify-end gap-2">
            <Button
                label="Cancel"
                severity="secondary"
                outlined
                @click="form.reset()"
            />
            <Button
                type="submit"
                label="Post"
                icon="pi pi-send"
                :loading="form.processing"
                :disabled="!form.content && !form.media"
                @click="submit"
            />
        </div>
    </div>
</template>
