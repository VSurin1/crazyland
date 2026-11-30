import heroImage from '../assets/hero.webp'
import showsImage from '../assets/shows.webp'
import workshopsImage from '../assets/workshops.webp'

const photos = import.meta.glob('../assets/catalog/*.webp', { eager: true, query: '?url', import: 'default' })

function catalogPhoto(slug) {
  return photos[`../assets/catalog/${slug}.webp`]
}

export const officialSite = 'https://crazyland.ua'
const entertainmentUrl = `${officialSite}/entertainments`
const attractionUrl = `${officialSite}/entertainments-bezlim`

export const ticketsUrl = `${officialSite}/tickets`
export const contactsUrl = `${officialSite}/contacts`
export const careersUrl = `${officialSite}/jobs`

export const phoneNumbers = [
  { label: '+38 (050) 812-10-40', href: 'tel:+380508121040' },
  { label: '+38 (067) 521-31-42', href: 'tel:+380675213142' },
  { label: '+38 (063) 812-10-45', href: 'tel:+380638121045' },
]

export const siteLinks = [
  { title: 'Про компанію', href: `${officialSite}/about` },
  { title: 'Контакти', href: contactsUrl },
  { title: 'Квитки', href: ticketsUrl },
  { title: 'Новини', href: `${officialSite}/news` },
  { title: 'Безлімітні розваги', href: '#unlimited' },
  { title: 'Види розваг', href: '#activities' },
  { title: 'Про ресторан', href: `${officialSite}/restaurant` },
  { title: 'Вакансії', href: careersUrl },
  { title: 'Поширені питання', href: `${officialSite}/faq` },
  { title: 'Правила поведінки', href: `${officialSite}/behavior-rules` },
]

export const legalLinks = [
  { title: 'Договір публічної оферти', href: `${officialSite}/dogovir-publicnoyi-oferti` },
  { title: 'Політика конфіденційності', href: `${officialSite}/privacy-policy` },
]

export const socialLinks = [
  { title: 'Facebook', href: 'https://www.facebook.com/crazylandua' },
  { title: 'Instagram', href: 'https://www.instagram.com/crazylandua/' },
  { title: 'YouTube', href: 'https://www.youtube.com/channel/UC7oqootFaWPuk-QeGUD8TRA' },
  { title: 'TikTok', href: 'https://www.tiktok.com/@crazy_land_ua' },
]

export const activities = [
  {
    title: 'Безлімітні атракціони',
    description: 'Атракціони, які входять у вартість квитка.',
    image: heroImage,
    href: '#unlimited',
  },
  {
    title: 'Майстер-класи',
    description: 'Спробуй зробити власними руками мило, слайм, свічку, розфарбувати власну іграшку або навіть шопер.',
    image: workshopsImage,
    href: `${entertainmentUrl}/maister-klasi`,
  },
  {
    title: 'Додаткові послуги',
    description: 'Ви можете залишити дитину під пильним наглядом наших досвідчених наставників та займатися своїми справами.',
    image: catalogPhoto('category-poslugi'),
    href: `${entertainmentUrl}/poslugi`,
  },
  {
    title: 'Шоу-програми',
    description: 'Замовляй шоу-програми — шалені Crazy Емоції. Срібна дискотека, неонове шоу, мильне шоу та багато інших розваг.',
    image: showsImage,
    href: `${entertainmentUrl}/sou-programi`,
  },
  {
    title: 'Аквагрим',
    description: 'Перевтілення та зміна образів під тематику свята. Варіанти аквагрима можна вибрати за каталогом у майстра.',
    image: catalogPhoto('category-akvagrim'),
    href: `${entertainmentUrl}/akvagrim`,
  },
  {
    title: 'Платні послуги',
    description: 'Поринь та відчуй весь драйв віртуальної реальності.',
    image: catalogPhoto('category-platni-poslugi'),
    href: `${entertainmentUrl}/platni-poslugi`,
  },
  {
    title: 'Піньята',
    description: 'Піньята — CrazyРозвага на свято!',
    image: catalogPhoto('category-pinyata'),
    href: `${entertainmentUrl}/pinyata`,
  },
]

export const ageGroups = [
  {
    label: '0–5 років',
    ageRange: '0–5',
    name: 'Для малечі',
    theme: 'orange',
    rewind: true,
    note: 'Безліміт на атракціони оплачується з 18 місяців обов’язково!',
    activities: [
      ['Мультимедійна кімната', 'multiediina-kimnata'],
      ['Карусель', 'karusel1'],
      ['Батут для малечі', 'batut-dlia-maleci'],
      ['Аерохокей', 'aeroxokei'],
      ['Колотушка', 'kolotuska'],
      ['Качалочка', 'kacalocka'],
      ['Кінетичний пісок', 'kineticnii-pisok'],
      ['Кульковий басейн', 'kulkovii-basei'],
    ],
  },
  {
    label: '6–16 років',
    ageRange: '6–16',
    name: 'Для дітвори',
    theme: 'pink',
    autoplayDelay: 5000,
    rewind: true,
    note: 'Безліміт на атракціони оплачується обов’язково',
    activities: [
      ['Ніндзя-парк', 'ninzia-park'],
      ['Аерохокей', 'aeroxokei-dlia-doroslix'],
      ['Батут', 'batut'],
      ['Тюбінг', 'tiubing'],
      ['Надувний батут', 'naduvnii-batut'],
    ],
  },
  {
    label: '17–99 років',
    ageRange: '17–99',
    name: 'Для дорослих',
    theme: 'blue',
    autoplayDelay: 5200,
    rewind: true,
    note: 'Батькам для користування безлімітними розвагами потрібно оплатити вхідний квиток.',
    activities: [
      ['Тюбінг', 'tiubing-2'],
      ['Баскетбол', 'basketbol'],
      ['Ролердром', 'roledrom-dlia-doroslix'],
      ['Батут для дорослих', 'batut-dlia-doroslix'],
      ['Лазертаг', 'lazertag'],
    ],
  },
].map((group) => ({
  ...group,
  activities: group.activities.map(([title, slug]) => ({ title, href: `${attractionUrl}/${slug}`, image: catalogPhoto(slug) })),
}))

export const searchEntries = [
  { title: 'День народження', href: '#birthday' },
  { title: 'Локації', href: '#locations' },
  ...activities,
  ...ageGroups.flatMap((group) => group.activities.map((activity) => ({ ...activity, context: group.label }))),
  ...siteLinks,
]
