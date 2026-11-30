<script setup>
defineProps({
  activity: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <article class="activity-card">
    <a :href="activity.href">
      <img :src="activity.image" alt="" loading="lazy" width="437" height="352">
      <div class="activity-card__body">
        <h3>{{ activity.title }}</h3>
        <p>{{ activity.description }}</p>
        <span class="activity-card__arrow" aria-hidden="true"></span>
      </div>
    </a>
  </article>
</template>

<style scoped>
.activity-card {
  --card-transition: .42s ease-in-out;
  flex: 0 0 calc((100% - (var(--activities-visible) - 1) * var(--carousel-gap)) / var(--activities-visible));
  scroll-snap-stop: always;
}

.activity-card a {
  position: relative;
  display: block;
  min-height: 14rem;
  aspect-ratio: 437 / 352;
  overflow: hidden;
  isolation: isolate;
  border-radius: 1.875rem;
  background: #433861;
  color: #fff;
  text-decoration: none;
  transition: box-shadow var(--card-transition);
}

.activity-card a::after {
  position: absolute;
  z-index: -1;
  inset: 0;
  background: #1f2a37;
  mix-blend-mode: multiply;
  opacity: 0;
  transition: opacity var(--card-transition);
  content: '';
}

.activity-card a:focus-visible {
  outline: 3px solid white;
  outline-offset: -6px;
}

.activity-card img {
  position: absolute;
  z-index: -2;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.activity-card__body {
  position: absolute;
  inset: auto 0 0;
  padding: clamp(1.25rem, 2.1vw, 2.5rem);
  padding-block-end: clamp(1.25rem, 1.8vw, 2.125rem);
  transform: translateY(3.9375rem);
  transition: transform var(--card-transition);
}

.activity-card h3 {
  margin: 0;
  font: 800 1.375rem/1.4 var(--display-font);
  transform: scaleX(.92);
  transform-origin: left;
}

.activity-card p {
  display: -webkit-box;
  overflow: hidden;
  min-height: 3.675rem;
  margin: .4375rem 0 .9375rem;
  font-size: .8125rem;
  font-weight: 700;
  line-height: 1.4;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 3;
}

.activity-card__arrow {
  position: relative;
  display: grid;
  width: 3rem;
  height: 3rem;
  place-items: center;
  border-radius: 50%;
  background: #6257a2;
  opacity: 0;
  transition: opacity var(--card-transition);
}

.activity-card__arrow::before {
  width: .875rem;
  border-top: 2px solid currentColor;
  content: '';
}

.activity-card__arrow::after {
  position: absolute;
  left: 50%;
  width: .5rem;
  height: .5rem;
  transform: rotate(45deg);
  border-top: 2px solid currentColor;
  border-right: 2px solid currentColor;
  content: '';
}

.activity-card a:is(:hover, :focus-visible) {
  box-shadow: 0 1.875rem 1.625rem -1.5rem #a6acb7;
}

.activity-card a:is(:hover, :focus-visible)::after {
  opacity: .8;
}

.activity-card a:is(:hover, :focus-visible) .activity-card__body {
  transform: translateY(0);
}

.activity-card a:is(:hover, :focus-visible) .activity-card__arrow {
  opacity: 1;
}

@media (max-width: 48rem) {
  .activity-card h3 { font-size: 1.25rem; }

  .activity-card p {
    min-height: 4.2em;
    font-size: .75rem;
  }
}

@media (prefers-reduced-motion: reduce) {
  .activity-card {
    --card-transition: .3s ease-in-out;
  }
}
</style>
