<script setup>
defineProps({
  badge: Boolean,
})
</script>

<template>
  <span class="brand-mark" :class="{ 'brand-mark--badge': badge }" aria-hidden="true">
    <span class="brand-mark__smile"><i></i></span>
    <span v-if="badge" class="brand-mark__text">
      <span><b>C</b><b>R</b><b>A</b><b>Z</b><b>Y</b></span>
      <small>LAND</small>
    </span>
  </span>
</template>

<style scoped>
.brand-mark {
  display: inline-grid;
  width: 3.35rem;
  place-items: center;
  color: #f6a11c;
  vertical-align: middle;
}

.brand-mark--badge {
  width: 9.2rem;
  min-height: 9.2rem;
  padding: 1rem;
  border-radius: 1.55rem;
  background: white;
}

.brand-mark__smile {
  position: relative;
  display: block;
  width: 3.1rem;
  height: 3.1rem;
  padding-top: 1.1rem;
}

.brand-mark__smile::before,
.brand-mark__smile::after {
  position: absolute;
  top: .12rem;
  width: .61rem;
  height: .61rem;
  border-radius: 50%;
  background: currentColor;
  content: '';
}

.brand-mark__smile::before { left: .24rem; }
.brand-mark__smile::after { right: .24rem; }

.brand-mark__smile i {
  display: block;
  height: 1.7rem;
  border: .54rem solid currentColor;
  border-top: none;
  border-radius: .5rem .5rem 1.8rem 1.8rem;
}

.brand-mark__smile i::after {
  position: absolute;
  top: .9rem;
  left: 1.28rem;
  width: .54rem;
  height: .54rem;
  border-radius: 50%;
  background: currentColor;
  content: '';
}

.brand-mark__text {
  display: grid;
  color: #87919e;
  text-align: center;
  font-family: system-ui, sans-serif;
  font-size: 1.87rem;
  font-weight: 950;
  letter-spacing: -.07em;
  line-height: 1;
}

.brand-mark__text small {
  margin-top: .25rem;
  font-size: .75rem;
  letter-spacing: .2em;
}

.brand-mark__text b:nth-child(1) { color: #bd507e; }
.brand-mark__text b:nth-child(2) { color: #0c9eae; }
.brand-mark__text b:nth-child(3) { color: #759615; }
.brand-mark__text b:nth-child(4) { color: #6656a4; }
.brand-mark__text b:nth-child(5) { color: #d85955; }
</style>
