<template>
    <aside class="brand-panel">
        <BrandMark />

        <div class="brand-hero">
            <!-- Full-bleed office district behind the headline and cards; .hero-scene (LoginPage) fades it out
                 toward the text. Day/night: the sun sets, the moon rises and the office lights come on. -->
            <svg
                class="hero-scene scene"
                viewBox="0 0 800 520"
                preserveAspectRatio="xMaxYMax slice"
                fill="none"
                aria-hidden="true"
            >
                <defs>
                    <linearGradient id="hero-sky" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" class="sky-top" />
                        <stop offset=".8" class="sky-horizon" />
                    </linearGradient>
                    <radialGradient id="hero-lamp-glow">
                        <stop offset="0" class="glow-core" />
                        <stop offset="1" class="glow-edge" />
                    </radialGradient>
                    <mask id="hero-moon-cut">
                        <rect width="800" height="520" fill="#fff" />
                        <circle cx="717" cy="136" r="31" fill="#000" />
                    </mask>
                </defs>

                <rect width="800" height="520" fill="url(#hero-sky)" />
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
                    <circle cx="700" cy="150" r="58" class="sun-halo" />
                    <circle cx="700" cy="150" r="40" class="sun-disc" />
                </g>
                <g class="moon">
                    <circle cx="700" cy="150" r="52" class="moon-halo" />
                    <circle cx="700" cy="150" r="36" class="moon-disc" mask="url(#hero-moon-cut)" />
                </g>
                <g v-for="cloud in CLOUDS" :key="cloud.x" class="cloud">
                    <rect :x="cloud.x" :y="cloud.y" :width="cloud.w" height="13" rx="6.5" />
                    <circle :cx="cloud.x + cloud.w * 0.32" :cy="cloud.y + 1" r="10" />
                    <circle :cx="cloud.x + cloud.w * 0.6" :cy="cloud.y - 2" r="13" />
                </g>

                <rect
                    v-for="block in SKYLINE"
                    :key="`${block.depth}-${block.x}`"
                    :class="`city-${block.depth}`"
                    :x="block.x"
                    :y="block.top"
                    :width="block.w"
                    :height="STREET - block.top"
                />
                <path d="M152 285v-23M337 250v-24M615 222v-22" class="antenna" />

                <!-- Left offices, slanted glass tower, headquarters tower, roof-garden block, low-rise wing. -->
                <rect x="200" y="354" width="85" height="86" class="wall-shade" />
                <rect x="196" y="348" width="93" height="7" rx="3" class="trim" />
                <rect x="292" y="318" width="80" height="122" class="wall" />
                <rect x="288" y="312" width="88" height="7" rx="3" class="trim" />
                <path d="M400 232 470 206V440H400Z" class="glass" />
                <path d="M398 233 472 205" class="roof-edge" />
                <rect x="485" y="140" width="100" height="300" class="wall" />
                <rect x="490" y="148" width="90" height="292" class="glass" />
                <rect x="495" y="128" width="80" height="13" rx="2" class="trim" />
                <rect x="513" y="118" width="44" height="11" rx="2" class="trim" />
                <path d="M535 118V92" class="spire" />
                <circle cx="535" cy="89" r="3" class="beacon" />
                <g class="bushes">
                    <circle cx="612" cy="250" r="7" />
                    <circle cx="628" cy="247" r="9" />
                    <circle cx="647" cy="250" r="7" />
                    <circle cx="671" cy="249" r="8" />
                </g>
                <rect x="600" y="260" width="90" height="180" class="wall-shade" />
                <rect x="596" y="253" width="98" height="8" rx="3" class="trim" />
                <rect x="700" y="324" width="100" height="116" class="wall" />
                <rect x="696" y="318" width="108" height="7" rx="3" class="trim" />
                <rect
                    v-for="win in WINDOWS"
                    :key="`${win.x}-${win.y}`"
                    :class="win.lit ? 'window window-lit' : 'window'"
                    :x="win.x"
                    :y="win.y"
                    :width="win.w"
                    :height="win.h"
                    rx="1.5"
                    :style="{ transitionDelay: `${win.delay}ms` }"
                />
                <path d="M490 148h28l-28 78ZM400 232l24-9-24 66Z" class="sheen" />

                <!-- Glass lobby podium with the main entrance. -->
                <rect x="380" y="396" width="270" height="44" class="wall-shade" />
                <rect x="388" y="405" width="254" height="27" rx="2" class="lobby" />
                <path
                    d="M406 405v27M424 405v27M442 405v27M460 405v27M478 405v27M496 405v27M574 405v27M592 405v27M610 405v27M628 405v27"
                    class="mullion"
                />
                <rect x="376" y="390" width="278" height="7" rx="3" class="trim" />
                <rect x="505" y="399" width="60" height="6" rx="2" class="awning" />
                <rect x="515" y="405" width="40" height="35" rx="2" class="door" />
                <path d="M535 409v31" class="door-split" />

                <rect x="-10" y="438" width="820" height="90" class="plaza" />
                <path d="M515 440h40l46 88H469Z" class="walkway" />
                <path d="M-10 440H810M-10 463H810" class="paving" />
                <path d="M-10 494C170 484 380 486 489 490l-20 38H-10Z" class="lawn" />
                <path d="M581 490c100-2 170-6 229-12v50H601Z" class="lawn" />
                <rect x="294" y="431" width="76" height="11" rx="5.5" class="hedge" />
                <rect x="384" y="431" width="116" height="11" rx="5.5" class="hedge" />
                <rect x="570" y="431" width="80" height="11" rx="5.5" class="hedge" />
                <rect x="704" y="431" width="92" height="11" rx="5.5" class="hedge" />

                <g v-for="tree in TREES" :key="tree.x">
                    <rect :x="tree.x - 3" :y="tree.ground - 32" width="6" height="32" rx="2" class="trunk" />
                    <circle :cx="tree.x" :cy="tree.ground - 40" :r="tree.r" class="canopy" />
                    <circle :cx="tree.x - tree.r * 0.7" :cy="tree.ground - 30" :r="tree.r * 0.6" class="canopy" />
                    <circle :cx="tree.x + tree.r * 0.65" :cy="tree.ground - 32" :r="tree.r * 0.55" class="canopy" />
                </g>
                <g v-for="x in LAMPS" :key="x">
                    <circle :cx="x" cy="412" r="18" fill="url(#hero-lamp-glow)" class="lamp-glow" />
                    <rect :x="x - 1.25" y="410" width="2.5" height="44" class="lamp" />
                    <rect :x="x - 7" y="406" width="14" height="4" rx="2" class="lamp" />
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
            </svg>

            <div class="brand-story">
                <div class="eyebrow">
                    <span /> PEOPLE FIRST. ALWAYS.
                </div>
                <!-- Styled as a display line, not a heading: the page's <h1> is the sign-in "Welcome back." -->
                <div class="brand-headline">
                    Good work starts
                    <br />
                    with your <span>people.</span>
                </div>
                <p>
                    Bring your people, time, and payroll together.
                    <br class="desktop-break" /> A simpler workday for employees and
                    HR teams alike.
                </p>
            </div>

            <div class="landscape" aria-hidden="true">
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

/** `count` evenly spaced floor positions starting at `start`. */
function floors(start: number, step: number, count: number): number[] {
    return Array.from({ length: count }, (_, i) => start + i * step);
}

// Street line every building stands on (scene units, viewBox 800 × 520).
const STREET = 440;

const WINDOWS: SceneWindow[] = [
    ...windowGrid([492, 510, 528, 546, 564], floors(154, 15, 16), 14, 10, 0),        // headquarters tower
    ...windowGrid([407, 423, 439, 455], floors(242, 14, 11), 9, 8, 80),             // slanted glass tower
    ...windowGrid([608, 628, 648, 668], floors(272, 20, 6), 14, 12, 124),           // roof-garden block
    ...windowGrid([301, 319, 337, 355], floors(330, 20, 5), 12, 11, 148),           // left office
    ...windowGrid([210, 230, 250, 268], floors(366, 20, 3), 12, 11, 168),           // far-left office
    ...windowGrid([710, 734, 758, 782], floors(336, 24, 3), 16, 14, 180),           // low-rise wing
];

// Distant skyline in two depths: [x, top, width]; the far row is drawn first.
const SKYLINE = [
    ...[
        [0, 330, 40], [40, 300, 50], [95, 340, 35], [130, 285, 45], [180, 320, 45], [225, 268, 45],
        [275, 308, 38], [315, 250, 45], [365, 298, 35], [455, 228, 40], [592, 222, 46], [690, 282, 45],
        [738, 262, 62],
    ].map(([x, top, w]) => ({ depth: 'far', x, top, w })),
    ...[
        [18, 352, 58], [150, 336, 52], [240, 322, 56], [370, 300, 34], [692, 296, 40],
    ].map(([x, top, w]) => ({ depth: 'mid', x, top, w })),
];

const STARS = [
    [250, 90, 1.2], [300, 170, 1.3], [330, 60, 1.2], [372, 112, 1.5], [420, 48, 1.1], [455, 150, 1.3],
    [520, 80, 1], [560, 140, 1.2], [610, 58, 1.6], [640, 210, 1.1], [760, 118, 1], [770, 66, 1.4],
    [785, 204, 1],
].map(([x, y, r], i) => ({ x, y, r, delay: 300 + i * 70 }));

const CLOUDS = [
    { x: 548, y: 96, w: 66 },
    { x: 744, y: 240, w: 56 },
];

const TREES = [
    { x: 250, ground: 446, r: 15 },
    { x: 372, ground: 450, r: 18 },
    { x: 664, ground: 450, r: 20 },
    { x: 772, ground: 452, r: 18 },
];

const LAMPS = [470, 600];

// Colleagues crossing the plaza, back to front; one waves, one is stepping out of the lobby. They stay left
// of the entrance so the leave card (bottom-right of the hero) does not cover them.
const PEOPLE = [
    { x: 535, feet: 447, scale: 0.6, outfit: '#d9bb94', skin: '#7b4f33', hair: '#2b2522', wave: false },
    { x: 470, feet: 468, scale: 0.9, outfit: '#45583d', skin: '#a56f48', hair: '#2b2522', wave: false },
    { x: 412, feet: 472, scale: 0.86, outfit: '#7e917c', skin: '#d9a77c', hair: '#3b2f2a', wave: false },
    { x: 500, feet: 474, scale: 0.84, outfit: '#b1b7c9', skin: '#e8c19b', hair: '#5a4636', wave: false },
    { x: 440, feet: 476, scale: 0.8, outfit: '#e5bd62', skin: '#f1d3b3', hair: '#8a6a4a', wave: true },
];
</script>

<style scoped>
/* Scene palette — switches with the page theme; every fill cross-fades, the sun and moon trade places. */
.scene {
    --sky-top: #f0f0e5;
    --sky-horizon: #f8eed4;
    --cloud: #fffdf6;
    --city-far: #e4e6d6;
    --city-mid: #d6dcc8;
    --wall: #fdfaf1;
    --wall-shade: #f0eadb;
    --wall-line: #ddd3b8;
    --trim: #d6ccae;
    --glass: #c4d2c0;
    --window: #dfe7d8;
    --window-lit: #dfe7d8;
    --lobby: #dfe7d8;
    --beacon: #d6ccae;
    --door: #6f8064;
    --plaza: #ece6d1;
    --paving: #ddd4b9;
    --walkway: #f5efdc;
    --hedge: #a5b48f;
    --trunk: #8a7556;
    --lamp: #a19f8a;
    --moon: #f1e8c8;
    --star: #fff6d8;
}

.enterprise-login[data-theme='dark'] .scene {
    --sky-top: #151b24;
    --sky-horizon: #1e2633;
    --city-far: #1b222d;
    --city-mid: #222a38;
    --wall: #263040;
    --wall-shade: #1e2633;
    --wall-line: #334155;
    --trim: #3b485d;
    --glass: #172030;
    --window: #1e2638;
    --window-lit: #fbbf24;
    --lobby: #b45309;
    --beacon: #f59e0b;
    --door: #fbbf24;
    --plaza: #1e2633;
    --paving: #334155;
    --walkway: #2b3547;
    --hedge: #1e293b;
    --trunk: #3b4252;
    --lamp: #64748b;
}

.sky-top { stop-color: var(--sky-top); }
.sky-horizon { stop-color: var(--sky-horizon); }
.cloud { fill: var(--cloud); }
.city-far { fill: var(--city-far); }
.city-mid { fill: var(--city-mid); }
.antenna { stroke: var(--city-far); stroke-width: 2; }
.wall { fill: var(--wall); stroke: var(--wall-line); stroke-width: 1.5; }
.wall-shade { fill: var(--wall-shade); stroke: var(--wall-line); stroke-width: 1.5; }
.glass { fill: var(--glass); }
.roof-edge { stroke: var(--trim); stroke-width: 4; stroke-linecap: round; }
.spire { stroke: var(--trim); stroke-width: 2.5; }
.beacon { fill: var(--beacon); }
.bushes circle { fill: var(--hill-middle); }
.trim { fill: var(--trim); }
.window { fill: var(--window); }
.window-lit { fill: var(--window-lit); }
.lobby { fill: var(--lobby); }
.mullion { stroke: var(--wall-line); stroke-width: 1.5; }
.awning { fill: var(--gold); }
.door { fill: var(--door); }
.door-split { stroke: var(--wall); stroke-width: 1.5; }
.plaza { fill: var(--plaza); }
.paving { stroke: var(--paving); stroke-width: 1.5; }
.walkway { fill: var(--walkway); }
.lawn { fill: var(--hill-middle); }
.hedge { fill: var(--hedge); }
.canopy { fill: var(--hill-front); }
.trunk { fill: var(--trunk); }
.lamp { fill: var(--lamp); }

.sky-top, .sky-horizon {
    transition: stop-color 700ms ease;
}

.city-far, .city-mid, .antenna, .wall, .wall-shade, .glass, .roof-edge, .spire, .beacon, .bushes circle,
.trim, .window, .lobby, .mullion, .door, .door-split, .plaza, .paving, .walkway, .lawn, .hedge, .canopy,
.trunk, .lamp {
    transition: fill 700ms ease, stroke 700ms ease;
}

/* Glass reflections dim at night, the clouds clear and the street lamps come on. */
.sheen { fill: #fff; opacity: .4; transition: opacity 700ms ease; }
.enterprise-login[data-theme='dark'] .sheen { opacity: .05; }
.cloud { opacity: .9; transition: opacity 700ms ease; }
.enterprise-login[data-theme='dark'] .cloud { opacity: 0; }
.glow-core { stop-color: var(--window-lit); stop-opacity: .7; }
.glow-edge { stop-color: var(--window-lit); stop-opacity: 0; }
.lamp-glow { opacity: 0; transition: opacity 700ms ease 400ms; }
.enterprise-login[data-theme='dark'] .lamp-glow { opacity: 1; }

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
    .sky-top, .sky-horizon, .city-far, .city-mid, .antenna, .wall, .wall-shade, .glass, .roof-edge, .spire,
    .beacon, .bushes circle, .trim, .window, .lobby, .mullion, .door, .door-split, .plaza, .paving, .walkway,
    .lawn, .hedge, .canopy, .trunk, .lamp, .sheen, .cloud, .lamp-glow,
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
