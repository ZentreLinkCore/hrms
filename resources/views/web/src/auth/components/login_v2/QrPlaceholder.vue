<template>
    <svg :class="large ? 'qr qr-large' : 'qr'" viewBox="0 0 29 29" role="img" aria-label="Illustrative QR code placeholder">
        <rect width="29" height="29" fill="#fff" />
        <g v-for="[x, y] in FINDERS" :key="`${x}-${y}`" fill="#364334">
            <rect :x="x" :y="y" width="7" height="7" rx=".4" />
            <rect :x="x + 1" :y="y + 1" width="5" height="5" fill="#fff" />
            <rect :x="x + 2" :y="y + 2" width="3" height="3" />
        </g>
        <rect v-for="cell in cells" :key="cell.i" :x="cell.x" :y="cell.y" width="1" height="2" fill="#364334" />
    </svg>
</template>

<script setup lang="ts">
withDefaults(defineProps<{ large?: boolean }>(), { large: false });

const FINDERS = [[2, 2], [20, 2], [2, 20]];

// Same deterministic pattern as the reference design — a visual placeholder, not a scannable code.
const cells = Array.from({ length: 180 }, (_, i) => ({ i, x: 2 + (i % 25), y: 2 + Math.floor(i / 25) * 3 }))
    .filter(({ i, x, y }) => !((x < 10 && (y < 10 || y > 18)) || (x > 18 && y < 10) || (i * 7 + (i % 3)) % 5 > 2));
</script>
