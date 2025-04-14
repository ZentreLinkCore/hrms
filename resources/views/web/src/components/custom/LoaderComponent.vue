<template>
    <div id="loading">
        <div :class="`loader simple-loader ${!show ? 'd-none' : ''}`">
            <div class="loader-body"></div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        show: {
            type: Boolean,
            default: false
        }
    }
}
</script>

<style lang="scss">
  .loader.simple-loader {
    background-color: var(--falcon-quaternary-bg);
    height: 100%;
    width: 100%;
    position: fixed;
    place-content: center;
    overflow: hidden !important;
    right: 0px;
    z-index: 1250;
    .loader-body{
        background: url('/public/assets/images/loader.png') no-repeat scroll center center;
        background-size: 10%;
        width: 100%;
        height: 100%;
        position: relative;
    }
    @media all and (max-width: 767px) {
        .loader-body{
            background-size: 30%;
        }
    }
  }
</style>
