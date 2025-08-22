<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage, router } from '@inertiajs/vue3';

const page = usePage();
const books = page.props.books || [];

const goToCreate = () => {
    router.visit('/books/create');
};

const editBook = (id) => {
    router.visit(`/books/${id}/edit`);
};

const deleteBook = (id) => {
    if (confirm('Are you sure you want to delete this book?')) {
        router.delete(`/books/${id}`);
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Starter kit card -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900">
                        You're logged in!
                    </div>
                </div>

                <!-- Add Book button -->
                <button
                    @click="goToCreate"
                    class="bg-blue-500 text-white px-4 py-2 rounded mb-4 hover:bg-blue-600"
                >
                    Add Book
                </button>

                <!-- Book table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b">Title</th>
                                <th class="py-2 px-4 border-b">Author</th>
                                <th class="py-2 px-4 border-b">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="book in books" :key="book.id" class="hover:bg-gray-100">
                                <td class="py-2 px-4 border-b">{{ book.title }}</td>
                                <td class="py-2 px-4 border-b">{{ book.author }}</td>
                                <td class="py-2 px-4 border-b space-x-2">
                                    <button
                                        @click="editBook(book.id)"
                                        class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        @click="deleteBook(book.id)"
                                        class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
