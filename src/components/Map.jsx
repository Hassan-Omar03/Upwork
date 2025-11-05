import React from 'react'

export default function Data() {
  return (
    <div className="MyContainer py-12">
      {/* ✅ Heading Section with button aligned on the same line */}
      <div className="flex items-center justify-between flex-wrap gap-4">
        <h1 className="text-[36px] sm:text-[48px] font-crimson font-normal text-[#000000] mt-2">
          Map Your Success
        </h1>
        <button className="bg-[#DFF0C9] text-[#0A2B05] font-semibold px-6 py-3 rounded-full shadow-sm">
          Discover More
        </button>
      </div>

      {/* Separator Line */}
      <div className="w-full border-b border-[#E6E6E6] mt-10"></div>

      {/* ✅ 3 Cards — equal height, always aligned */}
      <div className="grid grid-cols-3 gap-8 sm:gap-10 py-12 text-left">
        {/* 1st Card */}
        <div className="flex flex-col h-full justify-start">
          <h2 className="text-6xl sm:text-7xl text-gray-400">01</h2>
          <h2 className="text-md text-[#000000] mt-10 sm:mt-20">Get Started</h2>
          <p className="text-[13px] sm:text-[14px] text-gray-400 mt-2 flex-grow">
            With our intuitive setup, you’re up and running in minutes.
          </p>
        </div>

        {/* 2nd Card */}
        <div className="flex flex-col h-full justify-start">
          <h2 className="text-6xl sm:text-7xl text-gray-400">02</h2>
          <h2 className="text-md text-[#000000] mt-10 sm:mt-20">Customize and Configure</h2>
          <p className="text-[13px] sm:text-[14px] text-gray-400 mt-2 flex-grow">
            Adapt Area to your specific requirements and preferences.
          </p>
        </div>

        {/* 3rd Card */}
        <div className="flex flex-col h-full justify-start">
          <h2 className="text-6xl sm:text-7xl text-gray-400">03</h2>
          <h2 className="text-md text-[#000000] mt-10 sm:mt-20">Grow Your Business</h2>
          <p className="text-[13px] sm:text-[14px] text-gray-400 mt-2 flex-grow">
            Make informed decisions to exceed your goals.
          </p>
        </div>
      </div>

      {/* Image Section */}
      <div className="flex justify-center mt-10">
        <img
          src="/river.webp"
          alt="Insight Graphic"
          className="w-full rounded-3xl object-cover"
        />
      </div>

      {/* Bottom Line */}
      <div className="w-full border-b border-gray-300 mt-10" />
    </div>
  )
}
