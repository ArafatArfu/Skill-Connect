import { User, Menu, X } from 'lucide-react';
import { useState } from 'react';

export const Header = ({ onLoginClick }: { onLoginClick?: () => void }) => {
  const [open, setOpen] = useState(false);

  const navLinks = ['Home', 'Programs', 'Courses', 'Volunteer', 'Contact'];

  return (
    <header className="w-full bg-white">
      <div className="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <div className="flex items-center gap-2">
          <div className="flex h-10 w-10 items-center justify-center rounded bg-rose-50 text-rose-600">
            <svg viewBox="0 0 24 24" className="h-7 w-7" fill="currentColor">
              <path d="M12 3c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 3c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-6.5 3C5.12 9 4 10.12 4 11.5S5.12 14 6.5 14 9 12.88 9 11.5 7.88 9 6.5 9zm0 4c-.83 0-1.5-.67-1.5-1.5S5.67 10 6.5 10s1.5.67 1.5 1.5S7.33 13 6.5 13zm13 0c-.83 0-1.5-.67-1.5-1.5S18.67 10 19.5 10s1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm0-4c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zM12 11c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3zm0 4c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z" />
            </svg>
          </div>
          <div>
            <h1 className="text-xl font-bold text-rose-600">SkillConnect</h1>
            <p className="text-[10px] font-medium tracking-wider text-gray-500">Learn • Empower • Grow</p>
          </div>
        </div>

        <nav className="hidden items-center gap-8 md:flex">
          {navLinks.map((link) => (
            <a
              key={link}
              href="#"
              className={`text-sm font-medium transition-colors hover:text-rose-600 ${
                link === 'Home' ? 'text-rose-600' : 'text-gray-700'
              }`}
            >
              {link}
              {link === 'Home' && <span className="mt-1 block h-0.5 w-full rounded-full bg-rose-600" />}
            </a>
          ))}
        </nav>

        <div className="hidden md:block">
          <button onClick={onLoginClick} className="flex items-center gap-2 rounded-full bg-rose-600 px-6 py-2 text-sm font-medium text-white shadow hover:bg-rose-700">
            <User className="h-4 w-4" />
            Login
          </button>
        </div>

        <button className="md:hidden" onClick={() => setOpen(!open)}>
          {open ? <X className="h-6 w-6 text-gray-700" /> : <Menu className="h-6 w-6 text-gray-700" />}
        </button>
      </div>

      {open && (
        <div className="border-t border-gray-100 px-4 py-4 md:hidden">
          <nav className="flex flex-col gap-4">
            {navLinks.map((link) => (
              <a
                key={link}
                href="#"
                className={`text-sm font-medium ${link === 'Home' ? 'text-rose-600' : 'text-gray-700'}`}
              >
                {link}
              </a>
            ))}
            <button onClick={onLoginClick} className="flex w-full items-center justify-center gap-2 rounded-full bg-rose-600 px-6 py-2 text-sm font-medium text-white">
              <User className="h-4 w-4" />
              Login
            </button>
          </nav>
        </div>
      )}
    </header>
  );
};
