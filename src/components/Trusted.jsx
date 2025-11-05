import React from 'react'

export default function Trusted() {
  return (
    <div className="MyContainer py-12">
      {/* ✅ Heading - always left aligned */}
      <h1 className="text-[15px] text-[#6F6F6F] text-left">
        Trusted by:
      </h1>

      {/* ✅ Responsive Logo Grid */}
      <div
        className="
          grid grid-cols-3 
          sm:grid-cols-4 
          md:grid-cols-6 
          gap-x-8 gap-y-10 
          py-12 w-full place-items-center
        "
      >
        <img src="/pic1.png" className="w-20 sm:w-24 object-contain" alt="Logo 1" />
        <img src="/pic2.avif" className="w-20 sm:w-24 object-contain" alt="Logo 2" />
        <img src="/pic3.avif" className="w-20 sm:w-24 object-contain" alt="Logo 3" />
        <img src="/pic4.png" className="w-20 sm:w-24 object-contain" alt="Logo 4" />
        <img src="/pic5.png" className="w-20 sm:w-24 object-contain" alt="Logo 5" />
        <img src="/pic6.png" className="w-20 sm:w-24 object-contain" alt="Logo 6" />
      </div>

      {/* Separator Line */}
      <div className="w-full border-b border-[#E6E6E6] mt-10"></div>
    </div>
  )
}
