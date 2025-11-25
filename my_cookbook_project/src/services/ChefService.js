import axios from "axios";

const API_URL = "http://127.0.0.1:8000/api";

export default {
    getChefs() {
        return axios.get(`${API_URL}/chef/show`);
    },

    getChef(id) {
        return axios.get(`${API_URL}/chef/show/${id}`); 
    },

    addChef(data) {
        return axios.post(`${API_URL}/chef/add`, data);
    },
    
    updateChef(id, data) {
        return axios.put(`${API_URL}/chef/update/${id}`, data);
    },

    deleteChef(id) {
        return axios.delete(`${API_URL}/chef/delete/${id}`); 
    }
};
