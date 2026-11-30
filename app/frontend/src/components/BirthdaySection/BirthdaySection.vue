<script setup>
import birthdayImage from '../../assets/birthday.webp'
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

<style scoped src="./BirthdaySection.css"></style>
