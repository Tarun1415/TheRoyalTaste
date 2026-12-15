import api from './axios';

export function createRazorpayOrder(payload) {
    return api.post('/payment/create', payload);
}

export function verifyRazorpayPayment(payload) {
    return api.post('/payment/verify', payload);
}
