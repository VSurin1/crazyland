<script setup>
import birthdayImage from '../assets/birthday.webp'
</script>

<template>
  <section id="birthday" class="shell birthday" aria-labelledby="birthday-title">
    <div class="birthday__body">
      <p class="section-tag"># Crazy Land</p>
      <h2 id="birthday-title" class="section-heading">
        День
        <span>народження</span>
      </h2>
      <p class="birthday__description">Якщо #ДеньНародження - то тільки у #CrazyLand! Величезна територія CrazyАтракціонів, ресторан на понад 650 місць, тортики, улюблені смаколики, розваги з героями мультфільмів, казок чи кінофільмів, піньята, майстер-класи, шоу-програми, перевтілення з аквагримом та фотосесія на згадку — все, щоб зробити День Народження справді Crazy! Нагадуємо! Іменинникам даруємо безкоштовний вхід саме в #ДеньНародження (при собі мати оригінал свідоцтва про народження або в Дії).</p>
    </div>
    <div class="birthday__visual">
      <img :src="birthdayImage" alt="Діти у святкових ковпачках біля торта" loading="lazy" width="1181" height="787">
    </div>
  </section>
</template>

<style scoped>
.birthday {
  --birthday-width: 80.625rem;
  width: min(var(--birthday-width), calc(100% - 3rem));
  display: grid;
  grid-template-columns: minmax(0, 32.5rem) minmax(0, 39.375rem);
  align-items: center;
  gap: clamp(2rem, 8vw - 1.25rem, 7.5rem);
  padding-block: 5.4rem;
}

.birthday__body {
  position: relative;
  z-index: 1;
  top: -.6875rem;
}

.birthday .section-tag {
  margin-bottom: .8125rem;
  color: #6b9e32;
}

.birthday .section-heading {
  font-size: clamp(2rem, 3.25vw, 2.875rem);
  line-height: 1.045;
}

.birthday .section-heading span {
  position: relative;
  display: table;
  isolation: isolate;
  margin-top: 1em;
  transform: scaleX(.95);
  transform-origin: left;
}

.birthday .section-heading span::before {
  position: absolute;
  z-index: -1;
  top: -.55em;
  right: -.3em;
  width: 62%;
  height: 1.31em;
  background: #84c74333;
  content: '';
}

.birthday__description {
  max-width: 32rem;
  margin: 1.5rem 0 .375rem;
  color: var(--muted);
  font-weight: 550;
}

.birthday__visual {
  position: relative;
}

.birthday__visual img {
  display: block;
  width: 100%;
  height: auto;
  border-radius: 22%;
}

.birthday__visual::after {
  position: absolute;
  inset: -17.5%;
  inset-inline: max(-17.5%, min(-1.5rem, (var(--birthday-width) - 100vw) / 2));
  background: url('../assets/birthday-confetti.png') center / 100% auto no-repeat;
  pointer-events: none;
  content: '';
}

@media (max-width: 48rem) {
  .birthday {
    width: min(32.5rem, calc(100% - 3rem));
    grid-template-columns: minmax(0, 1fr);
    gap: 2rem;
    padding-block: 3.75rem;
  }

  .birthday__body {
    top: auto;
  }

  .birthday .section-heading span {
    margin-top: .4em;
  }

  .birthday__description {
    margin-bottom: 0;
  }
}
</style>
