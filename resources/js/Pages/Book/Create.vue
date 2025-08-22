<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const title = ref('');
const author = ref('');

const submit = () => {
    router.post('/books', {
        title: title.value,
        author: author.value,
    });
};
</script>

<template>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded">
        <h1 class="text-xl font-bold mb-4">Add Book</h1>
        <input v-model="title" placeholder="Title" class="w-full border p-2 mb-4 rounded" />
        <input v-model="author" placeholder="Author" class="w-full border p-2 mb-4 rounded" />
        <button @click="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Submit
        </button>
    </div>
</template>
