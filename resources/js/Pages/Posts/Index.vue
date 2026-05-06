<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { format } from 'date-fns';

const props = defineProps({
    posts: Object,
    deletedPosts: Array,
});

const deleteForm = useForm({});
const restoreForm = useForm({});

const deletePost = (id) => {
    if (confirm('Are you sure you want to delete this post?')) {
        deleteForm.delete(route('posts.destroy', id));
    }
};

const restorePost = (id) => {
    restoreForm.post(route('posts.restore', id));
};
</script>

<template>
    <Head title="Posts" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Posts</h2>
                <Link :href="route('posts.create')" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                    Create Post
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Success Message -->
                <div v-if="$page.props.flash.success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ $page.props.flash.success }}
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Creator</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="post in posts.data" :key="post.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <img v-if="post.image" :src="'/storage/' + post.image" class="h-10 w-10 rounded-full object-cover" />
                                        <div v-else class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-500">No Image</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ post.title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ post.user.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ format(new Date(post.created_at), 'yyyy-MM-dd') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <Link :href="route('posts.show', post.id)" class="text-indigo-600 hover:text-indigo-900">Show</Link>
                                            <Link :href="route('posts.edit', post.id)" class="text-yellow-600 hover:text-yellow-900">Edit</Link>
                                            <button @click="deletePost(post.id)" class="text-red-600 hover:text-red-900">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <div class="mt-6 flex justify-center space-x-2">
                            <Link 
                                v-for="link in posts.links" 
                                :key="link.label"
                                :href="link.url || '#'"
                                class="px-3 py-1 border rounded"
                                :class="{'bg-indigo-600 text-white': link.active, 'text-gray-500 pointer-events-none': !link.url}"
                                v-html="link.label"
                            />
                        </div>
                    </div>
                </div>

                <!-- Restore Section -->
                <div v-if="deletedPosts.length > 0" class="mt-8">
                    <h3 class="text-lg font-bold mb-4">Deleted Posts</h3>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deleted At</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="post in deletedPosts" :key="post.id">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ post.title }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ format(new Date(post.deleted_at), 'yyyy-MM-dd HH:mm') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button @click="restorePost(post.id)" class="text-green-600 hover:text-green-900 font-bold">Restore</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
