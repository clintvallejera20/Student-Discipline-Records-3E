
const API_URL =
    'http://localhost/Disiplina-Student-Discipline-System/api';

export async function api(path, options = {}) {
    try {
        const response = await fetch(`${API_URL}/${path}`, {
            ...options,
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers,
            },
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'API request failed');
        }

        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

export default api;
