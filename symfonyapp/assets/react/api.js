export async function apiFetch(path, options = {}) {
    const response = await fetch(path, {
        ...options,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            ...options.headers,
        },
    });

    let data = null;

    try {
        data = await response.json();
    } catch {
        data = null;
    }

    if (!response.ok) {
        const error = new Error(
            data?.message || `Request failed with status ${response.status}`,
        );

        error.status = response.status;
        error.data = data;

        throw error;
    }

    return data;
}
