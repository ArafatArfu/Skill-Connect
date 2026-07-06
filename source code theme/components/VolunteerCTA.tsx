import { Heart } from 'lucide-react';

export const VolunteerCTA = () => {
  return (
    <section className="w-full px-4 py-10 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-rose-50">
        <div className="grid items-center gap-6 lg:grid-cols-2">
          <div className="flex justify-center p-6 lg:justify-start lg:pl-10">
            <img
              src="https://csspicker.dev/api/image/?q=volunteers+team&image_type=illustration"
              alt="Volunteer team illustration"
              className="h-64 w-auto object-contain sm:h-72"
            />
          </div>
          <div className="p-6 text-center lg:pr-12 lg:text-left">
            <h2 className="text-2xl font-bold text-gray-900 sm:text-3xl">Make a Difference. Be a Volunteer!</h2>
            <p className="mt-3 text-sm leading-relaxed text-gray-600">
              Share your time and skills to empower students and create lasting change.
            </p>
            <button className="mt-6 inline-flex items-center gap-2 rounded-lg bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-rose-700">
              <Heart className="h-4 w-4" />
              Register as Volunteer
            </button>
          </div>
        </div>
      </div>
    </section>
  );
};
