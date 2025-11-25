<template>
  <v-container>
    <v-btn
      class="mb-8"
      @click="$router ? $router.go(-1) : window.history.back()"
      color="pink-darken-2"
      prepend-icon="mdi-arrow-left"
    >
      Go Back
    </v-btn>

    <h1 class="text-h4 font-weight-bold mb-4 text-center text-pink-darken-4">Edit Recipe</h1>

    <v-alert v-if="loadingData" type="info" prominent class="mb-5">
      Loading recipe data...
    </v-alert>

    <v-form @submit.prevent="submitForm" v-if="!loadingData">
      <v-text-field v-model="recipe_name" label="Recipe Name" required clearable variant="outlined"></v-text-field>
      
      <v-combobox
        v-model="recipe_cuisine"
        label="Cuisine"
        :items="['American', 'Italian', 'Filipino', 'Japanese', 'Chinese', 'Mexican', 'Indian','Korean', 'Mediterranean']"
        variant="outlined"
      ></v-combobox>

      <v-autocomplete
        v-model="recipe_chef"
        label="Made By (Select Chef)"
        :items="chefsList"
        item-title="chef_name"
        item-value="chef_name"
        required
        clearable
        variant="outlined"
        :loading="loadingChefs"
        no-data-text="No chefs found. Please add a chef first."
      ></v-autocomplete>

      <v-text-field v-model="recipe_serving" type="number" label="Serving Size" required clearable variant="outlined"></v-text-field>

      <v-textarea v-model="recipe_description" label="Description" required clearable variant="outlined"></v-textarea>

      <v-img 
        v-if="recipe_images && !recipe_image_file" 
        :src="currentImagePath" 
        height="200" 
        cover 
        class="mb-4 rounded-lg"
      ></v-img>

      <v-file-input
        v-model="recipe_image_file"
        label="Recipe Image (Upload New / Leave Blank for Current)"
        accept="image/*"
        prepend-icon="mdi-camera"
        variant="outlined"
        show-size
        :multiple="false"
      ></v-file-input>

      <v-row class="mt-6">
        <v-col class="d-flex justify-end">
          <v-btn 
            @click="$router ? $router.go(-1) : window.history.back()" 
            color="grey-darken-1" 
            variant="text" 
            class="me-2"
          >
            Cancel
          </v-btn>
          <v-btn 
            type="submit" 
            color="pink-darken-2" 
            variant="flat" 
            :loading="loadingSubmit"
          >
            Update Recipe
          </v-btn>
        </v-col>
      </v-row>
    </v-form>
  </v-container>
</template>

<script>
import RecipeService from "../services/RecipeService.js";
import ChefService from "../services/ChefService.js";


export default {
  data() {
    return {
      recipe_id: null,
      recipe_name: "",
      recipe_cuisine: "",
      recipe_chef: "",
      recipe_serving: "",
      recipe_description: "",
      recipe_images: "",
      recipe_image_file: null, 
      loadingData: true,
      loadingSubmit: false,
      chefsList: [],
      loadingChefs: false,
    };
  },

  computed: {
    currentImagePath() {
      return this.recipe_images ? `http://localhost:8000/storage/${this.recipe_images}` : '';
    }
  },

  mounted() {
    this.recipe_id = this.$route.params.id;
    this.loadChefs();
    this.loadData();
  },

  methods: {
    loadChefs() {
      this.loadingChefs = true;
      ChefService.getChefs()
        .then(res => {
          this.chefsList = res.data;
        })
        .catch(error => {
          console.error("Error loading chefs:", error);
          alert("Failed to load chef list.");
        })
        .finally(() => {
          this.loadingChefs = false;
        });
    },

    loadData() {
      this.loadingData = true;
      
      RecipeService.getRecipe(this.recipe_id)
        .then(res => {
          const r = res.data;

          this.recipe_name = r.recipe_name || '';
          this.recipe_cuisine = r.recipe_cuisine || '';
          this.recipe_chef = r.recipe_chef || '';
          this.recipe_serving = String(r.recipe_serving) || ''; 
          this.recipe_description = r.recipe_description || '';
          this.recipe_images = r.recipe_images || '';
        })
        .catch(error => {
          console.error("Error loading recipe data:", error);
          alert("Failed to load recipe data. Check console for API error.");
        })
        .finally(() => {
          this.loadingData = false;
        });
    },

    submitForm() {
      this.loadingSubmit = true;
      const formData = new FormData();

      formData.append('recipe_name', this.recipe_name || '');
      formData.append('recipe_cuisine', this.recipe_cuisine || '');
      formData.append('recipe_chef', this.recipe_chef || '');
      formData.append('recipe_serving', String(this.recipe_serving) || ''); 
      formData.append('recipe_description', this.recipe_description || '');

      if (this.recipe_image_file) {
        const file = Array.isArray(this.recipe_image_file)
          ? this.recipe_image_file[0]
          : this.recipe_image_file;
        
        formData.append('recipe_images', file);
      }

      formData.append('_method', 'PUT'); 

      RecipeService.updateRecipe(this.recipe_id, formData)
        .then(() => {
          this.$router.push("/");
        })
        .catch(error => {
          console.error("Error updating recipe:", error.response?.data || error);
          
          if (error.response && error.response.status === 422) {
            console.error("Validation Errors:", error.response.data.errors);
            alert("Update Failed: Check console for validation errors.");
          } else {
            alert("Update Failed: An unexpected error occurred. See console.");
          }
        })
        .finally(() => {
          this.loadingSubmit = false; 
        });
    }
  }
};
</script>