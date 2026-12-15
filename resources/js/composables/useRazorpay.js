import { ref } from 'vue';

function ensureRazorpayScript() {
    return new Promise((resolve, reject) => {
        if (window.Razorpay) {
            resolve(window.Razorpay);
            return;
        }

        const existing = document.querySelector('script[src*="checkout.razorpay.com"]');
        if (existing) {
            existing.addEventListener('load', () => resolve(window.Razorpay));
            existing.addEventListener('error', () => reject(new Error('Failed to load Razorpay SDK.')));
            return;
        }

        const script = document.createElement('script');
        script.src = 'https://checkout.razorpay.com/v1/checkout.js';
        script.async = true;
        script.onload = () => resolve(window.Razorpay);
        script.onerror = () => reject(new Error('Failed to load Razorpay SDK.'));
        document.body.appendChild(script);
    });
}

export function useRazorpay() {
    const processing = ref(false);

    async function openCheckout({
        key,
        amount,
        currency = 'INR',
        razorpayOrderId,
        customerName,
        phone,
        tableNumber,
        onSuccess,
        onDismiss,
        onError,
    }) {
        processing.value = true;
        try {
            const RazorpayCtor = await ensureRazorpayScript();

            const options = {
                key,
                amount,
                currency,
                name: 'The Royal Taste',
                description: `Table ${tableNumber} Dining Order`,
                order_id: razorpayOrderId,
                prefill: {
                    name: customerName || '',
                    contact: phone || '',
                },
                theme: {
                    color: '#EA580C',
                },
                handler: async (response) => {
                    try {
                        await onSuccess?.(response);
                    } finally {
                        processing.value = false;
                    }
                },
                modal: {
                    ondismiss: () => {
                        processing.value = false;
                        onDismiss?.();
                    },
                },
            };

            const rzp = new RazorpayCtor(options);
            rzp.on('payment.failed', (response) => {
                processing.value = false;
                onError?.(response?.error?.description || 'Payment failed. Please try again.');
            });

            rzp.open();
        } catch (err) {
            processing.value = false;
            onError?.(err.message || 'Unable to launch Razorpay checkout.');
        }
    }

    return {
        processing,
        openCheckout,
    };
}
