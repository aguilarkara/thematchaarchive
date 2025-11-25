<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vuetify Recipe Manager Client</title>
    <!-- Load Vue 3 -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <!-- Load Vuetify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/vuetify@3.5.7/dist/vuetify.min.css" rel="stylesheet">
    <!-- Load Material Design Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
    <!-- Load Vuetify JS -->
    <script src="https://cdn.jsdelivr.net/npm/vuetify@3.5.7/dist/vuetify.min.js"></script>
</head>
<body>

    <div id="app">
        <!-- Vuetify App Wrapper -->
        <v-app>
            <v-main class="bg-grey-lighten-3">
                <v-container class="mt-8">

                    <!-- Header -->
                    <v-row justify="center" class="mb-8">
                        <v-col cols="12" md="10" lg="8">
                            <v-card elevation="4" class="pa-6 text-center bg-indigo-darken-3 text-white">
                                <v-card-title class="text-h4 font-weight-bold justify-center">
                                    Vuetify Recipe Manager (CRUD)
                                </v-card-title>
                                <v-card-subtitle class="text-subtitle-1">
                                    Connected to Laravel API at {{ API_BASE_URL }}
                                </v-card-subtitle>
                            </v-card>
                        </v-col>
                    </v-row>

                    <v-snackbar
                        v-model="snackbar.show"
                        :timeout="5000"
                        :color="snackbar.color"
                        location="top right"
                    >
                        {{ snackbar.text }}
                    </v-snackbar>

                    <v-row justify="center">
                        
                        <v-col cols="12" md="4">
                            <v-card elevation="4" class="pa-6">
                                <v-card-title class="text-h6 mb-4">
                                    {{ editingRecipeId ? 'Edit Recipe' : 'Add New Recipe' }}
                                </v-card-title>
                                <v-divider class="mb-4"></v-divider>

                                <v-form @submit.prevent="submitForm">
                                    <v-text-field
                                        v-model="formRecipe.recipe_name"
                                        label="Recipe Name"
                                        :rules="[v => !!v || 'Name is required']"
                                        required
                                        variant="outlined"
                                        class="mb-3"
                                    ></v-text-field>

                                    <v-text-field
                                        v-model="formRecipe.recipe_cuisine"
                                        label="Cuisine"
                                        :rules="[v => !!v || 'Cuisine is required']"
                                        required
                                        variant="outlined"
                                        class="mb-3"
                                    ></v-text-field>

                                    <v-text-field
                                        v-model="formRecipe.recipe_chef"
                                        label="Chef Name"
                                        :rules="[v => !!v || 'Chef is required']"
                                        required
                                        variant="outlined"
                                        class="mb-3"
                                    ></v-text-field>
                                    
                                    <v-text-field
                                        v-model.number="formRecipe.recipe_serving"
                                        label="Servings"
                                        type="number"
                                        min="1"
                                        :rules="[v => !!v || 'Servings is required', v => v >= 1 || 'Must be at least 1']"
                                        required
                                        variant="outlined"
                                        class="mb-3"
                                    ></v-text-field>

                                    <v-textarea
                                        v-model="formRecipe.recipe_description"
                                        label="Description (Optional)"
                                        rows="3"
                                        variant="outlined"
                                        class="mb-4"
                                    ></v-textarea>

                                    <v-btn 
                                        type="submit" 
                                        :loading="isSubmitting"
                                        :color="editingRecipeId ? 'teal' : 'indigo'"
                                        block
                                        size="large"
                                        class="mb-2"
                                    >
                                        <v-icon :icon="editingRecipeId ? 'mdi-content-save' : 'mdi-plus-circle'" start></v-icon>
                                        {{ editingRecipeId ? 'Save Changes' : 'Add Recipe' }}
                                    </v-btn>

                                    <v-btn 
                                        v-if="editingRecipeId"
                                        @click="cancelEdit"
                                        color="grey-darken-1"
                                        variant="outlined"
                                        block
                                    >
                                        <v-icon icon="mdi-cancel" start></v-icon>
                                        Cancel Edit
                                    </v-btn>
                                </v-form>
                            </v-card>
                        </v-col>

                        <!-- Right Column: Recipe List -->
                        <v-col cols="12" md="8">
                            <v-card elevation="4" class="pa-6">
                                <v-card-title class="text-h6 mb-4">
                                    Recipe List ({{ recipes.length }})
                                    <v-spacer></v-spacer>
                                    <v-btn :loading="loading" icon color="indigo" variant="text" @click="fetchRecipes" title="Refresh">
                                        <v-icon>mdi-refresh</v-icon>
                                    </v-btn>
                                </v-card-title>
                                <v-divider class="mb-4"></v-divider>

                                <!-- Loading State -->
                                <v-progress-linear v-if="loading" indeterminate color="indigo"></v-progress-linear>

                                <!-- Error State -->
                                <v-alert v-if="error" type="error" closable class="mb-4">{{ error }}</v-alert>

                                <!-- Empty State -->
                                <v-alert v-else-if="recipes.length === 0 && !loading" type="info" variant="tonal">
                                    No recipes found. Start by creating one!
                                </v-alert>

                                <!-- Recipe Cards -->
                                <v-list lines="two" class="pa-0">
                                    <v-card
                                        v-for="recipe in recipes"
                                        :key="recipe.id"
                                        :elevation="editingRecipeId === recipe.id ? 8 : 2"
                                        :class="['mb-4 transition-swing', editingRecipeId === recipe.id ? 'border-s-xl border-indigo-lighten-1' : '']"
                                        hover
                                        :style="{ transition: 'all 0.3s ease' }"
                                    >
                                        <v-card-text>
                                            <div class="d-flex justify-space-between align-start">
                                                <div>
                                                    <div class="text-h6 font-weight-medium">{{ recipe.recipe_name }}</div>
                                                    <div class="text-caption text-indigo-darken-1">ID: {{ recipe.id }} | Chef: {{ recipe.recipe_chef }}</div>
                                                </div>
                                                <div class="d-flex ga-2">
                                                    <v-btn 
                                                        icon 
                                                        size="small"
                                                        color="teal" 
                                                        variant="text" 
                                                        @click="startEdit(recipe)"
                                                        title="Edit Recipe"
                                                    >
                                                        <v-icon>mdi-pencil</v-icon>
                                                    </v-btn>
                                                    <v-btn 
                                                        icon 
                                                        size="small"
                                                        color="red-lighten-1" 
                                                        variant="text" 
                                                        @click="deleteRecipe(recipe.id)"
                                                        title="Delete Recipe"
                                                    >
                                                        <v-icon>mdi-delete</v-icon>
                                                    </v-btn>
                                                </div>
                                            </div>
                                            <v-chip size="small" class="mt-2" color="blue-grey-lighten-2">{{ recipe.recipe_cuisine }}</v-chip>
                                            <span class="text-subtitle-2 ml-4">Servings: {{ recipe.recipe_serving }}</span>

                                            <p v-if="recipe.recipe_description" class="text-body-2 mt-3 text-medium-emphasis">{{ recipe.recipe_description }}</p>
                                        </v-card-text>
                                    </v-card>
                                </v-list>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-container>
            </v-main>
        </v-app>
    </div>

    <script>
        const { createApp, ref, onMounted, reactive } = Vue;

        // Load Vuetify for use in the app
        const { createVuetify } = Vuetify;
        const vuetify = createVuetify();

        createApp({
            setup() {
                // --- Configuration ---
                const API_BASE_URL = 'http://127.0.0.1:8000/api';
                
                // --- State Variables ---
                const recipes = ref([]);
                const loading = ref(true);
                const error = ref(null);
                const isSubmitting = ref(false);
                const editingRecipeId = ref(null);
                
                // Form data state
                const initialRecipeState = {
                    recipe_name: '',
                    recipe_cuisine: '',
                    recipe_chef: '',
                    recipe_serving: 4,
                    recipe_description: '',
                };
                const formRecipe = reactive({ ...initialRecipeState });

                // Snackbar message state
                const snackbar = reactive({
                    show: false,
                    text: '',
                    color: 'success'
                });

                // --- Utility Functions ---

                const showSnackbar = (text, color = 'success') => {
                    snackbar.text = text;
                    snackbar.color = color;
                    snackbar.show = true;
                };

                const resetForm = () => {
                    Object.assign(formRecipe, initialRecipeState);
                    editingRecipeId.value = null;
                };

                // --- CRUD Operations ---

                // 1. READ: Fetch all recipes (GET /api/recipes)
                const fetchRecipes = async () => {
                    loading.value = true;
                    error.value = null;
                    try {
                        const response = await fetch(`${API_BASE_URL}/recipes`);
                        
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        
                        const data = await response.json();
                        recipes.value = data; 
                        
                    } catch (err) {
                        console.error('Fetch error:', err);
                        error.value = `Error fetching: ${err.message}. Check if Laravel server is running.`;
                        showSnackbar("Could not connect to Laravel API.", 'error');
                    } finally {
                        loading.value = false;
                    }
                };

                // 2. CREATE / UPDATE: Handle form submission
                const submitForm = async () => {
                    // Simple form validation check
                    if (!formRecipe.recipe_name || !formRecipe.recipe_cuisine || !formRecipe.recipe_chef || formRecipe.recipe_serving < 1) {
                         showSnackbar("Please fill out all required fields.", 'warning');
                         return;
                    }

                    isSubmitting.value = true;

                    const isEdit = !!editingRecipeId.value;
                    // Use standard REST methods: POST for Create, PATCH for Update
                    let endpoint = isEdit ? `${API_BASE_URL}/recipes/${editingRecipeId.value}` : `${API_BASE_URL}/recipes`;
                    let method = isEdit ? 'PATCH' : 'POST';

                    try {
                        const response = await fetch(endpoint, {
                            method: method,
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(formRecipe),
                        });

                        const result = await response.json();

                        if (response.ok && (response.status === 201 || response.status === 200)) {
                            showSnackbar(`Recipe '${result.data.recipe_name}' ${isEdit ? 'updated' : 'added'} successfully!`, 'success');
                            resetForm();
                            fetchRecipes(); 
                        } else if (response.status === 422) {
                            const errors = Object.values(result.errors).flat().join('; ');
                            showSnackbar(`Validation failed: ${errors}`, 'error');
                        } else {
                            showSnackbar(`Error ${isEdit ? 'updating' : 'adding'} recipe: ${result.message || 'Unknown error.'}`, 'error');
                        }

                    } catch (err) {
                        showSnackbar(`Network Error: ${err.message}`, 'error');
                        console.error(err);
                    } finally {
                        isSubmitting.value = false;
                    }
                };
                
                // 3. DELETE: Delete recipe (DELETE /api/recipes/{id})
                const deleteRecipe = async (id) => {
                    if (!confirm(`Are you sure you want to delete recipe ID ${id}?`)) return;

                    try {
                        const response = await fetch(`${API_BASE_URL}/recipes/${id}`, {
                            method: 'DELETE',
                            headers: { 'Content-Type': 'application/json' },
                        });

                        if (response.status === 204) { 
                            showSnackbar(`Recipe ID ${id} deleted successfully.`, 'success');
                            fetchRecipes(); 
                        } else if (response.status === 404) {
                            showSnackbar(`Error: Recipe ID ${id} not found.`, 'error');
                        } else {
                            const result = await response.json();
                            showSnackbar(`Error deleting: ${result.message || 'Unknown error.'}`, 'error');
                        }
                    } catch (err) {
                        showSnackbar(`Network Error: ${err.message}`, 'error');
                    }
                };

                // --- Editing Handlers ---

                const startEdit = (recipe) => {
                    // Set the ID to switch to edit mode
                    editingRecipeId.value = recipe.id;
                    // Populate the reactive form with the recipe's current data
                    Object.assign(formRecipe, recipe);
                };

                const cancelEdit = () => {
                    resetForm();
                };

                // --- Lifecycle Hook ---
                onMounted(fetchRecipes);

                return {
                    API_BASE_URL,
                    recipes,
                    loading,
                    error,
                    formRecipe,
                    isSubmitting,
                    editingRecipeId,
                    snackbar,
                    fetchRecipes,
                    submitForm,
                    deleteRecipe,
                    startEdit,
                    cancelEdit,
                };
            }
        }).use(vuetify).mount('#app');
    </script>
</body>
</html>