<template>
    <div class="brand" aria-label="ZentreLink Core HRMS, Enterprise Ecosystem">
        <!-- Official Stepped Growth Prism (public/assets/images/logos/zentrelink/zentrelink-symbol.svg);
             tier colours switch to the -dark variant's stops via CSS variables. -->
        <svg
            viewBox="0 0 256 256"
            :width="size"
            :height="size"
            fill="none"
            aria-hidden="true"
            class="brand-icon"
        >
            <defs>
                <linearGradient v-for="tier in tiers" :id="`${uid}-${tier.key}`" :key="tier.key" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" :style="{ stopColor: `var(--zl-${tier.key}-from)` }" />
                    <stop offset="100%" :style="{ stopColor: `var(--zl-${tier.key}-to)` }" />
                </linearGradient>
            </defs>
            <path v-for="tier in tiers" :key="tier.key" :d="tier.d" :fill="`url(#${uid}-${tier.key})`" />
        </svg>
        <!-- Two-line lockup: the wordmark (+ HRMS tag) over the "Enterprise Ecosystem" descriptor; the mark spans both. -->
        <span class="brand-lockup">
            <span class="brand-name">
                <span class="brand-text">ZentreLink<span class="brand-core">&nbsp;Core</span></span>
                <span class="hrms-tag">HRMS</span>
            </span>
            <span class="brand-tagline">Enterprise Ecosystem</span>
        </span>
    </div>
</template>

<script setup lang="ts">
import { useId } from 'vue';

withDefaults(
    defineProps<{
        size?: number;
    }>(),
    {
        size: 46,
    }
);

// The mark renders twice (brand panel + mobile header), so gradient ids must be unique per instance.
const uid = `zl${useId()}`;

// Drawn base → top so the upper tiers overlap the lower ones, as in the source SVG.
const tiers = [
    { key: 'base', d: 'M 128 174 L 196 136 C 204 132 212 136 212 145 L 212 168 C 212 174 208 180 202 184 L 134 222 C 130 224 126 224 122 222 L 54 184 C 48 180 44 174 44 168 L 44 145 C 44 136 52 132 60 136 Z' },
    { key: 'mid', d: 'M 128 116 L 196 78 C 204 74 212 78 212 87 L 212 110 C 212 116 208 122 202 126 L 134 164 C 130 166 126 166 122 164 L 54 126 C 48 122 44 116 44 110 L 44 87 C 44 78 52 74 60 78 Z' },
    { key: 'top', d: 'M 128 32 L 202 74 C 208 78 208 86 202 90 L 134 128 C 130 130 126 130 122 128 L 54 90 C 48 86 48 78 54 74 Z' },
];
</script>

<style scoped>
.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--secondary);
    font-weight: 700;
    font-size: 29px;
    letter-spacing: -1.25px;
    line-height: 1;

    /* zentrelink-symbol.svg */
    --zl-top-from: #818CF8;
    --zl-top-to: #4F46E5;
    --zl-mid-from: #38BDF8;
    --zl-mid-to: #0284C7;
    --zl-base-from: #34D399;
    --zl-base-to: #059669;
}

/* zentrelink-symbol-dark.svg */
.enterprise-login[data-theme='dark'] .brand {
    --zl-top-from: #A5B4FC;
    --zl-top-to: #6366F1;
    --zl-mid-from: #38BDF8;
    --zl-mid-to: #06B6D4;
    --zl-base-from: #6EE7B7;
    --zl-base-to: #10B981;
}

.brand-icon {
    flex-shrink: 0;
}

.brand-lockup {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.brand-name {
    display: flex;
    align-items: center;
}

.brand-tagline {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 2.6px;
    text-transform: uppercase;
    color: var(--muted);
    line-height: 1;
    white-space: nowrap;
}

.brand-text {
    display: inline-flex;
    align-items: baseline;
    white-space: nowrap;
}

.brand-core {
    font-weight: 500;
}

.hrms-tag {
    font-weight: 550;
    font-size: 10px;
    letter-spacing: 1px;
    border: 1px solid var(--secondary);
    opacity: 0.65;
    padding: 3px 5px;
    border-radius: 4px;
    margin: 2px 0 0 7px;
    line-height: 1;
}

@media (max-width: 480px) {
    .brand {
        font-size: 22px;
        letter-spacing: -0.8px;
    }
    .hrms-tag {
        font-size: 9px;
        padding: 2px 4px;
        margin-left: 5px;
    }
}
</style>
