import React from 'react'

export default function Connect() {
  return (
    <div className="MyContainer py-20 text-center">
      {/* ✅ Heading */}
      <h1 className="text-[36px] sm:text-[48px] font-crimson font-normal text-[#000000]">
        Connect with us
      </h1>

      {/* ✅ Subheading */}
      <p className="text-[16px] text-gray-600 mt-6 max-w-2xl mx-auto">
        Schedule a quick call to learn how Area can turn your regional data into a powerful advantage.
      </p>

      {/* ✅ CTA Button */}
      <div className="flex justify-center mt-10">
        <button className="py-3 px-12 w-full sm:w-[900px] max-w-[900px] rounded-full flex justify-center items-center gap-2 bg-[#4F5940] text-white font-medium hover:bg-[#3E4733] transition-all">
          Learn More
          <img src="/arrow.svg" className="w-3 h-3" alt="" />
        </button>
      </div>

      {/* ✅ Bottom Divider */}
      <div className="w-full border-b border-gray-300 mt-20"></div>

      {/* ✅ Bottom Navigation Links (stacked on mobile, inline on desktop) */}
      <div className="flex flex-col sm:flex-row sm:justify-start gap-4 sm:gap-12 mt-6 text-sm font-semibold text-black text-left">
        <a href="#benefits" className="hover:underline">
          Benefits
        </a>
        <a href="#specifications" className="hover:underline">
          Specifications
        </a>
        <a href="#how-to" className="hover:underline">
          How-to
        </a>
      </div>

      {/* ✅ Footer Line */}
      <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center text-[13px] text-gray-500 mt-6 mb-4 w-full text-left">
        <p>© Area. 2025</p>
        <p>All Rights Reserved</p>
      </div>
    </div>
  )
}
