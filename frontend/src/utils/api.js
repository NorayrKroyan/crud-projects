export async function fetchJson(url, opts = {}) {
    const method = (opts.method || 'GET').toUpperCase()

    const headers = {
        Accept: 'application/json',
        ...(opts.headers || {}),
    }

    let body = opts.body

    // If body is a plain object/array, JSON encode it
    const isFormData = typeof FormData !== 'undefined' && body instanceof FormData
    if (body != null && !isFormData && typeof body !== 'string') {
        headers['Content-Type'] = 'application/json'
        body = JSON.stringify(body)
    } else if (typeof body === 'string') {
        headers['Content-Type'] = 'application/json'
    }

    const res = await fetch(url, {
        method,
        headers,
        // IMPORTANT: do NOT include credentials
        // credentials: 'include',
        body: method === 'GET' || method === 'HEAD' ? undefined : body,
    })

    if (!res.ok) {
        const txt = await res.text().catch(() => '')
        throw new Error(txt || `HTTP ${res.status}`)
    }

    const ct = res.headers.get('content-type') || ''
    if (ct.includes('application/json')) return await res.json()
    return await res.text()
}
