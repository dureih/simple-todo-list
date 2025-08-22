<script setup>
import { ref } from 'vue';
import { usePage, router } from '@inertiajs/vue3';

const page = usePage();
const book = page.props.book;

const title = ref(book.title);
const author = ref(book.author);

const submit = () => {
    router.put(`/books/${book.id}`, {
        title: title.value,
        author: author.value,
    });
};
</script>

<template>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded">
        <h1 class="text-xl font-bold mb-4">Edit Book</h1>
        <input v-model="title" placeholder="Title" class="w-full border p-2 mb-4 rounded" />
        <input v-model="author" placeholder="Author" class="w-full border p-2 mb-4 rounded" />
        <button @click="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
            Update
        </button>
    </div>
</template>
