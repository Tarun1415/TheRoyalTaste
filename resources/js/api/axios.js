import axios from 'axios';

const api = axios.create({
    baseURL: '/api',
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('trt_admin_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401 && window.location.pathname.startsWith('/admin')) {
            localStorage.removeItem('trt_admin_token');
            localStorage.removeItem('trt_admin_user');
            if (window.location.pathname !== '/admin/login') {
                window.location.href = '/admin/login';
            }
        }
        return Promise.reject(error);
    }
);

export function extractErrorMessage(error, fallback = 'Something went wrong. Please try again.') {
    if (error?.response?.data?.errors) {
        const firstKey = Object.keys(error.response.data.errors)[0];
        if (firstKey && Array.isArray(error.response.data.errors[firstKey])) {
            return error.response.data.errors[firstKey][0];
        }
    }
    return error?.response?.data?.message || error?.message || fallback;
}

export default api;
