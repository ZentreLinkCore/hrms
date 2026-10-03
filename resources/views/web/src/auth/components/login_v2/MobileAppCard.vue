<template>
    <div class="mobile-app-section">
        <button
            type="button"
            class="qr-button"
            @click="$emit('open-modal', 'mobile')"
            aria-label="View mobile app download options"
        >
            <QrPlaceholder />
        </button>
        <div class="mobile-app-copy">
            <strong>{{ title }}</strong>
            <p>{{ text }}</p>
            <div class="store-links">
                <button type="button" @click="$emit('open-modal', 'mobile')">
                    App Store
                    <svg
                        class="icon"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.65"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M14 3h7v7m0-7L10 14M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5" />
                    </svg>
                </button>
                <span>·</span>
                <button type="button" @click="$emit('open-modal', 'mobile')">
                    Google Play
                    <svg
                        class="icon"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.65"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M14 3h7v7m0-7L10 14M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import QrPlaceholder from './QrPlaceholder.vue';

withDefaults(
    defineProps<{
        title?: string;
        text?: string;
    }>(),
    {
        title: 'Your workspace, on the go.',
        text: 'Stay connected with the ZentreLink app.',
    }
);

defineEmits<{
    (e: 'open-modal', type: string): void;
}>();
</script>
