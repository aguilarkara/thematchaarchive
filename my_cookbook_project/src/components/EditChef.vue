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

    <h1 class="text-h4 font-weight-bold mb-4 text-center text-pink-darken-4">Edit Chef</h1>

    <v-alert v-if="loadingData" type="info" prominent class="mb-5">
      Loading chef data...
    </v-alert>

    <v-form @submit.prevent="submitForm" v-if="!loadingData">
      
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
            Update Chef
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
      chef_id: null,
      chef_name: "",
      chef_age: null,
      chef_experience: null,
      chef_specialty: "", // Correctly defined
      bio: "",
      loadingData: true,
      loadingSubmit: false,
    };
  },
  
  mounted() {
    this.chef_id = this.$route.params.id;
    this.loadChefData();
  },

  methods: {
    loadChefData() {
      ChefService.getChef(this.chef_id)
        .then(res => {
          const chef = res.data;
          this.chef_name = chef.chef_name || '';
          this.chef_age = chef.chef_age;
          this.chef_experience = chef.chef_experience;
          // Key part: ensures the specialty is loaded correctly
          this.chef_specialty = chef.chef_specialty || ''; 
          this.bio = chef.bio || '';
        })
        .catch(error => {
          console.error("Error loading chef data:", error);
          alert("Failed to load chef data.");
        })
        .finally(() => {
          this.loadingData = false;
        });
    },
    
    submitForm() {
      this.loadingSubmit = true;
      
      const chefData = {
        chef_name: this.chef_name,
        chef_age: this.chef_age ? Number(this.chef_age) : null,
        chef_experience: this.chef_experience ? Number(this.chef_experience) : null,
        chef_specialty: this.chef_specialty, // Correctly submitted
        bio: this.bio,
      };

      ChefService.updateChef(this.chef_id, chefData)
        .then(() => {
          alert("Chef updated successfully!");
          this.$router.push({ path: '/', query: { tab: 'Chefs' } });
        })
        .catch(error => {
          console.error("Error updating chef:", error.response?.data || error);
          alert("Failed to update chef.");
        })
        .finally(() => {
          this.loadingSubmit = false;
        });
    }
  }
};
</script>