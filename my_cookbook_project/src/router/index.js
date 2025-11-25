import { createRouter, createWebHistory } from "vue-router";

import RecipeList from "../components/RecipeList.vue";
import AddRecipe from "../components/AddRecipe.vue";
import EditRecipe from "../components/EditRecipe.vue";
import AddChef from '../components/AddChef.vue';
import EditChef from '../components/EditChef.vue';

const routes = [
  { path: "/", component: RecipeList },
  { path: "/add", component: AddRecipe },
  { path: "/edit/:id", component: EditRecipe },
  { path: '/add-chef', name: 'AddChef', component: AddChef},
  { path: '/edit-chef/:id', name: 'EditChef', component: EditChef},
];

export default createRouter({
  history: createWebHistory(),
  routes
});
