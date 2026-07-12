import client from './client'

/** Public read helpers — every response is unwrapped from its `data` envelope. */
export const api = {
    profile: () => client.get('/profile').then((r) => r.data.data),
    projects: () => client.get('/projects').then((r) => r.data.data),
    project: (slug) => client.get(`/projects/${slug}`).then((r) => r.data.data),
    skillCategories: () => client.get('/skill-categories').then((r) => r.data.data),
    experiences: () => client.get('/experiences').then((r) => r.data.data),
    education: () => client.get('/education').then((r) => r.data.data),
    services: () => client.get('/services').then((r) => r.data.data),
    contactLinks: () => client.get('/contact-links').then((r) => r.data.data),
    cv: () => client.get('/cv').then((r) => r.data.url),
    sendMessage: (payload) => client.post('/contact-messages', payload).then((r) => r.data.data),
}

export default api
