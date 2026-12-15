import api from './axios';

export function createCounterOrder(payload) {
    return api.post('/orders', payload);
}

export function fetchOrderById(id) {
    return api.get(`/orders/${id}`);
}
