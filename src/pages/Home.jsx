import React from 'react'
import Navbar from '../components/Navbar'
import Hero from '../components/Hero'
import Trusted from '../components/Trusted'
import Benifits from '../components/Benifits'
import Bigpicture from '../components/Bigpicture'
import Choose from '../components/Choose'
import Data from '../components/Data'
import Map from '../components/Map'
import Connect from '../components/Connect'

export default function Home() {
  return (
    <div>
      <Navbar />
      <Hero />
      <Trusted />
      <Benifits/>
      <Bigpicture/>
      <Choose/>
      <Data/>
      <Map/>
      <Connect/>
    </div>
  )
}
