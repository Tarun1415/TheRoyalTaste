import api from './axios';

export function adminLogin(credentials) {
    return api.post('/admin/login', credentials);
}

export function adminLogout() {
    return api.post('/admin/logout');
}

export function fetchAdminMe() {
    return api.get('/admin/me');
}

export function fetchDashboard() {
    return api.get('/admin/dashboard');
}

export function fetchAdminPayments(params = {}) {
    return api.get('/admin/payments', { params });
}

export function fetchAdminOrders(params = {}) {
    return api.get('/admin/orders', { params });
}

export function markAdminOrderPaid(orderId) {
    return api.patch(`/admin/orders/${orderId}/mark-paid`);
}

export function acceptAdminOrder(orderId, estimatedMinutes) {
    return api.patch(`/admin/orders/${orderId}/accept`, {
        estimated_minutes: estimatedMinutes,
    });
}

export function rejectAdminOrder(orderId, rejectionReason) {
    return api.patch(`/admin/orders/${orderId}/reject`, {
        rejection_reason: rejectionReason,
    });
}

export function updateAdminOrderStatus(orderId, status) {
    return api.patch(`/admin/orders/${orderId}/status`, { status });
}

export function fetchAdminMenuItems() {
    return api.get('/admin/menu-items');
}

export function createAdminMenuItem(formData) {
    return api.post('/admin/menu-items', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
    });
}

export function updateAdminMenuItem(id, formData) {
    formData.append('_method', 'PUT');
    return api.post(`/admin/menu-items/${id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
    });
}

export function deleteAdminMenuItem(id) {
    return api.delete(`/admin/menu-items/${id}`);
}

export function fetchAdminTables() {
    return api.get('/admin/tables');
}

export function createAdminTables(payload) {
    return api.post('/admin/tables', payload);
}

export function updateAdminTable(id, payload) {
    return api.patch(`/admin/tables/${id}`, payload);
}

export function deleteAdminTable(id) {
    return api.delete(`/admin/tables/${id}`);
}
