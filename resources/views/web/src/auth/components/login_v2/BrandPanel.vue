<template>
    <aside class="brand-panel">
        <BrandMark />

        <div class="brand-story">
            <div class="eyebrow">
                <span /> PEOPLE FIRST. ALWAYS.
            </div>
            <h1>
                Good work starts
                <br />
                with your <span>people.</span>
            </h1>
            <p>
                Bring your people, time, and payroll together.
                <br class="desktop-break" /> A simpler workday for employees and
                HR teams alike.
            </p>
        </div>

        <div class="landscape" aria-hidden="true">
            <!-- Day/night office scene: the sun sets and the moon rises when the theme changes. -->
            <svg class="landscape-art scene" viewBox="0 0 600 460" fill="none">
                <defs>
                    <clipPath id="landscape-clip">
                        <rect x="12" y="15" width="576" height="430" rx="190" />
                    </clipPath>
                    <mask id="scene-moon-cut">
                        <rect width="600" height="460" fill="#fff" />
                        <circle cx="462" cy="110" r="40" fill="#000" />
                    </mask>
                </defs>
                <g clip-path="url(#landscape-clip)">
                    <rect class="sky" width="600" height="460" />
                    <circle
                        v-for="star in STARS"
                        :key="`${star.x}-${star.y}`"
                        class="star"
                        :cx="star.x"
                        :cy="star.y"
                        :r="star.r"
                        :style="{ transitionDelay: `${star.delay}ms` }"
                    />
                    <g class="sun">
                        <circle cx="440" cy="128" r="74" class="sun-halo" />
                        <circle cx="440" cy="128" r="54" class="sun-disc" />
                    </g>
                    <g class="moon">
                        <circle cx="440" cy="128" r="66" class="moon-halo" />
                        <circle cx="440" cy="128" r="46" class="moon-disc" mask="url(#scene-moon-cut)" />
                    </g>

                    <path class="hill-back" d="M-40 300C90 236 250 262 360 274S560 232 640 250V480H-40Z" />

                    <g class="tree">
                        <rect x="137" y="330" width="6" height="44" rx="2" class="trunk" />
                        <circle cx="140" cy="316" r="24" class="canopy" />
                        <circle cx="125" cy="334" r="14" class="canopy" />
                        <rect x="467" y="326" width="6" height="48" rx="2" class="trunk" />
                        <circle cx="470" cy="310" r="26" class="canopy" />
                        <circle cx="487" cy="330" r="15" class="canopy" />
                    </g>

                    <g class="bushes">
                        <circle cx="356" cy="222" r="9" />
                        <circle cx="376" cy="218" r="11" />
                        <circle cx="398" cy="222" r="9" />
                        <circle cx="417" cy="224" r="7" />
                    </g>

                    <g class="building">
                        <rect x="168" y="286" width="64" height="88" class="wall-shade" />
                        <rect x="338" y="232" width="94" height="142" class="wall-shade" />
                        <rect x="232" y="150" width="106" height="224" class="wall" />
                        <rect x="226" y="142" width="118" height="10" rx="3" class="trim" />
                        <rect x="164" y="280" width="72" height="8" rx="3" class="trim" />
                        <rect x="334" y="226" width="102" height="8" rx="3" class="trim" />
                        <rect
                            v-for="win in WINDOWS"
                            :key="`${win.x}-${win.y}`"
                            :class="win.lit ? 'window window-lit' : 'window'"
                            :x="win.x"
                            :y="win.y"
                            :width="win.w"
                            :height="win.h"
                            rx="2"
                            :style="{ transitionDelay: `${win.delay}ms` }"
                        />
                        <rect x="263" y="324" width="44" height="6" rx="2" class="awning" />
                        <rect x="271" y="330" width="28" height="44" rx="3" class="door" />
                        <path d="M285 334v40" class="door-split" />
                    </g>

                    <path class="ground" d="M-20 372C120 362 470 362 620 370V480H-20Z" />
                    <path class="lawn" d="M-20 420C150 404 420 408 620 398V480H-20Z" />
                    <path class="walkway" d="M271 374h28l26 76h-80Z" />
                    <g stroke="var(--field-stroke)" stroke-width="1.5" opacity=".4">
                        <path d="M40 452c120-40 140-38 196-40M365 412c76 2 140-4 230-26M30 470c150-36 380-40 560-70" />
                    </g>

                    <g
                        v-for="person in PEOPLE"
                        :key="person.x"
                        :transform="`translate(${person.x} ${person.feet}) scale(${person.scale})`"
                    >
                        <path
                            v-if="person.wave"
                            d="M9 -25 17 -45"
                            :stroke="person.outfit"
                            stroke-width="6"
                            stroke-linecap="round"
                        />
                        <path :fill="person.outfit" d="M-12 0v-20a12 12 0 0 1 24 0V0Z" />
                        <circle cy="-42" r="8.5" :fill="person.skin" />
                        <path :fill="person.hair" d="M-8.5 -42a8.5 8.5 0 0 1 17 0c-4-3.5-13-3.5-17 0Z" />
                    </g>
                </g>
                <g stroke="var(--hill-front)" stroke-width="2" stroke-linecap="round">
                    <path d="M62 250v-65m0 44-10-10m10-1 10-10m-10-2-8-9m8-2 8-9M533 282v-66m0 40-10-10m10 0 10-10m-10-3-8-9m8-3 8-9" />
                </g>
                <g fill="var(--hill-front)">
                    <ellipse
                        cx="56"
                        cy="215"
                        rx="3.5"
                        ry="7"
                        transform="rotate(-35 56 215)"
                    />
                    <ellipse
                        cx="68"
                        cy="204"
                        rx="3.5"
                        ry="7"
                        transform="rotate(35 68 204)"
                    />
                    <ellipse cx="62" cy="184" rx="3.5" ry="7" />
                    <ellipse
                        cx="527"
                        cy="242"
                        rx="3.5"
                        ry="7"
                        transform="rotate(-35 527 242)"
                    />
                    <ellipse
                        cx="539"
                        cy="231"
                        rx="3.5"
                        ry="7"
                        transform="rotate(35 539 231)"
                    />
                </g>
            </svg>
            <div class="people-card">
                <div class="card-overline">
                    <span class="status-dot" /> A little more connected
                </div>
                <div class="avatar-stack">
                    <span class="avatar avatar-one">JL</span>
                    <span class="avatar avatar-two">AK</span>
                    <span class="avatar avatar-three">MS</span>
                    <span class="avatar avatar-four">+8</span>
                    <span class="people-text">
                        One team.
                        <br />
                        <strong>Endless possibilities.</strong>
                    </span>
                </div>
            </div>
            <div class="leave-card">
                <span class="check-circle">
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
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </span>
                <div>
                    <strong>Time off, peace of mind.</strong>
                    <span>Leave request approved</span>
                </div>
                <svg
                    class="tiny-spark"
                    width="19"
                    height="19"
                    viewBox="0 0 20 20"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        d="M10 2v16M2 10h16M4 4l12 12M4 16 16 4"
                        stroke="currentColor"
                        stroke-width="1.7"
                    />
                </svg>
            </div>
            <div class="landscape-caption">
                <span /> MORE HUMAN. MORE TOGETHER.
            </div>
        </div>

        <section class="hrms-details" aria-labelledby="hrms-details-title">
            <div class="hrms-details-heading">
                <h2 id="hrms-details-title">Everything your workday needs.</h2>
                <span>ONE CONNECTED HRMS</span>
            </div>
            <div class="hrms-feature-grid">
                <div class="hrms-feature">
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
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    <div>
                        <h3>People & employee records</h3>
                        <p>
                            Profiles, documents, and your team directory, all in one place.
                        </p>
                    </div>
                </div>
                <div class="hrms-feature">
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
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    <div>
                        <h3>Time & attendance</h3>
                        <p>Keep track of work hours, shifts, and everyday schedules.</p>
                    </div>
                </div>
                <div class="hrms-feature">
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
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    <div>
                        <h3>Leave & approvals</h3>
                        <p>
                            Request time off, check balances, and keep your team in sync.
                        </p>
                    </div>
                </div>
                <div class="hrms-feature">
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
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    <div>
                        <h3>Payroll & payslips</h3>
                        <p>
                            Find your payslips and pay information whenever you need them.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <div class="panel-bottom">
            <span class="panel-bottom-icon">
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
                    <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z" />
                    <path d="m8.5 12 2.5 2.5 4.5-5" />
                </svg>
            </span>
            <div>
                <strong>Built for your people. Backed by trust.</strong>
                <p>Role-based access. Private employee data. Peace of mind.</p>
            </div>
        </div>

        <div class="panel-foot">
            <span>People & possibilities, together.</span>
            <span>
                Est. for a better workday
                <svg
                    width="15"
                    height="15"
                    viewBox="0 0 20 20"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        d="M10 2v16M2 10h16M4 4l12 12M4 16 16 4"
                        stroke="currentColor"
                        stroke-width="1.5"
                    />
                </svg>
            </span>
        </div>
    </aside>
</template>

<script setup lang="ts">
import BrandMark from './BrandMark.vue';

type SceneWindow = { x: number; y: number; w: number; h: number; lit: boolean; delay: number };

/** Builds a window grid; `lit` marks the ones that glow at night (a fixed, irregular pattern). */
function windowGrid(xs: number[], ys: number[], w: number, h: number, offset: number): SceneWindow[] {
    return ys.flatMap((y, row) => xs.map((x, col) => {
        const i = offset + row * xs.length + col;
        return { x, y, w, h, lit: (i * 37) % 7 > 1, delay: 120 + ((i * 53) % 11) * 45 };
    }));
}

const WINDOWS: SceneWindow[] = [
    ...windowGrid([246, 275, 304], [166, 196, 226, 256, 286], 20, 18, 0),   // tower
    ...windowGrid([350, 377, 404], [248, 276, 304, 332], 18, 16, 15),       // right wing
    ...windowGrid([180, 206], [302, 332], 16, 16, 27),                       // left wing
];

const STARS = [
    [70, 140, 1.6], [118, 92, 1.2], [176, 128, 1.8], [214, 70, 1.3], [268, 128, 1], [300, 92, 1.5],
    [344, 58, 1.1], [372, 132, 1.2], [520, 70, 1.4], [548, 166, 1.1], [150, 192, 1.2], [528, 214, 1],
].map(([x, y, r], i) => ({ x, y, r, delay: 300 + i * 70 }));

// Five neighbours in front of the office; one waves, one is stepping out of the door.
const PEOPLE = [
    { x: 214, feet: 428, scale: 1, outfit: '#7e917c', skin: '#d9a77c', hair: '#3b2f2a', wave: false },
    { x: 246, feet: 430, scale: 0.92, outfit: '#e5bd62', skin: '#f1d3b3', hair: '#8a6a4a', wave: true },
    { x: 285, feet: 398, scale: 0.72, outfit: '#d9bb94', skin: '#7b4f33', hair: '#2b2522', wave: false },
    { x: 326, feet: 429, scale: 1.04, outfit: '#45583d', skin: '#a56f48', hair: '#2b2522', wave: false },
    { x: 358, feet: 431, scale: 0.9, outfit: '#b1b7c9', skin: '#e8c19b', hair: '#5a4636', wave: false },
];
</script>

<style scoped>
/* Scene palette — switches with the page theme; every fill cross-fades, the sun and moon trade places. */
.scene {
    --sky: #f7f0d9;
    --wall: #fdfaf1;
    --wall-shade: #f0eadb;
    --wall-line: #ddd3b8;
    --trim: #d6ccae;
    --window: #d9e2d2;
    --window-lit: #d9e2d2;
    --door: #6f8064;
    --walkway: #ebdfbd;
    --trunk: #8a7556;
    --moon: #f1e8c8;
    --star: #fff6d8;
}

.enterprise-login[data-theme='dark'] .scene {
    --sky: #262f22;
    --wall: #3d4737;
    --wall-shade: #353e30;
    --wall-line: #4b5643;
    --trim: #4c5744;
    --window: #2c3428;
    --window-lit: #e8c46f;
    --door: #e8c46f;
    --walkway: #4a4935;
    --trunk: #5b4d39;
}

.sky { fill: var(--sky); }
.hill-back { fill: var(--hill-back); }
.ground { fill: var(--hill-middle); }
.lawn { fill: var(--hill-front); }
.walkway { fill: var(--walkway); }
.canopy { fill: var(--hill-front); }
.trunk { fill: var(--trunk); }
.bushes circle { fill: var(--hill-middle); }
.wall { fill: var(--wall); stroke: var(--wall-line); stroke-width: 1.5; }
.wall-shade { fill: var(--wall-shade); stroke: var(--wall-line); stroke-width: 1.5; }
.trim { fill: var(--trim); }
.window { fill: var(--window); }
.window-lit { fill: var(--window-lit); }
.awning { fill: var(--gold); }
.door { fill: var(--door); }
.door-split { stroke: var(--wall); stroke-width: 1.5; }

.sky, .hill-back, .ground, .lawn, .walkway, .canopy, .trunk, .bushes circle,
.wall, .wall-shade, .trim, .window, .door, .door-split {
    transition: fill 700ms ease, stroke 700ms ease;
}

/* Sun sets behind the hill; the moon rises in its place. */
.sun,
.moon {
    transition: transform 900ms cubic-bezier(.65, 0, .35, 1), opacity 700ms ease;
}
.sun-disc { fill: var(--illustration-sun); }
.sun-halo { stroke: var(--illustration-sun); stroke-opacity: .35; }
.moon-disc { fill: var(--moon); }
.moon-halo { stroke: var(--moon); stroke-opacity: .18; }
.moon { opacity: 0; transform: translateY(90px); }
.enterprise-login[data-theme='dark'] .sun { opacity: 0; transform: translateY(90px); }
.enterprise-login[data-theme='dark'] .moon { opacity: 1; transform: none; }

.star { fill: var(--star); opacity: 0; transition: opacity 600ms ease; }
.enterprise-login[data-theme='dark'] .star { opacity: .85; }

@media (prefers-reduced-motion: reduce) {
    .sky, .hill-back, .ground, .lawn, .walkway, .canopy, .trunk, .bushes circle,
    .wall, .wall-shade, .trim, .window, .door, .door-split,
    .sun, .moon, .star {
        transition: none !important;
        animation: none !important;
    }

    .sun,
    .moon {
        transform: none !important;
    }

    .moon {
        opacity: 0;
    }

    .enterprise-login[data-theme='dark'] .sun {
        opacity: 0;
    }

    .enterprise-login[data-theme='dark'] .moon {
        opacity: 1;
    }
}
</style>
