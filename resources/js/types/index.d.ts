import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
}

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
};

export interface User {
    id: number;
    name: string;
    username: string;
    email: string;
    avatar?: string;
    banner?: string;
    bio?: string;
    location?: string;
    website?: string;
    followers_count: number;
    following_count: number;
    posts_count: number;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export interface Post {
    id: number;
    user_id: number;
    user: User;
    type: 'image' | 'video' | 'gif' | 'article';
    content?: string;
    media_url?: string;
    media_thumbnail?: string;
    likes_count: number;
    comments_count: number;
    bookmarks_count: number;
    is_liked?: boolean;
    is_bookmarked?: boolean;
    created_at: string;
    updated_at: string;
}

export interface Comment {
    id: number;
    user_id: number;
    user: User;
    post_id: number;
    parent_id?: number;
    content: string;
    replies?: Comment[];
    created_at: string;
    updated_at: string;
}

export interface Notification {
    id: number;
    user_id: number;
    from_user_id: number;
    from_user: User;
    type: 'like' | 'comment' | 'follow';
    notifiable_type: string;
    notifiable_id: number;
    data?: Record<string, any>;
    read_at?: string;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;
