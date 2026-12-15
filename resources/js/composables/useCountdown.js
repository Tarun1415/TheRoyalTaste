import { computed, onUnmounted, ref } from 'vue';

export function useCountdown(acceptedAtRef, estimatedMinutesRef) {
    const nowMs = ref(Date.now());

    const timer = setInterval(() => {
        nowMs.value = Date.now();
    }, 1000);

    onUnmounted(() => clearInterval(timer));

    const targetMs = computed(() => {
        if (!acceptedAtRef.value || !estimatedMinutesRef.value) return null;
        const accepted = new Date(acceptedAtRef.value).getTime();
        if (Number.isNaN(accepted)) return null;
        return accepted + Number(estimatedMinutesRef.value) * 60 * 1000;
    });

    const totalDurationSeconds = computed(() => {
        if (!estimatedMinutesRef.value) return 0;
        return Number(estimatedMinutesRef.value) * 60;
    });

    const remainingSeconds = computed(() => {
        if (!targetMs.value) return 0;
        return Math.max(0, Math.floor((targetMs.value - nowMs.value) / 1000));
    });

    const isOverdue = computed(() => targetMs.value !== null && remainingSeconds.value === 0);

    const formattedRemaining = computed(() => {
        if (!targetMs.value) return '--:--';
        if (remainingSeconds.value === 0) return 'Any moment now';
        const mins = Math.floor(remainingSeconds.value / 60);
        const secs = remainingSeconds.value % 60;
        return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    });

    const progressPercent = computed(() => {
        if (!totalDurationSeconds.value || !targetMs.value) return 0;
        const elapsed = totalDurationSeconds.value - remainingSeconds.value;
        return Math.min(100, Math.max(0, Math.round((elapsed / totalDurationSeconds.value) * 100)));
    });

    return {
        remainingSeconds,
        formattedRemaining,
        progressPercent,
        isOverdue,
    };
}
