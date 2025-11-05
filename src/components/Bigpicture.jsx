import React from "react";

export default function Bigpicture() {
  return (
    <section className="MyContainer py-16 overflow-x-hidden">
      <div className="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
        {/* Left column */}
        <div>
          {/* Full-width top divider (edge-to-edge, no scroll) */}
          <div className="relative  border-b border-[#E6E6E6] pb-10 mb-14" />

          <div className="border-b border-[#E6E6E6] pb-8 ">
            <h3 className="text-[12px] text-[#6F6F6F] mb-6">
              {/* optional small text */}
            </h3>

            <h1 className="font-crimson font-normal text-[44px] md:text-[52px] leading-tight text-black">
              See the Big Picture
            </h1>

            <p className="text-[15px] font-sans-serif text-[#6F6F6F] mt-4 max-w-lg">
              Area turns your data into clear, vibrant visuals that show you exactly what's
              happening in each region.
            </p>
          </div>

          {/* list with thin separators */}
          <div>
            <div className="flex items-start py-4 border-b border-[#EDEDED]">
              <div className="text-sm text-[#8B8B8B] font-bold w-10">01</div>
              <div>
                <div className="text-[14px] text-black">
                  Spot Trends in Seconds: No more digging through numbers.
                </div>
              </div>
            </div>

            <div className="flex items-start py-4 border-b border-[#EDEDED]">
              <div className="text-sm text-[#8B8B8B] font-bold w-10">02</div>
              <div>
                <div className="text-[14px] sans-serif text-black">
                  Get Everyone on the Same Page: Share easy-to-understand reports with your team.
                </div>
              </div>
            </div>

            <div className="flex items-start py-4 border-b border-[#EDEDED]">
              <div className="text-sm text-[#8B8B8B] font-bold w-10">03</div>
              <div>
                <div className="text-[14px] sans-serif text-black">
                  Make Presentations Pop: Interactive maps and dashboards keep your audience engaged.
                </div>
              </div>
            </div>

            <div className="flex items-start py-4 border-b border-[#EDEDED]">
              <div className="text-sm text-[#8B8B8B] font-bold w-10">04</div>
              <div>
                <div className="text-[14px] sans-serif text-black">
                  Your Global Snapshot: Get a quick, clear overview of your entire operation.
                </div>
              </div>
            </div>
          </div>

          {/* CTA */}
          <div className="mt-8">
            <button
              className="inline-flex items-center gap-3 bg-[#DFF0C9] text-[#0A2B05] font-semibold px-4 py-3 rounded-full shadow-sm"
              aria-label="Discover more"
            >
              Discover More
            </button>
          </div>
        </div>

        {/* Right column - image */}
        <div className="flex items-start justify-end">
          <div className="w-full max-w-[720px] h-[600px] rounded-3xl overflow-hidden">
            <img
              src="/h3.avif"
              alt="Decorative"
              className="w-full h-full object-cover block"
              draggable={false}
            />
          </div>
        </div>

        {/* Full-width bottom divider (edge-to-edge, no scroll) */}
        <div className="relative left-1/2 right-1/2 -mx-[30vw] w-screen border-b border-gray-600 mt-10" />
      </div>
    </section>
  );
}
