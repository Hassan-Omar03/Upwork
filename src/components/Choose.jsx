import React from "react";

const Check = () => (
  <svg className="w-4 h-4 text-black" viewBox="0 0 24 24" fill="none">
    <path
      d="M20 6L9 17l-5-5"
      stroke="currentColor"
      strokeWidth="2"
      strokeLinecap="round"
      strokeLinejoin="round"
    />
  </svg>
);

const Cross = () => (
  <svg className="w-4 h-4 text-black" viewBox="0 0 24 24" fill="none">
    <path
      d="M18 6L6 18M6 6l12 12"
      stroke="currentColor"
      strokeWidth="2"
      strokeLinecap="round"
      strokeLinejoin="round"
    />
  </svg>
);

export default function Choose() {
  return (
    <section className="MyContainer py-20">
      {/* Heading */}
      <div className="text-center max-w-3xl mx-auto">
        <h2 className="font-crimson font-normal text-[36px] sm:text-[48px] md:text-[64px]">
          Why Choose Area?
        </h2>
        <p className="text-gray-500 mt-6 text-sm sm:text-base">
          You need a solution that keeps up. That’s why we developed Area. A developer-friendly
          approach to streamline your business.
        </p>
        <div className="mt-8">
          <button className="bg-[#DFF0C9] text-[#0A2B05] font-semibold px-6 py-3 rounded-full shadow-sm">
            Discover More
          </button>
        </div>
      </div>

      {/* ✅ Comparison Table */}
      <div className="mt-20 overflow-hidden border-b border-[#E6E6E6] rounded-2xl">
        {/* Header Row */}
        <div className="grid grid-cols-3 text-center">
          <div className="bg-white px-4 py-6 border border-[#EAEAEA]">
            <h3 className="text-lg font-medium">Area</h3>
          </div>
          <div className="border border-[#EAEAEA] border-l-0">
            <h3 className="text-lg text-[#666] font-medium">WebSurge</h3>
          </div>
          <div className="border border-[#EAEAEA] border-l-0">
            <h3 className="text-lg text-[#666] font-medium">HyperView</h3>
          </div>
        </div>

        {/* ✅ Rows (3 columns even on mobile) */}
        <div className="border-t border-[#E6E6E6] rounded-tl-[24px] rounded-bl-[24px] overflow-hidden">
          <div className="grid grid-cols-3 divide-x divide-[#EDEDED]">
            {[
              ["Ultra-fast browsing", "Fast browsing", "Moderate speeds"],
              ["Advanced AI insights", "Basic AI recommendations", "No AI assistance"],
              ["Seamless integration", "Restricts customization", "Steep learning curve"],
              ["Full UTF-8 support", "Potential display errors", "Partial UTF-8 support"],
            ].map((row, i) =>
              row.map((text, j) => {
                const shouldCross =
                  (text === "Basic AI insights" && j === 1) ||
                  (text === "Potential display errors" && j === 1) ||
                  j === 2; // ❌ third column always Cross

                return (
                  <div
                    key={`${i}-${j}`}
                    className="px-4 sm:px-6 py-5 flex items-center justify-start border-b border-[#EDEDED]"
                  >
                    {shouldCross ? <Cross /> : <Check />}
                    <span className="ml-3 text-[12px] sm:text-sm text-black">{text}</span>
                  </div>
                );
              })
            )}
          </div>
        </div>
      </div>
    </section>
  );
}
