import { Users, Heart } from 'lucide-react';

export const Hero = () => {
  return (
    <section className="relative w-full overflow-hidden bg-rose-50/40 px-4 pt-10 pb-12 sm:px-6 lg:px-8">
      <div className="mx-auto grid max-w-7xl items-center gap-10 lg:grid-cols-2">
        <div className="max-w-xl">
          <h2 className="text-4xl font-extrabold leading-tight text-gray-900 sm:text-5xl">
            Empowering Students Through <span className="text-rose-600">Skills</span> &{' '}
            <span className="text-rose-600">Volunteering</span>
          </h2>
          <p className="mt-5 text-base leading-relaxed text-gray-600">
            We create opportunities for students and communities to learn, grow, and build a better tomorrow together.
          </p>
          <div className="mt-8 flex flex-wrap gap-4">
            <button className="flex items-center gap-2 rounded-lg bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-rose-700">
              <Users className="h-4 w-4" />
              Explore Programs
            </button>
            <button className="flex items-center gap-2 rounded-lg border-2 border-rose-600 bg-white px-6 py-3 text-sm font-semibold text-rose-600 hover:bg-rose-50">
              <Heart className="h-4 w-4" />
              Become a Volunteer
            </button>
          </div>
        </div>

        <div className="relative flex justify-center lg:justify-end">
          <div className="relative w-full max-w-md lg:max-w-lg">
            <div className="absolute -top-4 -left-4 h-24 w-24 rounded-full bg-rose-100" />
            <img
              src="https://csspicker.dev/api/image/?q=students+volunteer+laptop&image_type=photo"
              alt="Students and volunteers learning together"
              className="relative z-10 h-auto w-full rounded-[3rem] rounded-bl-[3rem] rounded-br-[3rem] rounded-tl-[3rem] rounded-tr-none object-cover shadow-xl"
            />
            <div className="absolute top-12 -left-2 z-20 rounded-lg bg-white px-3 py-2 shadow-md">
              <div className="flex items-center gap-2">
                <span className="h-2 w-2 rounded-full bg-rose-500" />
                <span className="text-xs font-semibold text-gray-700">LEARN</span>
              </div>
            </div>
            <div className="absolute top-24 -left-2 z-20 rounded-lg bg-white px-3 py-2 shadow-md">
              <div className="flex items-center gap-2">
                <span className="h-2 w-2 rounded-full bg-blue-500" />
                <span className="text-xs font-semibold text-gray-700">EMPOWER</span>
              </div>
            </div>
            <div className="absolute top-36 -left-2 z-20 rounded-lg bg-white px-3 py-2 shadow-md">
              <div className="flex items-center gap-2">
                <span className="h-2 w-2 rounded-full bg-yellow-500" />
                <span className="text-xs font-semibold text-gray-700">GROW</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};
