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

    <h1 class="text-h4 font-weight-bold mb-4 text-center text-pink-darken-4">Add New Chef 👨‍🍳</h1>

    <v-form @submit.prevent="submitForm">
      
      <v-text-field 
        v-model="chef_name" 
        label="Chef Name" 
        required 
        clearable 
        variant="outlined">
      </v-text-field>
      
      <v-row>
        <v-col cols="12" sm="6">
            <v-text-field 
              v-model="chef_age" 
              label="Age" 
              type="number" 
              clearable 
              variant="outlined" 
              min="18">
            </v-text-field>
        </v-col>
        <v-col cols="12" sm="6">
            <v-text-field 
              v-model="chef_experience" 
              label="Years of Experience" 
              type="number" 
              clearable 
              variant="outlined" 
              min="0">
            </v-text-field>
        </v-col>
      </v-row>
      
      <v-combobox
        v-model="chef_specialty"
        label="Specialty (Cuisine)"
        :items="['American', 'Italian', 'Filipino', 'Japanese', 'Chinese', 'Mexican', 'Indian','Korean', 'Mediterranean']"
        variant="outlined"
      ></v-combobox>

      <v-textarea 
        v-model="bio" 
        label="Short Bio" 
        clearable 
        variant="outlined">
      </v-textarea>

      <v-row class="mt-6">
        <v-col class="d-flex justify-end">
          <v-btn 
            @click="$router ? $router.go(-1) : window.history.back()" 
            color="grey-lighten-1" 
            variant="flat" 
            class="me-2"
          >
            Cancel
          </v-btn>
          <v-btn 
            type="submit" 
            color="pink-lighten-4" 
            class="text-pink-darken-2" 
            :loading="loading">
            Add Chef
          </v-btn>
        </v-col>
      </v-row>
    </v-form>
  </v-container>
</template>

<script>
import ChefService from "../services/ChefService.js";

export default {
  data() {
    return {
      chef_name: "",
      chef_age: null,
      chef_experience: null,
      chef_specialty: "", // This is the correct property name
      bio: "",
      loading: false,
    };
  },
  methods: {
    submitForm() {
      this.loading = true;
      const chefData = {
        chef_name: this.chef_name,
        // Convert to Number or maintain null if empty string is passed
        chef_age: this.chef_age ? Number(this.chef_age) : null,
        chef_experience: this.chef_experience ? Number(this.chef_experience) : null,
        chef_specialty: this.chef_specialty, // This now correctly holds the combobox value
        bio: this.bio,
      };

      ChefService.addChef(chefData)
        .then(() => {
          alert("Chef added successfully!");
          // Navigate back to the home route and switch to the 'Chefs' tab
          this.$router.push({ path: '/', query: { tab: 'Chefs' } }); 
        })
        .catch(error => {
          console.error("Error adding chef:", error.response?.data || error);
          alert("Failed to add chef. Check console for details.");
        })
        .finally(() => {
          this.loading = false;
        });
    }
  }
};
</script>