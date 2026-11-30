<script setup>
import logo from '../assets/footer/logo-full.svg'
import workUa from '../assets/footer/work-ua.png'
import mastercard from '../assets/footer/mastercard.svg'
import visa from '../assets/footer/visa.svg'
import liqpay from '../assets/footer/liqpay.svg'
import { legalLinks, socialLinks } from '../homeContent.js'

const year = new Date().getFullYear()

const socialIconPaths = {
  Facebook: 'M742 304V225Q742 200 758 187Q770 178 786 178H896V10H744Q666 10 616 45Q574 75 554 126Q538 168 538 215V304H442V500H540V990H736V500H880L898 304Z',
  Instagram: 'M670 98Q764 98 798 98Q828 99 868 101Q922 103 960 118Q992 130 1016 154Q1040 178 1052 211Q1066 248 1068 302Q1070 342 1072 371Q1072 405 1072 500Q1072 594 1072 629Q1070 657 1068 698Q1066 752 1052 789Q1040 821 1016 846Q992 870 960 882Q922 897 868 899Q828 901 798 901Q764 902 670 902Q576 902 542 901Q512 901 472 899Q418 897 380 882Q348 870 324 846Q300 821 288 789Q274 752 270 698Q268 657 268 629Q268 594 268 500Q268 405 268 371Q268 342 270 302Q274 248 288 211Q300 178 324 154Q348 130 380 118Q418 103 472 101Q512 99 542 98Q576 98 670 98ZM670 10Q574 10 538 10Q510 11 468 13Q400 16 350 35Q300 54 262 92Q224 129 204 179Q186 229 182 298Q180 340 180 368Q180 405 180 500Q180 596 180 631Q180 661 182 702Q186 771 205 820Q224 870 262 908Q300 946 350 965Q400 984 468 987Q510 989 538 990Q574 990 670 990Q766 990 802 990Q830 989 872 987Q940 984 990 965Q1040 946 1078 908Q1116 871 1135 820Q1154 770 1158 702Q1160 661 1160 631Q1160 596 1160 500Q1160 404 1160 368Q1160 339 1158 298Q1154 229 1135 179Q1116 129 1078 92Q1040 54 990 35Q940 16 872 13Q830 11 802 10Q766 10 670 10ZM670 248Q602 248 544 282Q486 316 452 374Q418 431 418 500Q418 568 452 626Q486 684 544 718Q602 752 670 752Q738 752 796 718Q854 684 888 626Q922 568 922 500Q922 431 888 374Q854 316 796 282Q738 248 670 248ZM670 663Q626 664 587 642Q548 621 526 582Q504 544 504 500Q504 456 526 418Q548 379 587 358Q626 336 670 336Q714 337 750 359Q788 381 809 418Q830 456 830 500Q830 544 809 581Q788 618 750 640Q714 663 670 663ZM990 238Q990 263 973 280Q956 297 932 297Q908 297 890 280Q872 263 872 238Q872 214 890 196Q908 179 932 179Q956 179 973 196Q990 214 990 238Z',
  YouTube: 'M1291 230Q1288 217 1286 204Q1279 174 1270 149Q1257 114 1240 96Q1212 64 1175 51Q1154 43 1121 40L1113 39Q1035 33 920 29Q838 27 746 26L671 25L595 26Q503 27 421 29Q306 33 227 39L219 40Q187 43 166 51Q129 64 100 96Q77 122 61 178Q53 207 50 230L44 298Q37 380 37 448V551Q37 619 44 701Q47 742 50 769L55 795Q61 826 71 850Q84 885 100 903Q127 933 165 946Q186 954 223 958L240 961Q303 967 493 972L670 975L746 974Q838 973 920 970Q1035 966 1114 960H1122Q1154 956 1175 948Q1212 935 1240 903Q1257 885 1270 850Q1280 825 1286 795L1291 769L1297 701Q1303 619 1303 551V448Q1303 380 1297 298ZM882 486 540 675V296Z',
  TikTok: 'M1086 259Q978 248 916 187Q872 143 856 78Q847 46 848 22H692V695Q689 739 661 773Q634 807 591 819Q549 830 508 815Q467 799 442 763Q418 726 420 682Q422 638 449 604Q477 569 519 557Q561 545 602 560L604 383Q543 372 484 387Q425 401 376 437Q327 473 295 526Q264 579 256 640Q249 700 265 759Q282 818 320 866Q359 914 413 943Q467 971 527 977Q588 982 646 963Q705 944 751 904Q797 864 823 809Q850 754 853 693V342Q863 350 881 361Q917 383 960 398Q1021 418 1086 419Z',
}
</script>

<template>
  <footer class="site-footer">
    <div class="site-footer__inner">
      <a class="site-footer__brand" href="#top" aria-label="Crazy Land — на початок">
        <img :src="logo" alt="" width="60" height="60" />
      </a>

      <div class="site-footer__info">
        <nav class="site-footer__legal" aria-label="Документи">
          <a v-for="link in legalLinks" :key="link.href" :href="link.href">{{ link.title }}</a>
        </nav>
        <a href="https://www.work.ua/" target="_blank" rel="noopener noreferrer">
          <img :src="workUa" alt="Work.ua — робота в Україні" width="88" height="32" />
        </a>
      </div>

      <div class="site-footer__badges">
        <nav class="site-footer__social" aria-label="Соціальні мережі">
          <a v-for="link in socialLinks" :key="link.href" :href="link.href" :aria-label="link.title"
             target="_blank" rel="noopener noreferrer">
            <svg aria-hidden="true" width="20" height="15" viewBox="0 0 1340 1000" fill="currentColor">
              <path :d="socialIconPaths[link.title]" />
            </svg>
          </a>
        </nav>
        <ul class="site-footer__payments" aria-label="Платіжні системи">
          <li><img :src="mastercard" alt="Mastercard" width="35" height="21" /></li>
          <li><img :src="visa" alt="Visa" width="38" height="12" /></li>
          <li><img :src="liqpay" alt="LiqPay" width="61" height="13" /></li>
        </ul>
      </div>

      <div class="site-footer__bottom">
        <span>© {{ year }} Crazy Land. Всі права захищені</span>
        <span lang="en">
          Developed by <a href="https://onix-systems.com/" target="_blank" rel="noopener noreferrer">Onix Systems</a>
        </span>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.site-footer {
  padding: 40px 0 30px;
  background: #eff1f4;
  color: #a5abb6;
  font-weight: 700;
}

.site-footer__inner {
  display: grid;
  grid-template-columns: 60px minmax(0, 1fr) auto;
  column-gap: 50px;
  align-items: start;
  width: min(1290px, calc(100% - 30px));
  margin-inline: auto;
}

.site-footer a { text-decoration: none; }
.site-footer a:hover { color: var(--purple); }
.site-footer img { display: block; }

.site-footer__brand img {
  width: 100%;
  height: auto;
}

.site-footer__info,
.site-footer__legal {
  display: grid;
  justify-items: start;
  gap: 6px;
}

.site-footer__legal {
  color: #6b717f;
  font-size: 14px;
  line-height: 1;
}

.site-footer__badges {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 8px;
}

.site-footer__social {
  display: flex;
  gap: 8px;
}

.site-footer__social a {
  display: grid;
  width: 34px;
  height: 34px;
  place-items: center;
  border-radius: 8px;
  background: white;
}

.site-footer__payments {
  display: flex;
  min-height: 34px;
  align-items: center;
  gap: 10px;
  margin: 0;
  padding: 0 8px;
  border-radius: 10px;
  background: white;
  list-style: none;
}

.site-footer__bottom {
  display: flex;
  grid-column: 2 / -1;
  justify-content: space-between;
  gap: 6px 16px;
  margin-top: 16px;
  padding-top: 10px;
  border-top: 1px solid #e0e2e9;
  font-size: 12px;
  line-height: 1;
}

@media (max-width: 1130px) {
  .site-footer { padding-block: 20px; }

  .site-footer__badges {
    grid-column: 2 / -1;
    flex-direction: row;
    justify-content: space-between;
    margin-top: 20px;
  }
}

@media (max-width: 1024px) {
  .site-footer__inner { width: calc(100% - 60px); }
}

@media (max-width: 720px) {
  .site-footer__inner {
    grid-template-columns: 50px minmax(0, 1fr);
    column-gap: 30px;
  }

  .site-footer__badges,
  .site-footer__bottom { grid-column: 1 / -1; }

  .site-footer__badges {
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
  }

  .site-footer__social {
    width: 100%;
    justify-content: space-between;
  }

  .site-footer__payments {
    gap: 4px;
    padding-inline: 11px;
  }
}

@media (max-width: 568px) {
  .site-footer__bottom {
    flex-direction: column;
    align-items: center;
    margin-top: 20px;
    padding-top: 15px;
    text-align: center;
  }
}

@media (max-width: 380px) {
  .site-footer__legal { font-size: 12px; }
}
</style>
