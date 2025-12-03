import { defineStore } from 'pinia';
import axios from 'axios';

export const useSessionStore = defineStore('session', {
  state: () => ({
    sessions: [],
    currentSession: null,
    loading: false,
  }),

  actions: {
    async fetchSessions(params = {}) {
      this.loading = true;
      try {
        const response = await axios.get('/api/sessions', { params });
        this.sessions = response.data.data;
        return response.data;
      } catch (error) {
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async fetchSession(id) {
      this.loading = true;
      try {
        const response = await axios.get(`/api/sessions/${id}`);
        this.currentSession = response.data.data;
        return response.data;
      } catch (error) {
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async createSession(data) {
      try {
        const response = await axios.post('/api/sessions', data);
        return response.data;
      } catch (error) {
        throw error;
      }
    },

    async updateSession(id, data) {
      try {
        const response = await axios.put(`/api/sessions/${id}`, data);
        return response.data;
      } catch (error) {
        throw error;
      }
    },

    async deleteSession(id) {
      try {
        const response = await axios.delete(`/api/sessions/${id}`);
        return response.data;
      } catch (error) {
        throw error;
      }
    },
  },
});
