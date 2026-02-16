import { fetchJson } from '../utils/api.js'

const API = 'http://127.0.0.1:8000/api'

export function listProjects(params = {}) {
    const usp = new URLSearchParams()
    if (params.q) usp.set('q', params.q)
    if (params.page) usp.set('page', String(params.page))
    if (params.per_page) usp.set('per_page', String(params.per_page))

    const qs = usp.toString()
    return fetchJson(`${API}/projects${qs ? `?${qs}` : ''}`)
}

export function createProject(payload) {
    return fetchJson(`${API}/projects`, { method: 'POST', body: payload })
}

export function updateProject(id, payload) {
    return fetchJson(`${API}/projects/${id}`, { method: 'PUT', body: payload })
}

export function deleteProject(id) {
    return fetchJson(`${API}/projects/${id}`, { method: 'DELETE' })
}

export function reorderProjects(items) {
    // send either array root, or {items}; backend now accepts both
    return fetchJson(`${API}/projects/reorder`, { method: 'POST', body: { items } })
}
