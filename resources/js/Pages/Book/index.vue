<template>
  <div class="p-6">
    <h1 class="text-3xl font-bold mb-6">Books</h1>

    <button
      @click="goToCreate"
      class="mb-6 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
    >
      Add Book
    </button>

    <div v-if="books.length" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div
        v-for="book in books"
        :key="book.id"
        @click="goToEdit(book.id)"
        class="p-4 border rounded shadow hover:bg-gray-50 cursor-pointer"
      >
        <h2 class="font-semibold text-lg">{{ book.title }}</h2>
        <p class="text-gray-600">{{ book.author }}</p>
      </div>
    </div>

    <p v-else>No books found.</p>
  </div>
</template>

<script>
import { Inertia } from '@inertiajs/inertia';
import { usePage } from '@inertiajs/vue3';

export default {
  setup() {
    const { props } = usePage();
    const books = props.value.books || [];

    const goToCreate = () => {
      Inertia.visit(route('books.create'));
    };

    const goToEdit = (id) => {
      Inertia.visit(route('books.edit', id));
    };

    return { books, goToCreate, goToEdit };
  },
};
</script>
