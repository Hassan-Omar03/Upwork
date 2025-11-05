import React from "react";

export default function Hero() {
  return (
    <div className="MyContainer">
      {/* ✅ Hero Top Section */}
      <div className="flex py-5 items-center justify-between">
        <h1 className="text-[22px] md:text-[28px] font-dm font-medium">Area</h1>

        {/* ✅ Show only on desktop (hidden on mobile) */}
        <button className="hidden sm:flex py-2 px-4 md:py-3 md:px-6 text-[12px] md:text-[14px] rounded-full items-center gap-1 font-dm font-medium bg-[#4F5940] text-white hover:bg-[#3f4733] transition">
          Learn More <img src="/arrow.svg" className="w-2 h-2" alt="" />
        </button>
      </div>

      {/* ✅ Hero Section */}
      <div className="flex flex-col justify-between items-center text-center gap-8 md:gap-12">
        {/* Heading */}
        <div className="w-full px-4">
          <h1 className="text-[40px] sm:text-[64px] md:text-[100px] lg:text-[140px] font-crimson font-normal tracking-tighter leading-[1.1] sm:leading-none text-center">
            Browse everything.
          </h1>
        </div>

        {/* ✅ Image Section */}
        <div className="relative flex justify-center w-full px-4 mt-6 sm:mt-10">
          {/* Wide Green Background */}
          <div className="absolute left-1/2 -translate-x-1/2 w-[100vw] sm:w-[95vw] h-[220px] sm:h-[300px] md:h-[340px] bg-[#8E9C78] rounded-[24px] sm:rounded-[36px] bottom-0"></div>

          {/* ✅ Tablet Frame */}
          <div
            className="
              relative z-10 
              border-t-[8px] sm:border-t-[12px] md:border-t-[18px]
              border-l-[8px] sm:border-l-[12px] md:border-l-[18px]
              border-r-[8px] sm:border-r-[12px] md:border-r-[18px]
              border-black
              rounded-t-[20px] sm:rounded-t-[28px] md:rounded-t-[36px]
              overflow-hidden
              shadow-xl
              w-[270px] sm:w-[460px] md:w-[720px] lg:w-[900px]
              h-[420px] sm:h-[500px] md:h-[560px] lg:h-[600px]
            "
          >
            <img
              src="/hero.avif"
              alt="Dashboard Preview"
              className="w-full h-full object-cover object-top"
            />
          </div>
        </div>
      </div>
    </div>
  );
}
