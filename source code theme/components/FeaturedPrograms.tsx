import { Monitor, MessageCircle, AlertTriangle, ArrowRight } from 'lucide-react';

const programs = [
  {
    icon: Monitor,
    title: 'Computer Literacy',
    description: 'Build essential computer skills for study, work, and life.',
    color: 'bg-blue-50 text-blue-600',
  },
  {
    icon: MessageCircle,
    title: 'English Skills',
    description: 'Improve communication and open up new opportunities.',
    color: 'bg-green-50 text-green-600',
  },
  {
    icon: AlertTriangle,
    title: 'Road Safety Awareness',
    description: 'Promoting safe and responsible behavior for safer communities.',
    color: 'bg-yellow-50 text-yellow-600',
  },
];

export const FeaturedPrograms = () => {
  return (
    <section className="w-full bg-white px-4 py-14 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl">
        <div className="mb-10 text-center">
          <h2 className="text-3xl font-bold text-gray-900">Featured Programs</h2>
          <div className="mx-auto mt-3 h-1 w-12 rounded-full bg-rose-600" />
        </div>

        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {programs.map((program) => (
            <div
              key={program.title}
              className="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:shadow-md"
            >
              <div className={`mb-4 flex h-14 w-14 items-center justify-center rounded-full ${program.color}`}>
                <program.icon className="h-7 w-7" />
              </div>
              <h3 className="text-lg font-bold text-gray-900">{program.title}</h3>
              <p className="mt-2 text-sm leading-relaxed text-gray-600">{program.description}</p>
              <a
                href="#"
                className="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-rose-600 hover:text-rose-700"
              >
                Learn More <ArrowRight className="h-4 w-4" />
              </a>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};
