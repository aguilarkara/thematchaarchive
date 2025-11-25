import axios from "axios";

const API_URL = "http://localhost:8000/api";

export default {
    getRecipes() {
        return axios.get(`${API_URL}/recipe/show`);
    },

    getRecipe(id) {
        return axios.get(`${API_URL}/recipe/edit/${id}`); 
    },

    addRecipe(data) {
        return axios.post(`${API_URL}/recipe/add`, data);
    },

    updateRecipe(id, data) {
        return axios.post(`${API_URL}/recipe/update/${id}`, data);
    },

    deleteRecipe(id) {
        return axios.post(`${API_URL}/recipe/delete/${id}`);
    }
};