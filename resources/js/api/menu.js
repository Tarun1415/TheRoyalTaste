import api from './axios';

export function fetchPublicMenu(params = {}) {
    return api.get('/menu', { params });
}
