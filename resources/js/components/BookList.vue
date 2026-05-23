<template>
  <div>
    <!-- Hero / Stats Dashboard -->
    <div class="hero-section">
      <div class="hero-content">
        <div class="hero-subtitle">Tu Colección Digital</div>
        <h2 class="hero-title">Biblioteca Interactiva</h2>
        <p class="hero-desc">
          Gestiona, filtra y organiza tus libros favoritos de manera fluida. Haz clic en registrar para expandir el inventario.
        </p>
        <button class="btn btn-primary" @click="$emit('open-register')">
          <span style="font-size: 1.2rem; font-weight: bold;">+</span> Registrar Libro
        </button>
      </div>
      <div class="hero-visual">
        <!-- Floating Visual Card effect -->
        <div style="background: rgba(255, 255, 255, 0.05); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-glow-secondary); transform: rotate(3deg);">
          <div style="font-size: 0.8rem; text-transform: uppercase; color: var(--secondary-light); font-weight: bold; margin-bottom: 0.25rem;">Estadísticas</div>
          <div style="font-size: 2rem; font-weight: 800; color: var(--text-title);">{{ books.length }}</div>
          <div style="font-size: 0.85rem; color: var(--text-muted);">Libros en Colección</div>
        </div>
      </div>
      <div class="hero-glow-1"></div>
      <div class="hero-glow-2"></div>
    </div>

    <!-- Search & Filters Container -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 1.5rem; gap: 1rem;">
      <!-- Category Tabs -->
      <div class="filters-bar" style="margin: 0;">
        <button
          class="filter-tab"
          :class="{ active: selectedCategory === null }"
          @click="selectedCategory = null"
        >
          Todos
        </button>
        <button
          v-for="category in categories"
          :key="category.id"
          class="filter-tab"
          :class="{ active: selectedCategory === category.id }"
          @click="selectedCategory = category.id"
        >
          {{ category.nombre }}
        </button>
      </div>

      <!-- Search Input -->
      <div class="search-container">
        <span class="search-icon">🔍</span>
        <input
          type="text"
          v-model="searchQuery"
          class="search-input"
          placeholder="Buscar por título o autor..."
        />
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="loading-wrapper">
      <div class="spinner"></div>
      <p>Cargando libros y estanterías...</p>
    </div>

    <!-- Books Cards Grid -->
    <div v-else-if="filteredBooks.length > 0" class="book-grid">
      <div v-for="book in filteredBooks" :key="book.id" class="book-card">
        <!-- Card Cover Header -->
        <div class="card-header-img">
          <img
            v-if="book.imagen_portada"
            :src="book.imagen_portada"
            :alt="'Portada de ' + book.nombre"
            class="book-cover"
          />
          <div v-else class="book-cover-placeholder">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 3.5rem; height: 3.5rem; margin-bottom: 0.5rem;">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <div style="font-weight: 700; font-size: 0.95rem;">{{ book.nombre }}</div>
            <div style="font-size: 0.8rem; opacity: 0.8;">Sin Portada Cargada</div>
          </div>
          <!-- Category Pill -->
          <span class="category-tag">
            {{ book.category ? book.category.nombre : 'Sin Categoría' }}
          </span>
        </div>

        <!-- Card Info Body -->
        <div class="card-body">
          <h3 class="book-title" :title="book.nombre">{{ book.nombre }}</h3>
          <div class="book-author">
            <span style="font-size: 0.85rem;">✍️</span> {{ book.autor }}
          </div>
          
          <div class="book-metadata">
            <div class="meta-item">
              <span class="meta-label">Editorial</span>
              <span class="meta-value">{{ book.editorial }}</span>
            </div>
            <div class="meta-item">
              <span class="meta-label">Edición</span>
              <span class="meta-value">{{ book.edicion }}</span>
            </div>
            <div class="meta-item" style="grid-column: span 2;">
              <span class="meta-label">Fecha de lanzamiento</span>
              <span class="meta-value">📅 {{ formatDate(book.fecha_lanzamiento) }}</span>
            </div>
          </div>

          <!-- Card Actions -->
          <div style="margin-top: 1.25rem; display: flex; gap: 0.5rem; justify-content: flex-end; border-top: 1px solid var(--border); padding-top: 0.75rem;">
            <button class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.75rem; border-radius: var(--radius-sm);" @click="$emit('edit-book', book)">
              ✏️ Editar
            </button>
            <button class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.75rem; border-radius: var(--radius-sm); border-color: rgba(239, 68, 68, 0.2); color: #f87171;" @click="$emit('delete-book', book)">
              🗑️ Eliminar
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="empty-state">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 4.5rem; height: 4.5rem; margin: 0 auto 1.5rem; opacity: 0.3; display: block;">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <h3>No se encontraron libros</h3>
      <p>Intenta cambiar el término de búsqueda o selecciona otra categoría.</p>
      <button class="btn btn-secondary" @click="resetFilters">
        Restablecer Filtros
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

// Props
const props = defineProps({
  books: {
    type: Array,
    required: true
  },
  loading: {
    type: Boolean,
    default: false
  }
});

defineEmits(['open-register', 'edit-book', 'delete-book']);

// State
const searchQuery = ref('');
const selectedCategory = ref(null);
const categories = ref([]);

// Fetch Categories for the Filters Bar
const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories');
    categories.value = response.data;
  } catch (error) {
    console.error('Error fetching categories for list filters:', error);
  }
};

onMounted(() => {
  fetchCategories();
});

// Format Date helper
const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  // Add timezone offset correction to prevent offset shifts
  const userTimezoneOffset = date.getTimezoneOffset() * 60000;
  const correctedDate = new Date(date.getTime() + userTimezoneOffset);
  
  return correctedDate.toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

// Reset search and tab filter
const resetFilters = () => {
  searchQuery.value = '';
  selectedCategory.value = null;
};

// Computed property for filtering
const filteredBooks = computed(() => {
  return props.books.filter(book => {
    // 1. Filter by category
    const matchesCategory = selectedCategory.value === null || book.categoria_id === selectedCategory.value;
    
    // 2. Filter by search query (name or author)
    const matchesSearch = searchQuery.value.trim() === '' ||
      book.nombre.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      book.autor.toLowerCase().includes(searchQuery.value.toLowerCase());
      
    return matchesCategory && matchesSearch;
  });
});
</script>
