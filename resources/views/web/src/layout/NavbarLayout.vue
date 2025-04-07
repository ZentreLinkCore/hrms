<template>
  <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand navbar-card" v-if="isNav == 'vertical'">
    <div class="d-flex align-items-center">
      <button 
        class="btn navbar-toggler-humburger-icon navbar-toggler me-1" 
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#navbarVerticalCollapse" 
        aria-controls="navbarVerticalCollapse" 
        aria-expanded="false" 
        aria-label="Toggle Navigation">
        <span class="navbar-toggle-icon">
          <span class="toggle-line"></span>
        </span>
      </button>
      <a class="navbar-brand me-1 me-sm-3" href="https://prium.github.io/falcon/v3.23.0/index.html">
        <div class="d-flex align-items-center">
          <!-- <img class="me-2" src="/public/assets/images/icons/spot-illustrations/falcon.png" alt="" width="40" /> -->
          <svg class="text-primary icon-30" version="1.0" xmlns="http://www.w3.org/2000/svg" style="width:2.4rem;"
                viewBox="0 0 1351.000000 946.000000" fill="none" preserveAspectRatio="xMidYMid meet">
              <g transform="translate(0.000000,946.000000) scale(0.100000,-0.100000)" fill="currentColor" stroke="none">
                  <path d="M9105 8548 c-44 -50 -105 -119 -136 -152 -119 -130 -375 -419 -402
                          -454 -16 -20 -59 -69 -95 -107 -37 -39 -112 -122 -167 -185 -55 -62 -127 -144
                          -160 -180 -33 -37 -98 -109 -143 -161 -183 -206 -280 -315 -347 -389 -38 -42
                          -110 -123 -160 -180 -49 -57 -117 -133 -150 -170 -33 -36 -69 -77 -79 -91 -11
                          -13 -54 -60 -95 -105 -42 -44 -119 -129 -171 -189 -52 -60 -124 -141 -160
                          -180 -36 -40 -108 -121 -160 -180 -105 -119 -177 -200 -291 -326 -42 -46 -89
                          -100 -105 -119 -15 -19 -57 -67 -93 -106 -36 -39 -106 -117 -156 -174 -49 -57
                          -124 -140 -165 -185 -41 -45 -118 -130 -170 -190 -52 -60 -124 -141 -160 -180
                          -89 -98 -252 -282 -341 -384 -41 -47 -105 -119 -144 -162 -38 -42 -110 -123
                          -160 -179 -49 -57 -119 -135 -155 -174 -36 -40 -112 -125 -170 -191 -58 -66
                          -130 -147 -160 -180 -31 -33 -78 -85 -104 -115 -27 -30 -54 -58 -61 -62 -15
                          -9 -53 30 -251 252 -71 80 -201 226 -289 324 -88 98 -203 227 -255 286 -52 58
                          -189 212 -305 340 -115 129 -238 266 -271 304 -34 39 -93 107 -133 151 -39 44
                          -71 86 -71 93 0 7 102 128 228 269 125 141 259 293 298 337 39 45 185 209 324
                          366 286 323 488 551 610 690 46 52 121 137 168 188 l84 92 633 0 c348 0 640 3
                          648 6 9 3 123 121 254 262 131 141 272 293 313 337 42 44 132 141 200 215 68
                          74 163 176 210 225 47 50 138 147 202 216 l117 126 -52 6 c-72 9 -3048 7
                          -3068 -1 -9 -4 -123 -128 -254 -277 -130 -148 -281 -319 -334 -380 -114 -128
                          -379 -431 -460 -525 -31 -35 -77 -87 -102 -115 -25 -27 -158 -178 -295 -335
                          -317 -362 -633 -722 -895 -1020 -114 -129 -246 -280 -294 -335 -48 -55 -163
                          -185 -254 -289 -91 -104 -166 -192 -166 -196 0 -7 223 -261 790 -901 154 -173
                          361 -407 460 -520 99 -112 205 -231 235 -264 30 -33 136 -153 235 -265 266
                          -303 651 -737 709 -801 28 -30 89 -99 136 -153 47 -54 114 -130 150 -170 36
                          -40 79 -88 95 -107 79 -92 244 -276 260 -289 10 -8 30 -31 45 -52 24 -33 91
                          -110 226 -257 27 -31 76 -86 108 -123 32 -38 64 -68 70 -67 11 1 83 78 356
                          384 84 94 202 226 263 295 62 69 146 162 187 207 41 44 118 130 170 189 52 59
                          124 140 160 179 36 39 108 120 160 180 52 60 131 148 175 195 44 48 123 135
                          175 195 52 59 129 145 170 190 41 46 125 138 185 206 61 67 139 155 175 194
                          36 39 112 124 170 190 58 65 137 153 175 195 39 43 79 88 90 102 23 28 138
                          157 245 274 41 45 120 132 175 194 55 62 129 145 165 184 36 40 112 125 170
                          191 58 65 134 150 170 190 36 39 112 125 170 189 58 65 139 155 180 200 41 46
                          122 136 180 201 58 66 139 156 180 200 41 45 118 130 170 190 52 60 129 145
                          170 190 41 44 89 97 105 116 99 117 279 309 291 309 15 0 53 -40 275 -290 90
                          -101 207 -232 259 -290 52 -59 221 -248 375 -421 153 -173 296 -332 316 -354
                          168 -182 339 -382 339 -395 0 -9 -42 -63 -92 -121 -51 -57 -220 -248 -377
                          -424 -156 -176 -329 -372 -385 -435 -56 -63 -210 -236 -341 -384 -132 -149
                          -295 -333 -363 -410 -68 -78 -133 -149 -144 -158 -19 -17 -66 -18 -662 -19
                          l-641 0 -196 -212 c-108 -117 -265 -286 -350 -377 -84 -91 -203 -219 -264
                          -285 -344 -368 -463 -500 -459 -506 2 -4 703 -7 1558 -8 l1554 -2 109 123
                          c121 136 224 254 543 618 117 135 234 268 259 295 25 28 87 97 136 155 50 57
                          128 147 175 200 47 53 162 183 255 290 94 106 226 257 295 335 106 120 410
                          467 741 845 46 53 147 167 224 255 281 319 315 359 313 366 -2 4 -151 175
                          -333 380 -515 580 -1057 1193 -1170 1319 -56 63 -232 261 -390 440 -158 179
                          -410 462 -559 629 -149 167 -280 315 -290 330 -11 14 -49 58 -85 97 -36 38
                          -106 117 -156 174 -49 57 -113 129 -140 159 -28 31 -64 72 -80 91 -17 19 -59
                          66 -95 105 -36 40 -101 113 -145 163 -44 51 -87 92 -95 92 -8 0 -51 -42 -95
                          -92z" 
                  />
              </g>
          </svg>
          <span class="font-sans-serif text-primary">Builder</span>
        </div>
      </a>
    </div>
    <!-- <logo-components></logo-components> -->
    <ul class="navbar-nav align-items-center d-none d-lg-block">
      <li class="nav-item">
        <div class="search-box" data-list='{"valueNames":["title"]}'>
          <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
              class="form-control search-input fuzzy-search" type="search" placeholder="Search..."
              aria-label="Search" />
            <span class="fas fa-search search-box-icon"></span>
          </form>
          <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none"
            data-bs-dismiss="search"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close"></button>
          </div>
          <div class="dropdown-menu border font-base start-0 mt-2 py-0 overflow-hidden w-100">
            <div class="scrollbar list py-3" style="max-height: 24rem;">
              <h6 class="dropdown-header fw-medium text-uppercase px-x1 fs-11 pt-0 pb-2">
                Recently Browsed</h6><a class="dropdown-item fs-10 px-x1 py-1 hover-primary"
                href="events/event-detail.html">
                <div class="d-flex align-items-center">
                  <span class="fas fa-circle me-2 text-300 fs-11"></span>
                  <div class="fw-normal title">Pages <span class="fas fa-chevron-right mx-1 text-500 fs-11"
                      data-fa-transform="shrink-2"></span> Events</div>
                </div>
              </a>
              <a class="dropdown-item fs-10 px-x1 py-1 hover-primary" href="e-commerce/customers.html">
                <div class="d-flex align-items-center">
                  <span class="fas fa-circle me-2 text-300 fs-11"></span>
                  <div class="fw-normal title">E-commerce <span class="fas fa-chevron-right mx-1 text-500 fs-11"
                      data-fa-transform="shrink-2"></span> Customers</div>
                </div>
              </a>
              <hr class="text-200 dark__text-900" />
              <h6 class="dropdown-header fw-medium text-uppercase px-x1 fs-11 pt-0 pb-2">
                Suggested Filter</h6><a class="dropdown-item px-x1 py-1 fs-9" href="e-commerce/customers.html">
                <div class="d-flex align-items-center"><span
                    class="badge fw-medium text-decoration-none me-2 badge-subtle-warning">customers:</span>
                  <div class="flex-1 fs-10 title">All customers list</div>
                </div>
              </a>
              <a class="dropdown-item px-x1 py-1 fs-9" href="events/event-detail.html">
                <div class="d-flex align-items-center"><span
                    class="badge fw-medium text-decoration-none me-2 badge-subtle-success">events:</span>
                  <div class="flex-1 fs-10 title">Latest events in current month</div>
                </div>
              </a>
              <a class="dropdown-item px-x1 py-1 fs-9" href="e-commerce/product/product-grid.html">
                <div class="d-flex align-items-center"><span
                    class="badge fw-medium text-decoration-none me-2 badge-subtle-info">products:</span>
                  <div class="flex-1 fs-10 title">Most popular products</div>
                </div>
              </a>
              <hr class="text-200 dark__text-900" />
              <h6 class="dropdown-header fw-medium text-uppercase px-x1 fs-11 pt-0 pb-2">Files
              </h6><a class="dropdown-item px-x1 py-2" href="#!">
                <div class="d-flex align-items-center">
                  <div class="file-thumbnail me-2"><img class="border h-100 w-100 object-fit-cover rounded-3"
                      src="/public/assets/images/products/3-thumb.png" alt="" /></div>
                  <div class="flex-1">
                    <h6 class="mb-0 title">iPhone</h6>
                    <p class="fs-11 mb-0 d-flex"><span class="fw-semi-bold">Antony</span><span
                        class="fw-medium text-600 ms-2">27 Sep at 10:30 AM</span>
                    </p>
                  </div>
                </div>
              </a>
              <a class="dropdown-item px-x1 py-2" href="#!">
                <div class="d-flex align-items-center">
                  <div class="file-thumbnail me-2"><img class="img-fluid" src="/public/assets/images/icons/zip.png" alt="" />
                  </div>
                  <div class="flex-1">
                    <h6 class="mb-0 title">Falcon v1.8.2</h6>
                    <p class="fs-11 mb-0 d-flex"><span class="fw-semi-bold">John</span><span
                        class="fw-medium text-600 ms-2">30 Sep at 12:30 PM</span>
                    </p>
                  </div>
                </div>
              </a>
              <hr class="text-200 dark__text-900" />
              <h6 class="dropdown-header fw-medium text-uppercase px-x1 fs-11 pt-0 pb-2">
                Members</h6><a class="dropdown-item px-x1 py-2"
                href="https://prium.github.io/falcon/v3.23.0/pages/user/profile.html">
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-l status-online me-2">
                    <img class="rounded-circle" src="/public/assets/images/team/1.jpg" alt="" />
                  </div>
                  <div class="flex-1">
                    <h6 class="mb-0 title">Anna Karinina</h6>
                    <p class="fs-11 mb-0 d-flex">Technext Limited</p>
                  </div>
                </div>
              </a>
              <a class="dropdown-item px-x1 py-2" href="https://prium.github.io/falcon/v3.23.0/pages/user/profile.html">
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-l me-2">
                    <img class="rounded-circle" src="/public/assets/images/team/2.jpg" alt="" />
                  </div>
                  <div class="flex-1">
                    <h6 class="mb-0 title">Antony Hopkins</h6>
                    <p class="fs-11 mb-0 d-flex">Brain Trust</p>
                  </div>
                </div>
              </a>
              <a class="dropdown-item px-x1 py-2" href="https://prium.github.io/falcon/v3.23.0/pages/user/profile.html">
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-l me-2">
                    <img class="rounded-circle" src="/public/assets/images/team/3.jpg" alt="" />
                  </div>
                  <div class="flex-1">
                    <h6 class="mb-0 title">Emma Watson</h6>
                    <p class="fs-11 mb-0 d-flex">Google</p>
                  </div>
                </div>
              </a>
            </div>
            <div class="text-center mt-n3">
              <p class="fallback fw-bold fs-8 d-none">No Result Found.</p>
            </div>
          </div>
        </div>
      </li>
    </ul>
    <header-bar-componets></header-bar-componets>
  </nav>
  
  <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand-lg" v-if="isNav == 'top'">
    <logo-components></logo-components>
    <header-components></header-components>
    <header-bar-componets></header-bar-componets>
  </nav>
  
  <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand-lg" v-if="isNav == 'double-top'">
    <div class="w-100">
      <div class="d-flex flex-between-center">
        <logo-components></logo-components>
        <header-bar-componets></header-bar-componets>
      </div>
      <hr class="my-2 d-none d-lg-block" />
      <header-components></header-components>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import HeaderComponents from '@/src/components/custom/Navbar/HeaderComponents.vue'
import LogoComponents from '@/src/components/custom/Navbar/LogoComponents.vue'
import HeaderBarComponets from '@/src/components/custom/Navbar/HeaderBarComponets.vue'

const props = defineProps({
    user: Object
});

const isNav = ref('vertical');

onMounted(() => {
    const getIsNav = localStorage.getItem('isNavPosition');
    if(getIsNav){
        isNav.value = getIsNav;
    }
});
</script>