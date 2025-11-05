import React from "react";

export default function Benifits() {
  return (
    <div className="MyContainer py-12">
      {/* Heading Section */}
      <h1 className="text-[12px] text-[#4F5940]">Benefits</h1>
      <h1 className="text-[48px] font-crimson font-normal text-[#000000] mt-2">
        We’ve cracked the code.
      </h1>
      <p className="text-[14px] font-semibold text-[#6F6F6F] mt-6">
        Area provides real insights, without the data overload.
      </p>

      {/* Separator Line */}
      <div className="w-full border-b border-[#E6E6E6] mt-10"></div>

      {/* Benefit Cards */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 py-12">

        {/* 1st Card */}
        <div>
          <svg width="30" height="30" viewBox="0 0 21 20" fill="black">
            <path d="M5.24 1.01C3.87 2.39 3.87 4.61 5.24 5.98L13.73 14.46C14.31 15.05 14.31 16.01 13.73 16.58C13.14 17.17 12.19 17.17 11.6 16.58L7.36 12.34L8.42 11.28L4.89 7.74L4.53 8.1L3.12 6.68C2.73 6.29 2.1 6.29 1.69 6.68L0.29 8.1C-0.1 8.51 -0.1 9.12 0.29 9.51L1.69 10.92L1.35 11.28L4.89 14.81L5.95 13.75L10.19 18.01C11.56 19.36 13.77 19.36 15.14 18.01C16.51 16.63 16.51 14.41 15.14 13.05L6.65 4.56C6.07 3.97 6.07 3.01 6.65 2.44C7.24 1.85 8.19 1.85 8.78 2.44L13.02 6.68L11.96 7.74L15.49 11.28L15.85 10.92L17.26 12.34C17.65 12.73 18.29 12.73 18.69 12.34L20.09 10.92C20.48 10.51 20.48 9.9 20.09 9.51L18.69 8.1L19.03 7.74L15.49 4.21L14.43 5.27L10.19 1.01C8.82 -0.34 6.61 -0.34 5.24 1.01Z" />
          </svg>
          <h2 className="font-crimson font-normal text-[18px] mt-4">Amplify Insights</h2>
          <p className="text-[14px] font-dm  text-gray-600 mt-2">
           Unlock data-driven decisions with comprehensive analytics, revealing key opportunities for strategic regional growth
          </p>
        </div>

        {/* 2nd Card */}
        <div>
          <svg width="30" height="30" viewBox="0 0 20 20" fill="black">
            <path d="M10 0C8.7 0 7.39 0.26 6.17 0.76C4.96 1.26 3.86 2 2.93 2.93C1.05 4.8 0 7.34 0 10C0 12.65 1.05 15.19 2.93 17.07C4.86 19 7.34 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0Z" />
          </svg>
          <h2 className="font-crimson font-normal text-[18px] mt-4">
            Control Your Global Presence
          </h2>
          <p className="text-[14px] font-dm  text-gray-600 mt-2">
            Manage and track satellite offices, ensuring consistent performance and streamlined operations everywhere.
          </p>
        </div>

        {/* 3rd Card */}
        <div>
          <svg width="30" height="30" viewBox="0 0 24 24" fill="black">
            <path d="M19.07 0C23 4.05 22.97 10.11 19.07 14L17.44 12.37C20.21 9.19 20.21 4.65 17.44 1.63L19.07 0Z" />
          </svg>
          <h2 className="font-crimson font-normal text-[18px] mt-4">Remove Language Barriers</h2>
          <p className="text-[14px] font-dm  text-gray-600 mt-2">
           Adapt to diverse markets with built-in localization for clear communication and enhanced user experience.
          </p>
        </div>

        {/* 4th Card */}
        <div>
          <svg width="30" height="30" viewBox="0 0 22 12" fill="black">
            <path d="M2 8L2.5 8.07L7.07 3.5C6.89 2.85 7.06 2.11 7.59 1.59C8.37 0.8 9.63 0.8 10.41 1.59L13.5 6.07L18.07 2.5C18 2.18 18 2 18 2C18 0.9 18.9 0 20 0C21.11 0 22 0.9 22 2C22 3.1 21.11 4 20 4L15.93 7.5C16 7.82 16 8 16 8C16 9.11 15.11 10 14 10C12.89 10 12 9.11 12 8L12.07 7.5L9.5 4.93L3.93 9.5L4 10C4 11.11 3.11 12 2 12C0.9 12 0 11.11 0 10C0 8.89 0.9 8 2 8Z" />
          </svg>
          <h2 className="font-crimson font-normal text-[18px] mt-4">Visualize Growth</h2>
          <p className="text-[14px] font-dm  text-gray-600 mt-2">
           Generate precise, visually compelling reports that illustrate your growth trajectories across all regions.
          </p>
        </div>
      </div>

      {/* Image Section (no unnecessary empty space now) */}
      <div className="flex justify-center mt-10">
        <img
          src="/mountain.webp"
          alt="Insight Graphic"
          className="w-full  rounded-3xl object-cover"
        />
      </div>
    </div>
  );
}
