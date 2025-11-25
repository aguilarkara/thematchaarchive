<template>
  <v-container>
    
    <v-row class="mb-4">
      <v-col class="text-center">
        <v-card-title class="justify-center py-2">
          <h1 class="font-weight-bold text-h2 text-pink-lighten-2">
            The <span class="text-light-green-darken-2"> Matcha </span> Archive <span class="text-light-green-darken-2"> © </span>
          </h1>
        </v-card-title>
      </v-col>
    </v-row>
    
    <v-row>
      <v-col>
        <v-tabs
          v-model="tab"
          color="light-green-darken-2"
          grow
          class="mb-4"
        >
          <v-tab
            v-for="item in items"
            :key="item"
            :value="item"
          >
            {{ item }}
          </v-tab>
        </v-tabs>
      </v-col>
    </v-row>

    <v-tabs-window v-model="tab">
      
      <v-tabs-window-item value="Cookbook">
        
        <v-card-title class="d-flex align-center pe-2">
          <v-icon icon="mdi-book-multiple" class="text-body-3  text-light-green-darken-1"></v-icon> &nbsp;
          <h3 class="text-body-5 font-weight-bold text-light-green-darken-1"> Latest Matcha Archives </h3>

          <v-spacer></v-spacer>

          <v-text-field
            v-model="recipeSearch"
            density="compact"
            label="Search Recipes"
            prepend-inner-icon="mdi-magnify"
            variant="solo-filled"
            flat
            hide-details
            single-line
            class="me-2"
            style="width: 300px;"
            clearable
          ></v-text-field>
          <v-col cols="12" md="2">
            <v-select
              v-model="selectedChef"
              :items="chefFilterOptions"
              label="Filter by Chef"
              prepend-inner-icon="mdi-account-star"
              variant="outlined"
              density="compact"
              clearable
              hide-details
              style="width: 150px;"
            ></v-select>
          </v-col>
        </v-card-title>

        <v-row class="mt-6 mb-8">
          <v-col class="d-flex justify-center">
            <v-btn 
              color="pink-lighten-4" 
              class="text-pink-darken-2" 
              to="/add" 
              prepend-icon="mdi-plus"
            >
              Add Recipe
            </v-btn>
          </v-col>
        </v-row>

        <v-row>
          <v-col 
            v-for="r in filteredRecipes" 
            :key="r.id" 
            cols="12" 
            sm="6" 
            lg="4"
          >
            <v-card 
              class="mx-auto"
              max-width="400"
              height="100%"
              variant="outline"
              color="pink-darken-4"
            >
              <v-img
                height="200"
                :src="r.recipe_images ? 'http://127.0.0.1:8000/storage/' + r.recipe_images + '?' + Date.now() : 'https://via.placeholder.com/400x200?text=Recipe+Image'"
                cover
              >
              </v-img>

              <v-card-item>
                  <v-card-title class="text-h6 font-weight-bold text-pink-darken-4 mb-2">
                      {{ r.recipe_name }}
                  </v-card-title>

                  <v-card-subtitle class="pa-0 pt-1">
                      <div class="d-flex align-center mb-2 text-caption">
                          <div class="text-pink-darken-2 font-weight-medium">
                              <v-icon icon="mdi-account-star" size="small" class="mr-1"></v-icon>
                              Chef: <span class="text-grey-darken-1">{{ r.recipe_chef }}</span>
                          </div>

                          <div class="mx-2 text-grey-lighten-1">|</div>

                          <div class="text-pink-darken-2 font-weight-medium">
                              <v-icon icon="mdi-food-fork-drink" size="small" class="mr-1"></v-icon>
                              Serves: <span class="text-grey-darken-1">{{ r.recipe_serving }}</span>
                          </div>
                      </div>

                      <v-chip color="pink-darken-4" size="small">
                          <v-icon color="pink-darken-2" icon="mdi-silverware-fork-knife" size="small" start></v-icon>
                          <span class="text-pink-darken-2">{{ r.recipe_cuisine }}</span>
                      </v-chip>
                  </v-card-subtitle>
              </v-card-item>

              <v-card-text class="pt-2">
                  <div class="text-body-2 text-grey-darken-1">
                      {{ r.recipe_description.substring(0, 100) + (r.recipe_description.length > 100 ? '...' : '') }}
                  </div>
              </v-card-text>

              <v-divider class="mx-4"></v-divider>

              <v-card-actions class="d-flex justify-center py-3">
                  <v-btn
                      color="pink-darken-2" 
                      variant="text"
                      :to="'/edit/' + r.id"
                      prepend-icon="mdi-pencil"
                      size="small"
                      class="text-caption px-4"
                  >
                      Edit Recipe
                  </v-btn>
                  <v-btn
                      color="grey-darken-1" 
                      variant="text"
                      @click="deleteRecipe(r.id)"
                      prepend-icon="mdi-delete"
                      size="small"
                      class="text-caption px-4"
                  >
                      Delete
                  </v-btn>
              </v-card-actions>
            </v-card>
          </v-col>
        </v-row>
      </v-tabs-window-item>

      <v-tabs-window-item value="Chefs">
        <v-row class="mt-2 mb-4 justify-center">
          <v-col cols="12" md="8">
            <v-text-field
              v-model="chefSearch"
              density="compact"
              label="Search Chefs"
              prepend-inner-icon="mdi-magnify"
              variant="solo-filled"
              flat
              hide-details
              single-line
              clearable
              style="width: 750px;"
            ></v-text-field>
          </v-col>
        </v-row>

        <v-row class="mb-4">
          <v-col class="d-flex justify-center">
            <v-btn 
              color="pink-lighten-4" 
              class="text-pink-darken-2" 
              to="/add-chef" 
              prepend-icon="mdi-plus"
            >
              Add New Chef
            </v-btn>
          </v-col>
        </v-row>
        
        <v-card>
          <v-data-table
            :headers="chefHeaders"
            :items="filteredChefs"
            item-key="id"
            class="matcha-table"
          >
            <template v-slot:item.chef_age="{ item }">
               {{ item.chef_age || 'N/A' }}
             </template>
            
            <template v-slot:item.chef_experience="{ item }">
              {{ item.chef_experience || 0 }} Years
            </template>

            <template v-slot:item.actions="{ item }">
              <v-btn
                icon
                size="small"
                color="pink-darken-2"
                variant="text"
                class="me-2"
                :to="'/edit-chef/' + item.id"
              >
                <v-icon>mdi-pencil</v-icon>
              </v-btn>
              <v-btn
                icon
                size="small"
                color="grey-darken-1"
                variant="text"
                @click="deleteChef(item.id)"
              >
                <v-icon>mdi-delete</v-icon>
              </v-btn>
            </template>
          </v-data-table>
        </v-card>

      </v-tabs-window-item>
    </v-tabs-window>

    <v-dialog v-model="deleteRecipeDialog" max-width="500">
      <v-card class="rounded-lg">
        <v-card-title class="text-h5 bg-pink-lighten-4 text-pink-darken-4">
          <v-icon icon="mdi-alert-circle" class="mr-2"></v-icon>
          Confirm Delete Recipe
        </v-card-title>
        <v-card-text class="pt-4">
          <p class="text-body-1">Are you sure you want to delete this recipe?</p>
          <p class="text-body-2 text-grey-darken-1 mt-2">This action cannot be undone.</p>
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn
            color="grey-darken-1"
            variant="text"
            @click="deleteRecipeDialog = false"
          >
            Cancel
          </v-btn>
          <v-btn
            color="pink-darken-2"
            variant="elevated"
            @click="confirmDeleteRecipe"
          >
            Delete
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-dialog v-model="deleteChefDialog" max-width="500">
      <v-card class="rounded-lg">
        <v-card-title class="text-h5 bg-pink-lighten-4 text-pink-darken-4">
          <v-icon icon="mdi-alert-circle" class="mr-2"></v-icon>
          Confirm Delete Chef
        </v-card-title>
        <v-card-text class="pt-4">
          <p class="text-body-1">Are you sure you want to delete this chef?</p>
          <p class="text-body-2 text-grey-darken-1 mt-2">This action cannot be undone.</p>
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn
            color="grey-darken-1"
            variant="text"
            @click="deleteChefDialog = false"
          >
            Cancel
          </v-btn>
          <v-btn
            color="pink-darken-2"
            variant="elevated"
            @click="confirmDeleteChef"
          >
            Delete
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
    
  </v-container>
</template>

<script>
import RecipeService from "../services/RecipeService";
import ChefService from "../services/ChefService";

export default {
  data() {
    return {
      tab: 'Cookbook', 
      items: ['Cookbook', 'Chefs'], 
      recipes: [],
      chefs: [],
      recipeSearch: '',
      chefSearch: '',
      selectedChef: null,
      selectedCuisine: null,
      deleteRecipeDialog: false,
      deleteChefDialog: false,
      recipeToDelete: null,
      chefToDelete: null,
      chefHeaders: [
        { title: 'Chef Name', key: 'chef_name' },
        { title: 'Specialty', key: 'chef_specialty' },
        { title: 'Age', key: 'chef_age' }, 
        { title: 'Experience', key: 'chef_experience' }, 
        { title: 'Bio', key: 'bio' },
        { title: 'Actions', key: 'actions', sortable: false, align: 'end' },
      ],
    };
  },

  computed: {
    filteredRecipes() {
      let filtered = this.recipes;

      // Filter by search text
      if (this.recipeSearch) {
        const searchLower = this.recipeSearch.toLowerCase();
        filtered = filtered.filter(recipe => 
          recipe.recipe_name.toLowerCase().includes(searchLower) ||
          recipe.recipe_description.toLowerCase().includes(searchLower) ||
          recipe.recipe_cuisine.toLowerCase().includes(searchLower) ||
          recipe.recipe_chef.toLowerCase().includes(searchLower)
        );
      }

      // Filter by chef
      if (this.selectedChef) {
        filtered = filtered.filter(recipe => recipe.recipe_chef === this.selectedChef);
      }

      // Filter by cuisine
      if (this.selectedCuisine) {
        filtered = filtered.filter(recipe => recipe.recipe_cuisine === this.selectedCuisine);
      }

      return filtered;
    },

    filteredChefs() {
      if (!this.chefSearch) {
        return this.chefs;
      }
      
      const searchLower = this.chefSearch.toLowerCase();
      return this.chefs.filter(chef => 
        chef.chef_name.toLowerCase().includes(searchLower) ||
        (chef.chef_specialty && chef.chef_specialty.toLowerCase().includes(searchLower)) ||
        (chef.bio && chef.bio.toLowerCase().includes(searchLower))
      );
    },

    chefFilterOptions() {
      const chefs = [...new Set(this.recipes.map(r => r.recipe_chef))].sort();
      return chefs;
    },

    cuisineFilterOptions() {
      const cuisines = [...new Set(this.recipes.map(r => r.recipe_cuisine))].sort();
      return cuisines;
    }
  },

  watch: {
    '$route.path': {
      handler(newPath) {
        if (newPath === '/') { 
          this.loadRecipes();
          this.loadChefs();
        }
      },
      immediate: true 
    },
    tab(newTab) {
        if (newTab === 'Chefs' && this.chefs.length === 0) {
            this.loadChefs();
        }
    }
  },

  methods: {
    loadRecipes() {
      RecipeService.getRecipes().then(res => {
        this.recipes = res.data;
      })
      .catch(error => console.error("Error loading recipes:", error));
    },

    loadChefs() {
      ChefService.getChefs().then(res => {
        this.chefs = res.data;
      })
      .catch(error => console.error("Error loading chefs:", error));
    },

    deleteRecipe(id) {
      this.recipeToDelete = id;
      this.deleteRecipeDialog = true;
    },

    confirmDeleteRecipe() {
      if (this.recipeToDelete) {
        RecipeService.deleteRecipe(this.recipeToDelete).then(() => {
          this.loadRecipes();
          this.deleteRecipeDialog = false;
          this.recipeToDelete = null;
        })
        .catch(error => {
          console.error("Error deleting recipe:", error);
          alert("Failed to delete recipe.");
          this.deleteRecipeDialog = false;
          this.recipeToDelete = null;
        });
      }
    },
    
    deleteChef(id) {
      this.chefToDelete = id;
      this.deleteChefDialog = true;
    },

    confirmDeleteChef() {
      if (this.chefToDelete) {
        ChefService.deleteChef(this.chefToDelete).then(() => {
          this.loadChefs();
          this.deleteChefDialog = false;
          this.chefToDelete = null;
        })
        .catch(error => {
          console.error("Error deleting chef:", error);
          alert("Failed to delete chef.");
          this.deleteChefDialog = false;
          this.chefToDelete = null;
        });
      }
    }
  }
};
</script>

<style>
.matcha-table thead {
  background-color: #F8BBD0!important; 
}

.matcha-table thead th {
  color: #880E4F !important;    
  font-weight: 700 !important;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.matcha-table tbody tr:nth-child(even) {
  background-color: #f1f8e9 !important;  
}
</style>