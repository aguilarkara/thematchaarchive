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

    <h1 class="text-h4 font-weight-bold mb-5 text-center text-pink-darken-4">Add Recipe 🍳</h1>

    <v-form @submit.prevent="submitForm">
      <v-text-field
        v-model="recipe_name"
        label="Recipe Name"
        required
        clearable
        variant="outlined"
        :rules="recipeNameRules"
      ></v-text-field>

      <v-combobox
        v-model="recipe_cuisine"
        label="Cuisine"
        :items="['American', 'Italian', 'Filipino', 'Japanese', 'Chinese', 'Mexican', 'Indian', 'Korean', 'Mediterranean']"
        variant="outlined"
        required
        clearable
        :rules="recipeCuisineRules"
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
        :rules="recipeChefRules"
      ></v-autocomplete>

      <v-text-field
        v-model="recipe_serving"
        type="number"
        label="Serving Size"
        required
        clearable
        variant="outlined"
        :rules="recipeServingRules"
      ></v-text-field>

      <v-textarea
        v-model="recipe_description"
        label="Description"
        required
        clearable
        variant="outlined"
        :rules="recipeDescriptionRules"
      ></v-textarea>

      <v-file-input
        v-model="recipe_image_file"
        label="Recipe Image (Optional)"
        accept="image/*"
        prepend-icon="mdi-camera"
        variant="outlined"
        show-size
        :multiple="false"
      ></v-file-input>

      <v-row class="mt-6 mb-4">
        <v-col class="d-flex justify-end">
          <v-btn type="submit" color="pink-lighten-4" class="text-pink-darken-2" :loading="loading">
            Create Recipe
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
      recipe_name: "",
      recipe_cuisine: "",
      recipe_chef: "", 
      recipe_serving: "",
      recipe_description: "",
      recipe_image_file: null,
      loading: false,
      
      chefsList: [],
      loadingChefs: false,

      recipeNameRules: [
        value => !!value || 'Recipe name is required.',
        value => (value && value.length >= 3) || 'Must be at least 3 characters.',
      ],
      
      recipeCuisineRules: [
        value => !!value || 'Cuisine selection is required.',
      ],

      recipeChefRules: [
        value => !!value || 'A chef must be selected.',
      ],
      
      recipeServingRules: [
        value => !!value || 'Serving size is required.',
        value => (value && value > 0) || 'Serving size must be a positive number.',
      ],

      recipeDescriptionRules: [
        value => !!value || 'A description is required.',
        value => (value && value.length >= 20) || 'Description must be at least 20 characters.',
        value => (value && value.length <= 500) || 'Description cannot exceed 500 characters.',
      ],
    };
  },

  mounted() {
    this.loadChefs();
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
        })
        .finally(() => {
          this.loadingChefs = false;
        });
    },

    submitForm() {
      this.loading = true;

      const formData = new FormData();
      formData.append('recipe_name', this.recipe_name);
      formData.append('recipe_cuisine', this.recipe_cuisine);
      
      formData.append('recipe_chef', this.recipe_chef); 
      
      formData.append('recipe_serving', this.recipe_serving);
      formData.append('recipe_description', this.recipe_description);

      if (this.recipe_image_file) {
        const file = Array.isArray(this.recipe_image_file)
          ? this.recipe_image_file[0]
          : this.recipe_image_file;

        formData.append('recipe_images', file);
      }

      RecipeService.addRecipe(formData)
        .then(() => {
          this.$router.push("/");
        })
        .catch(error => {
          console.error("Error creating recipe:", error.response?.data || error);
          alert("Failed to create recipe. Check console for details.");
        })
        .finally(() => {
          this.loading = false;
        });
    }
  }
};
</script>