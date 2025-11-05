import React from 'react'

export default function Data() {
  return (
    <section className="MyContainer py-16 overflow-x-hidden">
      {/* grid container */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
        
        {/* Left column - image */}
        <div className="order-1 md:order-1 flex justify-start">
          <div className="w-full h-[700px] rounded-3xl overflow-hidden">
            <img
              src="/ball.avif"
              alt="Decorative"
              className="w-full h-full object-cover block"
              draggable={false}
            />
          </div>
        </div>

        {/* Right column - text */}
        <div className="order-2 md:order-2 flex flex-col justify-start h-[700px]">
          {/* ✅ Top divider (only one border, aligned with image top) */}
          <div className="border-b border-[#E6E6E6] pb-10 mb-14 -mt-14 " />

          {/* Text content */}
          <div>
            <h1 className="font-serif text-[32px] md:text-[32px] justify-center pt-16 align-center  leading-tight text-black">
              "I was skeptical, but Area has completely transformed the way I manage my business. <br /> 
              The data visualizations are so clear and <br /> intuitive, and the platform is so easy to use. <br /> 
              I can't imagine running my company <br /> without it."
            </h1>

            <p className="text-[13px] text-[#6F6F6F] mt-14 max-w-lg">John Smith</p>
            <p className="text-[13px] text-[#4F5945] mt-2 max-w-lg">Head of Data</p>
          </div>
        </div>
        
      </div>
      <div className="relative left-1/2 right-1/2 -mx-[50vw] w-screen border-b border-gray-300 mt-10" />
    </section>
  )
}
