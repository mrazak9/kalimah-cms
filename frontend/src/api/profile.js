import apiClient from './client'

export const profileApi = {
  getProfile() {
    return apiClient.get('/profile').then((res) => res.data)
  },

  updateProfile(data) {
    return apiClient.put('/profile', data).then((res) => res.data)
  },

  updatePassword(data) {
    return apiClient.put('/profile/password', data).then((res) => res.data)
  },

  uploadAvatar(file) {
    const formData = new FormData()
    formData.append('avatar', file)
    return apiClient
      .post('/profile/avatar', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      })
      .then((res) => res.data)
  },

  deleteAvatar() {
    return apiClient.delete('/profile/avatar').then((res) => res.data)
  },
}
