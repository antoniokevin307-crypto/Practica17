<template>
  <div class="app-layout">
    <!-- Premium Header / Navbar -->
    <header class="app-header">
      <div class="brand" @click="refreshBooks">
        <span class="brand-icon">📚</span>
        <span>Biblioteca Digital</span>
      </div>
      <div class="nav-actions">
        <button class="btn btn-primary" @click="openRegisterModal">
          <span style="font-weight: 800;">+</span> Registrar Libro
        </button>
      </div>
    </header>

    <!-- Main Content Container -->
    <main class="app-container">
      <BookList
        :books="books"
        :loading="loading"
        @open-register="openRegisterModal"
        @edit-book="openEditModal"
        @delete-book="handleDeleteBook"
      />
    </main>

    <!-- Modal Form Component -->
    <BookForm
      :is-open="isRegisterOpen"
      :book-to-edit="selectedBook"
      @close="closeRegisterModal"
      @book-added="handleBookAdded"
      @book-updated="handleBookUpdated"
      @notify="triggerNotification"
    />

    <!-- Custom Toast Notifications Overlay -->
    <div class="toast-container">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="toast"
        :class="'toast-' + toast.type"
      >
        <span class="toast-icon">{{ toast.type === 'success' ? '✓' : '⚠️' }}</span>
        <span>{{ toast.message }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import BookList from './components/BookList.vue';
import BookForm from './components/BookForm.vue';

// Global States
const books = ref([]);
const loading = ref(true);
const isRegisterOpen = ref(false);
const selectedBook = ref(null);
const toasts = ref([]);

// Fetch All Books
const fetchBooks = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/api/books');
    books.value = response.data;
  } catch (error) {
    console.error('Error fetching books:', error);
    triggerNotification({
      type: 'danger',
      message: 'No se pudieron cargar los libros del servidor.'
    });
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchBooks();
});

// Refresh handler (click brand)
const refreshBooks = () => {
  fetchBooks();
  triggerNotification({
    type: 'success',
    message: 'Colección sincronizada.'
  });
};

// Modal Control
const openRegisterModal = () => {
  selectedBook.value = null;
  isRegisterOpen.value = true;
};

const closeRegisterModal = () => {
  isRegisterOpen.value = false;
  setTimeout(() => {
    selectedBook.value = null;
  }, 300);
};

const openEditModal = (book) => {
  selectedBook.value = book;
  isRegisterOpen.value = true;
};

// Handlers for book addition, update, and deletion
const handleBookAdded = (newBook) => {
  books.value.unshift(newBook);
};

const handleBookUpdated = (updatedBook) => {
  const index = books.value.findIndex(b => b.id === updatedBook.id);
  if (index !== -1) {
    books.value[index] = updatedBook;
  }
};

const handleDeleteBook = async (book) => {
  const confirmed = confirm(`¿Estás seguro de que deseas eliminar el libro "${book.nombre}"?\nEsta acción no se puede deshacer.`);
  if (!confirmed) return;

  try {
    const response = await axios.delete(`/api/books/${book.id}`);
    if (response.status === 200) {
      books.value = books.value.filter(b => b.id !== book.id);
      triggerNotification({
        type: 'success',
        message: '¡Libro eliminado exitosamente!'
      });
    }
  } catch (error) {
    console.error('Error al eliminar el libro:', error);
    triggerNotification({
      type: 'danger',
      message: 'No se pudo eliminar el libro del servidor.'
    });
  }
};

// Notification Trigger
const triggerNotification = ({ type, message }) => {
  const id = Date.now();
  toasts.value.push({ id, type, message });

  // Auto remove after 4 seconds
  setTimeout(() => {
    toasts.value = toasts.value.filter(t => t.id !== id);
  }, 4000);
};
</script>

<style scoped>
.app-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
</style>
