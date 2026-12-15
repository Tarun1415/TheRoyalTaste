import { computed, onUnmounted, ref, watch } from 'vue';
import { echoConnected, getEcho } from '../echo';

/**
 * Subscribe to a Reverb/Echo channel with automatic 5-second polling fallback
 * whenever Reverb is unconfigured or WebSocket is disconnected.
 */
export function useRealtime({
    channel,
    isPrivate = false,
    events = {},
    onPoll = null,
    intervalMs = 5000,
}) {
    const echo = getEcho();
    const isPolling = ref(false);
    let pollTimer = null;
    let activeChannel = null;

    const mode = computed(() => (echo && echoConnected.value ? 'realtime' : 'polling'));

    function startPolling() {
        if (!onPoll || pollTimer) return;
        isPolling.value = true;
        pollTimer = setInterval(() => {
            onPoll();
        }, intervalMs);
    }

    function stopPolling() {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
        isPolling.value = false;
    }

    function connect() {
        if (echo && channel) {
            activeChannel = isPrivate ? echo.private(channel) : echo.channel(channel);
            Object.entries(events).forEach(([eventName, handler]) => {
                activeChannel.listen(`.${eventName}`, handler);
            });
        }

        if (!echo || !echoConnected.value) {
            startPolling();
        }
    }

    const stopWatch = watch(echoConnected, (connected) => {
        if (connected) {
            stopPolling();
        } else {
            startPolling();
        }
    });

    function disconnect() {
        stopPolling();
        stopWatch();
        if (echo && channel) {
            echo.leave(channel);
        }
        activeChannel = null;
    }

    connect();
    onUnmounted(disconnect);

    return {
        mode,
        echoConnected,
        isPolling,
        disconnect,
    };
}
