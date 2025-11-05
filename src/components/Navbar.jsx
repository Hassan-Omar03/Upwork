import React, { useState } from "react";
import { Menu, X } from "lucide-react";

export default function Navbar() {
  const [menuOpen, setMenuOpen] = useState(false);

  return (
    <div className="fixed top-3 left-0 w-full z-50 px-4">
      {/* ✅ Navbar Container */}
      <div className="relative backdrop-blur-md bg-white/80 text-black max-w-[460px] mx-auto w-full py-5 px-6 text-[10px] font-dm font-semibold rounded-full flex items-center justify-center sm:justify-center gap-6">
        {/* ✅ Desktop Links */}
        <div className="hidden sm:flex items-center gap-6">
          <a href="#" className="text-sm hover:underline">Benefits</a>
          <a href="#" className="text-sm hover:underline">Specifications</a>
          <a href="#" className="text-sm hover:underline">How-to</a>
          <a href="#" className="text-sm hover:underline">Contact Us</a>
        </div>

        {/* ✅ Mobile Hamburger — positioned at screen end */}
        <button
          className="sm:hidden absolute right-4 top-1/2 -translate-y-1/2 flex items-center justify-center"
          onClick={() => setMenuOpen(!menuOpen)}
          aria-label="Toggle Menu"
        >
          {menuOpen ? <X size={22} /> : <Menu size={22} />}
        </button>
      </div>

      {/* ✅ Mobile Dropdown */}
      {menuOpen && (
        <div className="sm:hidden absolute top-[70px] left-0 w-full bg-white/95 backdrop-blur-md shadow-md font-dm font-semibold text-[14px] p-6 flex flex-col items-start gap-5 rounded-b-3xl border-t border-gray-200">
          <a href="#" onClick={() => setMenuOpen(false)} className="w-full text-left">
            Benefits
          </a>
          <a href="#" onClick={() => setMenuOpen(false)} className="w-full text-left">
            Specifications
          </a>
          <a href="#" onClick={() => setMenuOpen(false)} className="w-full text-left">
            How-to
          </a>
          <a href="#" onClick={() => setMenuOpen(false)} className="w-full text-left">
            Contact Us
          </a>
        </div>
      )}
    </div>
  );
}
