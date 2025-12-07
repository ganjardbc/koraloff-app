<script setup lang="ts">
import { type Post } from '@/types'
import { router } from '@inertiajs/vue3'
import Avatar from 'primevue/avatar'
import Button from 'primevue/button'
import Card from 'primevue/card'
import Image from 'primevue/image'

const props = defineProps<{
    post: Post
}>()

const emit = defineEmits<{
    like: []
    comment: []
    bookmark: []
}>()

function handleLike() {
    emit('like')
}

function handleComment() {
    emit('comment')
}

function handleBookmark() {
    emit('bookmark')
}

function formatDate(date: string) {
    return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    })
}
</script>

<template>
    <Card class="mb-4">
        <template #header>
            <div class="flex items-center gap-3 p-4">
                <Avatar
                    v-if="post.user.avatar"
                    :image="post.user.avatar"
                    shape="circle"
                    size="large"
                />
                <Avatar
                    v-else
                    :label="post.user.name[0]"
                    shape="circle"
                    size="large"
                />
                <div class="flex-1">
                    <p class="font-semibold">{{ post.user.name }}</p>
                    <p class="text-sm text-muted-color">
                        @{{ post.user.username }} · {{ formatDate(post.created_at) }}
                    </p>
                </div>
            </div>
        </template>

        <template #content>
            <p v-if="post.content" class="mb-3 whitespace-pre-wrap">
                {{ post.content }}
            </p>

            <Image
                v-if="post.type === 'image' && post.media_url"
                :src="post.media_url"
                :alt="post.content || 'Post image'"
                preview
                class="w-full rounded-lg"
            />

            <video
                v-if="post.type === 'video' && post.media_url"
                :src="post.media_url"
                :poster="post.media_thumbnail || undefined"
                controls
                class="w-full rounded-lg"
            />

            <img
                v-if="post.type === 'gif' && post.media_url"
                :src="post.media_url"
                :alt="post.content || 'Post gif'"
                class="w-full rounded-lg"
            />
        </template>

        <template #footer>
            <div class="flex items-center gap-2">
                <Button
                    :icon="post.is_liked ? 'pi pi-heart-fill' : 'pi pi-heart'"
                    :label="post.likes_count.toString()"
                    :severity="post.is_liked ? 'danger' : 'secondary'"
                    text
                    @click="handleLike"
                />
                <Button
                    icon="pi pi-comment"
                    :label="post.comments_count.toString()"
                    severity="secondary"
                    text
                    @click="handleComment"
                />
                <Button
                    :icon="post.is_bookmarked ? 'pi pi-bookmark-fill' : 'pi pi-bookmark'"
                    :severity="post.is_bookmarked ? 'primary' : 'secondary'"
                    text
                    @click="handleBookmark"
                />
                <Button
                    icon="pi pi-share-alt"
                    severity="secondary"
                    text
                    class="ml-auto"
                />
            </div>
        </template>
    </Card>
</template>
