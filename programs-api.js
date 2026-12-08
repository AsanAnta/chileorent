/**
 * ==============================================================================
 * SPRINT 11: FRONTEND FETCH API & PROTECTED CRUD CLIENT (programs-api.js)
 * ==============================================================================
 * Mengintegrasikan:
 * - Task 01 (CORS)    : Frontend (http://localhost:3000) memanggil API (http://localhost:8000)
 * - Task 02 (GET API) : fetch('http://localhost:8000/api/programs') + renderProgramList(data.data)
 * - Task 03 (CRUD)    : GET, POST, PUT, DELETE /api/programs terhubung penuh ke UI
 * - Target Sprint 05  : Mengirim header Authorization: Bearer <JWT> dari POST /api/login
 * ==============================================================================
 */

const PROGRAM_API_CONFIG = {
    DEFAULT_BASE_URL: 'http://localhost:8000',
    BASE_URL_STORAGE_KEY: 'chileorent_api_base_url',
    TOKEN_STORAGE_KEY: 'chileorent_jwt_token',
    USER_STORAGE_KEY: 'chileorent_jwt_user'
};

/**
 * Mengambil Base URL Backend API (default: http://localhost:8000)
 */
function getApiBaseUrl() {
    const saved = localStorage.getItem(PROGRAM_API_CONFIG.BASE_URL_STORAGE_KEY);
    return (saved || PROGRAM_API_CONFIG.DEFAULT_BASE_URL).replace(/\/+$/, '');
}

function setApiBaseUrl(url) {
    const cleaned = String(url || '').trim().replace(/\/+$/, '');
    if (cleaned) {
        localStorage.setItem(PROGRAM_API_CONFIG.BASE_URL_STORAGE_KEY, cleaned);
    }
    return getApiBaseUrl();
}

function getJwtToken() {
    return localStorage.getItem(PROGRAM_API_CONFIG.TOKEN_STORAGE_KEY) || '';
}

function getJwtUser() {
    try {
        const raw = localStorage.getItem(PROGRAM_API_CONFIG.USER_STORAGE_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch (_) {
        return null;
    }
}

function saveJwtSession(token, user) {
    if (token) {
        localStorage.setItem(PROGRAM_API_CONFIG.TOKEN_STORAGE_KEY, token);
    }
    if (user) {
        localStorage.setItem(PROGRAM_API_CONFIG.USER_STORAGE_KEY, JSON.stringify(user));
    }
}

function clearJwtSession() {
    localStorage.removeItem(PROGRAM_API_CONFIG.TOKEN_STORAGE_KEY);
    localStorage.removeItem(PROGRAM_API_CONFIG.USER_STORAGE_KEY);
}

/**
 * Helper terpadu untuk mencatat log setiap HTTP Request ke console UI & DevTools
 */
function logApiActivity(entry) {
    if (typeof window.onProgramApiLog === 'function') {
        window.onProgramApiLog(entry);
    }
}

/**
 * Helper untuk membentuk error terstruktur dari JSON response API (401, 422, 404, dll.)
 */
function buildApiError(status, payload) {
    const messages = [];
    if (payload && payload.errors && typeof payload.errors === 'object') {
        Object.values(payload.errors).forEach((arr) => {
            if (Array.isArray(arr)) {
                arr.forEach((m) => messages.push(m));
            }
        });
    }
    const err = new Error(messages.length > 0 ? messages.join(' ') : (payload?.message || `HTTP Error ${status}`));
    err.status = status;
    err.payload = payload;
    err.fieldErrors = payload?.errors || {};
    return err;
}

/**
 * Helper Fetch dengan Bearer JWT Token, penanganan JSON, dan pencatatan waktu/CORS
 */
async function requestProgramApi(endpointPath, options = {}) {
    const baseUrl = getApiBaseUrl();
    const url = `${baseUrl}${endpointPath}`;
    const token = getJwtToken();
    const startTime = performance.now();

    const headers = {
        Accept: 'application/json',
        ...(options.headers || {})
    };

    if (token && options.includeAuth !== false) {
        headers.Authorization = `Bearer ${token}`;
    }

    const fetchOptions = {
        method: options.method || 'GET',
        mode: 'cors',
        headers,
        body: options.body
    };

    let response;
    let payload = null;

    try {
        response = await fetch(url, fetchOptions);
        const text = await response.text();
        try {
            payload = text ? JSON.parse(text) : {};
        } catch (_) {
            payload = { message: text || `Invalid JSON response (HTTP ${response.status})` };
        }
    } catch (networkErr) {
        const duration = Math.round(performance.now() - startTime);
        logApiActivity({
            method: fetchOptions.method,
            url,
            origin: window.location.origin,
            status: 'NETWORK / CORS ERROR',
            duration,
            ok: false,
            payload: { error: networkErr.message }
        });
        const err = new Error(
            `Gagal terhubung ke ${url}. Pastikan server backend berjalan di ${baseUrl} dan origin ${window.location.origin} diizinkan di config/cors.php.`
        );
        err.status = 0;
        throw err;
    }

    const duration = Math.round(performance.now() - startTime);
    logApiActivity({
        method: fetchOptions.method,
        url,
        origin: window.location.origin,
        status: response.status,
        duration,
        ok: response.ok,
        payload
    });

    if (!response.ok) {
        throw buildApiError(response.status, payload);
    }

    return payload;
}

/**
 * ==============================================================================
 * AUTHENTICATION (POST /api/login) - Target Sprint 05: JWT
 * ==============================================================================
 */
async function loginWithJwt(email, password) {
    const data = await requestProgramApi('/api/login', {
        method: 'POST',
        includeAuth: false,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
    });

    if (data && data.access_token) {
        saveJwtSession(data.access_token, data.user || { email });
    }
    return data;
}

/**
 * ==============================================================================
 * TASK 02: CONSUME PROGRAM API (GET /api/programs)
 * Mengikuti pola slide:
 * fetch('http://localhost:8000/api/programs')
 *   .then(response => response.json())
 *   .then(data => renderProgramList(data.data));
 * ==============================================================================
 */
function fetchAndRenderPrograms() {
    const baseUrl = getApiBaseUrl();
    const url = `${baseUrl}/api/programs`;
    const token = getJwtToken();
    const startTime = performance.now();

    const headers = { Accept: 'application/json' };
    if (token) {
        headers.Authorization = `Bearer ${token}`;
    }

    return fetch(url, { method: 'GET', mode: 'cors', headers })
        .then(async (response) => {
            const payload = await response.json().catch(() => ({}));
            const duration = Math.round(performance.now() - startTime);

            logApiActivity({
                method: 'GET',
                url,
                origin: window.location.origin,
                status: response.status,
                duration,
                ok: response.ok,
                payload
            });

            if (!response.ok) {
                throw buildApiError(response.status, payload);
            }
            return payload;
        })
        .then((data) => {
            if (typeof window.renderProgramList === 'function') {
                window.renderProgramList(data.data || []);
            }
            return data;
        });
}

/**
 * ==============================================================================
 * TASK 03: CRUD OPERATIONS TERHUBUNG KE REST API
 * ==============================================================================
 */
async function fetchSingleProgram(id) {
    return requestProgramApi(`/api/programs/${encodeURIComponent(id)}`, {
        method: 'GET'
    });
}

async function createProgramViaApi(formData) {
    return requestProgramApi('/api/programs', {
        method: 'POST',
        body: formData
    });
}

async function updateProgramViaApi(id, { nama, deskripsi, imageFile = null }) {
    // Jika ada gambar baru, kirim POST + _method=PUT via multipart/form-data agar $_FILES terbaca oleh PHP
    if (imageFile) {
        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('nama', nama);
        formData.append('deskripsi', deskripsi);
        formData.append('image', imageFile);

        return requestProgramApi(`/api/programs/${encodeURIComponent(id)}`, {
            method: 'POST',
            body: formData
        });
    }

    // Jika hanya update teks, kirim HTTP PUT murni sesuai Slide 03 (PUT /api/programs/{id})
    return requestProgramApi(`/api/programs/${encodeURIComponent(id)}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nama, deskripsi })
    });
}

async function deleteProgramViaApi(id) {
    return requestProgramApi(`/api/programs/${encodeURIComponent(id)}`, {
        method: 'DELETE'
    });
}
