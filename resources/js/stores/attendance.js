import { defineStore } from 'pinia';
import axios from 'axios';

export const useAttendanceStore = defineStore('attendance', {
  state: () => ({
    attendances: [],
    loading: false,
  }),

  actions: {
    async submitAttendance(data) {
      try {
        const response = await axios.post('/api/attendance/submit', data);
        return response.data;
      } catch (error) {
        throw error;
      }
    },

    async fetchSessionAttendances(sessionId) {
      this.loading = true;
      try {
        const response = await axios.get(`/api/attendance/session/${sessionId}`);
        this.attendances = response.data.data;
        return response.data;
      } catch (error) {
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async fetchUserAttendances(userId) {
      this.loading = true;
      try {
        const response = await axios.get(`/api/attendance/user/${userId}`);
        this.attendances = response.data.data;
        return response.data;
      } catch (error) {
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async validateQr(sessionId, token) {
      try {
        const response = await axios.post('/api/qr/validate', {
          session_id: sessionId,
          token,
        });
        return response.data;
      } catch (error) {
        throw error;
      }
    },
  },
});
