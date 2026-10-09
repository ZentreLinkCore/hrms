<template>
    <div class="brand" aria-label="ZentreLink Core HRMS, Enterprise Ecosystem">
        <!-- Light Theme Dedicated Mark -->
        <img
            src="/public/assets/images/logos/zentrelink/zentrelink-symbol-light.png"
            :width="size"
            :height="size"
            alt="ZentreLink Core"
            class="brand-icon icon-light object-contain"
        />
        <!-- Dark Theme Dedicated Mark -->
        <img
            src="/public/assets/images/logos/zentrelink/zentrelink-symbol-dark.png"
            :width="size"
            :height="size"
            alt="ZentreLink Core"
            class="brand-icon icon-dark object-contain"
        />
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
</script>

<style scoped>
.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #0F172A;
    font-weight: 700;
    font-size: 28px;
    letter-spacing: -1px;
    line-height: 1;
    transition: color 0.3s ease;
}

.enterprise-login[data-theme='dark'] .brand {
    color: #F8FAFC;
}

.brand-icon {
    flex-shrink: 0;
    transition: opacity 0.25s ease;
}

.icon-dark {
    display: none;
}

.icon-light {
    display: block;
}

.enterprise-login[data-theme='dark'] .icon-light {
    display: none;
}

.enterprise-login[data-theme='dark'] .icon-dark {
    display: block;
}

.brand-lockup {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.brand-name {
    display: flex;
    align-items: center;
}

.brand-tagline {
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 2.2px;
    text-transform: uppercase;
    color: #64748B;
    line-height: 1;
    white-space: nowrap;
    transition: color 0.3s ease;
}

.enterprise-login[data-theme='dark'] .brand-tagline {
    color: #94A3B8;
}

.brand-text {
    display: inline-flex;
    align-items: baseline;
    white-space: nowrap;
}

.brand-core {
    font-weight: 600;
    color: #1D4ED8;
    transition: color 0.3s ease;
}

.enterprise-login[data-theme='dark'] .brand-core {
    color: #38BDF8;
}

.hrms-tag {
    font-weight: 700;
    font-size: 9.5px;
    letter-spacing: 0.8px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    color: #1D4ED8;
    padding: 2.5px 6px;
    border-radius: 5px;
    margin: 1px 0 0 8px;
    line-height: 1;
    text-transform: uppercase;
    transition: all 0.3s ease;
}

.enterprise-login[data-theme='dark'] .hrms-tag {
    background: rgba(14, 165, 233, 0.15);
    border: 1px solid rgba(56, 189, 248, 0.4);
    color: #38BDF8;
}

@media (max-width: 480px) {
    .brand {
        font-size: 22px;
        letter-spacing: -0.8px;
    }
    .hrms-tag {
        font-size: 8.5px;
        padding: 2px 4px;
        margin-left: 6px;
    }
}
</style>
