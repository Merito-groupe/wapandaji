import Hero from '../sections/Hero.jsx'
import PartnerSlider from '../sections/PartnerSlider.jsx'
import Stats from '../sections/Stats.jsx'
import Partners from '../sections/Partners.jsx'
import MotResponsable from '../sections/MotResponsable.jsx'
import ActualitesRecents from '../sections/ActualitesRecents.jsx'
import SecteursPrioritaires from '../sections/SecteursPrioritaires.jsx'

export default function Home() {
  return (
    <>
      <Hero />
      <PartnerSlider />
      <Stats />
      <Partners />
      <MotResponsable />
      <ActualitesRecents />
      <SecteursPrioritaires />
    </>
  )
}
