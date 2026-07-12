import client from './client'

const unwrap = (r) => r.data.data

/** Admin write helpers. Reads reuse the public `api` from resources.js. */
export const admin = {
    updateProfile: (payload) => client.put('/profile', payload).then(unwrap),

    // Projects — multipart; update uses POST + _method spoofing for file uploads.
    createProject: (formData) => client.post('/projects', formData).then(unwrap),
    updateProject: (id, formData) => {
        formData.append('_method', 'PUT')
        return client.post(`/projects/${id}`, formData).then(unwrap)
    },
    deleteProject: (id) => client.delete(`/projects/${id}`),

    createCategory: (p) => client.post('/skill-categories', p).then(unwrap),
    updateCategory: (id, p) => client.put(`/skill-categories/${id}`, p).then(unwrap),
    deleteCategory: (id) => client.delete(`/skill-categories/${id}`),
    createSkill: (p) => client.post('/skills', p).then(unwrap),
    updateSkill: (id, p) => client.put(`/skills/${id}`, p).then(unwrap),
    deleteSkill: (id) => client.delete(`/skills/${id}`),

    createExperience: (p) => client.post('/experiences', p).then(unwrap),
    updateExperience: (id, p) => client.put(`/experiences/${id}`, p).then(unwrap),
    deleteExperience: (id) => client.delete(`/experiences/${id}`),

    createEducation: (p) => client.post('/education', p).then(unwrap),
    updateEducation: (id, p) => client.put(`/education/${id}`, p).then(unwrap),
    deleteEducation: (id) => client.delete(`/education/${id}`),

    createService: (p) => client.post('/services', p).then(unwrap),
    updateService: (id, p) => client.put(`/services/${id}`, p).then(unwrap),
    deleteService: (id) => client.delete(`/services/${id}`),

    createLink: (p) => client.post('/contact-links', p).then(unwrap),
    updateLink: (id, p) => client.put(`/contact-links/${id}`, p).then(unwrap),
    deleteLink: (id) => client.delete(`/contact-links/${id}`),

    messages: () => client.get('/contact-messages').then((r) => r.data.data),
}

export default admin
