<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { format } from 'date-fns';

const props = defineProps({
    post: Object
});
</script>

<template>
    <Head title="Post Details" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Post Details</h2>
                <Link :href="route('posts.index')" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                    Back to List
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-6">
                            <img v-if="post.image" :src="'/storage/' + post.image" class="w-full max-h-96 object-cover rounded-lg mb-6" />
                        </div>
                        
                        <h1 class="text-3xl font-bold mb-2">{{ post.title }}</h1>
                        <p class="text-gray-600 mb-6">
                            By <span class="font-semibold">{{ post.user.name }}</span> on {{ new Date(post.created_at).toLocaleDateString() }}
                        </p>

                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold mb-2">Description:</h3>
                            <p class="text-gray-800 whitespace-pre-wrap">{{ post.description }}</p>
                        </div>

                        <div class="mt-8 flex space-x-4">
                            <Link :href="route('posts.edit', post.id)" class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">
                                Edit Post
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
