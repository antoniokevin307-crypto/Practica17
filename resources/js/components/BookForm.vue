<template>
  <div class="modal-overlay" :class="{ active: isOpen }">
    <div class="modal-wrapper">
      <div class="modal-header">
        <h3 class="modal-title">{{ bookToEdit ? 'Editar Libro' : 'Registrar Nuevo Libro' }}</h3>
        <button class="modal-close" @click="closeModal">&times;</button>
      </div>

      <div class="modal-body">
        <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
          <!-- Libro Nombre -->
          <div class="form-group">
            <label for="nombre" class="form-label">Nombre del Libro *</label>
            <input
              type="text"
              id="nombre"
              v-model="form.nombre"
              class="form-control"
              placeholder="Ej. Cien años de soledad"
              required
            />
            <div v-if="errors.nombre" class="form-errors">
              {{ errors.nombre[0] }}
            </div>
          </div>

          <!-- Autor & Editorial Row -->
          <div class="form-row">
            <div class="form-group">
              <label for="autor" class="form-label">Autor *</label>
              <input
                type="text"
                id="autor"
                v-model="form.autor"
                class="form-control"
                placeholder="Gabriel García Márquez"
                required
              />
              <div v-if="errors.autor" class="form-errors">
                {{ errors.autor[0] }}
              </div>
            </div>

            <div class="form-group">
              <label for="editorial" class="form-label">Editorial *</label>
              <input
                type="text"
                id="editorial"
                v-model="form.editorial"
                class="form-control"
                placeholder="Editorial Sudamericana"
                required
              />
              <div v-if="errors.editorial" class="form-errors">
                {{ errors.editorial[0] }}
              </div>
            </div>
          </div>

          <!-- Edición & Fecha Lanzamiento Row -->
          <div class="form-row">
            <div class="form-group">
              <label for="edicion" class="form-label">Edición *</label>
              <input
                type="text"
                id="edicion"
                v-model="form.edicion"
                class="form-control"
                placeholder="Ej. Primera Edición"
                required
              />
              <div v-if="errors.edicion" class="form-errors">
                {{ errors.edicion[0] }}
              </div>
            </div>

            <div class="form-group">
              <label for="fecha_lanzamiento" class="form-label">Fecha de Lanzamiento *</label>
              <input
                type="date"
                id="fecha_lanzamiento"
                v-model="form.fecha_lanzamiento"
                class="form-control"
                required
              />
              <div v-if="errors.fecha_lanzamiento" class="form-errors">
                {{ errors.fecha_lanzamiento[0] }}
              </div>
            </div>
          </div>

          <!-- Categoría Selection -->
          <div class="form-group">
            <label for="categoria_id" class="form-label">Categoría *</label>
            <select
              id="categoria_id"
              v-model="form.categoria_id"
              class="form-control"
              required
            >
              <option value="" disabled selected>Selecciona una categoría</option>
              <option
                v-for="category in categories"
                :key="category.id"
                :value="category.id"
              >
                {{ category.nombre }}
              </option>
            </select>
            <div v-if="errors.categoria_id" class="form-errors">
              {{ errors.categoria_id[0] }}
            </div>
          </div>

          <!-- Imagen de Portada -->
          <div class="form-group">
            <label class="form-label">Imagen de Portada</label>
            <div class="file-upload-wrapper">
              <input
                type="file"
                id="imagen_portada"
                class="file-upload-input"
                accept="image/*"
                @change="handleFileUpload"
              />
              <div v-if="!imagePreview" class="upload-content">
                <span class="upload-icon">📁</span>
                <p>Haz clic para buscar o arrastra una imagen</p>
                <p style="font-size: 0.75rem; color: var(--text-muted)">PNG, JPG o GIF hasta 2MB</p>
              </div>
              <div v-else class="preview-content">
                <img :src="imagePreview" alt="Vista previa de portada" class="upload-preview" />
                <button type="button" class="btn btn-secondary btn-icon" style="margin-top: 0.5rem;" @click.stop="removeImage">
                  Remover Imagen
                </button>
              </div>
            </div>
            <div v-if="errors.imagen_portada" class="form-errors">
              {{ errors.imagen_portada[0] }}
            </div>
          </div>

          <!-- Actions -->
          <div class="form-actions">
            <button type="button" class="btn btn-secondary" @click="closeModal" :disabled="submitting">
              Cancelar
            </button>
            <button type="submit" class="btn btn-primary" :disabled="submitting">
              <span v-if="submitting" class="spinner" style="width: 1rem; height: 1rem; border-width: 2px; margin-right: 0.5rem; display: inline-block;"></span>
              {{ submitting ? 'Guardando...' : (bookToEdit ? 'Guardar Cambios' : 'Registrar Libro') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, watch } from 'vue';
import axios from 'axios';

// Props and Emits
const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  },
  bookToEdit: {
    type: Object,
    default: null
  }
});

const emit = defineEmits(['close', 'book-added', 'book-updated', 'notify']);

// Form states
const form = reactive({
  nombre: '',
  autor: '',
  editorial: '',
  edicion: '',
  fecha_lanzamiento: '',
  categoria_id: '',
  imagen_portada: null
});

const imagePreview = ref(null);
const submitting = ref(false);
const categories = ref([]);
const errors = ref({});

// Fetch Categories on Mount
const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories');
    categories.value = response.data;
  } catch (error) {
    console.error('Error cargando las categorías:', error);
    emit('notify', {
      type: 'danger',
      message: 'No se pudieron cargar las categorías del servidor.'
    });
  }
};

onMounted(() => {
  fetchCategories();
});

// Watch isOpen to clear errors and pre-fill or reset form when opening
watch(() => props.isOpen, (newVal) => {
  if (newVal) {
    if (props.bookToEdit) {
      form.nombre = props.bookToEdit.nombre;
      form.autor = props.bookToEdit.autor;
      form.editorial = props.bookToEdit.editorial;
      form.edicion = props.bookToEdit.edicion;
      form.fecha_lanzamiento = props.bookToEdit.fecha_lanzamiento;
      form.categoria_id = props.bookToEdit.categoria_id;
      form.imagen_portada = null;
      imagePreview.value = props.bookToEdit.imagen_portada || null;
      errors.value = {};
    } else {
      resetForm();
    }
  }
});

watch(() => props.bookToEdit, (newBook) => {
  if (props.isOpen && newBook) {
    form.nombre = newBook.nombre;
    form.autor = newBook.autor;
    form.editorial = newBook.editorial;
    form.edicion = newBook.edicion;
    form.fecha_lanzamiento = newBook.fecha_lanzamiento;
    form.categoria_id = newBook.categoria_id;
    form.imagen_portada = null;
    imagePreview.value = newBook.imagen_portada || null;
  }
});

// Image upload handling
const handleFileUpload = (e) => {
  const file = e.target.files[0];
  if (!file) return;

  // Validate file size limit client side (2MB)
  if (file.size > 2 * 1024 * 1024) {
    errors.value.imagen_portada = ['La imagen no debe superar los 2MB.'];
    return;
  }

  // Clear previous error
  if (errors.value.imagen_portada) {
    delete errors.value.imagen_portada;
  }

  form.imagen_portada = file;
  imagePreview.value = URL.createObjectURL(file);
};

const removeImage = () => {
  form.imagen_portada = null;
  imagePreview.value = null;
  const input = document.getElementById('imagen_portada');
  if (input) input.value = '';
};

// Form Reset
const resetForm = () => {
  form.nombre = '';
  form.autor = '';
  form.editorial = '';
  form.edicion = '';
  form.fecha_lanzamiento = '';
  form.categoria_id = '';
  form.imagen_portada = null;
  imagePreview.value = null;
  errors.value = {};
  const input = document.getElementById('imagen_portada');
  if (input) input.value = '';
};

// Modal handlers
const closeModal = () => {
  if (!submitting.value) {
    emit('close');
  }
};

// Form Submit
const handleSubmit = async () => {
  submitting.value = true;
  errors.value = {};

  const isEdit = !!props.bookToEdit;

  // Form Data object for file uploads
  const formData = new FormData();
  formData.append('nombre', form.nombre);
  formData.append('autor', form.autor);
  formData.append('editorial', form.editorial);
  formData.append('edicion', form.edicion);
  formData.append('fecha_lanzamiento', form.fecha_lanzamiento);
  formData.append('categoria_id', form.categoria_id);
  
  if (form.imagen_portada) {
    formData.append('imagen_portada', form.imagen_portada);
  }

  if (isEdit) {
    // Spoofing method as PUT for Laravel multipart support
    formData.append('_method', 'PUT');
  }

  try {
    const url = isEdit ? `/api/books/${props.bookToEdit.id}` : '/api/books';
    const response = await axios.post(url, formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });

    if (isEdit && response.status === 200) {
      emit('book-updated', response.data.data);
      emit('notify', {
        type: 'success',
        message: '¡Libro actualizado exitosamente!'
      });
      closeModal();
    } else if (!isEdit && response.status === 201) {
      emit('book-added', response.data.data);
      emit('notify', {
        type: 'success',
        message: '¡Libro registrado exitosamente!'
      });
      closeModal();
    }
  } catch (error) {
    if (error.response && error.response.status === 422) {
      errors.value = error.response.data.errors;
      emit('notify', {
        type: 'danger',
        message: 'Por favor, corrige los errores en el formulario.'
      });
    } else {
      console.error(isEdit ? 'Error al actualizar el libro:' : 'Error al registrar el libro:', error);
      emit('notify', {
        type: 'danger',
        message: 'Ocurrió un error inesperado al guardar el libro.'
      });
    }
  } finally {
    submitting.value = false;
  }
};
</script>
